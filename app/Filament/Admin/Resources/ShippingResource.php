<?php

namespace App\Filament\Admin\Resources;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\BulkActionGroup;
use App\Filament\Admin\Resources\ShippingResource\Pages\ListShippings;
use App\Filament\Admin\Resources\ShippingResource\Pages\CreateShipping;
use App\Filament\Admin\Resources\ShippingResource\Pages\EditShipping;
use App\Filament\Admin\Resources\ShippingResource\Pages\ViewShipping;
use Closure;
use Carbon\Carbon;
use Filament\Forms;
use App\Models\User;
use Filament\Tables;
use App\Models\Order;
use App\Models\Client;
use App\Models\Product;
use App\Models\Shipping;
use Filament\Tables\Table;
use Filament\Facades\Filament;
use Filament\Resources\Resource;
use Illuminate\Support\HtmlString;
use Filament\Forms\Components\Grid;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Illuminate\Database\Eloquent\Builder;
use Filament\Forms\Components\CheckboxList;
use PhpOffice\PhpSpreadsheet\RichText\RichText;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Admin\Resources\ShippingResource\Pages;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use App\Filament\Admin\Resources\ShippingResource\RelationManagers;
use App\Filament\Admin\Resources\ShippingResource\RelationManagers\ContainersRelationManager;

class ShippingResource extends Resource
{
    protected static ?string $model = Shipping::class;
    protected static ?int $sort = 6;

    protected static string | \BackedEnum | null $navigationIcon = 'icon-shipping';
    public static function shouldRegisterNavigation():bool
    {
        return auth()->user()->can('view_any_shipping'); 
    }
    public static function canCreate():bool
    {
        return auth()->user()->can('create_shipping'); 
    }
    public  static function getNavigationGroup():string
    {
            return trans('dash.clients_area');
    }
    public static function getNavigationBadge(): ?string
    {
        $user = Filament::auth()->user();
                
        if (!$user || $user->hasAnyRole(['super-admin', 'super_admin'])) {
            return Shipping::count();
        }
        
        return Shipping::whereHas('order',function (Builder $query) use ($user) {
            return $query->whereHas('client',function (Builder $query) use ($user) {
                if(auth()->user()->hasAnyRole(['super-admin', 'super_admin'])) return $query;
                return $query->where('moderated_by', $user->id);
            });
        })->count();
    }
    public static function getNavigationBadgeColor(): ?string
    {
        return  "warning";
    }
    public static function getModelLabel():string
    {
        return trans_choice('dash.shipping',number: 1);
    }
    public static function getNavigationLabel():string
    {
        return trans_choice('dash.shipping',number: 2);
    }

