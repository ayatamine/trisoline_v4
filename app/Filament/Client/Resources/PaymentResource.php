<?php

namespace App\Filament\Client\Resources;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Components\Wizard\Step;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\ViewAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\Action;
use App\Filament\Client\Resources\PaymentResource\Pages\ListPayments;
use App\Filament\Client\Resources\PaymentResource\Pages\CreatePayment;
use App\Filament\Client\Resources\PaymentResource\Pages\ViewPayment;
use App\Filament\Client\Resources\PaymentResource\Pages\EditPayment;
use Filament\Forms;
use Filament\Tables;
use App\Models\Order;
use App\Models\Payment;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use Filament\Resources\Resource;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Facades\Blade;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Filament\Infolists\Components\ViewEntry;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Client\Resources\PaymentResource\Pages;
use App\Filament\Client\Resources\PaymentResource\RelationManagers;

class PaymentResource extends Resource
{
    protected static ?string $model = Payment::class;

    protected static string | \BackedEnum | null $navigationIcon = 'icon-payments';
    public  static function getNavigationGroup():string
    {
            return trans('dash.requests_area');
    }

    public static function getNavigationBadge(): ?string
    {
        return Payment::query()->whereClientId(request()->user()?->client?->id)->count();
    }
    public static function getNavigationBadgeColor(): ?string
    {
        return  "warning";
    }
    public static function getModelLabel():string
    {
        return trans_choice('dash.payment',number: 1);
    }
    public static function getNavigationLabel():string
    {
        return trans_choice('dash.payment',number: 2);
    }

