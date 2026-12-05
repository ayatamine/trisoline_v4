<?php

namespace App\Filament\Admin\Resources;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Components\Wizard\Step;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\ViewAction;
use Filament\Actions\EditAction;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Exception;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use App\Filament\Admin\Resources\PaymentResource\Pages\ListPayments;
use App\Filament\Admin\Resources\PaymentResource\Pages\CreatePayment;
use App\Filament\Admin\Resources\PaymentResource\Pages\EditPayment;
use App\Filament\Admin\Resources\PaymentResource\Pages\ViewPayment;
use Filament\Forms;
use App\Models\User;
use Filament\Tables;
use App\Models\Order;
use App\Models\Client;
use App\Models\Payment;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use Filament\Facades\Filament;
use Filament\Resources\Resource;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\HtmlString;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\Select;
use Illuminate\Support\Facades\Blade;
use Filament\Support\Enums\FontWeight;
use Filament\Notifications\Notification;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use App\Notifications\PaymentStatusUpdated;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ViewEntry;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Admin\Resources\PaymentResource\Pages;
use App\Filament\Admin\Resources\PaymentResource\RelationManagers;

class PaymentResource extends Resource
{
    protected static ?string $model = Payment::class;

    protected static string | \BackedEnum | null $navigationIcon = 'icon-payments';
    public  static function getNavigationGroup():string
    {
            return trans('dash.clients_area');
    }
    public static function getNavigationBadge(): ?string
    {
        $user = Filament::auth()->user();
                
        if (!$user || $user->hasAnyRole(['super-admin', 'super_admin'])) {
            return self::getModel()::count();
        }
                
        return self::getModel()::whereHas('client',function (Builder $query) use ($user) {
            if(auth()->user()->hasAnyRole(['super-admin', 'super_admin'])) return $query;
            return $query->where('moderated_by', $user->id);
        })->count();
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
                                    Select::make('user_id')->label(trans_choice('dash.client',1))
                                    ->options(User::whereIsAdmin(false)->whereHas('client',function($query){
                                        if(auth()->user()->hasAnyRole(['super-admin', 'super_admin'])) return $query;
                                        return $query->whereModeratedBy(auth()->user()->id);
                                    })->pluck('name','id'))
                                    ->searchable()
                                    // ->visible(fn(Get $get)=>$get('order_type') =="from_quota")
                                    ->columnSpanFull()
                                    ->live()
                                    ->afterStateUpdated(function (Set $set,?string $state,Get $get){
                                            $set('currency',Client::whereUserId($state)->first()?->default_currency);
                                        }),
                                    Select::make('type')->label(trans_choice('dash.type',1))
                                    ->options([
                                        'services'=>trans_choice('dash.service',1),
                                        'order'=>trans_choice('dash.order',1),
                                        'receipt_voucher'=>trans_choice('extra_dash.receipt_voucher',1)
                                    ])
                                    ->required()
                                    ->afterStateUpdated(function(Get $get, Set $set){
                                        $set('order_id', null);
                                        if($get('type') =='receipt_voucher'){
                                            $set('payment_method', 'cash');
                                        }
                                    })
                                    ->live(),
                                    Select::make('order_id')->label(trans_choice('dash.order',1))
                                        ->live()
                                        // ->relationship('order','name')
                                        ->options(function (Get $get) {
                                            if (!$get('user_id') || $get('type') != 'order') {
                                                return [];
                                            }
                                            $user = User::find($get('user_id'));
                                            return Order::where('client_id', $user->client?->id)
                                                ->pluck('name', 'id');
                                        })
                                        ->visible(fn(Get $get)=>$get('type') == 'order')
                                        ->required(fn(Get $get)=>$get('type') == 'order')
                                        ->preload(),
                                    TextInput::make('payment_reason')->label(trans('dash.payment_reason')),
                                    //grid
                                    Grid::make()
                                    ->columns(2)
                                    ->schema([
                                        TextInput::make('amount')->label(trans('dash.amount'))
                                            ->numeric()
                                            ->required()
                                            ->required(fn(Get $get)=>$get('type') != 'services'),
                                        TextInput::make('currency')->label(trans_choice('dash.currency',1))
                                        ->default(fn(Get $get)=> $get('user_id') ? Client::whereUserId($get('user_id'))?->first()?->default_currency : 'USD')
                                        ->disabled(),
                                    ]),
                                    TextInput::make('beneficiary_address')->label(trans('dash.beneficiary_address')),
                                    // Forms\Components\Textarea::make('note')->label(trans('dash.note')),
                                    Repeater::make('services')
                                    ->visible(fn(Get $get)=>$get('type') == 'services')
                                    ->label(trans_choice('dash.service',2))
                                    ->schema([
                                        Grid::make()
                                            ->columns(3)
                                            ->schema([
                                                TextInput::make('name')
                                                    ->label(trans('extra_dash.service_name'))
                                                    ->required(fn(Get $get)=>$get('type') == 'service'),
                                                TextInput::make('quantity')
                                                    ->numeric()
                                                    ->label(trans('dash.quantity')),
                                                TextInput::make('amount')
                                                    ->numeric()
                                                    ->prefix(fn(Payment $payment)=> $payment?->client?->default_currency)
                                                    ->label(trans('dash.amount')),
                                                
                                            ])
                                                ]),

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
                                    DatePicker::make('created_at')->label(trans('dash.created_at'))
                                    ->default(now()),
                                    FileUpload::make('documents')->label(trans('dash.documents'))
                                        ->multiple()
                                        ->disk('s3')
                                        //->optimize('webp')
                                        ->directory('clients_payments'),
                                ]),
                            // Step::make('your_account_details')->label(trans('dash.your_bank_account_details'))
                            //     ->schema([
                            //         Forms\Components\TextInput::make('bank_name')->label(trans('dash.bank_name')),
                            //         Forms\Components\TextInput::make('account_number')->label(trans('dash.account_number')),
                            //         Forms\Components\TextInput::make('swift_code')->label(trans('dash.swift_code')),
                            //         Forms\Components\TextInput::make('beneficiary_name')->label(trans('dash.beneficiary_name')),
                            //         Forms\Components\TextInput::make('beneficiary_address')->label(trans('dash.beneficiary_address')),
                            //     ]),
                        ])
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
            ->modifyQueryUsing(function (Builder $query) {
                $user = Filament::auth()->user();
                if (!$user || $user->hasAnyRole(['super-admin', 'super_admin'])) {
                    return $query;
                }
                return $query->whereHas('client', function (Builder $query) use ($user) {
                    return $query->where('moderated_by', $user->id);
                });
            })
            ->columns([
                TextColumn::make('id')->label(trans('dash.id'))->formatStateUsing(fn(string $state,Payment $payment)=>"#TRSP".date('Y',strtotime($payment->created_at)).$state),
                TextColumn::make('client')->label(trans_choice('dash.client',1))
                    ->state(fn(Payment $payment)=>$payment->client?->user?->name),
                // Tables\Columns\TextColumn::make('bank_account_type')->label(trans('dash.destination_bank_account_type'))
                //     ->formatStateUsing(fn($state)=>trans("dash.".Str::lower($state)."")),
                TextColumn::make('type')->label(trans('dash.payment_type'))
                    ->formatStateUsing(fn($state)=>$state != "order" ? trans_choice("dash.$state",1) :  trans_choice("dash.order",1)),
                TextColumn::make('payment_reason')->label(trans('dash.payment_reason'))
                    // ->formatStateUsing(fn($state)=> isset($state) ? $state :  "/")
                    ->searchable(),
                TextColumn::make('order_id')->label(trans_choice('dash.order',1))
                    ->formatStateUsing(fn($state)=>new HtmlString("<span class='underline'>#$state</span>"))
                    ->color("info")
                    ->url(fn($state)=>route('filament.admin.resources.orders.view',['record'=>intval($state)]))
                    ->searchable(),
                TextColumn::make('amount')->label(trans('dash.amount'))->label(trans('dash.amount'))
                    ->formatStateUsing(fn($record)=>$record->amount." ".$record->client?->default_currency ?? $record->bank_account_type)
                    ->searchable(),
                TextColumn::make(name: 'status')->label(trans('dash.status'))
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
                    ->default(now())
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
                Filter::make('client_id')
                ->label(trans_choice('dash.client',1))
                ->form([
                    Select::make('user_id')->label(trans_choice('dash.client',1))
                    ->options( User::with('user')->whereIsAdmin(false)->pluck('name','id'))
                    ->searchable()
                    ->preload()
                ])
                ->query(function (Builder $query, array $data): Builder {
                    return $query
                        ->when(
                            $data['user_id'],
                            fn (Builder $query, $name): Builder => $query->whereHas('client', fn (Builder $query) => 
                                                        $query->where('user_id',$data['user_id'])
                            )
                        );
                }),
            ])
            ->deferFilters()
            ->recordActions([
                ViewAction::make()
                ->visible(auth()->user()->can('view_payment'))
                ,
                EditAction::make()->visible(fn(Payment $payment)=> auth()->user()->can('update_payment')),
                // Tables\Actions\DeleteAction::make()
                // ->visible(auth()->user()->can('payments.delete')),
                Action::make('updateStatus')
                ->closeModalByClickingAway(false)
                ->visible( auth()->user()->can('update_status_payment'))
                ->label(trans('dash.updateStatus'))
                ->schema([
                    Select::make('status')
                            ->label(trans('dash.status'))
                            ->options(function(Payment $payment){
                                $statuses = [
                                    'approved' => trans('dash.approved'),
                                    'received' => trans('dash.received'),
                                    'rejected' => trans('dash.rejected'),
                                    'refunded' => trans('dash.refunded'),
                                ];
                                switch ($payment->status) {
                                    case 'approved':
                                            unset($statuses['approved']);
                                        break;
                                    case 'received':
                                            unset($statuses['approved'],$statuses['received']);
                                        break;
                                    
                                    default:
                                        # code...
                                        break;
                                }
                                
                                return $statuses;
                            })
                            ->live(),
                            DatePicker::make('received_at')
                            ->default(now())
                            ->label(trans('dash.received_at'))
                            ->visible(fn(Get $get)=>$get('status') == 'received'),
                            DatePicker::make('approved_at')
                            ->default(now())
                            ->label(trans('dash.approved_at'))
                            ->visible(fn(Get $get)=>$get('status') == 'approved'),
                            Textarea::make('rejection_note')
                            ->label(trans('dash.rejection_note'))
                            ->visible(fn(Get $get)=>$get('status') == 'rejected'),
                ])
                ->action(function (array $data,Payment $record): void {
                    try{
                        

                        DB::beginTransaction();
                        if($data['status'] == "approved") 
                        {
                            $data['approved_by'] = auth()->user()->id;
                        }
                        if($data['status'] == "rejected") {
                            $data['approved_by'] = null;
                            $data['approved_at'] = null;
                            $data['received_at'] = null;
                        }
                        if($data['status'] == "received") {
                            $data['received'] = now();
                            
                        }
                        $record->update($data);
                        DB::commit();
                        Notification::make()
                        ->title(trans('dash.status_updated_successfully'))
                        ->icon('heroicon-o-document-text')
                        ->iconColor('success')
                        ->send();
                        $record->client->user->notify( new   PaymentStatusUpdated($record));
                    }catch(Exception $exc)
                    {
                        // DB::rollBack();
                        // Notification::make()
                        // ->title(trans('dash.error'))
                        // ->icon('heroicon-o-document-text')
                        // ->iconColor('danger')
                        // ->send();
                    }
                }),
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
                            Action::make('edit')
                            ->label(trans('dash.edit'))
                            ->url(fn(Payment $record) =>PaymentResource::getUrl('edit',['record'=>$record])),
                            Action::make('print_payment')
                            ->icon('icon-print')
                            ->color('success')
                            ->label(trans('dash.print_payment'))
                            ->visible(fn(Payment $payment)=> in_array(needle: $payment->status,haystack: ['approved','received','pending'])   && (auth()->user()->can('print_payment') || auth()->user()->hasRole('client')) )
                            ->url(fn(Payment $record) =>route('print_pdf',['type'=> 'payment','id'=> $record->id])),
                            Action::make('updateStatus')
                                ->closeModalByClickingAway(false)
                                ->label(trans('dash.updateStatus'))
                                ->icon('icon-update')
                                ->color('info')
                                ->visible(fn(Payment $payment)=> auth()->user()->can('update_status_payment'))
                                ->schema([
                                    Select::make('status')
                                            ->label(trans('dash.status'))
                                            ->options([
                                                'approved' => trans('dash.approved'),
                                                'received' => trans('dash.received'),
                                                'rejected' => trans('dash.rejected'),
                                                'refunded' => trans('dash.refunded'),
                                            ])
                                            ->live(),
                                    DatePicker::make('received_at')
                                                ->label(trans('dash.received_at'))
                                                ->visible(fn(Get $get)=>$get('status') == 'received'),
                                    DatePicker::make('approved_at')
                                                ->label(trans('dash.approved_at'))
                                                ->visible(fn(Get $get)=>$get('status') == 'approved')
                                ])
                                ->action(function (array $data,Payment $record): void {
                                try
                                {
                                    DB::beginTransaction();
                                    if($data['status'] == "approved") 
                                    {
                                        $data['approved_by'] = auth()->user()->id;
                                        $data['approved_at'] = now();
                                    }
                                    // if($data['status'] == "received") 
                                    // {
                                    //     $data['received_at'] = now();
                                    // }
                                    if($data['status'] == "rejected") {
                                        $data['approved_by'] = null;
                                        $data['approved_at'] = null;
                                        $data['received_at'] = null;
                                    }
                                    $record->update($data);
                                    DB::commit();
                                    $record->client?->user?->notify( new PaymentStatusUpdated($record));
                                    $record->client?->user?->notify(
                                        Notification::make()
                                            ->title(trans('dash.payment_has_been_updated'))
                                            ->actions([
                                                Action::make('view')
                                                    ->button()
                                                    ->url(route('filament.client.resources.payments.view',['record'=>$record->id])),
                                            ])
                                            ->toDatabase()
                                    );
                                    Notification::make()
                                    ->title(trans('dash.status_updated_successfully'))
                                    ->icon('heroicon-o-document-text')
                                    ->iconColor('success')
                                    ->send();
                                    
                                }
                                catch(Exception $ex)
                                {
                                    DB::rollBack();
                                    throw $ex;
                                }
                            }),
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
            'edit' => EditPayment::route('/{record}/edit'),
            'view' => ViewPayment::route('/{record}'),
        ];
    }
}