    public static function getPluralModelLabel():string
    {
        return trans_choice('dash.shipping',2);
    }
public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make(trans(''))
                ->columns(2)
                ->label(trans('dash.shipping_info'))
                ->schema([
                    Select::make( 'user_id')->label(trans_choice('dash.client',1))
                    ->options(User::with('user')->whereHas('client',function($query){
                        if(auth()->user()->hasAnyRole(['super-admin', 'super_admin'])) return $query;
                        return $query->whereModeratedBy(auth()->user()->id);
                })->pluck('name','id'))
                    ->searchable()
                    ->required()
                    ->live()
                    ->columnSpanFull(),
                    
                    Select::make('order_id')->label(trans_choice('dash.order',1))
                       ->relationship(
                            name: 'order',
                            titleAttribute: 'name',
                            modifyQueryUsing: fn (Builder $query, Get $get) => $query
                                // ->whereDoesntHave('shipping')
                                ->where('client_id', Client::whereUserId($get('user_id'))?->first()?->id)
                        )
                    // ->afterStateUpdated(function (Set $set,?string $state,Get $get) {
                        // $products = Product::whereOrderId(intval($state))->select('name','id')->get()->toArray();
                        // $set('containers.products',$products);
                    // })
                    ->required()
                    ->live()
                    ->columnSpanFull(),
                TextInput::make('tracking_number')->label(trans('dash.tracking_number'))
                    ->required(),
                    DatePicker::make('start_date')
                    ->label(trans('dash.start_date'))
                    ->default(now())
                    ->live()
                    ->afterStateUpdated(function (Get $get, Set $set, ?string $state) {
                        // Calculate duration when start date changes
                        if ($get('arrival_date') && $state) {
                            $start = Carbon::parse($state);
                            $arrival = Carbon::parse($get('arrival_date'));
                            $set('delivery_duration', max(0, $arrival->diffInDays($start)));
                        }
                    })
                    ->required(),
                
                DatePicker::make('arrival_date')
                    ->label(trans('dash.arrival_date'))
                    ->live()
                    ->afterStateUpdated(function (Get $get, Set $set, ?string $state) {
                        // Calculate duration when arrival date changes
                        if ($get('start_date') && $state) {
                            $start = Carbon::parse($get('start_date'));
                            $arrival = Carbon::parse($state);
                            $set('delivery_duration', max(0, $arrival->diffInDays($start)));
                        }
                    })
                    ->rules([
                        function (Get $get) {
                            return function (string $attribute, $value, Closure $fail) use ($get) {
                                if ($get('start_date') && $value < $get('start_date')) {
                                    $fail(trans('dash.arrival_date_must_be_after_start_date'));
                                }
                            };
                        },
                    ])
                    ->required(),
                
                TextInput::make('delivery_duration')
                    ->label(trans('dash.delivery_duration'))
                    ->numeric()
                    ->readOnly() // Make it read-only if it's calculated automatically
                    ->required()
                    ->suffix(trans_choice('dash.day', 2)),
                Select::make('departure_port')->label(trans('dash.departure_port'))
                    ->options([
                        'Shanghai Port'=>'Shanghai Port',
                        'Ningbo Zhoushan Port'=>'Ningbo Zhoushan Port',
                        'Shenzhen Port (Guangdong)'=>'Shenzhen Port (Guangdong)',
                        'Qingdao Port'=>'Qingdao Port',
                        'Guangzhou Port'=>'Guangzhou Port',
                        'Tianjin Port'=>'Tianjin Port',
                        'Xiamen Port (Fujin)'=>'Xiamen Port (Fujin)',
                        'Beibuwan Port (Guangxi)'=>'Beibuwan Port (Guangxi)',
                        'Rizhao Port (Shandong)'=>'Rizhao Port (Shandong)',
                        'Lianyungang Port (Jiangsu)'=>'Lianyungang Port (Jiangsu)',
                    ]),
                TextInput::make('arrival_port')->label(trans('dash.arrival_port'))
                    ->required(),
                
                
                    // Section::make('containers_details')
                    // ->label(trans('dash.containers_details'))
                    // ->schema([
                    //     Repeater::make('containers')
                    //         ->required()
                    //         ->schema([
                    //             Grid::make()
                    //                 ->columns(2)
                    //                 ->schema([
                    //                     TextInput::make('number')
                    //                         ->label(trans('dash.container_number'))
                    //                         ->required(),
                    //                     TextInput::make('load_weight')
                    //                         ->label(trans('dash.load_weight'))
                    //                         ->numeric()
                    //                         ->suffix(trans('dash.kg'))
                    //                         ->required(),
                    //                 ]),
                    //             CheckboxList::make('products')
                    //                 ->label(trans('dash.products'))
                    //                 ->options(function (Get $get) {
                    //                     // Gather all products already assigned in other containers
                    //                     $selectedProductIds = collect($get('../../containers'))
                    //                         ->pluck('products')
                    //                         ->flatten()
                    //                         ->filter()
                    //                         ->unique();
                
                    //                     // Filter products for the current order and exclude already selected ones
                    //                     return Product::whereOrderId(intval($get('../../order_id')))
                    //                         ->whereNotIn('id', $selectedProductIds)
                    //                         ->pluck('name', 'id');
                    //                 })
                    //                 ->reactive() // Ensures state changes trigger re-evaluation of options
                    //                 ->required(),
                    //         ])
                    //         ->minItems(1)
                    //         ->defaultItems(1)
                    //         ->cloneable()
                    //         ->reactive(), // Ensures the Repeater itself re-renders when state changes
                    //             ]),
                FileUpload::make('attachments')->label(trans('dash.attachments'))
                    ->multiple()
                    // ////->optimize('webp')
                    ->directory('shipping')
                    ->columnSpanFull()
                    ->preserveFilenames(),
                Textarea::make('note')->label(trans('dash.note'))
                ->columnSpanFull(),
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
                
                return $query->whereHas('order',function (Builder $query) use ($user) {
                    return $query->whereHas('client',function (Builder $query) use ($user) {
                        return $query->where('moderated_by', $user->id);
                    });
                });
            })
            ->columns([
               
                TextColumn::make('id')->label(trans_choice('dash.id',1))
                ->formatStateUsing(fn(string $state,Shipping $shipping)=>"#TRSS".date('Y',strtotime($shipping->created_at)).$state)
                ->searchable()->sortable(),
                TextColumn::make('user_id')->label(trans_choice('dash.client',1))
                ->state(fn(Shipping $shipping)=> $shipping?->order?->client?->user?->name ?? "/"),
                TextColumn::make('tracking_number')->label(trans('dash.tracking_number'))->sortable()->searchable(),
                TextColumn::make('start_date')->label(trans('dash.start_date'))->date()->sortable()->searchable(),
                TextColumn::make('arrival_date')->label(trans('dash.arrival_date'))->date()->sortable()->searchable(),
                TextColumn::make('delivery_duration_days')
                ->label(trans('dash.delivery_duration'))
                ->formatStateUsing(function ($state) {
                    return $state 
                        ? $state . ' ' . trans_choice('dash.day', $state)
                        : trans('dash.not_available');
                }),
                TextColumn::make('departure_port')->label(trans('dash.departure_port'))->sortable()->searchable(),
                TextColumn::make('arrival_port')->label(trans('dash.arrival_port'))->sortable()->searchable(),
                TextColumn::make('note')->label(trans('dash.note'))
                ->formatStateUsing(fn(string $state)=>new HtmlString($state))
                ->limit(50)->sortable()->searchable(),
                TextColumn::make('status')
                ->badge()
                ->color(fn (string $state): string => match ($state) {
                    'arrived' => 'success',
                    'on_way' => 'info',
                    'not_scheduled' => 'gray',
                }),
                TextColumn::make('created_at')->label(trans('dash.updated_at'))->sortable()->searchable(),
            ])
            ->filters([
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
                            fn (Builder $query): Builder => $query->whereHas('order.client.user', fn (Builder $query) => 
                                                        $query->where('id',$data['user_id'])
                            )
                        );
                }),
            ])
            ->deferFilters()
            ->recordActions([
                EditAction::make()
                ->visible(auth()->user()->hasRole('order_manager') || auth()->user()->can('update_shipping')),
                ViewAction::make()
                ->visible(auth()->user()->hasRole('order_manager') || auth()->user()->can('view_shipping')),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    // Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                
            ]);

    }
    public static function getRelations(): array
    {
        return [
            ContainersRelationManager::class
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListShippings::route('/'),
            'create' => CreateShipping::route('/create'),
            'edit' => EditShipping::route('/{record}/edit'),
            'view' => ViewShipping::route('/{record}'),
        ];
    }
}
