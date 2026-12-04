<?php

namespace App\Filament\Client\Resources;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\DatePicker;
use Filament\Actions\ViewAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\Action;
use App\Models\Setting;
use Exception;
use App\Filament\Client\Resources\OrderResource\Pages\ListOrders;
use App\Filament\Client\Resources\OrderResource\Pages\CreateOrder;
use App\Filament\Client\Resources\OrderResource\Pages\ViewOrder;
use App\Filament\Client\Resources\OrderResource\Pages\EditOrder;
use Closure;
use Carbon\Carbon;
use Filament\Forms;
use App\Models\File;
use App\Models\User;
use Filament\Tables;
use App\Models\Order;
use App\Models\Quota;
use App\Models\Client;
use App\Models\Product;
use App\Models\Currency;
use Filament\Tables\Table;
use App\Models\ShippingAddress;
use Filament\Resources\Resource;
use Illuminate\Support\Facades\DB;
use Filament\Tables\Filters\Filter;
use Illuminate\Support\Facades\Http;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Wizard;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Filters\Indicator;
use Filament\Forms\Components\Repeater;
use Filament\Tables\Columns\TextColumn;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\Layout\View;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ViewEntry;
use Filament\Infolists\Contracts\HasInfolists;
use App\Notifications\RejectedQuotaNotification;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Client\Resources\OrderResource\Pages;
use App\Filament\Client\Resources\OrderResource\RelationManagers;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static string | \BackedEnum | null $navigationIcon = 'icon-orders';
    public  static function getNavigationGroup():string
    {
            return trans('dash.requests_area');
    }
    public static function getNavigationBadge(): ?string
    {
        return Order::query()->whereClientId(request()->user()?->client?->id)->count();
    }
    public static function getNavigationBadgeColor(): ?string
    {
        return  "info";
    }
    public static function canCreate(): bool
    {
        return false;
    }
    public static function getModelLabel():string
    {
        return trans_choice('dash.order',number: 1);
    }
    public static function getNavigationLabel():string
    {
        return trans_choice('dash.order',number: 2);
    }

    public static function getPluralModelLabel():string
    {
        return trans_choice('dash.order',2);
    }
    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                                Section::make('order info')
                                    ->label(trans('dash.order_info'))
                                    ->schema([
                                        Select::make('quota_id')->label(trans('dash.quota'))
                                        ->relationship(
                                            name: 'quota',
                                            modifyQueryUsing: fn (Builder $query) => $query->whereClientId(auth()->user()?->client?->id),
                                        )
                                        ->getOptionLabelFromRecordUsing(fn (Quota $record) => "#{$record->id} - {$record->available_budget} {$record->currency}")
                                        // ->options(Quota::whereClientId(auth()->user()?->client?->id)->pluck('available_budget','id'))
                                        // ->searchable()
                                        // ->getSearchResultsUsing(fn (string $search): array => Quota::whereClientId(auth()->user()?->client?->id)->pluck('available_budget','id')->toArray())
                                        // ->getOptionLabelUsing(fn ($value): ?string => )
                                        ->visible(fn(Get $get)=>$get('order_type') =="from_quota")
                                        ->afterStateUpdated(function (Set $set,?string $state) {
                                            $products = Product::whereQuotaId(intval($state))->get()->toArray();
                                            $containers = Quota::find(intval($state))->containers;
                                            $set('products_info',$products);
                                            $set('containers',$containers );
                                        })
                                        ->live(),
                                        TextInput::make('name')
                                            ->label(trans('dash.name'))
                                            ->required(),
                                        // Forms\Components\KeyValue::make('vendor_info')
                                        //     ->label(trans('dash.seller_info'))
                                        //     ->hint(trans('dash.seller_info_hint')),
                                        Select::make(name: 'shipping_address_id')
                                            ->label(trans('dash.shipping_address'))
                                            ->options(ShippingAddress::whereClientId(auth()->user()->client?->id)->pluck('full_address','id'))
                                            ->preload()
                                            ->createOptionForm([
                                                    TextInput::make('first_name')->label(trans('dash.first_name'))
                                                        ->required()
                                                        ->rules([
                                                            fn (Get $get): Closure => function (string $attribute, $value, Closure $fail) use ($get) {
                                                                if (!preg_match('/^[a-zA-Z0-9\s\.,!?@#$%&*()_+-=:;"\']+$/', $value)) {
                                                                    $fail("The First Name must be in english only");
                                                                }
                                                            },
                                                        ]),
                                                    TextInput::make('last_name')->label(trans('dash.last_name'))
                                                        ->required()
                                                        ->rules([
                                                            fn (Get $get): Closure => function (string $attribute, $value, Closure $fail) use ($get) {
                                                                if (!preg_match('/^[a-zA-Z0-9\s\.,!?@#$%&*()_+-=:;"\']+$/', $value)) {
                                                                    $fail("The Last Name must be in english only");
                                                                }
                                                            },
                                                        ]),
                                                    TextInput::make('phone_number')->label(trans('dash.phone_number'))
                                                        ->hint('ex:+00155555555')
                                                        ->required()->tel()->telRegex('/^[+]*[(]{0,1}[0-9]{1,4}[)]{0,1}[-\s\.\/0-9]*$/'),
                                                    Select::make('country')->label(trans('dash.country'))
                                                        ->searchable()
                                                        ->default('Saudi Arabia')
                                                        ->options(function () {
                                                            $countries =get_countries();
              
                                                            $necountries=[];
                                                            foreach($countries as $i=>$c)
                                                            {
                                                                $necountries [$c[1]] = $c[0];
                                                            }
                                                            return $necountries;
                                                
                                                        }),
                                                    TextInput::make('city')->label(trans('dash.city'))
                                                        ->required()
                                                        ->rules([
                                                            fn (Get $get): Closure => function (string $attribute, $value, Closure $fail) use ($get) {
                                                                if (!preg_match('/^[a-zA-Z0-9\s\.,!?@#$%&*()_+-=:;"\']+$/', $value)) {
                                                                    $fail("The City must be in english only");
                                                                }
                                                            },
                                                        ]),
                                                    TextInput::make('zip_code')->label(trans('dash.zip_code'))->numeric()->length(5)
                                                        ->required()
                                                        ->rules([
                                                            fn (Get $get): Closure => function (string $attribute, $value, Closure $fail) use ($get) {
                                                                if (!preg_match('/^[a-zA-Z0-9\s\.,!?@#$%&*()_+-=:;"\']+$/', $value)) {
                                                                    $fail("The Zip/Postal code must be in english only");
                                                                }
                                                            },
                                                        ]),
                                            ])
                                            ->createOptionUsing(function (array $data) {
                                                auth()->user()->client->shippingAddresses()->create($data)->getKey();
                                                Notification::make()
                                                            ->title(trans('dash.creation_success',['model'=>trans('dash.shipping_address')]))
                                                            ->success()
                                                            ->send();
                                                
                                            })
                                            ->required(),
                                        Select::make(name: 'currency_id')
                                            ->label(trans_choice('dash.currency',1))
                                            ->options(Currency::active()->pluck('symbol','id'))
                                            // ->options(Currency::whereSymbol('USD')->pluck('symbol','id'))
                                            ->default(state: Currency::whereSymbol('USD')->first()->id)
                                            ->live()
                                            ->preload()
                                            ->required(),
                                        TextInput::make('exchange_rate')->label(trans('dash.exchange_rate'))->numeric()
                                                        ->visible(fn(Get $get)=>$get('currency_id') != Currency::whereSymbol('USD')->first()->id)
                                                        ->required(fn(Get $get)=>$get('currency_id') != Currency::whereSymbol('USD')->first()->id),
                            ]),
                            Toggle::make('type')
                            ->label(trans('dash.new_products'))
                            ->live()
                            ->afterStateUpdated(function (Set $set,?string $state,Get $get) {
                                if($state == true)
                                {
                                     $set('products',[]);
                                }
                                
                             }),
                            Section::make('')
                                ->label(trans('dash.products_info'))
                                ->schema([
                                
                                    Repeater::make('products')
                                    ->schema([
                                        Grid::make()
                                        ->columns(columns: 4)
                                        ->schema([
                                        // Forms\Components\TextInput::make('name')
                                        //     ->label(trans('dash.name'))
                                        //     ->required(),
                                        // Forms\Components\TextInput::make('price')
                                        //     ->label(trans('dash.price'))
                                        //     ->numeric()
                                        //     ->required(),
                                        // Forms\Components\TextInput::make('quantity')
                                        //     ->label(trans('dash.quantity'))
                                        //     ->numeric()
                                        //     ->required(),
                                        // Forms\Components\TextInput::make(name: 'description')
                                        //     ->label(trans('dash.description'))
                                        //     ->columnSpanFull(),
                                        // Forms\Components\FileUpload::make(name: 'images')
                                        //     ->label(trans('dash.images'))
                                        //     ->multiple()
                                        //     ->image()
                                        //     ->directory('products')
                                        //     ->columnSpanFull()
                                        TextInput::make('name')
                                        ->label(trans('dash.name'))
                                        ->visible(condition: fn(Get $get)=>$get('../../type') ==true)
                                        ->required(),
                                        Select::make('id')
                                        ->label(trans('dash.product'))
                                        ->options(function($get) {
                                            
                                            return Product::whereClientId(auth()->user()->client?->id)->pluck('name', 'id');
                                        })
                                        ->live()
                                        ->required()
                                        ->visible(condition: fn(Get $get)=>$get('../../type') ==false)
                                        ->afterStateUpdated(function (Set $set,?string $state,Get $get) {
                                        
                                            // array_push($selected,$state);
                                            $product = Product::find(intval($state));
                                            if(isset($product))
                                            {
                                                $set('quantity',$product->quantity);
                                                $set('price',$product->price );
                                                $set('total',floatVal($get('quantity')) * floatVal($get('price')));
                                            }else
                                            {
                                                $set('quantity',0);    
                                                $set('price',0);         
                                                $set('total',0);         
                                            }
                                           
                                        }),
                                        TextInput::make('price')
                                            ->label(trans('dash.price'))
                                            ->numeric()
                                            ->disabled(condition: fn(Get $get)=>$get('../../type') ==false)
                                            ->required()
                                            ->live(onBlur:true)
                                            ->afterStateUpdated(callback: fn (Set $set,$state, callable $get) =>   $set('total',floatVal($get('quantity')) * floatVal($state))),
                                        TextInput::make('quantity')
                                            ->label(trans('dash.quantity'))
                                            ->numeric()
                                            ->default(1)
                                            ->live(onBlur:true)
                                            ->afterStateUpdated(callback: fn (Set $set,$state, callable $get) =>   $set('total',floatVal($get('price')) * floatVal($state))),
                                    
                                        TextInput::make('total')
                                            ->label(trans('dash.total'))
                                            ->disabled()
                                            ->dehydrated(false)
                                            ->numeric()  ,
                                        FileUpload::make(name: 'images')
                                            ->label(trans('dash.image'))
                                            ->visible(condition: fn(Get $get)=>$get('../../type') ==true)
                                            ->image()
                                            ->multiple()
                                            ->disk('s3')
                                            ->visibility('public')
                                            // ->optimize('webp')
                                            ->directory('products')
                                            ->columnSpanFull(),
                                        Textarea::make('description')
                                            ->label(trans('dash.note'))
                                            ->visible(condition: fn(Get $get)=>$get('../../type') ==true)
                                            ->columnSpanFull(), 
                                        ])
                                    ])
                            ]),
                            Repeater::make('containers')
                                ->required()
                                ->label(trans('dash.containers_count'))
                                ->columnSpanFull()
                                ->required()
                                ->schema(components: [
                                    Grid::make()
                                        ->columns(2)
                                        ->schema([
                                            Select::make('type')
                                            ->label(trans('dash.container_type'))
                                            ->options(
                                                ['big_container'=>trans('dash.big_container'),'medium_container'=>trans('dash.medium_container'),'small_container'=>trans('dash.small_container')]
                                            )
                                            ->required(),
                                            TextInput::make('count')
                                                ->label(trans('dash.containers_count'))
                                                ->numeric()
                                                ->required(),
                                        ])
                                ]), 
                          
                            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->query(Order::query()->whereClientId(request()->user()?->client?->id))
            ->contentGrid([
                'md' => 1,
                '2xl' => 2,
            ])
            ->columns([
                Stack::make([
                    TextColumn::make('name')->label(trans('dash.name'))->searchable(),
                    TextColumn::make('created_at')->label(trans('dash.order_date'))->searchable()->sortable(),
                ]),
                View::make('filament.pages.tables.view-order'),
                
                // TextColumn::make('count(payments)')->label(trans('dash.payments'))
            ])
            ->filters([

                SelectFilter::make('status')->label(trans('dash.status'))->options([
                    'pending' => trans('dash.pending'),
                    'inspected' => trans('dash.inspected'),
                    'approved' => trans('dash.order_approved'),
                    'completed' => trans('dash.order_completed'),
                    'refunded' => trans('dash.refunded'),
                ]),
                Filter::make('created_at')
                ->label(trans('dash.created_at'))
                    ->indicator('created_at')
                    ->form([
                        DatePicker::make('created_from')->label(trans('dash.date_from')),
                        DatePicker::make('created_until')->label(trans('dash.date_to')),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['created_from'],
                                fn (Builder $query, $date): Builder => $query->whereDate('created_at', '>=', $date),
                            )
                            ->when(
                                $data['created_until'],
                                fn (Builder $query, $date): Builder => $query->whereDate('created_at', '<=', $date),
                            );
                    })
                    ->indicateUsing(function (array $data): array {
                        if (!$data['created_from'] && !$data['created_until']) {
                            return [];
                        }
                        $indicators = [];
 
                        if ($data['created_from'] ?? null) {
                            $indicators[] = Indicator::make(trans('dash.date_from') . Carbon::parse($data['created_from'])->toFormattedDateString())
                                ->removeField('created_from');
                        }
                 
                        if ($data['created_until'] ?? null) {
                            $indicators[] = Indicator::make(trans('dash.date_to') . Carbon::parse($data['created_until'])->toFormattedDateString())
                                ->removeField('created_until');
                        }
                 
                        return $indicators;
                      
                    })
            ])
            ->recordActions([
                ViewAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    // Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
           ;
    }
    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                
                    Section::make(trans('dash.order_info'))
                        ->headerActions([
                            Action::make('print_order')
                            ->icon('icon-print')
                            ->color('success')
                            ->label(trans('dash.print_order'))
                            ->url(fn(Order $record) =>route('print_pdf',['type'=> 'order','id'=> $record->id])),
                            Action::make('approve_quota')
                            // ->icon('check')
                            ->color('success')
                            ->label(trans('dash.approve'))
                            ->requiresConfirmation()
                            ->hidden(fn(Quota $quota)=>$quota->status !="pending" || $quota->was_added_by_client == true) 
                            ->closeModalByClickingAway(false)
                            ->action(function (Quota $quota): void {
                                try{
                                    DB::beginTransaction();
                                    $quota->update([
                                        'status'=>"processed",
                                        'processed_at'=>now()
                                    ]);
                                    DB::commit();
                                    $recipients = User::role(['super-admin', 'order_manager'])->get();
                                    //notify admin 
                                    $settings = Setting::select('app_name', 'contact_email')->first(); 
                                    Mail::to($settings->contact_email)->send(new ApprovedQuotationEmail($quota));
                                    foreach($recipients as $recipient){
                                        $recipient->notify( new ApprovedQuotaNotification($quota));
                                        $recipient->notify(
                                        Notification::make()
                                                ->title(trans('dash.quota_has_been_approved'))
                                                ->actions([
                                                    Action::make('view')
                                                        ->button()
                                                        ->url(route('filament.admin.resources.quotas.view',['record'=>$quota->id])),
                                                ])
                                                ->toDatabase()
                                        );
                                    }
                                        Notification::make()
                                                ->title(trans('dash.discussion_is_now_open'))
                                                ->color('success')
                                                ->send();
                                    
                                }
                                catch(Exception $ex)
                                {
                                    DB::rollBack();
                                    Notification::make()
                                            ->title(trans('dash.error'))
                                            ->color('danger')
                                            ->send();
                                }
                            }),
                            Action::make('reject_quotas')
                            ->color('danger')
                            ->label(trans('dash.reject'))
                            ->requiresConfirmation()
                            ->hidden(fn(Quota $quota)=>$quota->status !="pending" || $quota->was_added_by_client == true) 
                            ->schema(
                                [
                                    Textarea::make('rejection_note')
                                                            ->label(trans('dash.rejection_note'))
                                                            ->maxLength(5124)
                                                            ->required(),
                                ]
                            )
                            ->action(function (array $data, array $arguments,Quota $quota): void {
                                try{
                                    DB::beginTransaction();
                                    $quota->update([
                                        'status'=>"rejected",
                                        'rejection_note'=>$data['rejection_note'],
                                        'rejected_at'=>now()
                                    ]);
                                    
                                    DB::commit();
                                    $recipients = User::role(['super-admin', 'order_manager'])->get();

                                    foreach($recipients as $recipient){
                                        $recipient->notify( new RejectedQuotaNotification($quota));
                                        $recipient->notify(
                                            Notification::make()
                                                ->title(trans('dash.quota_has_been_rejected'))
                                                ->actions([
                                                    Action::make('view')
                                                        ->button()
                                                        ->url(route('filament.admin.resources.quotas.view',['record'=>$quota->id])),
                                                ])
                                                ->toDatabase()
                                        );
                                    }
                                    Notification::make()
                                    ->title(trans('dash.quota_has_been_rejected'))
                                    ->color('success')
                                    ->send();
                                }
                                catch(Exception $ex)
                                {
                                    DB::rollBack();
                                    Notification::make()
                                            ->title(trans('dash.error'))
                                            ->color('danger')
                                            ->send();
                                }
                            })
                            ->closeModalByClickingAway(false)

                        ])
                        // ->columns(2)
                        ->id('main-section')
                        ->schema([


                                // TextEntry::make('name')->label(trans('dash.name'))->weight(FontWeight::Bold),
                                // TextEntry::make( 'client.user.email')->label(trans('dash.email'))->weight(FontWeight::Bold),

                                // TextEntry::make('expected_delivery_date')->label(trans('dash.expected_delivery_date'))->weight(FontWeight::Bold),
                                // TextEntry::make('real_delivery_date')->label(trans('dash.real_delivery_date'))->weight(FontWeight::Bold),
                                // TextEntry::make( 'shippingAddress.full_address')->label(trans('dash.address'))->weight(FontWeight::Bold),
                                // TextEntry::make('containers_count')->label(trans('dash.containers_count'))->weight(FontWeight::Bold),
                                // TextEntry::make('currency.name')->label(trans('dash.currency'))->weight(FontWeight::Bold),
                                // TextEntry::make('status')->label(trans('dash.status'))->weight(FontWeight::Bold),
                                // TextEntry::make(name: 'rejection_note')->label(trans('dash.rejection_note'))
                                // ->hidden(fn(Order $order)=> $order->rejection_note == null)
                                // ->weight(FontWeight::Bold),
                                // TextEntry::make('created_at')->label(trans('dash.created_at'))->date()->weight(FontWeight::Bold),
                                
                                ViewEntry::make('record_details')->view('infolists.components.view-order-details'),
                                // ViewEntry::make('containers')->label(trans('dash.containers_count'))->view('infolists.components.containers-count'),
                        ]),
                    // \Filament\Infolists\Components\Section::make(trans('dash.payment_info'))
                    //     ->id('payment_info-section')
                    //     ->schema([
                                
                    //             ViewEntry::make('payments')->label(trans('dash.payment_info'))->view('infolists.components.view-order-payments'),
                    
                    //     ]),
                    Section::make(trans('extra_dash.payment_partition'))
                        ->id('payment_partition-section')
                        ->schema([
                                
                                ViewEntry::make('payment_partition')->label(trans('extra_dash.payment_partition'))->view('infolists.components.view-payment-partitions'),
                    
                        ]),
                    Section::make(trans('dash.products_info'))
                        ->id('products_info-section')
                        ->schema([
                                
                                ViewEntry::make('products')->label(trans('dash.products_info'))->view('infolists.components.view-order-product'),

                    
                        ]),
                    Section::make(trans('dash.status'))
                            ->id('status-section')
                            ->schema([
                                    
                                    ViewEntry::make('status')->label(trans('dash.quota_status'))->view('infolists.components.view-order-status'),

                        
                            ]),
                    Section::make(trans('dash.files'))
                            ->id('files-section')
                            ->schema([
                                    
                                    ViewEntry::make('attached_files')->label(trans('dash.files'))->view('infolists.components.view-quota-files'),
                        
                            ])
                            ->headerActions([
                                Action::make('add_files')
                                ->closeModalByClickingAway(false)
                                ->color('info')
                                ->label(trans('dash.add_files'))
                                ->schema([
                                    FileUpload::make('files')
                                        ->label(trans('dash.files'))
                                        ->directory('orders')
                                        ->disk('s3')
                                        ->visibility('public')
                                        ->multiple()
                                        // ->optimize('webp')
                                        ->preserveFileNames()
                                ])
                                ->action(function (array $data,Order $record) {
          
                                    try{
                                        if($data['files'])
                                        {
                                                foreach($data['files'] as $file)
                                                {
                                                    $albumFile = new File();
                                                    $albumFile->fileable_id = $record->id;
                                                    $albumFile->fileable_type = Order::class;
                                                    $albumFile->type = 'document';
                                                    $albumFile->file = $file;
                                                    $albumFile->save();
                        
                                                }
                                        }
                                        Notification::make()
                                        ->title(trans('dash.file_added_successfully'))
                                        ->icon('heroicon-o-document-text')
                                        ->iconColor('success')
                                        ->send();
                                    }
                                    catch(Exception $ex)
                                    {
                                        Notification::make()
                                        ->title($ex->getMessage())
                                        ->icon('heroicon-o-document-text')
                                        ->iconColor('danger')
                                        ->send();
                                    }
                                })
                            ]),
                    Section::make(trans('dash.order_discussion'))
                            ->id('discussion-section')
                            ->schema([
                                    
                                    ViewEntry::make('discussion')->label(trans('dash.order_discussion'))->view('infolists.components.view-order-discussion'),

                        
                            ]),
                // \Filament\Infolists\Components\Section::make(trans('dash.account_ballance'))
                //         ->columns(2)
                //         ->id('account_ballance-section')
                //         ->schema([
                //                 TextEntry::make('balance')->label(trans('dash.account_ballance_actual'))
                //                 ->color('primary')
                //                 ->size(TextEntry\TextEntrySize::Large)
                //                 ->weight(FontWeight::Bold)
                //                 ->tooltip(function (TextEntry $component): ?string {
                                    
                //                     return trans('dash.balance_calculate_method');
                //                 })
                       
                //         ]),
                       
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
            'index' => ListOrders::route('/'),
            'create' => CreateOrder::route('/create'),
            'view' => ViewOrder::route('/{record}'),
            'edit' => EditOrder::route('/{record}/edit'),
        ];
    }
}
