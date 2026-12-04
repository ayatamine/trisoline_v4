<?php

namespace App\Filament\Admin\Resources\ClientResource\Widgets;

use Carbon\Carbon;
use App\Models\Order;
use App\Models\Quota;
use App\Models\Shipping;
use Illuminate\Support\Facades\Cache;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;

class StatementOverview extends BaseWidget
{
    public  $record;
    protected function getStats(): array
    {
        // $shippings = Cache::remember('shippings_count', 10 * 60, function () {
        //     //correct this 
        //     return Shipping::all();
        // });
        // $orders = Cache::remember('orders', 10 * 60, function () {
        //     return Order::whereClientId($this->record->id);
        // });
        // $quotas = Cache::remember('quotas', 10 * 60, function () {
        //     return Quota::whereClientId($this->record->id);
        // });
        // $pendingtotalCount = $shippings
        //                             ->filter(function ($shipping) {
        //                                 $endDate = Carbon::parse($shipping->start_date)->addDays($shipping->delivery_duration);
        //                                 return  now() < $endDate;
        //                             })->sum('containers_count');    
        // $completedtotalCount = $shippings
        //                             ->filter(function ($shipping) {
        //                                 $endDate = Carbon::parse($shipping->start_date)->addDays($shipping->delivery_duration);
        //                                 return  now() > $endDate;
        //                             })->sum('containers_count');  
        return [
            // Stat::make(trans('dash.total_quotations'),$orders->count ())
            // ->description(trans('dash.under_processing').' '.$orders->whereIn('status',['pending']))
            // // ->chart($quotas_chart)
            // ->url(route('filament.admin.resources.quotas.index'))
            // ->color('info'),
            // Stat::make(trans('dash.total_orders'),$orders->count ())
            // ->description(trans('dash.under_processing')." ".$orders->whereIn('status',['completed','inspected']))
            // ->color('warning')
            // ->url(route('filament.admin.resources.orders.index')),
            // // ->chart($orders_chart),
            // Stat::make(trans('dash.total_processed_order_containers'),$completedtotalCount)
            // ->description(trans('dash.on_the_way')." ".$pendingtotalCount)
            // ->url(route('filament.admin.resources.orders.index'))
            // ->color('info'),
        ];
    }
}
