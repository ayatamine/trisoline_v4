<?php

namespace App\Filament\Client\Resources\QuotaResource\Pages;

use Filament\Actions\CreateAction;
use App\Filament\Client\Resources\QuotaResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListQuotas extends ListRecords
{
    protected static string $resource = QuotaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
