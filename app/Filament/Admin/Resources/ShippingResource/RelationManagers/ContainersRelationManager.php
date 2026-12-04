<?php

namespace App\Filament\Admin\Resources\ShippingResource\RelationManagers;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\CreateAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Forms;
use Filament\Tables;
use App\Models\Container;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Admin\Resources\ContainerResource;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Resources\RelationManagers\RelationManager;

class ContainersRelationManager extends RelationManager
{
    protected static string $relationship = 'containers';
    public static function getTitle(Model $ownerRecord, string $pageClass): string
    {
        return trans_choice('dash.container',number: 2);
    }
    public static function getRecordLabel(): string
    {
        return trans_choice('dash.container',number: 2);
    }
    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('number')->label(trans('dash.container_number'))
                    ->required()
                    ->numeric(),
                TextInput::make('load_weight')->label(trans('dash.load_weight'))
                    ->required()
                    ->numeric()
                    ->suffix(trans('dash.kg')),
                TextInput::make('box_count')->label(trans('dash.box_count'))
                    ->required()
                    ->numeric(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('number')
            ->columns([
                TextColumn::make('number')->label(trans('dash.container_number')),
                TextColumn::make('load_weight')->label(trans('dash.load_weight')),
                TextColumn::make('box_count')->label(trans('dash.box_count')),
                TextColumn::make('total_products')
                ->state(fn(Container $record)=> count($record->products))
                ->label(trans('dash.total_products')),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                CreateAction::make()->closeModalByClickingAway(false),
            ])
            ->recordActions([
                EditAction::make()->url(fn(Container $record)=>ContainerResource::getUrl('edit',['record'=>$record])),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
