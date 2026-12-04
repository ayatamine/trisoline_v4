<?php

namespace App\Filament\Admin\Resources;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use App\Filament\Admin\Resources\CurrencyResource\Pages\ListCurrencies;
use App\Filament\Admin\Resources\CurrencyResource\Pages\CreateCurrency;
use App\Filament\Admin\Resources\CurrencyResource\Pages\EditCurrency;
use App\Filament\Admin\Resources\CurrencyResource\Pages;
use App\Filament\Admin\Resources\CurrencyResource\RelationManagers;
use App\Models\Currency;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CurrencyResource extends Resource
{
    protected static ?string $model = Currency::class;

    protected static string | \BackedEnum | null $navigationIcon = 'icon-currency';
    public static function getModelLabel():string
    {
        return trans_choice('dash.currency',number: 1);
    }
    public static function getNavigationLabel():string
    {
        return trans_choice('dash.currency',number: 2);
    }

    public static function getPluralModelLabel():string
    {
        return trans_choice('dash.currency',2);
    }
    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')->label(trans('dash.name'))
                    ->required()
                    ->maxLength(255),
                TextInput::make('symbol')->label(trans('dash.symbol'))
                    ->required()
                    ->maxLength(255),
                Toggle::make('is_active')->label(trans(key: 'dash.status'))
                    ->required(),
            ]);
    }
public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label(trans('dash.name'))
                    ->searchable(),
                TextColumn::make('symbol')->label(trans('dash.symbol'))
                    ->searchable(),
                IconColumn::make(name: 'is_active')->label(trans('dash.status'))
                    ->boolean(),
                TextColumn::make('created_at')->label(trans('dash.created_at'))
                    ->date()
                    ->sortable()
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
                ViewAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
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
            'index' => ListCurrencies::route('/'),
            'create' => CreateCurrency::route('/create'),
            'edit' => EditCurrency::route('/{record}/edit'),
        ];
    }
}
