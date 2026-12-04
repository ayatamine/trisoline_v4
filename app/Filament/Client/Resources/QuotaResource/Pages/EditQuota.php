<?php

namespace App\Filament\Client\Resources\QuotaResource\Pages;

use Filament\Actions\DeleteAction;
use App\Models\Setting;
use Exception;
use App\Mail\Admin\UpdateQuotationEmail;
use App\Models\File;
use App\Models\Order;
use Filament\Actions;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Database\Eloquent\Model;
use Filament\Resources\Pages\EditRecord;
use App\Filament\Client\Resources\QuotaResource;

class EditQuota extends EditRecord
{
    protected static string $resource = QuotaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()->hidden(fn(Order $order)=>$order->status !="pending"),
        ];
    }
    public function mutateFormDataBeforeFill(array $data): array
    {
        $data['products'] = $this->record->products()->get()->map(function ($product) {
            return [
                'id' => $product->id,
                'quantity' => $product->pivot->quantity, 
                'expected_price' => $product->pivot->expected_price, 
                'total' => $product->pivot->quantity * $product->pivot->expected_price, 
            ];
        });
        return $data;
    }
    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        try{
        
            $products =$data['products'];
            unset($data['products']);
            $record->update($data);

            DB::beginTransaction();
            if(isset($products))
            {
                
                $record->products()->detach();
               
                if(isset($data['type']) &&  $data['type'] == false)
                {
                    foreach ($products as $p) {
                       
                        $record->products()->attach($p['id'], [
                            'quantity' => $p['quantity'],
                            'expected_price' => $p['expected_price'] ?? 0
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
                            'expected_price' => $product['expected_price'] ?? 0
                        ]);
                    
                    }
                }
            }
            DB::commit();
            //notify admin 
            $settings = Setting::select('app_name', 'contact_email')->first(); 
            Mail::to($settings->contact_email)->send(new UpdateQuotationEmail($record->id));
            
        }
        catch(Exception $ex)
        {
            DB::rollBack();
            throw $ex;
        }
        return $record;
    }
}
