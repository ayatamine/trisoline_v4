<?php

namespace App\Filament\Admin\Widgets;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Actions\Action;
use Filament\Tables;
use App\Models\Order;
use Filament\Tables\Table;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Contracts\Support\Htmlable;
use App\Filament\Admin\Resources\OrderResource;
use Filament\Widgets\TableWidget as BaseWidget;

class LatestOrders extends BaseWidget
{
    public static function canView(): bool
    {
        return auth()->user()?->can('view_any_order') ?? false;
    }

    protected ?string $pollingInterval = '60s';
    protected static ?int $sort = 7;
    
    protected int | string | array $columnSpan = 1;
     protected function getHeading(): ?string
    {
        return trans('dash.latest_orders');
    }
    protected function getTableHeading(): string | Htmlable | null
    {
        return $this->getHeading();
    }
    public function table(Table $table): Table
    {
        $user = auth()->user();
        return $table
            ->query(OrderResource::getEloquentQuery()->whereHas('client',function (Builder $query) use ($user) {
                if($user->hasAnyRole(['super-admin', 'super_admin'])) return $query;
                return $query->where('moderated_by', $user->id);
            }))
            ->defaultPaginationPageOption(5)
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make(name: 'id')
                    ->label(trans('dash.order_number'))
                    ->sortable(),
                TextColumn::make('client.user.email')
                    ->label(trans('dash.email'))
                    ->sortable(),
                TextColumn::make('expected_delivery_date')
                ->label(trans('dash.expected_delivery_date'))
                    ->searchable()
                    ->sortable(),
                BadgeColumn::make('status')
                    ->label(trans('dash.status'))
                    ->colors([
                        'danger' => 'refuned',
                        'warning' => 'pending',
                        'info' => 'approved',
                        'success' => fn ($state) => in_array($state, [ 'inspected','completed']),
                    ]),
                TextColumn::make('currency.name')
                    ->label(trans_choice('dash.currency', 1))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label(trans('dash.created_at'))
                    ->date()
                    ->searchable()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->label(trans('dash.status'))->options([
                    'pending' => trans('dash.pending'),
                    'inspected' => trans('dash.inspected'),
                    'approved' => trans('dash.approved'),
                    'completed' => trans('dash.completed'),
                    'refunded' => trans('dash.refunded'),
                ]),
            ])
            ->recordActions([
                Action::make('open')->label(trans('dash.view'))
                    ->url(fn (Order $record): string => OrderResource::getUrl('view', ['record' => $record])),
            ]);
    }
}
