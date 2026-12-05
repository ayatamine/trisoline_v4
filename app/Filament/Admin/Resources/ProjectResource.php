<?php

namespace App\Filament\Admin\Resources;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Actions\ViewAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use App\Filament\Admin\Resources\ProjectResource\Pages\ListProjects;
use App\Filament\Admin\Resources\ProjectResource\Pages\CreateProject;
use App\Filament\Admin\Resources\ProjectResource\Pages\EditProject;
use Filament\Forms;
use Filament\Tables;
use App\Models\Project;
use Filament\Tables\Table;
use App\Models\ProjectType;
use Filament\Resources\Resource;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Admin\Resources\ProjectResource\Pages;
use App\Filament\Admin\Resources\ProjectResource\RelationManagers;

class ProjectResource extends Resource
{
    protected static ?string $model = Project::class;

    protected static string | \BackedEnum | null $navigationIcon = 'icon-portfolio';
    public static function getModelLabel():string
    {
        return trans_choice('dash.project',number: 1);
    }
    public static function getNavigationLabel():string
    {
        return trans_choice('dash.project',number: 2);
    }

    public static function getPluralModelLabel():string
    {
        return trans_choice('dash.project',2);
    }
public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('')
                ->schema([
                    Select::make('types')->label(trans_choice('dash.categories',1))
                    ->multiple()
                    ->searchable(['title', 'title_ar'])
                    ->relationship(name: 'types', titleAttribute: 'title')
                    ->preload()
                    ->getOptionLabelFromRecordUsing(fn (ProjectType $record) => "{$record->title} - {$record->title_ar}")
                    ->createOptionForm([
                       TextInput::make('title')->label(trans('dash.title_en'))
                           ->required()
                           ->maxLength(100),
                       TextInput::make('title_ar')->label(trans('dash.title_ar'))
                           ->required()
                           ->maxLength(100),
                   ]),
   
                   TextInput::make('title')->label(trans('dash.title_en'))
                       ->required()
                       ->maxLength(255),
                   TextInput::make('title_ar')->label(trans('dash.title_ar'))
                       ->required()
                       ->maxLength(255),
                   FileUpload::make('thumbnail')->label(trans('dash.thumbnail'))
                       ->image()
                       //->optimize('webp')
                       ->directory('portfolio')->preserveFilenames()->imageEditor()
                       ->imageEditorViewportWidth('800')
                       ->imageEditorViewportHeight('600'),
                ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->label(trans('dash.title_en'))
                    ->searchable(),
                TextColumn::make('title_ar')->label(trans('dash.title_ar'))
                    ->searchable(),
                ImageColumn::make('thumbnail')->label(trans('dash.thumbnail'))
                    ->searchable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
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
            'index' => ListProjects::route('/'),
            'create' => CreateProject::route('/create'),
            'edit' => EditProject::route('/{record}/edit'),
        ];
    }
}
