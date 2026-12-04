<?php

namespace App\Filament\Admin\Resources\PaymentResource\Pages;

use App\Models\User;
use Filament\Actions;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use App\Notifications\NewPaymentNotification;
use App\Filament\Admin\Resources\PaymentResource;

class CreatePayment extends CreateRecord
{
    protected static string $resource = PaymentResource::class;
    protected function getFormActions(): array
    {
        return [
            //$this->getSaveFormAction(),
            // $this->getCancelFormAction(),
        ];
    }
    public function mutateFormDataBeforeCreate(array $data): array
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
        }
        return $data;
    }

}
