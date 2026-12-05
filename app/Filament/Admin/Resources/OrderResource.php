<?php

namespace App\Filament\Admin\Resources;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Components\Wizard\Step;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Grid;
use Filament\Actions\ViewAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\Action;
use Exception;
use Filament\Actions\BulkActionGroup;
use Filament\Forms\Components\FileUpload;
use App\Filament\Admin\Resources\OrderResource\Pages\ListOrders;
use App\Filament\Admin\Resources\OrderResource\Pages\CreateOrder;
use App\Filament\Admin\Resources\OrderResource\Pages\EditOrder;
use App\Filament\Admin\Resources\OrderResource\Pages\ViewOrder;
use Carbon\Carbon;
use Filament\Forms;
use App\Models\File;
use App\Models\User;
use Filament\Forms\Components\DatePicker;
use Filament\Tables;
use App\Models\Order;
use App\Models\Quota;
use App\Models\Client;
use App\Models\Product;
use App\Models\Currency;
use App\Models\Discussion;
use Filament\Tables\Table;
use Filament\Facades\Filament;
use App\Models\ShippingAddress;
use Filament\Resources\Resource;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\HtmlString;
use App\Mail\SendOrderFileToClient;
use Filament\Tables\Filters\Filter;
use Illuminate\Support\Facades\Mail;
use Filament\Forms\Components\Select;
use Illuminate\Support\Facades\Blade;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Filters\Indicator;
use Filament\Forms\Components\Repeater;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\Layout\View;
use pxlrbt\FilamentExcel\Columns\Column;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ViewEntry;
use pxlrbt\FilamentExcel\Exports\ExcelExport;
use App\Notifications\ShippedOrderNotification;
use App\Notifications\ApprovedOrderNotification;
use App\Notifications\InspectedOrderNotification;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Admin\Resources\OrderResource\Pages;
use pxlrbt\FilamentExcel\Actions\Tables\ExportBulkAction;
use Filament\Infolists\Components\TextEntry\TextEntrySize;
use App\Filament\Admin\Resources\OrderResource\RelationManagers;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;
    protected static ?int $sort = 6;

    protected static string | \BackedEnum | null $navigationIcon = 'icon-orders';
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
    public static function getNavigationBadgeColor(): ?string
    {
        return  "info";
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
            ->columns(1)
        ->components([
            Section::make('')
                ->schema([
            Wizard::make([
                Step::make('order_type')->label(trans('dash.order_type'))
                    ->schema([
                        Select::make('order_type')->label(trans('dash.choose_order_type'))
                        ->options([
                            'new_order'=>'New Order',
                            'from_quota'=>'From Quota',
                        ])
                        ->default('new_order')
                        ->live()
                        ])->hiddenOn('edit'),
                        Step::make('')->label(trans('dash.order_info'))
                            ->schema([
                            
                            Section::make('order info')
                            ->label(trans('dash.order_info'))
                            ->columns('2')
                            ->schema([
                                //////////////////////////only when is from quota
                                Select::make( 'user_id')->label(trans_choice('dash.client',1))
                    ->options(User::with('user')->whereHas('client',function($query){
                        if(auth()->user()->hasRole(roles: 'super-admin')) return $query;
                        return $query->whereModeratedBy(auth()->user()->id);
                })->pluck('name','id'))
                    ->searchable()
                                        ->default(fn ($record) => $record?->client?->user_id)
                                        // ->visible(fn(Get $get)=>$get('order_type') =="from_quota")
                                        ->columnSpanFull()
                                        ->live()
                                        ->afterStateUpdated(function (Set $set,?string $state,Get $get){
                                            $set('currency_id',Currency::whereSymbol(Client::whereUserId($state)->first()?->default_currency)->first()?->id);
                                        }),
                                Select::make(name: 'quota_id')->label(trans_choice('dash.quota',1))
                                        ->relationship(
                                            name: 'quota',
                                            modifyQueryUsing: fn (Builder $query,Get $get) => $query->whereClientId(Client::whereUserId($get('user_id'))?->first()?->id)
                                        )
                                        ->getOptionLabelFromRecordUsing(fn (Quota $record) => "#{$record->id} - {$record->available_budget} {$record->currency}")
                                        ->visible(fn(Get $get)=>$get('order_type') =="from_quota")
                                        ->afterStateUpdated(function (Set $set,?string $state,Get $get) {
                                            $products = Product::whereQuotaId(intval($state))->get()->toArray();
                                            $containers = Quota::find(intval($state))->containers;
                                            $set('products',$products);
                                            $set('containers',$containers );
                                            // $set('client_id',Client::whereUserId($get('user_id'))?->first()?->id );
                                        })
                                        ->live()
                                        ->columnSpanFull(),
                                ////////////////////////// end only when is from quota
                                Select::make(name: 'shipping_address_id')
                                            ->label(trans('dash.shipping_address'))
                                            ->options(fn(Get $get)=> ShippingAddress::whereClientId(Client::whereUserId($get('user_id'))?->first()?->id)->pluck('full_address','id'))
                                            ->columnSpanFull(),
                                TextInput::make('name')
                                    ->label(trans('dash.order_name'))
                                    ->required(),
                                TextInput::make('commission_percentage')
                                    ->label(trans('dash.commission_percentage'))
                                    ->live(onBlur: true)
                                    ->numeric()
                                    ->afterStateUpdated(function (Set $set,?string $state,Get $get) {
                                        $products = $get('products');
                                        $total = 0;
                                        foreach ($products as $product) {
                                            $total += floatVal($product['price']) * floatVal($product['quantity']);
                                        }
                                        $set('total_amount', round($total + $total * ($get('commission_percentage') / 100),4));
                                    })
                                    ->required(),
                                Select::make(name: 'currency_id')
                                        ->label(trans_choice('dash.currency',1))
                                        ->options(Currency::active()->pluck('symbol','id'))
                                        ->default(function(Get $get){
                                            // dd($get('user_id'));
                                            return Client::whereUserId($get('user_id'))?->first()?->default_currency;
                                        })
                                        ->live()
                                        ->disabled()
                                        ->required(),
                                TextInput::make('exchange_rate')->label(trans('dash.exchange_rate'))->numeric()
                                        ->visible(fn(Get $get)=>$get('currency_id') != Currency::whereSymbol('USD')->first()->id)
                                        ->required(fn(Get $get)=>$get('currency_id') != Currency::whereSymbol('USD')->first()->id),
                                DatePicker::make('expected_delivery_date')->label(trans('dash.expected_delivery_date'))
                                            ->required(),
                            ]),
                            Section::make('products_info')
                                ->label(trans('dash.products_info'))
                                ->visible(fn(Get $get)=>$get('user_id'))
                                ->schema([
                                
                                    Repeater::make('products')
                                        // ->relationship('products')
                                        ->schema([
                                            Grid::make()
                                                ->columns(4)
                                                ->schema([
                                                    Select::make('id')
                                                        ->label(trans('dash.product'))
                                                        ->options(function($get) {
                                                            
                                                            $userId = $get('../../user_id');
                                                            $clientId = Client::whereUserId($userId)?->first()?->id;
                                                            return Product::whereClientId($clientId)->pluck('name', 'id');
                                                        })
                                                        ->live()
                                                        ->required()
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
                                                        ->required()
                                                        ->live(onBlur:true)
                                                        ->afterStateUpdated(callback: fn (Set $set,$state, callable $get) =>   $set('total',round(floatVal($get('quantity')) * floatVal($state),4))),
                                                    TextInput::make('quantity')
                                                        ->label(trans('dash.quantity'))
                                                        ->numeric()
                                                        ->default(1)
                                                        ->live(onBlur:true)
                                                        ->afterStateUpdated(callback: fn (Set $set,$state, callable $get) =>   $set('total',round(floatVal($get('price')) * floatVal($state),4))),
                                                   
                                                    TextInput::make('total')
                                                        ->label(trans('dash.total'))
                                                        ->disabled()
                                                        ->dehydrated(false)
                                                        ->numeric()  ,
                                                ])
                                        ])
                                        ->columnSpanFull()
                                ])
                                 ->live(onBlur:true)
                                                           
                                ->afterStateUpdated(function (Set $set,?array $state,Get $get) {
                                   $products = $state['products'];
                                    $total = 0;
                                    foreach ($products as $product) {
                                        $total += floatVal($product['price']) * floatVal($product['quantity']);
                                    }
                                    $set('total_amount',round($total + $total * ($get('commission_percentage') / 100),4));
                                }),
                            TextInput::make('total_amount')
                                ->label(trans('extra_dash.total_amount'))
                                ->numeric()
                                ->live(onBlur:true)
                                ->disabled()
                                ->dehydrated(false)
                                ->required(),
                            Repeater::make('payment_partitions')
                            ->label(trans('extra_dash.payment_partition'))
                            ->columnSpanFull()
                            ->schema(components: [
                                Grid::make()
                                    ->columns(2)
                                    ->schema([
                                       Grid::make()
                                       ->columns(3)
                                       ->schema([
                                        DatePicker::make('date')
                                            ->label(trans('dash.date'))
                                            ->required(),
                                        TextInput::make('amount')
                                            ->label(trans('dash.amount'))
                                            ->numeric()
                                            ->required(),
                                        Select::make('status')
                                            ->label(trans('dash.status'))
                                            ->options([
                                                'paid' => trans('dash.paid'),
                                                'unpaid' => trans('dash.unpaid'),
                                            ])
                                            ->default('unpaid')
                                            ->required(),
                                       ])
                                    ])
                            ]),
                            Repeater::make('containers')
                            ->label(trans('dash.containers_count'))
                            ->columnSpanFull()
                            ->schema(components: [
                                Grid::make()
                                    ->columns(2)
                                    ->schema([
                                        Select::make('type')
                                        ->label(trans('dash.container_type'))
                                        ->options(
                                            ['big_container'=>trans('dash.big_container'),'medium_container'=>trans('dash.medium_container'),'small_container'=>trans('dash.small_container')]
                                        ),
                                        TextInput::make('count')
                                            ->label(trans('dash.containers_count'))
                                            ->numeric(),
                                    ])
                            ]),
                        ])
            ])->submitAction(new HtmlString(Blade::render(<<<BLADE
                <x-filament::button
                    type="submit"
                    color="success"
                    size="sm"
                >
                    Submit
                </x-filament::button>
            BLADE)))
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
                
                return $query->whereHas('client',function (Builder $query) use ($user) {
                    return $query->where('moderated_by', $user->id);
                });
            })
            ->contentGrid([
                'md' => 1,
                '2xl' => 3,
            ])
            ->columns([

                View::make('filament.pages.tables.view-order'),
                
            ])
            ->filters([
                Filter::make('search')
                
                ->label(trans_choice('dash.client',1))
                ->form([
                    Select::make('user_id')
                            ->label(trans_choice('dash.client',1))
                           ->options(User::whereIsAdmin(false)->pluck('name', 'id'))
                            ->searchable()
                ])
                ->query(function (Builder $query, array $data): Builder {
                    $search = $data['user_id'] ?? null;

                    return $query->when(filled($search), fn (Builder $query) => $query
                        ->where(fn (Builder $query) => $query
                            ->whereHas('client.user', fn (Builder $query) => $query
                                ->where('name', 'like', "%{$search}%")
                                ->orWhere('id', 'like', "%{$search}%"))
                            ->orWhere('name', 'like', "%{$search}%")
                            ->orWhere('id', 'like', "%{$search}%")));
                }),
                SelectFilter::make('status')->label(trans('dash.status'))->options([
                    'pending' => trans('dash.pending'),
                    'inspected' => trans('dash.inspected'),
                    'approved' => trans('dash.order_approved'),
                    'completed' => trans('dash.order_completed'),
                    'refunded' => trans('dash.refunded'),
                ]),
                // Filter::make('client_filter')
                //     ->form([
                //         Select::make('user_id')
                //             ->label('Client User')
                //             ->options(User::whereIsAdmin(false)->pluck('name', 'id'))
                //             ->searchable()
                //     ])
                //     ->query(function (Builder $query, array $data) {
                   
                //         return $query
                //             ->when($data['user_id'], fn ($q) => $q->whereHas('client', function (Builder $query) use ($data) {
                //             return $query ->whereHas('user', function (Builder $query) use ($data) {
                //                 return                 $query->where('id','!=',$data['user_id']);
                //             });
                //         }));
                //     }),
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
                                $data['created_from'] ?? null,
                                fn (Builder $query, $date): Builder => $query->whereDate('created_at', '>=', $date),
                            )
                            ->when(
                                $data['created_until'] ?? null,
                                fn (Builder $query, $date): Builder => $query->whereDate('created_at', '<=', $date),
                            );
                    })
                    ->indicateUsing(function (array $data): array {
                        if (empty($data['created_from']) && empty($data['created_until'])) {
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
            ->deferFilters()
            ->recordActions([
                ViewAction::make()
                ->visible(auth()->user()->hasRole('order_manager') || auth()->user()->can('view_order')),
                EditAction::make()
                ->visible(fn(Order $order)=> auth()->user()->hasRole('order_manager') || auth()->user()->can('update_order') || (!in_array($order->status,['completed','refunded']))),
                DeleteAction::make()
                ->visible(fn(Order $order)=> auth()->user()->hasRole('order_manager') || auth()->user()->can('delete_order') || (!in_array($order->status,['completed','refunded']))),
                Action::make('updateStatus')
                ->closeModalByClickingAway(false)
                ->visible(auth()->user()->hasRole('order_manager') || auth()->user()->can('update_status_order'))
                ->label(trans('dash.updateStatus'))
                ->schema([
                    Select::make('status')
                            ->label(trans('dash.status'))
                            ->options(function(Order $order){
                                $statuses = [
                                    // 'approved' => trans('dash.order_approved'),
                                    'inspected' => trans('dash.inspected'),
                                    'completed' => trans('dash.order_completed'),
                                    'refunded' => trans('dash.refunded'),
                                ];
                                switch ($order->status) {
                                    // case 'approved':
                                    //         unset($statuses['approved']);
                                    //     break;
                                    case 'inspected':
                                            unset($statuses['approved'],$statuses['inspected']);
                                        break;
                                    case 'completed':
                                            unset($statuses['approved'],$statuses['inspected'],$statuses['completed']);
                                        break;
                                    
                                    default:
                                        # code...
                                        break;
                                }
                                
                                return $statuses;
                            })
                ])
                ->action(function (array $data,Order $record): void {
                    try{
                        DB::beginTransaction();
                        // if($data['status'] == "approved") 
                        // {
                        //     if(!$record->discussion) Discussion::create(['discussable_type'=>Order::class,'discussable_id'=>$record->id,'is_open'=>1]);
                        //     $data['refunded_at'] = null;
                        //     $data['completed_at'] = null;
                        //     $data['approved_at'] = now();
                        // }
                        if($data['status'] == "inspected") {
                            $data['completed_at'] = null;
                            $data['inspected_at'] = now();
                        }
                        if($data['status'] == "completed") {
                            $data['completed_at'] = now();
                            $data['rejected_at'] = null;
                            $data['refunded_at'] = null;
                        }
                        if($data['status'] == "refunded") {
                            $data['completed_at'] = null;
                            $data['refunded_at'] = now();
                        }
                        $record->update($data);
                        DB::commit();
                        Notification::make()
                        ->title(trans('dash.status_updated_successfully'))
                        ->icon('heroicon-o-document-text')
                        ->iconColor('success')
                        ->send();
                        // if($data['status'] == "approved")   $record->client->user->notify( new   ApprovedOrderNotification($record));
                        if($data['status'] == "inspected")   $record->client->user->notify( new InspectedOrderNotification($record));
                        if($data['status'] == "completed")   $record->client->user->notify( new ShippedOrderNotification($record));
                    }catch(Exception $exc)
                    {
                        DB::rollBack();
                        Notification::make()
                        ->title(trans('dash.error'))
                        ->icon('heroicon-o-document-text')
                        ->iconColor('danger')
                        ->send();
                    }
                }),
                // Tables\Actions\EditAction::make()->hidden(fn(Order $order)=>$order->status !="pending"),
            ])
            ->toolbarActions([
                ExportBulkAction::make()->exports([
                    ExcelExport::make()->withColumns([
                        Column::make('name'),
                        Column::make('client.user.name')->heading('Client Name'),
                        Column::make('status'),
                        Column::make('payment_status'),
                        Column::make('expected_delivery_date'),
                        Column::make('real_delivery_date'),
                        Column::make('shippingAddress.fullAddress')->heading('Shipping Address'),
                        Column::make('currency')->heading('Currency')
                        ->formatStateUsing(fn ($state) => "$state->name ($state->symbol)"),
                        Column::make('containers'),
                        Column::make('inspected_at')
                        ->formatStateUsing(fn ($state) => Carbon::createFromDate($state)),
                        Column::make('approved_at')
                        ->formatStateUsing(fn ($state) => Carbon::createFromDate($state)),
                        Column::make('completed_at')
                        ->formatStateUsing(fn ($state) => Carbon::createFromDate($state)),
                    
                    ])->askForFilename(),
                ]),
                BulkActionGroup::make([
                    // Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
           ;
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                    Section::make(trans('dash.order_info'))
                        ->headerActions([
                            Action::make('print_order')
                            ->icon('icon-print')
                            ->color('success')
                            ->label(trans('dash.print_order'))
                            ->visible(fn(Order $order)=> in_array($order->status,haystack: ['approved','inspected','completed'])   &&  auth()->user()->can('print_order') )
                            ->url(fn(Order $record) =>route('print_pdf',['type'=> 'order','id'=> $record->id])),
                            Action::make('send_order_to_client')
                            ->icon('icon-send_mail')
                            ->color('primary')
                            ->label(trans('dash.send_order_to_client'))
                            ->visible(fn(Order $order)=> in_array($order->status,['approved','inspected','completed'])   &&  auth()->user()->can('send_to_client_order'))
                            ->action(function (Order $order) {

                                try
                                {
                                   
                                
                                    Mail::to([$order?->client?->user?->email])->send(new SendOrderFileToClient($order));
                                    
                                    Notification::make()
                                    ->title(trans('dash.order_sent_successfully'))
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
                            }),
                            
                            
                        ])
                        // ->columns(2)
                        ->id('main-section')
                        ->schema([

                            ViewEntry::make('record_details')->hiddenLabel()->view('infolists.components.view-order-details'),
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
                                    
                                    ViewEntry::make('status')->label(trans('dash.status'))->view('infolists.components.view-order-status'),

                        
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
                                        ->multiple()
                                        //->optimize('webp')
                                        ->preserveFileNames()
                                ])
                                ->action(function (array $data,Order $record) {
          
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
                                }),
                                // Action::make('transform_to_order')
                                // ->label(trans('dash.transform_to_order'))
                                // ->requiresConfirmation()
                                // ->action(function (Quota $record) {
                                //     $record->discussion->update(['is_open'=>false]);
                                //     Notification::make()
                                //     ->title(trans('dash.discussion_closed_successfully'))
                                //     ->icon('heroicon-o-document-text')
                                //     ->iconColor('success')
                                //     ->send();
                                // }),
                            ]),    
                    Section::make(trans('dash.order_discussion'))
                            ->id('discussion-section')
                            ->schema([
                                    
                                    ViewEntry::make('discussion')->label(trans('dash.order_discussion'))->view('infolists.components.view-order-discussion'),
                        
                            ])
                            ->headerActions([
                                Action::make('reopen_discussion')
                                ->color('primary')
                                ->label(trans('dash.reopen_discussion'))
                                ->requiresConfirmation()
                                ->visible(fn(Order $order)=>$order?->discussion?->is_open == false  && (auth()->user()->hasRole('order_manager')  || auth()->user()->can('manage_discussion_order')))
                                ->action(function (array $data,Order $record) {
          
                                     if($record?->discussion)
                                     {
                                         $record?->discussion?->update(['is_open'=>true]);
                                     }else
                                     {
                                        Discussion::create(['discussable_type'=>Order::class,'discussable_id'=>$record->id,'is_open'=>1]);
                                     }
                                     Notification::make()
                                        ->title(trans('dash.discussion_reopened_successfully'))
                                        ->color('success')
                                        ->send();
                                }),
                                Action::make('close_discussion')
                                ->color('danger')
                                ->label(trans('dash.close_discussion'))
                                ->requiresConfirmation()
                                ->visible(fn(Order $order)=>$order?->discussion?->is_open == true && (auth()->user()->hasRole('order_manager') || auth()->user()->can('manage_discussion_order')))
                                ->action(function (array $data,Order $record) {
          
                                    if($record?->discussion)
                                     {
                                         $record?->discussion?->update(['is_open'=>false]);
                                     }else
                                     {
                                        Discussion::create(['discussable_type'=>Order::class,'discussable_id'=>$record->id,'is_open'=>1]);
                                     }
                                    Notification::make()
                                        ->title(trans('dash.discussion_closed_successfully'))
                                        ->color('success')
                                        ->send();
                                }),
                            ])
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
            'edit' => EditOrder::route('/{record}/edit'),
            'view' => ViewOrder::route('/{record}'),
        ];
    }
}


