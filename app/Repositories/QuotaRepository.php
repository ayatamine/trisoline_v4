<?php

namespace App\Repositories;

use Filament\Actions\Action;
use Exception;
use App\Models\File;
use App\Models\User;
use App\Models\Quota;
use App\Models\Message;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Currency;
use App\Events\MessageSent;
use Illuminate\Support\Str;
use App\Models\Advertisement;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Filament\Notifications\Notification;
use App\Mail\Admin\ApprovedQuotationEmail;
use App\Mail\Admin\RejectedQuotationEmail;
use App\Notifications\NewQuotaNotification;
use App\Notifications\UpdatedQuotaNotification;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Notifications\ApprovedQuotaNotification;
use App\Notifications\RejectedQuotaNotification;
use Torann\LaravelRepository\Repository as BaseRepository;

class QuotaRepository extends BaseRepository
{
    /**
     * Specify Model class name
     *
     * @return string
     */
    protected $model = Quota::class;

    /**
     * Quotaable columns.
     */
    protected array $quotaable = [
        'created_at',
    ];
    protected array $searchable = [
        'query' => [
            'name',
            'id',
        ],
    ];
    /**
     * Get client quotas with optional status filter
     * @param string|null $status
     * @param int $perPage
     * @return LengthAwarePaginator
     *  
     */
    public function fetchAll(int $perPage = 10): LengthAwarePaginator
    {
        $query = Quota::query()
            ->where('client_id', request()->user()?->client?->id)->with('client');  

        if (request()->search) {
            $query->where('name', 'like', '%' . request()->search . '%');
        }
        if (request()->status &&request()->status != 'all') {
            $query->where('status', request()->status);
        }
        if (request()->sort) {
            $query->orderBy('created_at', request()->sort =="latest" ? "desc":"asc");
        }

        return $query->paginate($perPage);
    }
    /**
     * Get client payment using id
     * @param int $quota_id
     *  
     */
    public function show(int $id): Quota
    {
        $quota = Quota::with('client')
            ->whereClientId(request()->user()?->client?->id)
            ->with('products')
            ->findOrFail($id);  

        return $quota;
    }
   
