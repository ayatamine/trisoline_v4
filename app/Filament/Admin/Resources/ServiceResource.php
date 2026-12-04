<?php

namespace App\Filament\Admin\Resources;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\FileUpload;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use App\Filament\Admin\Resources\ServiceResource\Pages\ListServices;
use App\Filament\Admin\Resources\ServiceResource\Pages\CreateService;
use App\Filament\Admin\Resources\ServiceResource\Pages\EditService;
use App\Filament\Admin\Resources\ServiceResource\Pages;
use App\Filament\Admin\Resources\ServiceResource\RelationManagers;
use App\Models\Service;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ServiceResource extends Resource
{
    protected static ?string $model = Service::class;

    protected static string | \BackedEnum | null $navigationIcon = 'icon-services';
    public static function getModelLabel():string
    {
        return trans_choice('dash.service',number: 1);
    }
    public static function getNavigationLabel():string
    {
        return trans_choice('dash.service',number: 2);
    }

    public static function getPluralModelLabel():string
    {
        return trans_choice('dash.service',2);
    }
    public static function shouldRegisterNavigation():bool
    {
        return auth()->user()->can('view_any_service') ;
    }
public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')->label(trans('dash.title_en'))
                ->required()
                ->maxLength(45),
            TextInput::make('title_ar')->label(trans('dash.title_ar'))
                ->required()
                ->maxLength(45),
            RichEditor::make('description')->label(trans('dash.description_en'))
                ->required()
                ->maxLength(11180)
                ->columnSpanFull(),
            RichEditor::make('description_ar')->label(trans('dash.description_ar'))
                ->required()
                ->maxLength(11180)
                ->columnSpanFull(),
            FileUpload::make('image')->label(trans('dash.thumbnail'))
                ->columnSpanFull()
                ->image()
                //->optimize('webp')
                ->directory('services')->preserveFilenames()->imageEditor()
                ->imageEditorViewportWidth('1280')
                ->imageEditorViewportHeight('853')
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
               TextColumn::make('title')->label(trans('dash.title_en'))
                    ->searchable()->sortable(),
                TextColumn::make('title_ar')->label(trans('dash.title_ar'))
                    ->searchable()->sortable(),
                ImageColumn::make('image')->label(trans('dash.thumbnail')),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                // Tables\Actions\ViewAction::make(),
                EditAction::make(),
                // Tables\Actions\DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    // Tables\Actions\DeleteBulkAction::make(),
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
            'index' => ListServices::route('/'),
            'create' => CreateService::route('/create'),
            'edit' => EditService::route('/{record}/edit'),
        ];
    }
}
