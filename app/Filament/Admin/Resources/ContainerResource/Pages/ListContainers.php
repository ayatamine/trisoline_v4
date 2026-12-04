<?php

namespace App\Filament\Admin\Resources\ContainerResource\Pages;

use Filament\Actions\CreateAction;
use App\Filament\Admin\Resources\ContainerResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListContainers extends ListRecords
{
    protected static string $resource = ContainerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->createAnother(false),
        ];
    }
}
