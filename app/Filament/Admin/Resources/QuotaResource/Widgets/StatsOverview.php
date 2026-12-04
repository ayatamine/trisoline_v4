<?php

namespace App\Filament\Admin\Resources\QuotaResource\Widgets;

use App\Models\Quota;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        
        return [
            Stat::make('Pending', Quota::whereStatus('pending')->count())->label(trans('dash.pending'))->color('info'),
            Stat::make('Processing', Quota::whereStatus('processing')->count())->label(trans('dash.processing')),
            Stat::make('Processed', Quota::whereStatus('processed')->count())->label(trans('dash.processed')),
        ];
    }
}
