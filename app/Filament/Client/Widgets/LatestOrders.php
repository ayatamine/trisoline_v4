<?php

namespace App\Filament\Client\Widgets;

use Filament\Actions\ViewAction;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Tables;
use App\Models\Order;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\Layout\View;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Contracts\Support\Htmlable;
use Filament\Widgets\TableWidget as BaseWidget;

class LatestOrders extends BaseWidget
{
    protected static ?string $chartId = 'QuotaChart';
    protected static ?int $sort = 7;
    protected static ?string $maxHeight = '350px';
    protected int | string | array $columnSpan = [
        // 'default'=>'full',
        'md' => 2,
        'xl' => 1,
    ];
    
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
        return $table
        ->query(Order::query()->whereClientId(request()->user()?->client->id))
        ->contentGrid([
            'md' => 1,
            'xl' => 1,
        ])
        ->columns([

                TextColumn::make('name')->label(trans('dash.name'))->searchable(),
                TextColumn::make('expected_delivery_date')->label(trans('dash.expected_delivery_date'))->date()->sortable(),
                TextColumn::make('real_delivery_date')->label(trans('dash.real_delivery_date'))->date()->sortable(),
                TextColumn::make('shippingAddress.fullAddress')->label(trans('dash.shipping_address'))->limit(50)->sortable(),
                TextColumn::make('currency_id')->label(trans_choice('dash.currency', 1))->searchable()->sortable(),
                TextColumn::make('approved_at')->label(trans('dash.approved_at'))->searchable()->sortable(),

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
            ViewAction::make(),
            EditAction::make()->hidden(fn(Order $order)=>$order->status !="pending"),
        ])
        ->toolbarActions([
            BulkActionGroup::make([
                // Tables\Actions\DeleteBulkAction::make(),
            ]),
        ])
       ;
    }
}
