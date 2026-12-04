<?php

namespace App\Filament\Admin\Resources\ClientResource\RelationManagers;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Throwable;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Forms;
use Filament\Tables;
use App\Models\Payment;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Resources\RelationManagers\RelationManager;

class AccountStatementRelationManager extends RelationManager
{
    protected static string $relationship = 'accountStatement';
    public static function getTitle(Model $ownerRecord, string $pageClass): string
    {
        return trans('extra_dash.account_statement');
    }
    protected static ?string $inverseRelationship = 'client';
    public function isReadOnly(): bool
    {
        return true;
    }
    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([

                TextInput::make('created_at')
                    ->required()
                    ->maxLength(255),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('created_at')
            ->columns([

                TextColumn::make('created_at')->date('Y-m-d')->label(trans(key: 'dash.created_at')),
                TextColumn::make('id')
                ->label(trans_choice('dash.id',1))
                ->formatStateUsing(fn(string $state) =>  "TRS".date('Y').$state )   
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
                ->formatStateUsing(fn(string $state) =>  trans_choice("extra_dash.$state",1) ) 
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
                                $amount += $service['amount']; // Fixed: No double addition
                            }
                        }
                        return round($amount, 4) . " " . $record->bank_account_type;
                    }else {
                        return "0 " . $record->bank_account_type;
                    }
                }),
                TextColumn::make('creditor')
                ->label(trans('extra_dash.creditor'))
                ->state(function (Payment $record) {
                    
                    
                    if($record->type == 'order' || $record->type == 'receipt_voucher'){
                        return round($record->amount, 4) . " " . $record->bank_account_type;
                    }
                    
                    // Add service amounts if applicable
                    if ($record->type == 'services' && $record->payment_method == 'cash') {
                        $amount = $record->amount;
                        if(isset($record->services) && count($record->services)){
                            $amount = 0;
                            foreach ($record->services as $service) {
                                $amount += $service['amount']; // Fixed: No double addition
                            }
                        }
                        return round($amount, 4) . " " . $record->bank_account_type;
                    }else {
                        return "0 " . $record->bank_account_type;
                    }
                }),
                TextColumn::make('order.name')->label(trans_choice('dash.order',1))
                // ->formatStateUsing(fn(Payment $payment)=> $payment->type == 'order')
                ->url(fn(Payment $payment)=> isset($payment->order_id) ? route('filament.admin.resources.orders.view', $payment->order_id) : null)
                ->openUrlInNewTab()
                ->color('info')
                ->searchable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                // Action::make('print_payments')
                // ->icon('heroicon-o-printer')
                // ->color('info')
                // ->label(trans('extra_dash.print_payment'))
                // ->url(fn(Payment $record) =>route('print_pdf',['type'=> 'services_payments','id'=> $record->id])),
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
                        return redirect()->route('print_account_statement',['from'=> $data['from'],'to'=> $data['to'],'client'=> parent::getOwnerRecord()]);
                    }catch (Throwable $th) {
                        dd($th->getMessage());
                    }
                })
                ,
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
