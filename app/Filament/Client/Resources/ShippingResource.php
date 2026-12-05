<?php

namespace App\Filament\Client\Resources;


use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Components\Grid;
use Filament\Actions\ViewAction;
use Filament\Actions\BulkActionGroup;
use App\Filament\Client\Resources\ShippingResource\Pages\ListShippings;
use App\Filament\Client\Resources\ShippingResource\Pages\CreateShipping;
use App\Filament\Client\Resources\ShippingResource\Pages\EditShipping;
use Filament\Forms;
use App\Models\User;
use Filament\Tables;
use App\Models\Order;
use App\Models\Client;
use App\Models\Product;
use App\Models\Shipping;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Model;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Illuminate\Database\Eloquent\Builder;
use Filament\Forms\Components\CheckboxList;
use PhpOffice\PhpSpreadsheet\RichText\RichText;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Client\Resources\ShippingResource\Pages;
use App\Filament\Admin\Resources\ShippingResource\RelationManagers;
use App\Filament\Admin\Resources\ShippingResource\Pages\ViewShipping;

class ShippingResource extends Resource
{
    protected static ?string $model = Shipping::class;
    protected static ?int $sort = 6;

    protected static string | \BackedEnum | null $navigationIcon = 'icon-shipping';
    public  static function getNavigationGroup():string
    {
            return trans('dash.requests_area');
    }
    public static function canCreate():bool
    {
        return false;
    }
    public static function canEdit(Model $record):bool
    {
        return false;
    }
    public static function getNavigationBadge(): ?string
    {
       return    Shipping::whereHas('order',function($query){
                              $query->whereClientId(request()->user()?->client?->id);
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
                    Select::make('user_id')->label(trans_choice('dash.client', 1))  
                    ->options(User::with('user')->whereIsAdmin(false)->pluck('name','id'))
                    ->searchable()
                    ->required()
                    ->live()
                    ->columnSpanFull(),
                    TextInput::make('tracking_number')->label(trans('dash.tracking_number')),
                    Select::make('order_id')->label(trans_choice('dash.order',1))
                    ->options(fn(Get $get)=> Order::whereClientId(Client::whereUserId($get('user_id'))?->first()?->id)->pluck('name','id'))
                    ->afterStateUpdated(function (Set $set,?string $state,Get $get) {
                        // $products = Product::whereOrderId(intval($state))->select('name','id')->get()->toArray();

                        // $set('containers.products',$products);
                    })
                    ->required()
                    ->live()
                    ->columnSpanFull(),
                DatePicker::make('start_date')->label(trans('dash.start_date'))
                    ->required(),
                TextInput::make('delivery_duration')->label(trans('dash.delivery_duration'))
                    ->numeric()
                    ->required()
                    ->suffix(trans('dash.days')),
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
                
                
                Section::make('containers_details')
                    ->label(trans('dash.containers_details'))
                    ->schema([
                        Repeater::make('containers')
                            ->required()
                            ->schema([
                                Grid::make()
                                    ->columns(2)
                                    ->schema([
                                        TextInput::make('number')
                                            ->label(trans('dash.container_number'))
                                            ->required(),
                                        TextInput::make('load_weight')
                                            ->label(trans('dash.load_weight'))
                                            ->numeric()
                                            ->suffix(trans('dash.kg'))
                                            ->required(),
                                    ]),
                                CheckboxList::make('products')
                                    ->label(trans('dash.products'))
                                    ->options(function (Get $get) {
                                        // Gather all products already assigned in other containers
                                        $selectedProductIds = collect($get('../../containers'))
                                            ->pluck('products')
                                            ->flatten()
                                            ->filter()
                                            ->unique();
                
                                        // Filter products for the current order and exclude already selected ones
                                        return Product::whereOrderId(intval($get('../../order_id')))
                                            ->whereNotIn('id', $selectedProductIds)
                                            ->pluck('name', 'id');
                                    })
                                    ->reactive() // Ensures state changes trigger re-evaluation of options
                                    ->required(),
                            ])
                            ->minItems(1)
                            ->defaultItems(1)
                            ->cloneable()
                            ->reactive(), // Ensures the Repeater itself re-renders when state changes
                                ]),
                FileUpload::make('attachments')->label(trans('dash.attachments'))
                ->multiple()
                ->disk('s3')
                ->visibility('public')
                ->directory('shipping')
                ->columnSpanFull()
                ->preserveFilenames()
                ->required(),
                RichEditor::make('note')->label(trans('dash.note'))
                ->required()
                ->columnSpanFull(),
            ])
            ]);
    }

    public static function table(Table $table): Table
    {


        return $table
            ->query(Shipping::whereHas('order',function($query){
                $query->whereClientId(request()->user()?->client?->id);
             }))
            ->columns([
                TextColumn::make('id')->label(trans_choice('dash.id',1))
                ->formatStateUsing(fn(string $state,Shipping $shipping)=>"#TRSS".date('Y',strtotime($shipping->created_at)).$state)
                ->searchable()->sortable(),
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
                TextColumn::make('status')
                ->badge()
                ->color(fn (string $state): string => match ($state) {
                    'arrived' => 'success',
                    'on_way' => 'info',
                    'not_scheduled' => 'gray',
                }),
                TextColumn::make('created_at')->label(trans('dash.created_at'))->sortable()->date(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                // Tables\Actions\EditAction::make(),
                ViewAction::make(),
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
            //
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

