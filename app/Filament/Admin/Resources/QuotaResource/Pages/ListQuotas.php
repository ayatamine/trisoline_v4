<?php

namespace App\Filament\Admin\Resources\QuotaResource\Pages;

use Filament\Actions\CreateAction;
use App\Filament\Admin\Resources\QuotaResource\Widgets\StatsOverview;
use App\Filament\Admin\Resources\QuotaResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListQuotas extends ListRecords
{
    protected static string $resource = QuotaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->visible(auth()->user()->can('create_quota')),
        ];
    }
    protected function getHeaderWidgets(): array
    {
        return [
            StatsOverview::class,
        ];
    }
}
