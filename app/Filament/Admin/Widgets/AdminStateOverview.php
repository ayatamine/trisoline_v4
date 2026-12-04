<?php

namespace App\Filament\Admin\Widgets;

use Carbon\Carbon;
use App\Models\Order;
use App\Models\Quota;
use App\Models\Client;
use App\Models\Shipping;
use Illuminate\Support\Facades\Cache;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Illuminate\Database\Eloquent\Builder;


class AdminStateOverview extends BaseWidget
{
    protected ?string $pollingInterval = '60s';


    protected function getStats(): array
    {
        $user = auth()->user();

        // $orders_count = Order::whereStatus('approved')->count();
        $orders_count = Cache::remember('orders_count', 10 * 60, function ()  use ($user) {
            return Order::whereStatus('approved')->whereHas('client',function (Builder $query) use ($user) {
                if($user->hasRole('super-admin')) return $query;
                return $query->where('moderated_by', $user->id);
            })->count();
        });
        $orders_array = Cache::remember('orders_array', 10 * 60, function ()  use ($user)  {
            return Order::whereBetween('created_at', [now()->subDays(30),now()])
             ->whereHas('client',function (Builder $query) use ($user) {
                 if($user->hasRole('super-admin')) return $query;
                return $query->where('moderated_by', $user->id);
            })
            ->orderBy('created_at')
            ->get()
            ->groupBy(function ($val) {
                return Carbon::parse($val->created_at)->format('d');
            });
        });
        $quota_count = Cache::remember('quota_count', 10 * 60, function ()  use ($user) {
            return Quota::whereIn('status',['pending','processing'])->whereHas('client',function (Builder $query) use ($user) {
                if($user->hasRole('super-admin')) return $query;
                return $query->where('moderated_by', $user->id);
            })->count();
        });
        $quota_array = Cache::remember('quota_array', 10 * 60, function ()  use ($user)  {
            return Quota::whereBetween('created_at', [now()->subDays(30),now()])
             ->whereHas('client',function (Builder $query) use ($user) {
                 if($user->hasRole('super-admin')) return $query;
                return $query->where('moderated_by', $user->id);
            })
            ->orderBy('created_at')
            ->get()
            ->groupBy(function ($val) {
                return Carbon::parse($val->created_at)->format('d');
            });
        });

        $orders_chart =[];
        foreach ($orders_array as $key => $value) {
            array_push($orders_chart,count($value));
        }

        $quotas_chart =[];
        foreach ($quota_array as $key => $value) {
            array_push($quotas_chart,count($value));
        }
        $shippings = Cache::remember('shippings_count', 10 * 60, function () use ($user){
            return Shipping::whereHas('order',function (Builder $query) use ($user) {
                    return $query->whereHas('client',function (Builder $query) use ($user) {
                        if($user->hasRole('super-admin')) return $query;
                        return $query->where('moderated_by', $user->id);
                    });
                })->withCount('containers')->get();
        });
        $pendingtotalCount = $shippings
                                    ->filter(function ($shipping) {
                                        $endDate = Carbon::parse($shipping->arrival_date);
                                        return  now() < $endDate;
                                    })->sum('containers_count');    
        $completedtotalCount = $shippings
                                    ->filter(function ($shipping) {
                                        $endDate = Carbon::parse($shipping->arrival_date);
                                        return  now() > $endDate;
                                    })->sum('containers_count');  
                                    
      
  



        return [
            Stat::make(trans('dash.total_clients'),$user->hasRole('super-admin')  ? Client::count() :  Client::where('moderated_by', $user->id)->count())
            // ->description('10k increase')
            ->color('success')
            ->descriptionIcon('heroicon-m-arrow-trending-up')
            ->extraAttributes([
                'class' => 'cursor-pointer',
                'wire:click' => "\$dispatch('setStatusFilter', { filter: 'processed' })",
            ]),
            Stat::make(trans('dash.total_quotations'), Quota::whereHas('client',function (Builder $query) use ($user) {
                if($user->hasRole('super-admin')) return $query;
                return $query->where('moderated_by', $user->id);
            })->count())
            ->description(trans('dash.under_processing').$quota_count." ".trans_choice('dash.quota',$quota_count))
            ->chart($quotas_chart)
            ->url(route('filament.admin.resources.quotas.index'))
            ->color('info'),
            Stat::make(trans('dash.total_orders'), Order::whereHas('client',function (Builder $query) use ($user) {
                if($user->hasRole('super-admin')) return $query;
                return $query->where('moderated_by', $user->id);
            })->count())
            ->description(trans('dash.under_processing').$orders_count." ".trans_choice('dash.order',$orders_count))
            ->color('warning')
            ->url(route('filament.admin.resources.orders.index'))
            ->chart($orders_chart),
            Stat::make(trans('dash.total_processed_order_containers'), $completedtotalCount)
            ->description(trans('dash.on_the_way')." ".$pendingtotalCount." ".trans('dash.container'))
            ->url(route('filament.admin.resources.orders.index'))
            ->color('info'),
        ];
    }
}
