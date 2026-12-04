<?php

namespace App\Filament\Client\Resources\PaymentResource\Pages;

use Filament\Actions\Action;
use Exception;
use App\Models\User;
use Filament\Actions;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use App\Notifications\NewPaymentNotification;
use App\Filament\Client\Resources\PaymentResource;
use Livewire\WithFileUploads;

class CreatePayment extends CreateRecord
{
    use WithFileUploads;
    protected static string $resource = PaymentResource::class;
    public function mutateFormDataBeforeCreate(array $data): array
    {
        $data['client_id'] =request()->user()?->client->id;
        $data['bank_account_type'] ='USD';
        return $data;
    }
        /**
     * @return array<Action | ActionGroup>
     */
    protected function getFormActions(): array
    {
        return [
            //$this->getSaveFormAction(),
            // $this->getCancelFormAction(),
        ];
    }
    protected function handleRecordCreation(array $data): Model
    {
      
        try{
            DB::beginTransaction();
            $result = static::getModel()::create($data);

            DB::commit();
            auth()->user()->notify( new NewPaymentNotification($result));
            $recipients = User::role(['super-admin', 'order_manager'])->get();

            foreach($recipients as $recipient){
                $recipient->notify( new NewPaymentNotification($result,true));
                $recipient->notify(
                        Notification::make()
                            ->title(trans('dash.creation_success',['MODEL'=>trans_choice('payment',1)]))
                            ->body(trans('dash.payment_action_to_take'))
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
