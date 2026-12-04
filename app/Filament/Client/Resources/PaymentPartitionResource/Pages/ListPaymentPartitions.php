<?php

namespace App\Filament\Client\Resources\PaymentPartitionResource\Pages;

use Filament\Actions\CreateAction;
use App\Filament\Client\Resources\PaymentPartitionResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPaymentPartitions extends ListRecords
{
    protected static string $resource = PaymentPartitionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
