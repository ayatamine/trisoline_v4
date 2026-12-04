<?php

namespace App\Filament\Client\Resources\ServicesPaymentResource\Pages;

use Filament\Actions\CreateAction;
use App\Filament\Client\Resources\ServicesPaymentResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListServicesPayments extends ListRecords
{
    protected static string $resource = ServicesPaymentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
