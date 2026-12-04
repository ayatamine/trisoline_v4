<?php

namespace App\Filament\Client\Resources;

use Filament\Schemas\Schema;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Throwable;
use App\Filament\Client\Resources\ServicesPaymentResource\Pages\ListServicesPayments;
use App\Filament\Client\Resources\ServicesPaymentResource\Pages\ViewServicesPayment;
use Filament\Forms;
use Filament\Tables;
use App\Models\Payment;
use Filament\Tables\Table;
use App\Models\ServicesPayment;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Client\Resources\ServicesPaymentResource\Pages;
use App\Filament\Client\Resources\ServicesPaymentResource\RelationManagers;

class ServicesPaymentResource extends Resource
{
    protected static ?string $model = Payment::class;

    protected static string | \BackedEnum | null $navigationIcon = 'icon-services_payments';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                //
            ]);
    }
    public static function getModelLabel():string
    {
        return trans('extra_dash.account_statement');
    }
    public static function getNavigationLabel():string
    {
        return trans('extra_dash.account_statement');
    }

    public static function getPluralModelLabel():string
    {
        return trans('extra_dash.services_payments');
    }
    public static function canCreate():bool
    {
        return false;
    }
    public static function getNavigationGroup(): ?string
    {
        return trans('extra_dash.account_statement');
    }
    public static function table(Table $table): Table
    {
        // <th class="border border-slate-300 p-3">ID</th>
        // <th class="border border-slate-300 p-3">Date</th>
        // <th class="border border-slate-300 p-3">Type</th>
        // <th class="border border-slate-300 p-3">Debtor</th>
        // <th class="border border-slate-300 p-3">Creditor </th>
        // <th class="border border-slate-300 p-3">Statement </th>
        // <th class="border border-slate-300 p-3">Balance </th>
        return $table
            ->query(static::$model::query()
            ->where('client_id', auth()->user()->client?->id)
            // ->where('type', 'services')
            )
            ->columns([
                TextColumn::make('id')
                ->label(trans('dash.id'))
                ->formatStateUsing(fn(string $state) =>  "TRSP".date('Y').$state )   
                ->sortable()
                ->searchable(),
                TextColumn::make('created_at')
                ->label(trans('dash.date'))
                ->date('Y-m-d'),
                TextColumn::make('type')
                ->label(trans('dash.type'))
                ->badge()
                ->color(fn(string $state) =>  $state == 'services' ? 'info' : 'warning')
                ->formatStateUsing(fn(string $state) =>  trans_choice("dash.$state",1) ) 
                ->sortable()
                ->searchable(),
                TextColumn::make('payment_method')
                ->label(trans('extra_dash.payment_method'))
                ->badge()
                ->color(fn(string $state) =>  $state == 'cash' ? 'success' : 'danger')
                ->formatStateUsing(fn(string $state) =>  trans("extra_dash.$state") ) 
                ->sortable()
                ->searchable(),
                TextColumn::make('debtor')
                ->label(trans('extra_dash.debtor'))
                ->state(function (Payment $record) {
                    if ($record->type == 'services'  && $record->payment_method == 'deferred') {
                        $amount =  $record->amount;
                        if(isset($record->services) && count($record->services)){
                            $amount =0;
                            foreach ($record->services as $service) {
                                $amount += $service['amount'];
                            }
                        }
                        return round($amount,4) . " " . $record->bank_account_type;
                    }else {
                        return "0 " . $record->bank_account_type;
                    }
                }),
                TextColumn::make('creditor')
                ->label(trans('extra_dash.creditor'))
                ->state(function (Payment $record) {
                    
                    
                    if($record->type == 'order' || $record->type == 'receipt_voucher'){
                        return round($record->amount,4) . " " . $record->bank_account_type;
                    }
                    
                    // Add service amounts if applicable
                    if ($record->type == 'services' && $record->payment_method == 'cash') {
                        $amount = $record->amount;
                        if(isset($record->services) && count($record->services)){
                            $amount = 0;
                            foreach ($record->services as $service) {
                                $amount += $service['amount'];
                            }
                        }
                        return round($amount,4) . " " . $record->bank_account_type;
                    }else {
                        return "0 " . $record->bank_account_type;
                    }
                }),
                TextColumn::make('order.name')->label(trans_choice('dash.order',1))
                // ->formatStateUsing(fn(Payment $payment)=> $payment->type == 'order')
                ->url(fn(Payment $payment)=> isset($payment->order_id) ? route('filament.client.resources.orders.view', $payment->order_id) : null)
                ->openUrlInNewTab()
                ->color('info')
                ->searchable(),
                // TextColumn::make('balance')
                //     ->label(trans('extra_dash.balance'))
                //     ->state(function(Payment $payment)  {
                        
                //         $total =$payment->amount;
                //         if($payment->type == 'services' && isset($payment->services)){
                //             foreach($payment->services as $service){
                //                 $total += $total += $service['amount'];
                //             }
                //         }
                //         return number_format($total,2,'.','') ." ".$payment->bank_account_type;
                //     }),
               
            ])
            ->filters([
                //
            ])
            ->recordActions([
                // Tables\Actions\ViewAction::make(),
                Action::make('print_payments')
                ->icon('heroicon-o-printer')
                ->color('info')
                ->label(trans('extra_dash.print_payment'))
                ->visible(fn(Payment $record) =>  $record->type == 'services' && $record->services && count($record->services) > 0)
                ->url(fn(Payment $record) =>route('print_pdf',['type'=> 'services_payments','id'=> $record->id])),
            ])
            ->headerActions([
                Action::make('print_statements')
                ->icon('heroicon-o-printer')
                ->color('info')
                ->label(trans('extra_dash.print_statements'))
                ->requiresConfirmation()
                ->closeModalByClickingAway(false)
                ->schema([
                    DatePicker::make('from')->label(trans('dash.date_from')),
                    DatePicker::make('to')->label(trans('dash.date_to')),
                ])
                ->action(function(array $data) {
                    //print from date to date 
                    try{
                        return redirect()->route('print_account_statement',['from'=> $data['from'],'to'=> $data['to']]);
                    }catch (Throwable $th) {
                        dd($th->getMessage());
                    }
                })
                ,
            ])
            ->toolbarActions([
                // Tables\Actions\BulkActionGroup::make([
                //     Tables\Actions\DeleteBulkAction::make(),
                // ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListServicesPayments::route('/'),
            // 'create' => Pages\CreateServicesPayment::route('/create'),
            // 'edit' => Pages\EditServicesPayment::route('/{record}/edit'),
            'view' => ViewServicesPayment::route('/{record}'),
        ];
    }
}
