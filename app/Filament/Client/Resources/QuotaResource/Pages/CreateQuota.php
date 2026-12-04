<?php

namespace App\Filament\Client\Resources\QuotaResource\Pages;

use App\Models\Setting;
use Filament\Actions\Action;
use Exception;
use App\Models\File;
use App\Models\User;
use App\Models\Order;
use Filament\Actions;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\Admin\NewQuotationEmail;
use Illuminate\Database\Eloquent\Model;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use App\Notifications\NewQuotaNotification;
use App\Filament\Client\Resources\QuotaResource;

class CreateQuota extends CreateRecord
{
    protected static string $resource = QuotaResource::class;
    public function mutateFormDataBeforeCreate(array $data): array
    {
        $data['email'] =auth()->user()->email;
        $data['legal_representative_name'] =auth()->user()->name;
        
        return $data;
    }
    protected function handleRecordCreation(array $data): Model
    {
              
        try{
            DB::beginTransaction();
            $products =$data['products'] ?? [];
            unset($data['products']);
            $data['client_id'] = auth()->user()?->client?->id;
            $data['was_added_by_client'] = true;
            $data['currency'] = $data['currency'] ?? 'USD';
            $result = static::getModel()::create($data);

            
            if(isset($products))
            {
                if(isset($data['type']) && $data['type'] ==false)
                {
                    
                    foreach ($products as $p) {
                        $original_product = Product::find(id: $p['id']);
                        $result->products()->attach($original_product['id'], [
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
                        $product->description = $p['description'];
                        $product->client_id = $data['client_id'];
                        $product->quota_id = $result->id;

                        if($p['images'] &&  count($p['images'])){
                            $product->thumbnail = $p['images'][0];
                            $product->save();
                            //save the last of images
                            foreach($p['images'] as $file)
                            {
                                $albumFile = new File();
                                $albumFile->fileable_id = $product->id;
                                $albumFile->fileable_type = Product::class;
                                $albumFile->type = 'image';
                                $albumFile->file = $file;
                                $albumFile->save();

                            }
                        }else{
                            $product->thumbnail = 'products/product.png';
                            $product->save();
                        }
                        $result->products()->attach($product['id'], [
                            'quantity' => $product['quantity'],
                            'expected_price' => $product['expected_price'] 
                        ]);
                    
                    }
                }
            }
            DB::commit();
            auth()->user()->notify( new NewQuotaNotification($result));
            //notify admin 
            $settings = Setting::select('app_name', 'contact_email')->first(); 
            Mail::to($settings->contact_email)->send(new NewQuotationEmail($result->id));
            $recipients = User::role(['super-admin', 'order_manager'])->get();

            foreach($recipients as $recipient){
                $recipient->notify(
                        Notification::make()
                            ->title(trans('dash.quotation_has_been_created'))
                            ->body(trans('dash.quotation_action_to_take'))
                            ->actions([
                                Action::make('view')
                                    ->button()
                                    ->url(route('filament.admin.resources.quotas.view',['record'=>$result->id])),
                            ])
                            ->toDatabase()
                    );
                    
            }
        }
        catch(Exception $ex)
        {
            DB::rollBack();
            throw $ex;
        }
        return $result;
    }
}
