<?php

namespace App\Filament\Admin\Resources\ProjectResource\Pages;

use Filament\Actions\CreateAction;
use App\Filament\Admin\Resources\ProjectResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListProjects extends ListRecords
{
    protected static string $resource = ProjectResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->visible(auth()->user()->can('create_project')),
        ];
    }
}
