<?php

namespace App\Filament\Client\Resources\ComplaintResource\Pages;

use Filament\Actions\CreateAction;
use App\Filament\Client\Resources\ComplaintResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListComplaints extends ListRecords
{
    protected static string $resource = ComplaintResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
