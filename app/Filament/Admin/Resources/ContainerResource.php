<?php

namespace App\Filament\Admin\Resources;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use App\Filament\Admin\Resources\ContainerResource\RelationManagers\ContinerRelationManager;
use App\Filament\Admin\Resources\ContainerResource\Pages\ListContainers;
use App\Filament\Admin\Resources\ContainerResource\Pages\CreateContainer;
use App\Filament\Admin\Resources\ContainerResource\Pages\EditContainer;
use Filament\Forms;
use Filament\Tables;
use App\Models\Container;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Admin\Resources\ContainerResource\Pages;
use App\Filament\Admin\Resources\ContainerResource\RelationManagers;

class ContainerResource extends Resource
{
    protected static ?string $model = Container::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-rectangle-stack';
    public static function getBreadcrumb(): string
    {
        return '';
    }
    public static bool $shouldRegisterNavigation=false;
    public static function getModelLabel():string
    {
        return trans_choice('dash.container',number: 1);
    }
    public static function getNavigationLabel():string
    {
        return trans_choice('dash.container',number: 2);
    }

    public static function getPluralModelLabel():string
    {
        return trans_choice('dash.container',2);
    }
    public static function getPermissionPrefixes(): array
    {
        return [
        ];
    }
    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('')
                ->columns([
                    'md'=>3,
                ])
                ->schema([
                    TextInput::make('shipping_id')
                                ->label(trans('dash.shipping_number'))
                                ->disabled()
                                ->required(),
                    TextInput::make('number')
                                ->label(trans('dash.container_number'))
                                ->required(),
                    TextInput::make('load_weight')
                                    ->label(trans('dash.load_weight'))
                                    ->numeric()
                                    ->suffix(trans('dash.kg'))
                                    ->required(),
                    TextInput::make('box_count')
                                    ->label(trans('dash.box_count'))
                                    ->numeric()
                                    ->required(),
                ])
            ]);
    }
    // public static bool $shouldRegisterNavigation=false;
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('shipping_id')->label(trans('dash.shipping_number'))
                    ->sortable(),
                TextColumn::make('number')->label(trans('dash.container_number'))
                    ->sortable(),
                TextColumn::make('load_weight')->label(trans('dash.load_weight'))
                    ->sortable(),
                TextColumn::make('box_count')->label(trans('dash.box_count'))
                    ->sortable(),
                TextColumn::make('created_at')->label(trans('dash.created_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')->label(trans('dash.updated_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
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
            ContinerRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListContainers::route('/'),
            'create' => CreateContainer::route('/create'),
            'edit' => EditContainer::route('/{record}/edit'),
        ];
    }
}
