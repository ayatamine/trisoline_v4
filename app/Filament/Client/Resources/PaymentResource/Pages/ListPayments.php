<?php

namespace App\Filament\Client\Resources\PaymentResource\Pages;

use Filament\Actions\CreateAction;
use App\Filament\Client\Resources\PaymentResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPayments extends ListRecords
{
    protected static string $resource = PaymentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
