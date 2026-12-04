<?php

namespace App\Filament\Admin\Resources\ContainerResource\RelationManagers;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\AssociateAction;
use Filament\Actions\DissociateAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Forms;
use Filament\Tables;
use App\Models\Product;
use Filament\Tables\Table;
use Filament\Forms\Components\Select;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Resources\RelationManagers\RelationManager;

class ContinerRelationManager extends RelationManager
{
    protected static string $relationship = 'products';
    protected static function getRecordLabel(): ?string
    {
        return static::$label;
    }
    /**
     * @deprecated Override the `table()` method to configure the table.
     */
    protected static function getModelLabel(): ?string
    {
        return trans('dash.products');
    }

    /**
     * @deprecated Override the `table()` method to configure the table.
     */
    protected static function getPluralRecordLabel(): ?string
    {
        return trans('dash.products');
    }
    protected static ?string $inverseRelationship = 'container';
    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
                ImageColumn::make('thumbnail')->label(trans('dash.thumbnail'))
                ->url(fn($state)=> asset("storage/".$state))
                ->openUrlInNewTab(),
                TextColumn::make('name')->label(trans('dash.name')),
                TextColumn::make('price')->label(trans('dash.price'))
                ->formatStateUsing(fn(Product $record)=> $record->price ." ". $record?->order?->currency?->symbol),
                TextColumn::make('quantity')->label(trans('dash.quantity')),
                TextColumn::make('total')->label(trans('dash.total'))
                                ->state(fn(Product $record)=> $record->price * $record->quantity ." ". $record?->order?->currency?->symbol)
            ])
            ->filters([
                //
            ])
            ->headerActions([
                AssociateAction::make()
                ->preloadRecordSelect()
                ->recordSelect(
                    fn (Select $select) => $select->placeholder(trans('dash.select_product_name')),
                )
                ->recordSelectOptionsQuery(fn (Builder $query) => $query->whereOrderId($this->getOwnerRecord()->shipping->order_id))
            ])
            ->recordActions([
                // Tables\Actions\EditAction::make(),
                // Tables\Actions\DeleteAction::make(),
                DissociateAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
