<?php

namespace App\Filament\Admin\Resources\ShippingResource\Pages;

use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Exception;
use Carbon\Carbon;
use App\Models\Order;
use Filament\Actions;
use App\Models\Product;
use App\Models\Container;
use Illuminate\Support\Facades\DB;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use App\Filament\Admin\Resources\ShippingResource;

class EditShipping extends EditRecord
{
    protected static string $resource = ShippingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ViewAction::make(),
        ];
    }
    public function mutateFormDataBeforeFill(array $data): array
    {
        // $data['containers'] = $this->record->containers->toArray();
        $data['user_id'] = $this->record?->order?->client?->user_id;
        if (isset($data['start_date']) && isset($data['arrival_date'])) {
            try {
                $start = Carbon::parse($data['start_date']);
                $arrival = Carbon::parse($data['arrival_date']);
                $data['delivery_duration'] = $arrival->diffInDays($start);
            } catch (Exception $e) {
                // Handle date parsing errors if needed
                $data['delivery_duration'] = 0;
            }
        }
        // foreach ($data['containers'] as $key => $container) {
        //    $data['container'][$key]['products'] =[[1=>"aùo,e"],5=>"sdf"];
        // }
        // dd($data['containers']);
        return $data;
    }
    public  function mutateFormDataBeforeSave(array $data): array
    {
        // try{
        //     DB::beginTransaction();
        //     $this->record->update($data);

        //     // $products = [];
        //     // foreach ($data['containers'] as $container) {
        //     //     // $products = $container['products'];
        //     //     // unset($container['products']);  
        //     //     $this->record->containers()->delete(); 
        //     //     $con =  $this->record->containers()->save(new Container($container));
        //     //     // foreach ($products as $p) {
        //     //     //     Product::findOrFail($p)->update(['container_id'=>$con->id]);
        //     //     // }
        //     // }
        //     DB::commit();
        //     Notification::make()
        //     ->title(trans('dash.updated_success',trans('dash.shipping')))
        //     ->color('success')
        //     ->send();
        // }
        // catch(\Exception $ex)
        // {
        //     DB::rollBack();
        //     Notification::make()
        //     ->title(trans('dash.error'))
        //     ->color('danger')
        //     ->send();
        // }
        // $this->halt();
        return $data;
    }
}
