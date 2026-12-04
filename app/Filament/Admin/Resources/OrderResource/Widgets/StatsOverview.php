<?php

namespace App\Filament\Admin\Resources\OrderResource\Widgets;

use App\Models\Order;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $order = Order::query();
        return [
            Stat::make('Pending', $order->whereStatus('pending')->count())->label(trans('dash.pending'))->color('info'),
            Stat::make('approved', $order->whereStatus('approved')->count())->label(trans('dash.approved')),
            Stat::make('inspected', $order->whereStatus('inspected')->count())->label(trans('dash.inspected')),
            Stat::make('completed', $order->whereStatus('completed')->count())->label(trans('dash.completed')),
        ];
    }
}
