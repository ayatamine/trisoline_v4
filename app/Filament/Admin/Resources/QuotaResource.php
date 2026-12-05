<?php

namespace App\Filament\Admin\Resources;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Grid;
use Filament\Actions\ViewAction;
use Filament\Actions\DeleteAction;
use Exception;
use Filament\Actions\EditAction;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use App\Filament\Admin\Resources\QuotaResource\Pages\ListQuotas;
use App\Filament\Admin\Resources\QuotaResource\Pages\CreateQuota;
use App\Filament\Admin\Resources\QuotaResource\Pages\EditQuota;
use App\Filament\Admin\Resources\QuotaResource\Pages\ViewAdminQuota;
use Filament\Forms;
use App\Models\File;
use App\Models\User;
use Filament\Tables;
use App\Models\Quota;
use App\Models\Client;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Discussion;
use Filament\Tables\Table;
use Filament\Facades\Filament;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Resources\Resource;
use Illuminate\Support\Facades\DB;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\Radio;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Support\Enums\FontWeight;
use App\Mail\SendQuotationFileToClient;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ViewField;
use Filament\Notifications\Notification;
use pxlrbt\FilamentExcel\Columns\Column;
use Filament\Forms\Components\FileUpload;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ViewEntry;
use pxlrbt\FilamentExcel\Exports\ExcelExport;
use Filament\Infolists\Components\KeyValueEntry;
use App\Notifications\AdminUpdateQuotaNotification;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Admin\Resources\QuotaResource\Pages;
use pxlrbt\FilamentExcel\Actions\Tables\ExportBulkAction;
use App\Filament\Admin\Resources\QuotaResource\RelationManagers;

class QuotaResource extends Resource
{
    protected static ?string $model = Quota::class;
    public static function shouldRegisterNavigation():bool
    {
        return auth()->user()->can('view_any_quota') ;
    }
    public static function canCreate():bool
    {
        return auth()->user()->can('create_quota');
    }
    protected static string | \BackedEnum | null $navigationIcon = 'icon-quotations';
    public static  function getNavigationGroup():string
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
            return $query->where('moderated_by', $user->id);
        })->count();
    }
    public static function getNavigationBadgeColor(): ?string
    {
        return  "info";
    }
    public static function getModelLabel():string
    {
        return trans_choice('dash.quota',number: 1);
    }
    public static function getNavigationLabel():string
    {
        return trans_choice('dash.quota',number: 2);
    }

    public static function getPluralModelLabel():string
    {
        return trans_choice('dash.quota',2);
    }