    public static function getPluralModelLabel():string
    {
        return trans_choice('dash.payment',2);
    }
    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('')
                    ->schema([
                        Wizard::make([
                            // Wizard\Step::make('destination_bank_account_type')->label(trans('dash.destination_bank_account_type'))
                            //     ->schema([
                            //         Forms\Components\Select::make('bank_account_type')->label(trans('dash.choose_our_bank_type'))
                            //         ->options([
                            //             'CNY'=>trans('dash.cny'),
                            //             'USD'=>trans_choice('dash.usd',1)
                            //         ])
                            //         ->default('order'),
                                    
                            //     ]),
                            Step::make('payment_details')->label(trans('dash.payment_details'))
                                ->schema([
                                    
                                    Select::make('type')->label(trans_choice('dash.type',1))
                                    ->options([
                                        'services'=>trans_choice('dash.service',1),
                                        'order'=>trans_choice('dash.order',1)
                                    ])
                                    ->required()
                                    ->disabledOn('edit')
                                    ->default('services')
                                    ->live(),
                                    Select::make('order_id')->label(trans_choice('dash.order',1))
                                        ->live()
                                        ->options(  Order::query()->whereClientId(auth()->user()?->client->id)->pluck('name','id'))
                                        ->visible(fn(Get $get)=>$get('type') == 'order')
                                        ->required(fn(Get $get)=>$get('type') == 'order'),
                                    TextInput::make('payment_reason')->label(trans('dash.payment_reason'))
                                        ->visible(fn(Get $get)=>$get('type') == 'services')
                                        ->required(fn(Get $get)=>$get('type') == 'services'),
                                    TextInput::make('amount')->label(trans('dash.amount'))
                                        ->numeric()
                                        ->suffix('USD')
                                        ->required(),
                                    TextInput::make('beneficiary_address')->label(trans('dash.beneficiary_address')),
                                   
                                    Select::make('payment_method')->label(trans('extra_dash.payment_method'))
                                        ->options([
                                            'cash'=>trans('extra_dash.cash'),
                                            'deferred'=>trans('extra_dash.deferred')
                                        ])
                                        ->default('cash')
                                        ->required(),
                                     DatePicker::make('transfered_at')->label(trans('dash.transfered_at'))
                                    ->visible(fn(Get $get)=>$get('payment_method') == 'cash')
                                    ->required(fn(Get $get)=>$get('payment_method') == 'cash'),
                                    Textarea::make('note')->label(trans('dash.note')),
                                    FileUpload::make('documents')->label(trans('dash.documents'))
                                        ->multiple()
                                        ->disk('s3')
                                        ->visibility('public')
                                        // ->optimize('webp')
                                        ->directory('clients_payments'),
                                ]),
                            // Wizard\Step::make('your_account_details')->label(trans('dash.your_bank_account_details'))
                            //     ->schema([
                            //         Forms\Components\TextInput::make('bank_name')->label(trans('dash.bank_name'))->required(),
                            //         Forms\Components\TextInput::make('account_number')->label(trans('dash.account_number')),
                            //         Forms\Components\TextInput::make('swift_code')->label(trans('dash.swift_code')),
                            //         Forms\Components\TextInput::make('beneficiary_name')->label(trans('dash.beneficiary_name')),
                            //         Forms\Components\TextInput::make('beneficiary_address')->label(trans('dash.beneficiary_address')),
                            //     ])
                               
                        ])
                        ->contained(false)
                        ->submitAction(new HtmlString(Blade::render(<<<BLADE
                                    <x-filament::button
                                        type="submit"
                                        size="xl"
                                    >
                                        Submit
                                    </x-filament::button>
                                BLADE))),
                        
                       
                        
                        
                    ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->query(Payment::query()->whereClientId(request()->user()?->client?->id))
            ->columns([
                TextColumn::make('id')->label(trans_choice('dash.id',1))
                ->formatStateUsing(fn(string $state,Payment $payment)=>"TRP".date('Y',strtotime($payment->created_at)).$state)
                ->searchable()->sortable(),
                TextColumn::make('bank_account_type')->label(trans('dash.destination_bank_account_type'))
                    ->formatStateUsing(fn($state)=>trans("dash.".Str::lower($state)."")),
                TextColumn::make('type')->label(trans('dash.payment_type'))
                    ->formatStateUsing(fn($state)=>trans_choice("dash.$state",1)),
                TextColumn::make('payment_reason')->label(trans('dash.payment_reason'))
                    // ->formatStateUsing(fn($state)=> isset($state) ? $state :  "/")
                    ->searchable(),
                TextColumn::make('order.name')->label(trans_choice('dash.order',1))
                    // ->formatStateUsing(fn(Payment $payment)=> $payment->type == 'order')
                    ->url(fn(Payment $payment)=> isset($payment->order_id) ? route('filament.client.resources.orders.view', $payment->order_id) : null)
                    ->openUrlInNewTab()
                    ->color('info')
                    ->searchable(),
                TextColumn::make('amount')->label(trans('dash.amount'))->label(trans('dash.amount'))
                ->formatStateUsing(fn($record)=>$record->amount." ".$record->bank_account_type)
                    ->searchable(),
                TextColumn::make('status')->label(trans('dash.status'))
                   ->formatStateUsing(fn($state)=> trans("dash.$state"))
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
                ViewAction::make(),
                EditAction::make()->visible(fn(Payment $payment)=>$payment->status == "pending" && $payment->type != "services"),
                DeleteAction::make()->visible(fn(Payment $payment)=>$payment->status == "pending" && $payment->type != "services"),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                    Section::make(trans('dash.payment_info'))
                        ->columns(3)
                        ->headerActions([
                            Action::make('print_payment')
                            ->icon('icon-print')
                            ->color('success')
                            ->label(trans('dash.print_payment'))
                            ->visible(fn(Payment $payment)=> in_array( $payment->status,haystack: ['approved','received','pending']) )
                            ->url(fn(Payment $record) =>route('print_pdf',['type'=> 'payment','id'=> $record->id])),
                           
                        ])
                        ->id('main-section')
                        ->schema([ 
                            ViewEntry::make('record_details')->hiddenLabel()->view('infolists.components.view-payment-details')->columnSpanFull(),
                        ]),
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
            'index' => ListPayments::route('/'),
            'create' => CreatePayment::route('/create'),
            'view' => ViewPayment::route('/{record}'),
            'edit' => EditPayment::route('/{record}/edit'),
        ];
    }
}
