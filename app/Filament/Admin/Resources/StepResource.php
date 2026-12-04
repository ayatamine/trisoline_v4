<?php

namespace App\Filament\Admin\Resources;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use App\Filament\Admin\Resources\StepResource\Pages\ListSteps;
use App\Filament\Admin\Resources\StepResource\Pages\CreateStep;
use App\Filament\Admin\Resources\StepResource\Pages\EditStep;
use App\Filament\Admin\Resources\StepResource\Pages;
use App\Filament\Admin\Resources\StepResource\RelationManagers;
use App\Models\Step;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class StepResource extends Resource
{
    protected static ?string $model = Step::class;

    protected static string | \BackedEnum | null $navigationIcon = 'icon-steps';
    public static function getModelLabel():string
    {
        return trans_choice('dash.work_step',number: 1);
    }
    public static function getNavigationLabel():string
    {
        return trans_choice('dash.work_step',number: 2);
    }

    public static function getPluralModelLabel():string
    {
        return trans_choice('dash.work_step',2);
    }
public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')->label(trans('dash.title_en'))
                    ->required()
                    ->maxLength(255),
                TextInput::make('title_ar')->label(trans('dash.title_ar'))
                    ->required()
                    ->maxLength(255),
                RichEditor::make('description')->label('Description (En)')
                    ->required()
                    ->maxLength(65535)
                    ->columnSpanFull(),
             
                RichEditor::make('description_ar')->label('Description (Ar)')
                    ->required()
                    ->maxLength(65535)
                    ->columnSpanFull(),
                FileUpload::make('image')->label(trans('dash.thumbnail'))
                    ->image()
                    ->directory('svg')
                    ->preserveFilenames()
                    ->required(),
                Select::make('step_order')->label(trans('dash.step_order'))
                    ->options([1,2,3,4,5,6,7,8,9,10])
                    ->required(),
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
                TextColumn::make('step_order')->label(trans('dash.step_order'))
                    ->searchable(),
                ImageColumn::make('image')->label(trans('dash.thumbnail')),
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
            'index' => ListSteps::route('/'),
            'create' => CreateStep::route('/create'),
            'edit' => EditStep::route('/{record}/edit'),
        ];
    }
}