public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
        
        ->components([
            Section::make(trans('dash.quota_info'))
            ->label(trans('dash.quota_info'))
            ->schema(components: [
            Toggle::make('is_new_client')
                ->label(trans('dash.is_new_client'))
                ->live()
                ->hiddenOn('edit')
                ->afterStateUpdated(function (Set $set,?string $state,Get $get) {
                    if($state == true)
                    {
                         $set('products',[]);
                    }
                 }),
            Select::make('user_id')->label(trans_choice('dash.client',1))
                ->options(User::with('user')->whereIsAdmin(false)->pluck('name','id'))
                ->searchable()
                ->visible(condition: fn(Get $get)=>$get('is_new_client') ==false)
                ->columnSpanFull()
                ->live()
                ->afterStateUpdated(function (Set $set,?string $state,Get $get) {
                   $client = Client::whereUserId(intval($state))->firstOrFail();
                    $set('business_name',$client?->user?->name);
                    $set('country',$client?->country);
                    $set('full_address',$client?->full_address);
                    $set('legal_representative_name',$client?->legal_representative_name);
                    $set('phone_number',$client?->phone_number);
                    $set('commercial_register_number',$client?->commercial_register_number);
                    $set('tax_number',$client?->tax_number);
                }),
            TextInput::make('business_name')
                ->label(trans('dash.business_name'))
                ->required(),
           
            Select::make('country')->label(trans('dash.country'))
                ->required()
                ->searchable()
                ->options(function () {
                        $countries =get_countries();
              
                        $necountries=[];
                        foreach($countries as $i=>$c)
                        {
                            $necountries [$c[1]] = $c[0];
                        }
                        return $necountries;
        
                }),
            TextInput::make('legal_representative_name')
                ->label(trans('dash.legal_representative_name'))
                ->visible(condition: fn(Get $get)=>$get('is_new_client') ==true)
                ->required(),
            TextInput::make('full_address')
                ->label(trans('dash.full_address'))
                ->required(),
            TextInput::make('email')
                ->label(trans('dash.email'))
                ->email()
                ->visible(condition: fn(Get $get)=>$get('is_new_client') ==true),
            TextInput::make('phone_number')
                ->label(trans('dash.phone_number'))
                ->tel()
                ->maxLength(14)
                ->required(),
            TextInput::make('commercial_register_number')
                ->label(trans('dash.commercial_register_number')),
            TextInput::make('tax_number')
                ->label(trans('dash.tax_number')),
            Grid::make()
                ->columns(3)
                ->schema([
                    TextInput::make('available_budget')
                    ->numeric()
                    ->columnSpan(2)
                    ->label(trans('dash.available_budget')),
                    Select::make('currency')->label(trans_choice('dash.currency',1))
                    ->default('USD')
                    ->selectablePlaceholder(false)
                    ->options(['USD'=>'USD','EUR'=>'EUR','SAR'=>'SAR','CNY'=>'CNY']),
                ]),

            Select::make('service_type')
                ->label(trans('dash.service_type'))
                ->options([
                    'trade'=>trans('dash.trade'),
                    'real_estate'=>trans('dash.real_estate')
                ])
                ->default('trade')
                ->required(),
            Checkbox::make('is_customs_clearance_available'),
            
            // Select::make(name: 'currency_id')
            //     ->label(trans('dash.currency'))
            //     ->options([])
            //     ->preload()
            //     ->required(),
            // ]),
            Section::make('quotaProducts')
            ->label(trans('dash.products'))
            ->schema([
                
                    Repeater::make('products')
                     ->required()
                     ->schema([
                        Grid::make()
                        ->columns(4)
                        ->schema([
                        TextInput::make('name')
                            ->label(trans('dash.name'))
                            ->visible(condition: fn(Get $get)=>$get('../../is_new_client') ==true)
                            ->required(),
                        Select::make('id')
                            ->label(trans('dash.product'))
                            ->options(function($get) {
                                
                                $userId = $get('../../user_id');
                                $clientId = Client::whereUserId($userId)?->first()?->id;
                                return Product::whereClientId($clientId)->pluck('name', 'id');
                            })
                            ->live()
                            ->required()
                            ->visible(condition: fn(Get $get)=>$get('../../is_new_client') ==false)
                            ->afterStateUpdated(function (Set $set,?string $state,Get $get) {
                            
                                // array_push($selected,$state);
                                $product = Product::find(intval($state));
                                if(isset($product))
                                {
                                    $set('quantity',$product->quantity);
                                    $set('expected_price',$product->price );
                                    $set('total',floatVal($get('quantity')) * floatVal($get('expected_price')));
                                }else
                                {
                                    $set('quantity',0);
                                    $set('expected_price',0);
                                    $set('total',0);
                                }
                               
                            }),
                        TextInput::make('expected_price')
                            ->label(trans('dash.expected_price'))
                            ->numeric()
                            ->columnSpan(1)
                            ->live(onBlur:true)
                            ->afterStateUpdated(callback: fn (Set $set,$state, callable $get) =>   $set('total',floatVal($get('quantity')) * floatVal($state)))
                            ->required(),
                        TextInput::make('quantity')
                            ->label(trans('dash.qte'))
                            ->numeric()
                            ->columnSpan(1)
                            ->live(onBlur:true)
                            ->afterStateUpdated(callback: fn (Set $set,$state, callable $get) =>   $set('total',floatVal($get('expected_price')) * floatVal($state)))
                            ->required(),
                        TextInput::make('total')
                            ->label(trans('dash.total'))
                            ->disabled()
                            ->dehydrated(false)
                            ->numeric()  ,
                        FileUpload::make(name: 'images')
                            ->label(trans('dash.image'))
                            ->visible(condition: fn(Get $get)=>$get('../../is_new_client') ==true)
                            ->image()
                            ->multiple()
                            ->directory('products')
                            ->columnSpanFull()
                        ]),
                        Textarea::make('description')
                            ->label(trans('dash.note'))
                            ->visible(condition: fn(Get $get)=>$get('../../is_new_client') ==true)
                            ->columnSpanFull(), 
                    ])
                    ->minItems(1)
                    ->defaultItems(1)
                    ->cloneable(),
                    
            ]),
            Repeater::make('containers')
            ->required()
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
                        )
                        ->required(),
                        TextInput::make('count')
                            ->label(trans('dash.containers_count'))
                            ->numeric()
                            ->required(),
                    ])
            ]),
            // ViewField::make('accept_contact')
            //     ->required()
            //     ->view('forms.components.contract-condition')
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
            ->columns([
                TextColumn::make('client_id')->label(trans_choice('dash.client',1))
                    ->formatStateUsing(fn(Quota $quota):string => $quota->client?->user?->name ?? '/' )
                    ->sortable(),
                TextColumn::make('id')->label(trans_choice('dash.id',1))
                ->formatStateUsing(fn(string $state,Quota $quota)=>"#TRSQ".date('Y',strtotime($quota->created_at)).$state)
                ->searchable()->sortable(),
                TextColumn::make('business_name')->label(trans_choice('dash.name',1))->sortable()->searchable(),
                // TextColumn::make('legal_representative_name')->label(trans_choice('dash.legal_representative_name',1))->sortable()->searchable(),
                TextColumn::make('country')->label(trans('dash.country'))->searchable()->sortable()->searchable(),
                TextColumn::make('full_address')->label(trans('dash.address'))->searchable()->limit(50)->sortable()->searchable(),
                TextColumn::make('available_budget')->label(trans('dash.available_budget'))->searchable(),
                TextColumn::make('currency')->label(trans_choice('dash.currency',1))->searchable(),
                TextColumn::make('service_type')->label(trans('dash.service_type'))
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                            'trade' => 'primary',
                                            'real_estate' => 'warning',
                            })
                            ->formatStateUsing(fn(string $state)=> trans("dash.$state")),
                TextColumn::make('status')->label(trans('dash.status'))
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                            'processing' => 'primary',
                                            'pending' => 'warning',
                                            'processed' => 'success',
                                            'rejected' => 'danger',
                            })
                            ->formatStateUsing(fn(string $state)=> trans("dash.$state")),
                TextColumn::make('created_at')->label(trans('dash.created_at'))->date()->sortable(),
            ])
            ->filters([
                Filter::make('type')
                    ->label(trans('dash.type'))
                    ->form([
                        Select::make('type')->label(trans('dash.type'))
                        ->options([
                            'guest' => trans('dash.guest'),
                            'client' => trans('dash.client')
                        ]),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['type'] == "guest",
                                fn (Builder $query, $d): Builder => $query->whereNull('client_id')
                            )
                            ->when(
                                $data['type'] =="client",
                                fn (Builder $query, $to): Builder => $query->whereNotNull('client_id')
                            );
                    }),
                SelectFilter::make('status')->label(trans('dash.status'))->options([
                    'pending' => trans('dash.pending'),
                    'processing' => trans('dash.processing'),
                    'processed' => trans('dash.processed'),
                    'rejected' => trans('dash.rejected')
                ]),
                 
                Filter::make('available_budget')
                    ->form([
                        TextInput::make('from')->label(trans('dash.budget_from'))->numeric(),
                        TextInput::make('to')->label(trans('dash.budget_to'))->numeric(),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['from'],
                                fn (Builder $query, $from): Builder => $query->whereBetween('available_budget', [$from,100000000000000]),
                            )
                            ->when(
                                $data['to'],
                                fn (Builder $query, $to): Builder => $query->whereBetween('available_budget', [0, $to]),
                            );
                    }),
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
                ViewAction::make()->visible(auth()->user()->hasRole('order_manager') || auth()->user()->can('view_quota')),
                DeleteAction::make()
                ->visible(fn(Quota $quota)=> auth()->user()->hasRole('order_manager') || (!in_array($quota->status,['processed','rejected'])))
                ->action(function (array $data,Quota $record): void {
                    try
                    {
                      DB::beginTransaction();
                      //delete attached products
                      $record->products()->delete();
                      $record->discussion?->delete();
                      $record->delete();
                      DB::commit();
                      Notification::make()
                      ->title(trans('dash.deleted_successfully'))
                      ->icon('heroicon-o-document-text')
                      ->iconColor('danger')
                      ->send();
                      
                    }
                    catch(Exception $ex)
                    {
                      DB::rollBack();
                      throw $ex;
                    }
                  }),
                EditAction::make()
                ->visible(fn(Quota $quota)=> auth()->user()->can('update_quota') || (!in_array($quota->status,['processed','rejected']))),
                Action::make('updateStatus')
                ->closeModalByClickingAway(false)
                ->visible(auth()->user()->hasRole('order_manager') || auth()->user()->can('update_status_quota'))
                ->label(trans('dash.updateStatus'))
                ->schema([
                    Select::make('status')
                            ->label(trans('dash.status'))
                            ->options([
                                'processing' => trans('dash.processing'),
                                'processed' => trans('dash.processed'),
                                'rejected' => trans('dash.rejected')
                            ])
                ])
                ->action(function (array $data,Quota $record): void {
                  try
                  {
                    DB::beginTransaction();
                    if($data['status'] == "processing") 
                    {
                        if(!$record->discussion && ($record->client_id !== 0)) $record->discussion()->create(['discussable_type'=>Quota::class,'discussable_id'=>$record->id,'is_open'=>1]);
                        $data['rejected_at'] = null;
                        $data['processed_at'] = null;
                        $data['processing_at'] = now();
                        $record?->client?->user?->notify( new AdminUpdateQuotaNotification($record,'processing'));
                        $record?->client?->user?->notify( new \App\Notifications\Imediate\AdminUpdateQuotaNotification($record,'processing'));
                    }
                    if($data['status'] == "processed") 
                    {
                        $data['processed_at'] = now();
                        if($record->discussion) $record->discussion->update(['is_open'=>false]) ;
                        $record?->client?->user?->notify( new AdminUpdateQuotaNotification($record,'processed'));
                        $record?->client?->user?->notify( new \App\Notifications\Imediate\AdminUpdateQuotaNotification($record,'processed'));
                    }
                    if($data['status'] == "rejected") {
                        $data['processing_at'] = null;
                        $data['processed_at'] = null;
                        $data['rejected_at'] = now();
                    }
                    $record->update($data);
                    DB::commit();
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
                // Tables\Actions\EditAction::make()->visible(fn(Quota $quota) =>$quota->status == 'pending'),
            ])
            ->toolbarActions([
                ExportBulkAction::make()->exports([
                    ExcelExport::make()->withColumns([
                        Column::make('business_name'),
                        Column::make('legal_representative_name'),
                        Column::make('country'),
                        Column::make('full_address'),
                        Column::make('phone_number'),
                        Column::make('email'),
                        Column::make('commercial_register_number'),
                        Column::make('tax_number'),
                        Column::make('available_budget'),
                        Column::make('currency'),
                        Column::make('available_budget'),
                        Column::make('service_type'),
                        Column::make('status'),
                        Column::make('client.user.name')->heading('Client Name'),

                        Column::make('processing_at'),
                        Column::make('processed_at'),
                        Column::make('expected_delivery_date'),
                        Column::make('real_delivery_date'),
                        Column::make('containers')->formatStateUsing(function ($state) {
                            $concat=[];
                           foreach($state as $k=>$co)
                           {
                                array_push($concat,"$k : $co");
                           }
                           return $concat;
                        }),
                    
                    ])->askForFilename(),

                ]),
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
                    Section::make(trans('dash.quota_info'))
                        ->headerActions([
                            Action::make('delete')
                            ->color('danger')
                            ->label(trans('dash.delete'))
                            ->requiresConfirmation()
                            ->visible(fn(Quota $quota)=> in_array($quota->status,['pending','processing','rejected'])  && auth()->user()->can('delete_quota'))
                            ->action(function (Quota $quota) {

                                try
                                {
                                    DB::beginTransaction();

                                    $quota->products()->delete();
                                    $quota->discussion?->delete();
                                    $quota->delete();
                                    
                                    DB::commit();
                                    Notification::make()
                                    ->title(trans('dash.deleted_successfully'))
                                    ->color('danger')
                                    ->send();
                                    return redirect()->route('filament.admin.resources.quotas.index');
                                }
                                catch(Exception $ex)
                                {
                                    DB::rollBack();
                                    Notification::make()
                                    ->title($ex->getMessage())
                                    ->icon('heroicon-o-document-text')
                                    ->iconColor('danger')
                                    ->send();
                                }
                            }),
                            Action::make('edit')
                            ->label(trans('dash.edit'))
                            ->url(fn(Quota $record) =>route('filament.admin.resources.quotas.edit',['record'=>$record->id]))
                            ->visible(fn(Quota $quota)=> auth()->user()->can('update_quota') || (!in_array($quota->status,['processed','rejected']))),
                            Action::make('print_quota')
                            ->icon('icon-print')
                            ->color('success')
                            ->label(trans('dash.print_quota'))
                            ->visible(fn(Quota $quota)=> in_array($quota->status,['processing','processed'])  && auth()->user()->can('print_quota'))
                            ->url(fn(Quota $record) =>route('print_pdf',['type'=> 'quota','id'=> $record->id])),
                            Action::make('send_quota_to_client')
                            ->icon('icon-send_mail')
                            ->color('primary')
                            ->label(trans('dash.send_quota_to_client'))
                            ->visible(fn(Quota $quota)=> in_array($quota->status,['processing','processed'])  && auth()->user()->can('send_to_client_quota'))
                            ->action(function (Quota $quota) {

                                try
                                {
                                    Mail::to([isset($quota->email) ? $quota->email : $quota->client?->user?->email])->send(new SendQuotationFileToClient($quota));
                                    
                                    Notification::make()
                                    ->title(trans('dash.quota_sent_successfully'))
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
                            Action::make('start_processing')
                            ->icon('icon-update')
                            ->color('success')
                            ->label(trans('dash.start_processing_quota'))
                            ->visible(fn(Quota $quota)=> in_array($quota->status,['pending'] ) && $quota->was_added_by_client == true  && auth()->user()->can('update_status_quota'))
                            ->requiresConfirmation()
                            ->action(function (Quota $quota) {
                                
                                try
                                {
                                    $quota->update(['processing_at'=>now(),'status'=>"processing"]);
                                    if(!$quota->discussion && ($quota->client_id !== 0)) $quota->discussion()->create(['discussable_type'=>Quota::class,'discussable_id'=>$quota->id,'is_open'=>1]);
                                    $quota?->client?->user?->notify( new \App\Notifications\Imediate\AdminUpdateQuotaNotification($quota,'processing'));
                                    $quota?->client?->user?->notify( new AdminUpdateQuotaNotification($quota,'processing'));
                                    $quota?->client?->user?->notify(
                                        Notification::make()
                                            ->title(trans('dash.admin_start_processing_quota'))
                                            ->actions([
                                                Action::make('view')
                                                    ->button()
                                                    ->url(route('filament.client.resources.quotas.view',['record'=>$quota->id])),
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
                                    
                                    Notification::make()
                                    ->title($ex->getMessage())
                                    ->icon('heroicon-o-document-text')
                                    ->iconColor('danger')
                                    ->send();
                                }
                            }),
                            Action::make('send_quota_to_client')
                            ->icon('icon-send_mail')
                            ->color('primary')
                            ->label(trans('dash.send_quota_to_client'))
                            ->visible(fn(Quota $quota)=> in_array($quota->status,['processing','processed'])  && auth()->user()->can('send_to_client_quota'))
                            ->action(function (Quota $quota) {

                                try
                                {
                                    
                                    Mail::to([isset($quota->email) ? $quota->email : $quota->client?->user?->email])->send(new SendQuotationFileToClient($quota));
                                    
                                    Notification::make()
                                    ->title(trans('dash.status_updated_successfully'))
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
                            ViewEntry::make('record_details')->hiddenLabel()->view('infolists.components.view-quotas-details'),
                        ]),
                    Section::make(trans('dash.products_info'))
                        ->id('products_info-section')
                        ->schema([
                                
                                ViewEntry::make('products')->label(trans('dash.products_info'))->view('infolists.components.view-product'),
                    
                        ]),
                    Section::make(trans('dash.status'))
                            ->id('status-section')
                            ->schema([
                                    
                                    ViewEntry::make('status')->label(trans('dash.quota_status'))->view('infolists.components.view-quota-status'),
                        
                            ]),
                    Section::make(trans('dash.files'))
                            ->id('files-section')
                            ->schema([
                                    
                                    ViewEntry::make('attached_files')->label(trans('dash.files'))->view('infolists.components.view-quota-files'),
                        
                            ])
                            ->headerActions([
                                Action::make('add_files')
                                ->color('info')
                                ->closeModalByClickingAway(false)
                                ->label(trans('dash.add_files'))
                                ->schema([
                                    FileUpload::make('files')
                                        ->label(trans('dash.files'))
                                        ->directory('quotas')
                                        ->multiple()
                                        ->preserveFileNames()
                                ])
                                ->action(function (array $data,Quota $record) {
          
                                    if($data['files'])
                                    {
                                            foreach($data['files'] as $file)
                                            {
                                                $albumFile = new File();
                                                $albumFile->fileable_id = $record->id;
                                                $albumFile->fileable_type = Quota::class;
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
                                // Action::make('transform_to_Quota')
                                // ->label(trans('dash.transform_to_Quota'))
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
                    Section::make(trans('dash.quota_discussion'))
                            ->id('discussion-section')
                            ->schema([
                                    
                                    ViewEntry::make('discussion')->label(trans('dash.quota_discussion'))->view('infolists.components.view-quota-discussion')
                                    // ->registerActions([
                                    //     Action::make('closeDiscussion')
                                    //         ->label(trans('dash.close_discussion'))
                                    //         ->requiresConfirmation()
                                    //         ->action(function (Quota $record) {
                                    //             if(!$record->discussion)
                                    //             {
                                    //                 $discussion = Discussion::create([
                                    //                     'discussable_id' =>$record->id,
                                    //                     'discussable_type' =>Quota::class,
                                    //                 ]);
                                    //             }
                                    //             $record->discussion->update(['is_open'=>false]);
                                    //             Notification::make()
                                    //             ->title(trans('dash.discussion_closed_successfully'))
                                    //             ->icon('heroicon-o-document-text')
                                    //             ->iconColor('success')
                                    //             ->send();
                                    //         }),
                                    //     Action::make('reopenDiscussion')
                                    //         ->label(trans('dash.reopen_discussion'))
                                    //         ->requiresConfirmation()
                                    //         ->action(function (Quota $record) {
                                    //             $record->discussion->update(['is_open'=>true]);
                                    //              if(!$record->discussion)
                                    //             {
                                    //                 $discussion = Discussion::create([
                                    //                     'discussable_id' =>$record->id,
                                    //                     'discussable_type' =>Quota::class,
                                    //                 ]);
                                    //             }
                                    //             Notification::make()
                                    //             ->title(trans('dash.discussion_reopened_successfully'))
                                    //             ->icon('heroicon-o-document-text')
                                    //             ->iconColor('success')
                                    //             ->send();
                                    //         }),
                                    // ])

                        
                            ])
                            ->visible(fn(Quota $quota)=> $quota->client)
                            ->headerActions([
                                Action::make('reopen_discussion')
                                ->color('primary')
                                ->label(trans('dash.reopen_discussion'))
                                ->requiresConfirmation()
                                ->visible(fn(Quota $Quota)=>$Quota?->discussion?->is_open == false && !$Quota?->order && (auth()->user()->hasRole('order_manager') || auth()->user()->can('manage_discussion_quota')))
                                ->action(function (array $data,Quota $record) {
          
                                    if(!$record->discussion)
                                    {
                                        $discussion = Discussion::create([
                                            'discussable_id' =>$record->id,
                                            'discussable_type' =>Quota::class,
                                        ]);
                                    }
                                     $record?->discussion?->update(['is_open'=>true]);
                                     Notification::make()
                                        ->title(trans('dash.discussion_reopened_successfully'))
                                        ->color('success')
                                        ->send();
                                }),
                                Action::make('close_discussion')
                                ->color('danger')
                                ->label(trans('dash.close_discussion'))
                                ->requiresConfirmation()
                                ->visible(fn(Quota $Quota)=>$Quota?->discussion?->is_open == true && !$Quota?->order && (auth()->user()->hasRole('order_manager') || auth()->user()->can('manage_discussion_quota')))
                                ->action(function (array $data,Quota $record) {
                                    if(!$record->discussion)
                                    {
                                        $discussion = Discussion::create([
                                            'discussable_id' =>$record->id,
                                            'discussable_type' =>Quota::class,
                                        ]);
                                    }
                                    $record?->discussion?->update(['is_open'=>false]);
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
            'index' => ListQuotas::route('/'),
            'create' => CreateQuota::route('/create'),
            'edit' => EditQuota::route('/{record}/edit'),
            'view' => ViewAdminQuota::route('/{record}'),
        ];
    }
}

