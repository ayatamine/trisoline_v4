<?php

namespace App\Filament\Admin\Resources;

use Filament\Pages\Enums\SubNavigationPosition;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\ForceDeleteAction;
use App\Filament\Admin\Resources\ClientResource\Pages\ListClients;
use App\Filament\Admin\Resources\ClientResource\Pages\CreateClient;
use App\Filament\Admin\Resources\ClientResource\Pages\EditClient;
use App\Filament\Admin\Resources\ClientResource\Pages\ViewClient;
use Closure;
use Filament\Forms;
use App\Models\User;
use Filament\Tables;
use App\Models\Client;
use Filament\Tables\Table;
use Filament\Facades\Filament;
use Filament\Resources\Resource;
use Filament\Resources\Pages\Page;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Admin\Resources\ClientResource\Pages;
use App\Filament\Admin\Resources\ClientResource\RelationManagers;
use App\Filament\Admin\Resources\ClientResource\Pages\PaymentPartitions;
use App\Filament\Admin\Resources\ClientResource\Widgets\StatementOverview;
use App\Filament\Admin\Resources\ClientResource\RelationManagers\ProductsRelationManager;
use App\Filament\Admin\Resources\ClientResource\RelationManagers\AccountStatementRelationManager;

class ClientResource extends Resource
{
    protected static ?string $model = Client::class;
    protected static ?\Filament\Pages\Enums\SubNavigationPosition $subNavigationPosition = SubNavigationPosition::Top;

    protected static string | \BackedEnum | null $navigationIcon = 'icon-clients';
    protected static string | \UnitEnum | null $navigationGroup = 'Admin';
    public static function getNavigationGroup():string
    {
        return trans_choice('dash.user',number: 2);
    }
    public static function getModelLabel():string
    {
        return trans_choice('dash.client',number: 1);
    }
    public static function getNavigationLabel():string
    {
        return trans_choice('dash.client',number: 2);
    }
public static function getPluralModelLabel():string
    {
        return trans_choice('dash.client',2);
    }
    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                    Section::make()
                    ->columnSpanFull()
                    ->columns(['default' => 1, 'md' => 2])
                    ->schema([
                        Select::make('moderated_by')->label(trans('dash.moderated_by'))
                                        ->options(User::whereDoesntHave('client')->whereDoesntHave('roles', function($query) {
                                            $query->where('name', 'super-admin');
                                        })->pluck('name','id'))
                                        ->searchable()
                                        ->columnSpanFull()
                                        ->live(),
                        TextInput::make('name')
                            ->label(trans('dash.name'))
                            ->required(),
                        TextInput::make('email')
                            ->label(trans('dash.email'))
                            ->email()
                            ->required()
                            ->rules([
                                fn (Client $client): Closure => function (string $attribute, $value, Closure $fail) use ($client) {
                                    if($client?->id)
                                    {
                                        if (User::whereEmail($value)->whereNot('id',$client->user_id)->first() ) {
                                            $fail('email has been already registered');
                                        }
                                    }else{
                                        if (User::whereEmail($value)->first() ) {
                                            $fail('email has been already registered');
                                        }
                                    }
                                    
                                },
                            ]), 
                        TextInput::make('phone_number')
                            ->tel()
                            ->maxLength(14)
                            ->label(trans('dash.phone_number')),
                        TextInput::make('password')
                            ->password()
                            ->label(trans('dash.password')),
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
                        TextInput::make('city')
                            ->label(trans('dash.city')),
                        TextInput::make('zip_code')
                            ->label(trans('dash.zip_code')),
                        TextInput::make('commercial_register_number')
                            ->label(trans('dash.commercial_register_number')),
                        TextInput::make('tax_number')
                            ->label(trans('dash.tax_number')),
                        Select::make('default_currency')->label(trans('dash.default_currency'))
                            ->required()
                            ->options(['USD'=>'USD','CNY'=>'CNY']),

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
                
                return $query->where('moderated_by', $user->id);
            })
            ->columns([
                TextColumn::make('id')->label(trans('dash.id')),
                TextColumn::make('phone_number')->label(trans('dash.phone_number')),
                TextColumn::make('user.name')->label(trans('dash.name'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('user.email')->label(trans('dash.email'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('moderatedBy.name')->label(trans('dash.moderated_by'))
                    ->color('warning')
                    ->searchable()
                    ->sortable(),
            ])
            ->deferFilters()
            ->filters([
                TrashedFilter::make(),
            ])
            ->recordActions([
                EditAction::make(),
                ViewAction::make(),
                DeleteAction::make(),
                RestoreAction::make(),
                ForceDeleteAction::make(),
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
            ProductsRelationManager::class,
            AccountStatementRelationManager::class
        ];
    }
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
    public static function getPages(): array
    {
        return [
            'index' => ListClients::route('/'),
            'create' => CreateClient::route('/create'),
            'edit' => EditClient::route('/{record}/edit'),
            'view' => ViewClient::route('/{record}'),
            'payment-partitions' => PaymentPartitions::route('/{record}/payment-partitions'),
        ];
    }
    public static function getRecordSubNavigation(Page $page): array
    {
        return $page->generateNavigationItems([
            EditClient::class,
            ViewClient::class,
            PaymentPartitions::class,
        ]);
    }
}
