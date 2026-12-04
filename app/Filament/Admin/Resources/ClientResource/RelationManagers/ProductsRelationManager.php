<?php

namespace App\Filament\Admin\Resources\ClientResource\RelationManagers;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Forms\Components\FileUpload;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\CreateAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Forms;
use App\Models\File;
use Filament\Tables;
use App\Models\Product;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Resources\RelationManagers\RelationManager;

class ProductsRelationManager extends RelationManager
{
    protected static string $relationship = 'products';
    protected static ?string $inverseRelationship = 'client';
    public function isReadOnly(): bool
    {
        return false;
    }
    public static function getTitle(Model $ownerRecord, string $pageClass): string
    {
        return trans('dash.products_info');
    }
    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                ->label(trans('dash.name'))
                ->required(),
            TextInput::make('quantity')
                ->label(trans('dash.quantity'))
                ->numeric()
                ->default(0)
                ->required(),
            TextInput::make('expected_price')
                ->label(trans('dash.expected_price'))
                ->live(onBlur: true)
                ->default(0)
                ->numeric()
                ->afterStateUpdated(fn (Set $set, ?string $state) => $set('price', $state)),
            TextInput::make('price')
                ->label(trans('dash.price'))
                ->numeric()
                ->default(0)
                ->required(),
            TextInput::make(name: 'description')
                ->label(trans('dash.description'))
                ->columnSpanFull(),
            FileUpload::make(name: 'thumbnail')
                ->label(trans('dash.thumbnail'))
                ->required()
                ->directory('products')
                ->image()
                ->columnSpanFull(),
            FileUpload::make(name: 'images')
            ->label(trans('dash.images'))
            ->multiple()
            ->image()
            ->directory('products')
            ->columnSpanFull()
           
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
                ImageColumn::make('thumbnail')
                ->height(70)
                ->width(70)
                ->label(trans('dash.thumbnail')),
                TextColumn::make('name')->label(trans('dash.name')),
                TextColumn::make('expected_price')->label(trans('dash.expected_price')),
                TextColumn::make('quantity')->label(trans('dash.quantity')),
                TextColumn::make('description')->label(trans('dash.description'))->limit(80),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                CreateAction::make()
                ->closeModalByClickingAway(false)
                ->using(function (array $data, string $model): Model {
                     $data['client_id'] = $this->getOwnerRecord()->id;
                     $product = $model::create($data);
                     if(count($data['images'])){
                        foreach($data['images'] as $file)
                        {
                            $albumFile = new File();
                            $albumFile->fileable_id =  $product->id;
                            $albumFile->fileable_type = Product::class;
                            $albumFile->type = 'image';
                            $albumFile->file = $file;
                            $albumFile->save();

                        }
                    }
                    return $product;
                }),
            ])
            ->recordActions([
                EditAction::make()
                ->using(function (Model $record, array $data): Model {
          
                     $record->update($data); 
  
                     if(count($data['images'])){
                        foreach($data['images'] as $file)
                        {
                            $albumFile = new File();
                            $albumFile->fileable_id =  $record->id;
                            $albumFile->fileable_type = Product::class;
                            $albumFile->type = 'image';
                            $albumFile->file = $file;
                            $albumFile->save();

                        }
                        }
                        return $record;
                    }),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
