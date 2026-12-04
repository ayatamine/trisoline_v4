<?php

namespace App\Filament\Admin\Resources\PaymentResource\Pages;

use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use App\Models\User;
use Filament\Actions;
use App\Models\Payment;
use Filament\Resources\Pages\EditRecord;
use App\Filament\Admin\Resources\PaymentResource;

class EditPayment extends EditRecord
{
    protected static string $resource = PaymentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()->visible(auth()->user()->can('delete_payment')),
            ViewAction::make()->visible(auth()->user()->can('view_payment')),
        ];
    }
    public function mutateFormDataBeforeFill(array $data): array
    {
        $data['user_id'] =$this->record->client?->user_id;
        $data['currency'] = $this->record->client?->default_currency;
        return $data;
    }
    public function mutateFormDataBeforeSave(array $data): array
    {
        $data['client_id'] =User::find($data['user_id'])->client->id;
        $data['bank_account_type'] ='USD';

        if($data['type'] == "services")
        {
            $amount=0;
            foreach($data['services'] as $service)
            {
                 $amount+= $service['amount'];
            }
           $data['amount'] = $amount;
           $data['order_id'] = null;
        }
        if($data['type'] == "receipt_voucher")
        {
            $data['order_id'] = null;
        }
        return $data;
    }
    
}
