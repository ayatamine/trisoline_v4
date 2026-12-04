<?php

namespace App\Filament\Client\Resources\PaymentPartitionResource\Pages;

use Filament\Actions\DeleteAction;
use App\Filament\Client\Resources\PaymentPartitionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPaymentPartition extends EditRecord
{
    protected static string $resource = PaymentPartitionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
