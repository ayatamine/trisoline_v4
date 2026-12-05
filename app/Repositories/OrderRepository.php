<?php

namespace App\Repositories;

use Filament\Actions\Action;
use Log;
use Exception;
use App\Models\File;
use App\Models\User;
use App\Models\Order;
use App\Models\Message;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Currency;
use App\Models\Discussion;
use App\Events\MessageSent;
use Illuminate\Support\Str;
use App\Models\Advertisement;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\Admin\ApprovedOrderEmail;
use App\Mail\Admin\RejectedOrderEmail;
use Illuminate\Support\Facades\Storage;
use Filament\Notifications\Notification;
use App\Notifications\NewOrderNotification;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Notifications\ApprovedOrderNotification;
use App\Notifications\ApprovedQuotaNotification;
use App\Notifications\RejectedOrderNotification;
use Torann\LaravelRepository\Repository as BaseRepository;
use Carbon\Carbon;

class OrderRepository extends BaseRepository
{
    /**
     * Specify Model class name
     *
     * @return string
     */
    protected $model = Order::class;

    /**
     * Orderable columns.
     */
    protected array $orderable = [
        'created_at',
    ];
    protected array $searchable = [
        'query' => [
            'name',
            'id',
        ],
    ];
    /**
     * Get client orders with optional status filter
     * @param string|null $status
     * @param int $perPage
     * @return LengthAwarePaginator
     *  
     */
    public function fetchAll(int $perPage = 10): LengthAwarePaginator
    {
        $query = Order::query()
            ->where('client_id', request()->user()?->client?->id)->with('client')
            ->with('currency')
            ->with('shippingAddress');  

        if (request()->search) {
            $query->where('name', 'like', '%' . request()->search . '%');
        }
        if (request()->status && request()->status != 'all') {
            $query->where( 'status', request()->status);
        }
        if (request()->sort) {
            $query->orderBy('created_at', request()->sort =="latest" ? "desc":"asc");
        }

        return $query->paginate($perPage);
    }
    /**
     * Get client payment using id
     * @param int $order_id
     *  
     */
    public function show(int $id): Order
    {
        $order = Order::with('client')
            ->whereClientId(request()->user()?->client?->id)
            ->with('currency')
            ->with('shippingAddress')
            ->with('payments')
            ->findOrFail($id);  

        return $order;
    }
    /**
     * Get client orders with optional status filter
     * @param int $order_id
     *  
     */
    public function myProducts(): Collection
    {
        $products = Product::whereClientId(request()->user()?->client?->id)->get();  

        return $products;
    }
    /**
     * Get client shippingAddress
     * 
     *  
     */
    public function myShippingAddresses(): Collection
    {
        return request()->user()?->client?->shippingAddresses;  
    }
    /**
     * Get client shippingAddress
     * 
     *  
     */
    public function partitions(): JsonResponse
    {
        $user = request()->user();
        $statusFilter = request()->status;
        $dateFrom = request()->from;
        $dateTo = request()->to;
        $currentPage = request()->get('page', 1);
        $perPage = request()->get('per_page', 15);
    
        // Base query
        $orders = Order::with(['client', 'currency'])
            ->whereClientId($user?->client?->id)
            ->whereNotNull('payment_partitions')
            ->whereJsonLength('payment_partitions', '>', 0)
            ->orderBy('created_at', 'desc')
            ->get();
    
        // Process partitions with filtering
        $allPartitions = $orders->flatMap(function (Order $order) use ($statusFilter, $dateFrom, $dateTo) {
            return collect($order->payment_partitions)
                ->when($statusFilter && $statusFilter != 'all', fn($c) => $c->where('status', $statusFilter))
                ->when($dateFrom || $dateTo, function($c) use ($dateFrom, $dateTo) {
                    return $c->filter(function($p) use ($dateFrom, $dateTo) {
                        if (empty($p['date'])) return false;
                        
                        $date = Carbon::parse($p['date']);
                        return (!$dateFrom || $date->gte($dateFrom)) && 
                               (!$dateTo || $date->lte($dateTo));
                    });
                })
                ->map(function ($p) use ($order) {
                    return [
                        'unique_id' =>  "TRSP".date('Y', strtotime($order->created_at)).$order->id,
                        'order_id' => $order->id,
                        'order_name' => $order->name,
                        'amount' => (float)($p['amount'] ?? 0),
                        'status' => $p['status'] ?? 'pending',
                        'date' => $p['date'] ?? null,
                        'currency' => trans("dash.".Str::lower($order->currency->name)),
                        'order_created_at' => $order->created_at,
                    ];
                });
        });
        
        // Calculate totals before pagination
        $totals = $orders->flatMap(fn(Order $o) => collect($o->payment_partitions))
            ->pipe(function($partitions) use ($statusFilter) {
                $filtered = $statusFilter == 'all' || !$statusFilter 
                    ? $partitions 
                    : $partitions->where('status', $statusFilter);
                
                return [
                    'count' => $filtered->count(),
                    'total_amount' => $filtered->sum(fn($p) => (float)($p['amount'] ?? 0)),
                    'paid_amount' => $filtered->where('status', 'paid')->sum(fn($p) => (float)($p['amount'] ?? 0))
                ];
            });
    
        // Sort and paginate
        $sorted = $allPartitions->sortBy(fn($p) => 
            !empty($p['date']) 
                ? Carbon::parse($p['date'])
                : Carbon::parse($p['order_created_at'])
        )->values();
    
        $paginator = new LengthAwarePaginator(
            $sorted->forPage($currentPage, $perPage)->values(),
            $sorted->count(),
            $perPage,
            $currentPage,
            ['path' => request()->url(), 'query' => request()->query()]
        );
    
        return response()->json([
            'data' => [
                'total_partitions' => $totals['count'],
                'total_amount' => $totals['total_amount'],
                'paid_amount' => $totals['paid_amount'],
                'partitions' => $paginator->items()
            ],
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
            ],
            'links' => $this->paginationLinks($paginator)
        ]);
    }
    
    protected function paginationLinks($paginator): array
    {
        return [
            'first' => $paginator->url(1),
            'last' => $paginator->url($paginator->lastPage()),
            'prev' => $paginator->previousPageUrl(),
            'next' => $paginator->nextPageUrl(),
        ];
    }
    /**
     * Get active currencies
     * 
     *  
     */
    public function activeCurrencies(): Collection
    {
        return Currency::active()->get();  
    }

        /**
     * create new order
     * return order
     *  
     */
    public function store(): Order
    {
        try{
            DB::beginTransaction();

            $data = request()->all();
            $products = $data['products'] ?? [];
        
            unset($data['products']);
            $data['was_added_by_client'] =  true;
            $data['client_id'] =  request()->user()->client?->id;

            $order = $this->model::create($data);

            if(count($products))
            {
                if($data['type'] == "client_products")
                {
                    foreach ($products as $p) {
                        $order->products()->attach($p['id'], [
                            'quantity' => $p['quantity'],
                            'price' => $p['price']
                        ]);
                    }
                }
                else
                {
                    foreach ($products as $p) {
                        $product = new Product;
                        $product->name = $p['name'];
                        $product->price = $p['price'];
                        $product->expected_price = $p['price'];
                        $product->quantity = $p['quantity'];
                        $product->description = $p['description'];
                        $product->save();
                        // $product->order_id = $order->id;
                    
                        if(isset($p['images']) &&  count($p['images'])){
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
                        $order->products()->attach($product['id'], [
                            'quantity' => $product['quantity'],
                            'price' => $product['price']
                        ]);
                    
                    }
                }
            }
            DB::commit();
            request()->user()?->notify( new NewOrderNotification($order));
            $recipients = User::role(['super-admin', 'order_manager'])->get();

            foreach($recipients as $recipient){
                $recipient->notify( new NewOrderNotification($order,true));
                $recipient->notify(
                        Notification::make()
                            ->title(trans('dash.order_has_been_created'))
                            ->body(trans('dash.order_action_to_take'))
                            ->actions([
                                Action::make('view')
                                    ->button()
                                    ->url(route('filament.admin.resources.orders.view',['record'=>$order->id])),
                            ])
                            ->toDatabase()
                    );
                    
            }
            return  $order->load(['products', 'shippingAddress', 'currency','payments']);

        }
        catch(Exception $ex)
        {
            DB::rollBack();
            throw $ex;
        }
    }
        /**
     * update order
     * return order
     *  
     */
    public function update($id,$data):Order
    {
        try{
            DB::beginTransaction();
            $order = Order::whereClientId(request()->user()?->client?->id)->findOrFail($id);
                        $products = $data['products'] ?? [];

                        unset($data['products']);
                        $data['client_id'] = request()->user()->client?->id;

                        // Update order details
                        $order->update($data);

            // Remove existing product relationships
            $order->products()->detach();

            if(count($products)) {
                if($data['type'] == "client_products") {
                    foreach ($products as $p) {
                        $order->products()->attach($p['id'], [
                            'quantity' => $p['quantity'],
                            'price' => $p['price']
                        ]);
                    }
                } else {
                    foreach ($products as $p) {
 
                            // Create new product

                            $product = new Product;
                            $product->name = $p['name'];
                            $product->price = $p['price'];
                            $product->expected_price = $p['price'];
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

                        // Attach product to order
                        $order->products()->attach($product->id, [
                            'quantity' => $p['quantity'],
                            'price' => $p['price']
                        ]);
                    }
                }
            }
            DB::commit();
            request()->user()?->notify( new NewOrderNotification($order));
            $recipients = User::role(['super-admin', 'order_manager'])->get();

            foreach($recipients as $recipient){
                $recipient->notify( new NewOrderNotification($order,true));
                $recipient->notify(
                        Notification::make()
                            ->title(trans('dash.order_has_been_created'))
                            ->body(trans('dash.order_action_to_take'))
                            ->actions([
                                Action::make('view')
                                    ->button()
                                    ->url(route('filament.admin.resources.orders.view',['record'=>$order->id])),
                            ])
                            ->toDatabase()
                    );
                    
            }
            return  $order->load(['products', 'shippingAddress', 'currency','payments']);

        }
        catch(Exception $ex)
        {
            DB::rollBack();
            throw $ex;
        }
    }
    public function sendDiscussionMessage($id,$request)
    {
      try{
           
            DB::beginTransaction();
            $order = Order::whereClientId(request()->user()?->client?->id)
                ->findOrFail($id);
            $discussion = $order?->discussion;
            
            if(!$discussion)
            {
                return trans('dash.order_discussion_not_yet_started');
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
            $message->content = $request['content'] ?? '-------' ;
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
                                ->url(route('filament.admin.resources.orders.view', ['record' => $order?->id])),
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
            Log::info('error heres',[$ex->getMessage()]);
            // throw $ex;
      }
    }
     /**
     * approve / reject an order
     * 
     *  
     */
    public function processOrderState(int $id,string $status):string
    {
        try{
        DB::beginTransaction();
        $order = $this->model::findOrFail($id);
            if($order->status != "pending" || $order->was_added_by_client) return "Order must be in pending status and added by administration";
            if($status =="approve")
            {
                $order->update([
                   'status'=>"approved",
                    'approved_at'=>now()
                ]);
                if(!$order->discussion) Discussion::create(['discussable_type'=>Order::class,'discussable_id'=>$order->id,'is_open'=>1]);
                DB::commit();
                
                $recipients = User::role(['super-admin', 'order_manager'])->get();

                foreach($recipients as $recipient){
                    if($recipient->hasAnyRole(['super-admin', 'super_admin'])) Mail::to(Setting::first()->contact_email)->send( new ApprovedOrderEmail($order));
                    if($recipient->hasRole('order_manager')) Mail::to($recipient->email)->send( new ApprovedOrderEmail($order));
                    
                    $recipient->notify(
                    Notification::make()
                            ->title(trans('dash.order_has_been_approved'))
                            ->actions([
                                Action::make('view')
                                    ->button()
                                    ->url(route('filament.admin.resources.orders.view',['record'=>$order->id])),
                            ])
                            ->toDatabase()
                    );
                } 
                
                $clientUser = $order->client?->user;
            
                if($clientUser) $clientUser->notify(new ApprovedOrderNotification($order));

                    return "Order has been approved";
            }
            else
            {
                $order->update([
                    'status'=>"rejected",
                    // 'rejection_note'=>$data['rejection_note'],
                    'rejected_at'=>now()
                ]);
                DB::commit();
                $recipients = User::role(['super-admin', 'order_manager'])->get();

                foreach($recipients as $recipient){
                    if($recipient->hasAnyRole(['super-admin', 'super_admin'])) Mail::to(Setting::first()->contact_email)->send( new RejectedOrderEmail($order));
                    if($recipient->hasRole('order_manager')) Mail::to($recipient->email)->send( new RejectedOrderEmail($order));
                   
                    $recipient->notify(
                        Notification::make()
                            ->title(trans('dash.order_has_been_rejected'))
                            ->actions([
                                Action::make('view')
                                    ->button()
                                    ->url(route('filament.admin.resources.orders.view',['record'=>$order->id])),
                            ])
                            ->toDatabase()
                    );
                }

                $clientUser = $order->client?->user;
            
                if($clientUser) $clientUser->notify(new RejectedOrderNotification($order));
                return "Order has been rejected";
            }
        }
        catch(Exception $e)
        {
            DB::rollBack();
            throw $e;
        }
       
    }

}