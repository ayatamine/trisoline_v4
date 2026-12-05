<?php

namespace App\Filament\Admin\Widgets;

use Carbon\Carbon;
use App\Models\Order;
use App\Models\Shipping;
use Filament\Forms\Components\DatePicker;
use Filament\Schemas\Schema;
use Filament\Widgets\ChartWidget\Concerns\HasFiltersForm;
use Leandrocfe\FilamentApexCharts\Widgets\ApexChartWidget;
use Illuminate\Database\Eloquent\Builder;

class ContainerChart extends ApexChartWidget
{
    public static function canView(): bool
    {
        return auth()->user()?->can('view_any_shipping') ?? false;
    }

    use HasFiltersForm {
        updatedFilters as private resetCachedFilters;
    }

    public function updatedFilters(): void
    {
        $this->resetCachedFilters();
        $this->updateOptions();
    }

    /**
     * Chart Id
     *
     * @var string
     */
    protected static ?string $chartId = 'containerChart';
    protected ?string $pollingInterval = '60s';
    protected int | string | array $columnSpan = 1;
    /**
     * Widget Title
     *
     * @var string|null
     */
    protected function getHeading(): ?string
    {
        return trans('dash.containerChart');
    }
    protected static ?int $sort = 5;

    public function filtersForm(Schema $schema): Schema
    {
        return $schema->components([

            DatePicker::make('date_start')
                ->default( now()->startOfYear()),
    
            DatePicker::make('date_end')
                ->default(now()->endOfYear())
    
        ]);
    }
    protected function getOptions(): array
    {
        $dateStart = $this->filters['date_start'] ?? now()->startOfYear();
        $dateEnd = $this->filters['date_end'] ?? now()->endOfYear();
        $user = auth()->user();
        
        // $data = Trend::model(Order::class)
        // ->query(  
        //     Order::query()
        //     ->status("completed")
        // )
        // ->between(
        //     start: Carbon::createFromDate($dateStart) ?? now()->startOfYear(),
        //     end: Carbon::createFromDate($dateEnd)?? now()->endOfYear(),
        // )
        // ->perMonth();
        $pending_containers = Order::whereIn('status', [ "pending"])->whereHas('client',function (Builder $query) use ($user) {
                if($user->hasAnyRole(['super-admin', 'super_admin'])) return $query;
                return $query->where('moderated_by', $user->id);
            })->whereBetween('created_at',[$dateStart,$dateEnd])->pluck('containers');
        $approved_containers = Order::whereIn('status', [ "approved","inspected"])->whereHas('client',function (Builder $query) use ($user) {
                if($user->hasAnyRole(['super-admin', 'super_admin'])) return $query;
                return $query->where('moderated_by', $user->id);
            })->whereBetween('created_at',[$dateStart,$dateEnd])->pluck('containers');

        // Get the containers for completed orders
        $completed_shippings =Shipping::withCount('containers')
        ->where('arrival_date', '<=', now()->endOfDay()) // Includes time component
        ->get();;

       
        // Initialize counts
        $pending_count = 0;
  
        $pendingtotalCount=0;
        foreach ($pending_containers as $container) {
            // Assuming each $container is a string representation of an array, decode it
            
            foreach (($container ?? []) as $con)
            {
                if (is_array($con) && isset($con['count'])) {
                    $pendingtotalCount += (int)$con['count'];
                }
            }
        }
        $approvedtotalCount=0;
        foreach ($approved_containers as $container) {
            // Assuming each $container is a string representation of an array, decode it
            
            foreach (($container ?? []) as $con)
            {
                if (is_array($con) && isset($con['count'])) {
                    $approvedtotalCount += (int)$con['count'];
                }
            }
        }

        $completedtotalCount=0;
        foreach ($completed_shippings as $shipping) {
            
            // if (is_array($container) && isset($container['count'])) {
                $completedtotalCount += (int)$shipping['containers_count'];
            // }
        }
        return [
            'chart' => [
                'type' => 'donut',
                'height' => 550,
            ],
            'series' => [$pendingtotalCount,$approvedtotalCount,$completedtotalCount],
            'labels' => [trans(key: 'dash.pending'),trans('dash.approved'),trans('dash.completed')],
            'legend' => [
                'labels' => [
                    'fontFamily' => 'inherit',
                ],
            ],
        ];
    }
}
