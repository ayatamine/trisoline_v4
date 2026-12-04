<?php

namespace App\Filament\Admin\Resources\QuotaResource\Pages;

use Filament\Actions\ViewAction;
use Filament\Actions\DeleteAction;
use Exception;
use Filament\Actions\Action;
use App\Models\File;
use App\Models\Quota;
use Filament\Actions;
use App\Models\Client;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use App\Filament\Admin\Resources\QuotaResource;
use App\Notifications\UpdatedQuotaNotification;

class EditQuota extends EditRecord
{
    protected static string $resource = QuotaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make()->visible(auth()->user()->can('delete_quota'))
            ->action(function (array $data,Quota $record): void {
                try
                {
                  DB::beginTransaction();
                  //delete attached products
                  $record->products()->delete();
                  $record->discussion?->delete();
                  $record->delete();
                  DB::commit();
                  Notification::make()
                  ->title(trans('dash.deleted_successfully'))
                  ->icon('heroicon-o-document-text')
                  ->iconColor('danger')
                  ->send();
                  
                }
                catch(Exception $ex)
                {
                  DB::rollBack();
                  throw $ex;
                }
              }),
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
        $data['user_id'] = $this->record->client?->user_id;
       
        return $data;
    }
    protected function handleRecordUpdate(Model $record, array $data): Model
    {
              
        try{
       
            $products =$data['products'] ?? [];
            unset($data['products']);
            ///
            $record->update($data);
          
                if(isset($products))
                {
                    $record->products()->detach();
                    foreach ($products as $p) {
                        $record->products()->attach($p['id'], [
                            'quantity' => $p['quantity'],
                            'expected_price' => $p['expected_price']
                        ]);
                    }
                }
                
                DB::commit();
                $record->client?->user?->notify( new UpdatedQuotaNotification($record));
                $record->client?->user?->notify( new \App\Notifications\Imediate\UpdatedQuotaNotification($record));
                $record->client?->user?->notify(
                    Notification::make()
                        ->title(trans('dash.quotation_has_been_updated'))
                        ->body(trans('dash.quotation_action_to_take'))
                        ->actions([
                            Action::make('view')
                                ->button()
                                ->url(route('filament.client.resources.quotas.view',['record'=>$record->id])),
                        ])
                        ->toDatabase()
                );
            
        }
        catch(Exception $ex)
        {
            DB::rollBack();
            throw $ex;
        }
        return $record;
    }
}
