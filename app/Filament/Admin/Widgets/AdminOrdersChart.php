<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Order;
use Carbon\Carbon;
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Schemas\Schema;
use Filament\Widgets\ChartWidget\Concerns\HasFiltersForm;
use Leandrocfe\FilamentApexCharts\Widgets\ApexChartWidget;
use Illuminate\Database\Eloquent\Builder;

class AdminOrdersChart extends ApexChartWidget
{
    public static function canView(): bool
    {
        return auth()->user()?->can('view_any_order') ?? false;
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
    protected static ?string $chartId = 'AminOrdersChart';
    protected ?string $pollingInterval = '60s';
    protected function getHeading(): ?string
    {
        return trans('dash.AminOrdersChart');
    }
    protected static ?int $sort = 5;
    
    protected int | string | array $columnSpan = 1;

    /**
     * Widget Title
     *
     * @var string|null
     */
    // protected static ?string $heading = 'AdminOrdersChart';

    public function getColumnSpan(): int | string | array
    {
        return 1;
    }
    public function filtersForm(Schema $schema): Schema
    {
        return $schema->components([

            DatePicker::make('date_start')
                ->default( now()->startOfYear()),
    
            DatePicker::make('date_end')
                ->default(now()->endOfYear())
    
        ]);
    }
    /**
     * Chart options (series, labels, types, size, animations...)
     * https://apexcharts.com/docs/options
     *
     * @return array
     */
    protected function getOptions(): array
    {
        $dateStart = $this->filters['date_start'] ?? now()->startOfYear();
        $dateEnd = $this->filters['date_end'] ?? now()->endOfYear();
        
        $user = auth()->user();
     
        
        $data = Trend::model(Order::class)
        ->query(  
            Order::query()
            ->whereHas('client',function (Builder $query) use ($user) {
                if($user->hasAnyRole(['super-admin', 'super_admin'])) return $query;
                return $query->where('moderated_by', $user->id);
            })
            ->status('completed')
        )
        ->between(
            start: Carbon::createFromDate($dateStart) ?? now()->startOfYear(),
            end: Carbon::createFromDate($dateEnd)?? now()->endOfYear(),
        )
        ->perMonth()
        ->count();
        $incompleted = Trend::model(Order::class)
        ->query(  
            Order::query()
            ->whereHas('client',function (Builder $query) use ($user) {
                if($user->hasAnyRole(['super-admin', 'super_admin'])) return $query;
                return $query->where('moderated_by', $user->id);
            })
            ->status('approved')
            ->orWhere('status','inspected')
        )
        ->between(
            start: Carbon::createFromDate($dateStart) ?? now()->startOfYear(),
            end: Carbon::createFromDate($dateEnd) ?? now()->endOfYear(),
        )
        ->perMonth()
        ->count();
        $pending = Trend::model(Order::class)
        ->query(  
            Order::query()
            ->whereHas('client',function (Builder $query) use ($user) {
                if($user->hasAnyRole(['super-admin', 'super_admin'])) return $query;
                return $query->where('moderated_by', $user->id);
            })
            ->status('pending')
        )
        ->between(
            start: Carbon::createFromDate($dateStart) ?? now()->startOfYear(),
            end: Carbon::createFromDate($dateEnd) ?? now()->endOfYear(),
        )
        ->perMonth()
        ->count();
        return [
            'chart' => [
                'type' => 'area',
                'height' => 550,
            ],
            'series' => [
                [
                    'name' =>  trans('dash.completed'),
                    'data' => $data->map(fn (TrendValue $value) => $value->aggregate),
                ],
                [
                    'name' =>  trans('dash.processing'),
                    'data' => $incompleted->map(fn (TrendValue $value) => $value->aggregate),
                ],
                [
                    'name' => trans(key: 'dash.pending'),
                    'data' => $pending->map(fn (TrendValue $value) => $value->aggregate),
                ],
            ],
            'xaxis' => [
                'categories' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                'labels' => [
                    'style' => [
                        'colors' => '#9ca3af',
                        'fontWeight' => 600,
                    ],
                ],
            ],
            'yaxis' => [
                'labels' => [
                    'style' => [
                        'colors' => '#9ca3af',
                        'fontWeight' => 600,
                    ],
                ],
            ],
            'colors' => ['#50a947','#6366f1','#2E93fA', '#66DA26', '#546E7A',  '#FF9800'],

            'stroke' => [
                'curve' => 'smooth',
            ],
            'dataLabels' => [
                'enabled' => false,
            ],
        ];
    
    }
}
