<?php

namespace App\Filament\Client\Resources\OrderResource\Pages;

use App\Models\Setting;
use Filament\Actions\Action;
use Exception;
use App\Models\File;
use App\Models\User;
use Filament\Actions;
use App\Models\Product;
use App\Mail\Admin\NewOrderEmail;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Mail;
use Illuminate\Database\Eloquent\Model;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use App\Notifications\NewOrderNotification;
use App\Filament\Client\Resources\OrderResource;

class CreateOrder extends CreateRecord
{
    protected static string $resource = OrderResource::class;
    public function mutateFormDataBeforeCreate(array $data): array
    {
        $data['client_id'] =auth()->user()?->client?->id;
        $data['was_added_by_client'] =true;
        return $data;
    }
    protected function getFormActions(): array
    {
        return [
            $this->getSubmitFormAction(),
            $this->getCancelFormAction(),
        ];
    }
    protected function handleRecordCreation(array $data): Model
    {
      
        try{
         
            DB::beginTransaction();
            $products =$data['products'] ?? [];
            unset($data['products']);
            $data['client_id'] = auth()->user()?->client?->id;
            $result = static::getModel()::create($data);
  
            if(isset($products))
            {
                if(isset($data['type']) && $data['type'] == false)
                {
                    
                    foreach ($products as $p) {
                        $original_product = Product::find(id: $p['id']);
                        $result->products()->attach($original_product['id'], [
                            'quantity' => $original_product['quantity'],
                            'price' => $original_product['price']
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
                        $product->order_id = $result->id;
                        $product->client_id = $data['client_id'];
                        $product->save();
                        
                        if($p['images'] &&  count($p['images'])){
                            $product->thumbnail = $p['images'][0];
                            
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
                            
                        }
                        $product->save();
                        $result->products()->attach($product['id'], [
                            'quantity' => $product['quantity'],
                            'price' => $product['price']
                        ]);
                      
                    }
                }
               
            }
            DB::commit();
            auth()->user()->notify( new NewOrderNotification($result));
             //notify admin 
             $settings = Setting::select('app_name', 'contact_email')->first(); 
             Mail::to($settings->contact_email)->send(new NewOrderEmail($result->id));
             
            $recipients = User::role(['super-admin', 'order_manager'])->get();

            foreach($recipients as $recipient){
                $recipient->notify( new NewOrderNotification($result,true));
                $recipient->notify(
                        Notification::make()
                            ->title(trans('dash.order_has_been_created'))
                            ->body(trans('dash.order_action_to_take'))
                            ->actions([
                                Action::make('view')
                                    ->button()
                                    ->url(route('filament.admin.resources.orders.view',['record'=>$result->id])),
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
