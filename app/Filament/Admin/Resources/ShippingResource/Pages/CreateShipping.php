<?php

namespace App\Filament\Admin\Resources\ShippingResource\Pages;

use App\Models\User;
use Filament\Actions;
use App\Models\Product;
use App\Models\Shipping;
use App\Models\Container;
use Illuminate\Support\Facades\DB;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use App\Filament\Admin\Resources\ShippingResource;

class CreateShipping extends CreateRecord
{
    protected static string $resource = ShippingResource::class;
    public  function mutateFormDataBeforeCreate(array $data): array
    {
        
        // try{
        //     DB::beginTransaction();
        //     $shipping = new Shipping;
        //     $shipping->order_id = $data['order_id'];
        //     $shipping->start_date = $data['start_date'];
        //     $shipping->delivery_duration = $data['delivery_duration'];
        //     $shipping->departure_port = $data['departure_port'];
        //     $shipping->arrival_port = $data['arrival_port'];
        //     $shipping->save();
 
        //     $products = [];

        //     DB::commit();
        //     Notification::make()
        //     ->title(trans('dash.shipping_created_successfully'))
        //     ->color('success')
        //     ->send();
        // }
        // catch(\Exception $ex)
        // {
           
        //     DB::rollBack();
        //     Notification::make()
        //     ->title($ex) 
        //     ->color('danger')
        //     ->send();
        // }
        // $this->halt();
        return $data;
    }
}
