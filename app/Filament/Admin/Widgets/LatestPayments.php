<?php

namespace App\Filament\Admin\Widgets;

use Filament\Tables\Columns\TextColumn;
use Filament\Actions\Action;
use Filament\Tables;
use App\Models\Payment;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use Illuminate\Support\HtmlString;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Contracts\Support\Htmlable;
use Filament\Widgets\TableWidget as BaseWidget;
use App\Filament\Admin\Resources\PaymentResource;

class LatestPayments extends BaseWidget
{
    public static function canView(): bool
    {
        return auth()->user()?->can('view_any_payment') ?? false;
    }

    protected ?string $pollingInterval = '60s';
    protected static ?int $sort = 7;
    protected int | string | array $columnSpan = 1;
    protected function getTitle(): ?string
    {
        return trans('dash.latest_payments');
    }

    protected function getTableHeading(): string | Htmlable | null
    {
        return $this->getTitle();
    }
    public function table(Table $table): Table
    {
        $user = auth()->user();
        return $table
            ->query(PaymentResource::getEloquentQuery()->whereHas('client',function (Builder $query) use ($user) {
                return $query->when(! $user->hasAnyRole(['super-admin', 'super_admin']), fn (Builder $query) => $query->where('moderated_by', $user->id));
            }))
            ->defaultPaginationPageOption(5)
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('client')->label(trans('dash.client'))
                    ->state(fn(Payment $payment)=>$payment->client?->user?->name),
                TextColumn::make('bank_account_type')->label(trans('dash.destination_bank_account_type'))
                    ->formatStateUsing(fn($state)=>trans("dash.".Str::lower($state)."")),
                TextColumn::make('type')->label(trans('dash.payment_type'))
                    ->formatStateUsing(fn($state)=>$state != "order" ? trans("dash.$state") :  trans_choice("dash.order",1)),
                TextColumn::make('payment_reason')->label(trans('dash.payment_reason'))
                    // ->formatStateUsing(fn($state)=> isset($state) ? $state :  "/")
                    ->searchable(),
                TextColumn::make('order_id')->label(trans_choice('dash.order',1))
                    ->formatStateUsing(fn($state)=>new HtmlString("<span class='underline'>#$state</span>"))
                    ->color("info")
                    ->url(fn($state)=>route('filament.admin.resources.orders.view',['record'=>intval($state)]))
                    ->searchable(),
                TextColumn::make('amount')->label(trans('dash.amount'))->label(trans('dash.amount'))
                    ->searchable(),
                TextColumn::make('status')->label(trans('dash.status'))
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'info',
                        'approved' => 'success',
                        'received' => 'success',
                        'rejected' => 'danger',
                        'refunded' => 'warning',
                }),
                TextColumn::make('transfered_at')->label(trans('dash.transfered_at'))
                    ->date()
                    ->default(now())
                    ->sortable()
                    ->searchable(),
                TextColumn::make('arrived_at')->label(trans('dash.arrived_at'))
                    ->date()
                    ->sortable()
                    ->searchable(),
            ])
            ->filters([
                SelectFilter::make('status')->label(trans('dash.status'))->options([
                    'pending' => trans('dash.pending'),
                    'received' => trans('dash.received'),
                    'approved' => trans('dash.approved'),
                    'rejected' => trans('dash.rejected'),
                    'refunded' => trans('dash.refunded'),
                ]),
            ])
            ->recordActions([
                Action::make('open')->label(trans('dash.view'))
                    ->url(fn (Payment $record): string => PaymentResource::getUrl('view', ['record' => $record])),
            ]);
    }
}
