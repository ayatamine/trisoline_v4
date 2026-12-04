<?php

namespace App\Filament\Admin\Resources\OrderResource\Pages;

use Filament\Actions\ViewAction;
use Filament\Actions\Action;
use Exception;
use App\Models\File;
use Filament\Actions;
use App\Models\Client;
use App\Models\Product;
use App\Models\Currency;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use App\Notifications\UpdateOrderNotification;
use App\Filament\Admin\Resources\OrderResource;

class EditOrder extends EditRecord
{
    protected static string $resource = OrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make()->visible(auth()->user()->can('view_order')),
        ];
    }

    public function mutateFormDataBeforeFill(array $data): array
    {
        $data['user_id'] = $this->record->load('client.user')->client->user_id;
        
        // Transform products data to match form structure
        $data['products'] = $this->record->products->map(function($product) {
            return [
                'id' => $product->id,
                'quantity' => $product->pivot->quantity,
                'price' => $product->pivot->price,
                'total' => round($product->pivot->quantity * $product->pivot->price,4)
            ];
        })->toArray();
        
    
                                   
        $total = 0;
        foreach ($data['products'] as $product) {
            $total += floatVal($product['price']) * floatVal($product['quantity']);
        }
        $data['total_amount'] = round($total + $total * ($data['commission_percentage'] / 100),4);
        /// update the currency to be the default
        $data['currency_id'] =  Currency::whereSymbol(Client::whereUserId($data['user_id'])->first()?->default_currency)->first()?->id;
        return $data;
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        DB::beginTransaction();
        try {
            $products = $data['products'] ?? [];
            unset($data['products']);
            
            // Update order data
            $record->update($data);
            
            $data['currency_id'] = Currency::whereSymbol(Client::whereUserId($data['user_id'])->first()?->default_currency)->first()?->id;
            
            // Sync products with new data
            $productsData = collect($products)->mapWithKeys(function ($product) {
                return [$product['id'] => [
                    'quantity' => $product['quantity'],
                    'price' => $product['price']
                ]];
            })->toArray();
            
            $record->products()->sync($productsData);
            
            DB::commit();
            $record->client?->user?->notify( new UpdateOrderNotification($record));
            
            $record->client?->user?->notify(
                Notification::make()
                    ->title(trans('dash.order_has_been_updated'))
                    ->actions([
                        Action::make('view')
                            ->button()
                            ->url(route('filament.client.resources.orders.view',['record'=>$record->id])),
                    ])
                    ->toDatabase()
            );
            return $record;
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
