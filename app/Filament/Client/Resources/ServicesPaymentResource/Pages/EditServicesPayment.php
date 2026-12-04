<?php

namespace App\Filament\Client\Resources\ServicesPaymentResource\Pages;

use Filament\Actions\DeleteAction;
use App\Filament\Client\Resources\ServicesPaymentResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditServicesPayment extends EditRecord
{
    protected static string $resource = ServicesPaymentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
