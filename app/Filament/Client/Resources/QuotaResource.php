<?php

namespace App\Filament\Client\Resources;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Actions\ViewAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\Action;
use App\Models\Setting;
use Exception;
use App\Filament\Client\Resources\QuotaResource\Pages\ListQuotas;
use App\Filament\Client\Resources\QuotaResource\Pages\CreateQuota;
use App\Filament\Client\Resources\QuotaResource\Pages\EditQuota;
use App\Filament\Client\Resources\QuotaResource\Pages\ViewQuota;
use Filament\Forms;
use App\Models\File;
use App\Models\User;
use Filament\Tables;
use App\Models\Quota;
use App\Models\Product;
use App\Models\Discussion;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Illuminate\Support\Facades\DB;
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
use Filament\Forms\Components\FileUpload;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use App\Mail\Admin\ApprovedQuotationEmail;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ViewEntry;
use App\Notifications\ApprovedQuotaNotification;
use App\Notifications\RejectedQuotaNotification;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Client\Resources\QuotaResource\Pages;
use App\Filament\Client\Resources\QuotaResource\RelationManagers;

class QuotaResource extends Resource
{
    protected static ?string $model = Quota::class;

    protected static string | \BackedEnum | null $navigationIcon = 'icon-quotations';
    public  static function getNavigationGroup():string
    {
            return trans('dash.requests_area');
    }
    public static function canCreate(): bool
    {
        return false;
    }
    public static function getNavigationBadge(): ?string
    {
        return Quota::query()->whereClientId(request()->user()?->client?->id)->count();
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
            ->schema([
            TextInput::make('business_name')
                ->label(trans('dash.business_name'))
                ->required(),
            // TextInput::make('legal_representative_name')
            //     ->label(trans('dash.legal_representative_name'))
            //     ->required(),
            Select::make('country')->label(trans('dash.country'))
                ->required()
                ->searchable()
                ->default('Saudi Arabia')
                ->options(function () {
                    $countries =get_countries();
              
                    $necountries=[];
                    foreach($countries as $i=>$c)
                    {
                        $necountries [$c[0]] = $c[0];
                    }
                    return $necountries;
        
                }),
            TextInput::make('full_address')
                ->label(trans('dash.full_address'))
                ->required(),
            // TextInput::make('email')
            //     ->label(trans('dash.email'))
            //     ->email()
            //     ->required(),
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
                    // ->searchable()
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
            Toggle::make('type')
            ->label(trans('dash.new_products'))
            ->live()
            ->afterStateUpdated(function (Set $set,?string $state,Get $get) {
                if($state == true)
                {
                     $set('products',[]);
                }
                
             }),
            Section::make('quotaProducts')
            ->label(trans('dash.products'))
            ->schema([
                
                    Repeater::make('products')
                     ->required()
                     ->schema([
                        // Grid::make()
                        // ->columns(4)
                        // ->schema([
                        // TextInput::make('name')
                        //     ->label(trans('dash.name'))
                        //     ->columnSpan(2)
                        //     ->required(),
                        // TextInput::make('expected_price')
                        //     ->label(trans('dash.expected_price'))
                        //     ->numeric()
                        //     ->columnSpan(1)
                        //     ->required(),
                        // TextInput::make('quantity')
                        //     ->label(trans('dash.qte'))
                        //     ->numeric()
                        //     ->columnSpan(1)
                        //     ->required(),
                        // FileUpload::make(name: 'images')
                        //     ->label(trans('dash.image'))
                        //     ->image()
                        //     ->multiple()
                        //     ->directory('products')
                        //     ->columnSpanFull()
                        // ]),
                        // Textarea::make('description')
                        //     ->label(trans('dash.note'))
                        //     ->columnSpanFull(), 
                        Grid::make()
                        ->columns(4)
                        ->schema([
                        TextInput::make('name')
                            ->label(trans('dash.name'))
                            ->visible(condition: fn(Get $get)=>$get('../../type') ==true)
                            ->required(),
                        Select::make('id')
                            ->label(trans('dash.product'))
                            ->options(function($get) {
                                
                                return Product::whereClientId(auth()->user()->client->id)->pluck('name', 'id');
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
                            ->disabled(condition: fn(Get $get)=>$get('../../type') ==false)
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
                            ->visible(condition: fn(Get $get)=>$get('../../type') ==true)
                            ->disk('s3')
                            ->visibility('public')
                            ->image()
                            ->multiple()
                            ->directory('products')
                            // ->optimize('webp')
                            ->columnSpanFull(),
                        Textarea::make('description')
                            ->label(trans('dash.note'))
                            ->visible(condition: fn(Get $get)=>$get('../../type') ==true)
                            ->columnSpanFull()
                        ]),
                        
                    ])
                    ->minItems(1)
                    ->defaultItems(1)
                    ->cloneable(),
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
            ->query(Quota::query()->whereClientId(request()->user()?->client?->id))
            ->columns([
                TextColumn::make('id')->label(trans_choice('dash.id',1))
                ->formatStateUsing(fn(string $state,Quota $quota)=>"TRQ".date('Y',strtotime($quota->created_at)).$state)
                ->searchable()->sortable(),
                TextColumn::make('business_name')->label(trans_choice('dash.name',1))->sortable()->searchable(),
                // TextColumn::make('legal_representative_name')->label(trans_choice('dash.legal_representative_name',1))->sortable()->searchable(),
                TextColumn::make('country')->label(trans('dash.country'))->searchable()->sortable()->searchable(),
                TextColumn::make('full_address')->label(trans('dash.address'))->searchable()->limit(50)->sortable()->searchable(),
                TextColumn::make('available_budget')->label(trans('dash.available_budget'))->searchable()->limit(50)->sortable(),
                TextColumn::make('currency')->label(trans_choice('dash.currency',1))->searchable()->limit(50)->sortable(),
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
            ])
            ->filters([
                SelectFilter::make('service_type')->label(trans('dash.service_type'))->options([
                    'trade' => trans('dash.trade'),
                    'real_estate' => trans('dash.real_estate')
                ]),
                SelectFilter::make('status')->label(trans('dash.status'))->options([
                    'pending' => trans('dash.pending'),
                    'processing' => trans('dash.processing'),
                    'processed' => trans('dash.processed'),
                    'rejected' => trans('dash.rejected')
                ]),
            ])
            ->recordActions([
                ViewAction::make(),
                // Tables\Actions\EditAction::make()->visible(fn(Quota $quota) =>$quota->status == 'pending'),
                // Tables\Actions\DeleteAction::make(),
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
                    Section::make(trans('dash.quota_info'))
                        ->headerActions([
                            //  Action::make('edit')
                            // ->icon('heroicon-o-pencil')
                            // ->url(fn(Quota $record) =>route('filament.client.resources.quotas.edit',['record'=> $record->id]))
                            // ->color('info')
                            // ->visible(fn(Quota $quota)=>$quota->status =="pending" && $quota->was_added_by_client == true),
                            Action::make('print_quota')
                            ->icon('icon-print')
                            ->color('success')
                            ->label(trans('dash.print_quota'))
                            ->url(fn(Quota $record) =>route('print_pdf',['type'=> 'quota','id'=> $record->id])),
                            Action::make('approve_quota')
                                // ->icon('check')
                                ->color('success')
                                ->label(trans('dash.approve'))
                                ->requiresConfirmation()
                                ->hidden(fn(Quota $quota)=>$quota->status !="pending") 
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

                    //             TextEntry::make('service_type')->label(trans('dash.service_type'))
                    //             // ->formatStateUsing(callback: fn (string $state) => $state." ".trans("dash.$state"))
                    //             ->badge()
                    //             ->color(fn (string $state): string => match ($state) {
                    //                 'trade' => 'primary',
                    //                 'real_estate' => 'warning',
                    // })
                    //             ->weight(FontWeight::Bold),
                    //             TextEntry::make('business_name')->label(trans('dash.business_name'))->weight(FontWeight::Bold),
                    //             TextEntry::make('legal_representative_name')->label(trans('dash.legal_representative_name'))->weight(FontWeight::Bold),
                    //             TextEntry::make('country')->label(trans('dash.country'))->weight(FontWeight::Bold),
                    //             TextEntry::make( 'full_address')->label(trans('dash.address'))->weight(FontWeight::Bold),
                    //             TextEntry::make( 'phone_number')->label(trans('dash.phone_number'))->weight(FontWeight::Bold),
                    //             TextEntry::make( 'email')->label(trans('dash.email'))->weight(FontWeight::Bold),
                    //             TextEntry::make('available_budget')->label(trans('dash.available_budget'))->weight(FontWeight::Bold),
                    //             TextEntry::make('currency')->label(trans('dash.currency'))->weight(FontWeight::Bold),
                    //             TextEntry::make('status')->label(trans('dash.status'))->weight(FontWeight::Bold),
                    //             TextEntry::make('rejection_note')->label(trans('dash.rejection_note'))->weight(FontWeight::Bold),
                    //             TextEntry::make('created_at')->label(trans('dash.created_at'))->date()->weight(FontWeight::Bold),
                    //             ViewEntry::make('containers')->label(trans('dash.containers_count'))->view('infolists.components.containers-count'),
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
                                    ->closeModalByClickingAway(false)
                                    ->color('info')
                                    ->label(trans('dash.add_files'))
                                    ->schema([
                                        FileUpload::make('files')
                                            ->label(trans('dash.files'))
                                            ->directory('quotas')
                                            ->disk('s3')
                                            ->visibility('public')
                                            ->multiple()
                                            // ->optimize('webp')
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
                            })
                        ]),
                    Section::make(trans('dash.quota_discussion'))
                            ->id('discussion-section')
                            ->schema([
                                    
                                    ViewEntry::make('discussion')->label(trans('dash.quota_discussion'))->view('infolists.components.view-quota-discussion'),

                        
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
            'index' => ListQuotas::route('/'),
            'create' => CreateQuota::route('/create'),
            'edit' => EditQuota::route('/{record}/edit'),
            'view' => ViewQuota::route('/{record}'),
        ];
    }
}
