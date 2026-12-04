<?php

namespace App\Filament\Admin\Resources\QuotaResource\Pages;

use Filament\Actions\Action;
use Exception;
use App\Models\File;
use App\Models\User;
use App\Models\Quota;
use Filament\Actions;
use App\Models\Client;
use App\Models\Product;
use App\Models\Discussion;
use App\Mail\NewQuotationEmail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Database\Eloquent\Model;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use App\Notifications\NewQuotaNotification;
use App\Filament\Admin\Resources\QuotaResource;

class CreateQuota extends CreateRecord
{
    protected static string $resource = QuotaResource::class;
    protected static bool $canCreateAnother = false;


    protected function handleRecordCreation(array $data): Model
    {
              
        try{
       
            $products =$data['products'] ?? [];
            unset($data['products']);
            ///
            $data['was_added_by_client'] = false;
        
            ////////////////////////////////// if it is a registerd client products
            if(isset($data['user_id']))
            {

                $client = Client::whereUserId($data['user_id'])?->first();
                $data['client_id'] =  $client->id;
                $data['email'] =  $client->user?->email;
                $data['status'] = "processing"; 
                $data['processing_at'] = now(); 
                $result = static::getModel()::create($data);

                
                if(count($products))
                {
                    
                    foreach ($products as $p) {
                        $result->products()->attach($p['id'], [
                            'quantity' => $p['quantity'],
                            'expected_price' => $p['expected_price']
                        ]);
                    }
                }
                Discussion::create(['discussable_type'=>Quota::class,'discussable_id'=>$result->id,'is_open'=>1]);
                DB::commit();
                $result->client?->user?->notify( new NewQuotaNotification($result));
                $result->client?->user?->notify( new \App\Notifications\Imediate\NewQuotaNotification($result));
                $result->client?->user?->notify(
                    Notification::make()
                        ->title(trans('dash.quotation_has_been_created'))
                        ->body(trans('dash.quotation_action_to_take'))
                        ->actions([
                            Action::make('view')
                                ->button()
                                ->url(route('filament.client.resources.quotas.view',['record'=>$result->id])),
                        ])
                        ->toDatabase()
                );
            }else 
            {

                DB::beginTransaction();

                $client = null;
                //create a new client if it is a new client
                if($data['is_new_client'] == true) 
                {
                    $user = User::create(['name'=>$data['business_name'],'email'=>$data['email'],'password'=>bcrypt('password')]);
                    $client = Client::create(['user_id'=>$user->id,'country'=>$data['country'],'phone_number'=>$data['phone_number'],'commercial_register_number'=>$data['commercial_register_number'],'tax_number'=>$data['tax_number'],'legal_representative_name'=>$data['legal_representative_name']]);

                    DB::commit();
                    $data['client_id'] = $client?->id;
                    $result = static::getModel()::create($data);
                }
                DB::beginTransaction();
                if(isset($products))
                {

                    foreach ($products as $p) {
                        $product = new Product;
                        $product->name = $p['name'];
                        $product->price = $p['expected_price'];
                        $product->expected_price = $p['expected_price'];
                        $product->quantity = $p['quantity'];
                        $product->description = $p['description'];
                        $product->quota_id = $result->id;
                        $product->client_id = $data['client_id'] ?? null;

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
                        // $result->products()->save($product);
                        $result->products()->attach($product->id, [
                            'quantity' => $product->quantity,
                            'expected_price' => $product->price
                        ]);


                    }
                }
                DB::commit();
                Mail::to($data['email'])->send(new NewQuotationEmail($result->id));
                // auth()->user()->notify( new NewQuotaNotification($result));
                // $recipients = User::role(['super-admin', 'order_manager'])->get();

                // foreach($recipients as $recipient){
                //     $recipient->notify(
                //             Notification::make()
                //                 ->title(trans('dash.quotation_has_been_created'))
                //                 ->body(trans('dash.quotation_action_to_take'))
                //                 ->actions([
                //                     \Filament\Notifications\Actions\Action::make('view')
                //                         ->button()
                //                         ->url(route('filament.admin.resources.quotas.view',['record'=>$result->id])),
                //                 ])
                //                 ->toDatabase()
                //         );

                // }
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
