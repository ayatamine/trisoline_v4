<?php

namespace App\Filament\Admin\Resources\StepResource\Pages;

use Filament\Actions\CreateAction;
use App\Filament\Admin\Resources\StepResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListSteps extends ListRecords
{
    protected static string $resource = StepResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->visible(auth()->user()->can('create_step')),
        ];
    }
}
