<?php

namespace App\Filament\Client\Widgets;

use Illuminate\Contracts\Support\Htmlable;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;

class ClientStatOverview extends BaseWidget
{
    protected function getHeading(): ?string
    {
        return trans('dash.client_stat_overview');
    }
    protected function getTableHeading(): string | Htmlable | null
    {
        return $this->getHeading();
    }
    protected function getStats(): array
    {
   
        return [
            Stat::make(trans('dash.total_products'), count(auth()->user()?->client?->quotations)),
            Stat::make(trans('dash.total_quotations'), count(auth()->user()?->client?->quotations)),
            Stat::make(trans('dash.total_orders'), count(auth()->user()?->client?->orders)),
            Stat::make(trans('dash.total_payments'), count(auth()->user()?->client?->orders)),
        ];
    }
}
