<?php

namespace App\Filament\Client\Resources\OrderResource\Pages;

use Filament\Actions\ViewAction;
use App\Models\Setting;
use Filament\Actions\Action;
use Exception;
use App\Models\File;
use App\Models\User;
use Filament\Actions;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use App\Mail\Admin\UpdateOrderEmail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Database\Eloquent\Model;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use App\Notifications\NewOrderNotification;
use App\Notifications\UpdateOrderNotification;
use App\Filament\Client\Resources\OrderResource;

class EditOrder extends EditRecord
{
    protected static string $resource = OrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            // Actions\DeleteAction::make(),
        ];
    }
    
    public function mutateFormDataBeforeFill(array $data): array
    {

          // Transform products data to match form structure
        $data['products'] = $this->record->products->map(function($product) {
            return [
                'id' => $product->id,
                'quantity' => $product->pivot->quantity,
                'price' => $product->pivot->price,
                'total' => $product->pivot->quantity * $product->pivot->price
            ];
        })->toArray();
        return $data;
    }


    protected function handleRecordUpdate(Model $record, array $data): Model
    {
      
        try{

            DB::beginTransaction();
            if($data['products'])
            {
                
                $record->products()->detach();
                if(isset($data['type']) && $data['type'] == false)
                {
                    foreach ($data['products'] as $p) {
                        $originl_products = Product::find($p['id']);
                        $record->products()->attach($originl_products['id'], [
                            'quantity' => $p['quantity'],
                            'price' => $originl_products['price'],
                        ]);
                    }
                }
                else 
                {
                    foreach ($data['products'] as $p) {
                        $product = new Product;
                        $product->name = $p['name'];
                        $product->price = $p['price'];
                        $product->expected_price = $p['price'];
                        $product->quantity = $p['quantity'];
                        $product->description = $p['description'];
                        $product->client_id = auth()->user()?->client?->id;
                        $product->quota_id = $record->id;
                        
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

                        $record->products()->attach($product['id'], [
                            'quantity' => $product['quantity'],
                            'price' => $product['price'] ?? 0
                        ]);
                    
                    }
                }
            }
           
           
            $record->update($data);
            DB::commit();
            auth()->user()->notify( new UpdateOrderNotification($record));
            //notify admin 
            $settings = Setting::select('app_name', 'contact_email')->first(); 
            Mail::to($settings->contact_email)->send(new UpdateOrderEmail($record));
            $recipients = User::role(['super-admin', 'order_manager'])->get();

            foreach($recipients as $recipient){
                $recipient->notify( new UpdateOrderNotification($record));
                $recipient->notify(
                        Notification::make()
                            ->title(trans('dash.order_has_been_updated_by_client'))
                            ->actions([
                                Action::make('view')
                                    ->button()
                                    ->url(route('filament.admin.resources.orders.view',['record'=>$record->id])),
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
        return $record;
    }
}