        /**
     * create new quota
     * return quota
     *  
     */
    public function store(): Quota
    {
        try{
            DB::beginTransaction();

            $data = request()->all();
            $products = $data['products'] ?? [];
            $data['email'] =request()->user()->email;
            $data['legal_representative_name'] =request()->user()->name;
            $data['client_id'] = request()->user()?->client?->id;

            unset($data['products']);

            $quota = $this->model::create($data);

            if(count($products))
            {
                if($data['type'] == "client_products")
                {
                    foreach ($products as $p) {
                        $original_product = Product::find(id: $p['id']);
                        $quota->products()->attach($original_product['id'], [
                            'quantity' => $original_product['quantity'],
                            'expected_price' => $original_product['expected_price']
                        ]);
                    }
                }
                else
                {
                    foreach ($products as $p) {
                        $product = new Product;
                        $product->name = $p['name'];
                        $product->price = $p['expected_price'];
                        $product->expected_price = $p['expected_price'];
                        $product->quantity = $p['quantity'];
                        $product->description = $p['description'] ?? null;
                        $product->client_id = $data['client_id'];
                        $product->save();
                        // $product->quota_id = $quota->id;
                    
                        if($p['images'] &&  count($p['images'])){
                            //store products images
                            foreach($p['images'] as $file)
                            {
                                $path = Storage::put('products', $file);
                                
                                $albumFile = new File();
                                $albumFile->fileable_id = $product->id;
                                $albumFile->fileable_type = Product::class;
                                $albumFile->type = 'image';
                                $albumFile->file =  $path;
                                $albumFile->save();

                                // Set the first image as thumbnail
                                if (!$product->thumbnail) {
                                    $product->thumbnail = $path;
                                    $product->save();
                                }
                            }
                            
                        }else{
                            $product->thumbnail = 'products/product.png';
                            $product->save();
                        }
                        $product->save();
                        $quota->products()->attach($product['id'], [
                            'quantity' => $product['quantity'],
                            'expected_price' => $product['expected_price']
                        ]);
                    
                    }
                }
            }
            DB::commit();
            request()->user()?->notify( new NewQuotaNotification($quota));
            $recipients = User::role(['super-admin', 'order_manager'])->get();

            foreach($recipients as $recipient){
                $recipient->notify( new NewQuotaNotification($quota,true));
                $recipient->notify(
                        Notification::make()
                            ->title(trans('dash.quota_has_been_created'))
                            ->body(trans('dash.quota_action_to_take'))
                            ->actions([
                                Action::make('view')
                                    ->button()
                                    ->url(route('filament.admin.resources.quotas.view',['record'=>$quota->id])),
                            ])
                            ->toDatabase()
                    );
                    
            }
            return  $quota->refresh()->load(['products']);

        }
        catch(Exception $ex)
        {
            DB::rollBack();
            throw $ex;
        }
    }
        /**
     * update quota
     * return quota
     *  
     */
    public function update($id,$data):Quota
    {
        try{
            DB::beginTransaction();
            $quota = Quota::whereClientId(request()->user()?->client?->id)->findOrFail($id);
                        $products = $data['products'] ?? [];

                        unset($data['products']);
                        $data['client_id'] = request()->user()->client?->id;

                        // Update quota details
                        $quota->update($data);

            // Remove existing product relationships
            $quota->products()->detach();

            if(count($products)) {
                if($data['type'] == "client_products") {
                    foreach ($products as $p) {
                        $quota->products()->attach($p['id'], [
                            'quantity' => $p['quantity'],
                            'expected_price' => $p['expected_price']
                        ]);
                    }
                } else {    
                    foreach ($products as $p) {
                            $product = new Product;
                            $product->name = $p['name'];
                            $product->price = $p['expected_price'];
                            $product->expected_price = $p['expected_price'];
                            $product->quantity = $p['quantity'];
                            $product->description = $p['description'];
                            $product->save();

                        // Handle images
                        if(isset($p['images']) && count($p['images'])) {
                            // Delete existing images if new ones are provided
                            if(isset($p['id'])) {
                                File::where('fileable_id', $product->id)
                                    ->where('fileable_type', Product::class)
                                    ->where('type', 'image')
                                    ->delete();
                            }

                            // Store new images
                            foreach($p['images'] as $file) {
                                $path = Storage::put('products', $file);
                                
                                $albumFile = new File();
                                $albumFile->fileable_id = $product->id;
                                $albumFile->fileable_type = Product::class;
                                $albumFile->type = 'image';
                                $albumFile->file = $path;
                                $albumFile->save();

                                // Set the first image as thumbnail
                                if (!$product->thumbnail) {
                                    $product->thumbnail = $path;
                                    $product->save();
                                }
                            }
                        }
                        else
                        {
                            $product->thumbnail = 'products/product.png';
                            $product->save();
                        }

                        // Attach product to quota
                        $quota->products()->attach($product->id, [
                            'quantity' => $p['quantity'],
                            'expected_price' => $p['expected_price'] ?? 0
                        ]);
                    }
                }
            }
            DB::commit();
            request()->user()?->notify( new UpdatedQuotaNotification($quota));
            $recipients = User::role(['super-admin', 'order_manager'])->get();

            foreach($recipients as $recipient){
                $recipient->notify( new UpdatedQuotaNotification($quota));
                $recipient->notify(
                        Notification::make()
                            ->title(trans('dash.quota_has_been_updated'))
                            ->body(trans('dash.quota_action_to_take'))
                            ->actions([
                                Action::make('view')
                                    ->button()
                                    ->url(route('filament.admin.resources.quotas.view',['record'=>$quota->id])),
                            ])
                            ->toDatabase()
                    );
                    
            }
            return  $quota->refresh()->load(['products']);

        }
        catch(Exception $ex)
        {
            DB::rollBack();
            throw $ex;
        }
    }
    /**
     * approve a quota
     * 
     *  
     */
    public function changeQuotaStatus(int $id,string $status):string
    {
        try{
        DB::beginTransaction();
        $quota = $this->model::findOrFail($id);
            if($quota->status != "pending") return "Quota must be in pending status";
            if($status =="approve")
            {
                $quota->update([
                    'status'=>"processed",
                    'processed_at'=>now()
                ]);
                DB::commit();
                $recipients = User::role(['super-admin', 'order_manager'])->get();

                foreach($recipients as $recipient){
                    if($recipient->hasAnyRole(['super-admin', 'super_admin'])) Mail::to(Setting::first()->contact_email)->send( new ApprovedQuotationEmail($quota));
                    if($recipient->hasRole('order_manager')) Mail::to($recipient->email)->send( new ApprovedQuotationEmail($quota));
                   
                    $recipient->notify(
                    Notification::make()
                            ->title(trans('dash.quota_has_been_approved'))
                            ->actions([
                                Action::make('view')
                                    ->button()
                                    ->url(route('filament.admin.resources.quotas.view',['record'=>$quota->id])),
                            ])
                            ->toDatabase()
                    );
                }
                $clientUser = $quota->client?->user;
            
                if($clientUser) $clientUser->notify(new ApprovedQuotaNotification($quota));
                    return trans('dash.quota_has_been_approved');
            }
            else
            {
                $quota->update([
                    'status'=>"rejected",
                    'rejected_at'=>now()
                ]);
                DB::commit();
                $recipients = User::role(['super-admin', 'order_manager'])->get();

                foreach($recipients as $recipient){
                    if($recipient->hasAnyRole(['super-admin', 'super_admin'])) Mail::to(Setting::first()->contact_email)->send( new RejectedQuotationEmail($quota));
                    if($recipient->hasRole('order_manager')) Mail::to($recipient->email)->send( new RejectedQuotationEmail($quota));
                    
                    $recipient->notify(
                    Notification::make()
                            ->title(trans('dash.quota_has_been_rejected'))
                            ->actions([
                                Action::make('view')
                                    ->button()
                                    ->url(route('filament.admin.resources.quotas.view',['record'=>$quota->id])),
                            ])
                            ->toDatabase()
                    ); 
                } 
                $clientUser = $quota->client?->user;
            
                if($clientUser) $clientUser->notify(new RejectedQuotaNotification($quota));  
                return trans('dash.quota_has_been_rejected');
            }
        }
        catch(Exception $e)
        {
            DB::rollBack();
            throw $e;
        }
       
    }
    public function sendDiscussionMessage($id,$request)
    {
      try{
           
            DB::beginTransaction();
            $quota =  Quota::whereClientId(request()->user()?->client?->id)->findOrFail($id);

            $discussion = $quota?->discussion;
            
            if(!$discussion)
            {
                return  trans('api_response.quota_discussion_not_yet_started');
            }
            $attachments_names=[];
            $directory = "discussions";
            if(array_key_exists('attachments', $request) && $request['attachments'])
            {
                
                foreach ($request['attachments'] as $attachment) {
                
                    $originalName = pathinfo($attachment->getClientOriginalName(), PATHINFO_FILENAME);
                    // Create slug from original filename
                    $slug = Str::slug($originalName);
                    
                    // Get file extension
                    $extension = $attachment->getClientOriginalExtension();
                    $filename = $slug . '-' . time() . '.' . $extension;
                    
                    $path = Storage::putFileAs($directory, $attachment, $filename);
                    array_push($attachments_names,$path);
                }
            }
            $message = new Message;
            $message->discussion_id = $discussion->id;
            $message->sender_id = request()->user()->id;
            $message->content = $request['content'] ?? '-------';
            $message->attachments = $attachments_names;
            $message->save();

            broadcast(new MessageSent($message))->toOthers();
            
            DB::commit();

            $admins = User::whereHas('roles', function($query) {
                $query->whereIn('name', ['super-admin', 'order_manager']);
            })->get(); 
            // Notify each admin
            foreach ($admins as $admin) {
                if ($discussion->shouldNotifyReceiver($message)) {
                    
                    // $admin->notify(new NewDiscussionMessage($message, $discussion));
                    $admin->notify(
                        Notification::make()
                        ->title(trans('dash.new_message_discussion'))
                        ->body($message->content)
                        ->iconColor('info')
                        ->actions([
                            Action::make('view')
                                ->button()
                                ->url(route('filament.admin.resources.quotas.view', ['record' => $quota?->id])),
                        ])
                        ->toDatabase()
                    );
                    

                   
                }
            }
            return $message;
      }
      catch(Exception $ex)
      {
            DB::rollBack();
            throw $ex;
      }
    }

}