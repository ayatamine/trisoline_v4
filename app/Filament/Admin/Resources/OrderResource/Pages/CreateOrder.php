<?php

namespace App\Filament\Admin\Resources\OrderResource\Pages;

use Filament\Actions\Action;
use Exception;
use App\Models\File;
use Filament\Actions;
use App\Models\Client;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use App\Notifications\NewOrderNotification;
use App\Filament\Admin\Resources\OrderResource;

class CreateOrder extends CreateRecord
{
    protected static string $resource = OrderResource::class;
    protected static bool $canCreateAnother = false;
    // public function mutateFormDataBeforeCreate(array $data): array
    // {
    //     return $data;
    // }
    protected function getFormActions(): array
    {
        return [
            //$this->getSaveFormAction(),
            // $this->getCancelFormAction(),
        ];
    }
    protected function handleRecordCreation(array $data): Model
    {
        DB::beginTransaction();
        try{
          
            $products = $data['products'] ?? [];
            unset($data['products']);
            $data['client_id'] =  Client::whereUserId($data['user_id'])?->first()?->id;
            $result = static::getModel()::create($data);

            
            if(count($products))
            {
                
                foreach ($products as $p) {
                    $result->products()->attach($p['id'], [
                        'quantity' => $p['quantity'],
                        'price' => $p['price']
                    ]);
                }
            }
            DB::commit();
            $result->client?->user?->notify( new NewOrderNotification($result));
            $result->client?->user?->notify( new \App\Notifications\Imediate\NewOrderNotification($result));
            $result->client?->user?->notify(
                Notification::make()
                    ->title(trans('dash.order_has_been_created'))
                    ->body(trans('dash.order_action_to_take'))
                    ->actions([
                        Action::make('view')
                            ->button()
                            ->url(route('filament.client.resources.orders.view',['record'=>$result->id])),
                    ])
                    ->toDatabase()
            );
        }
        catch(Exception $ex)
        {
            DB::rollBack();
            throw $ex;
        }
        return $result;
    }
}
