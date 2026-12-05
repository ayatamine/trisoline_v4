<?php

namespace App\Filament\Admin\Resources;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Toggle;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Actions\EditAction;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use App\Filament\Admin\Resources\PageResource\Pages\ListPages;
use App\Filament\Admin\Resources\PageResource\Pages\CreatePage;
use App\Filament\Admin\Resources\PageResource\Pages\EditPage;
use App\Filament\Admin\Resources\PageResource\Pages;
use App\Filament\Admin\Resources\PageResource\RelationManagers;
use App\Models\Page;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PageResource extends Resource
{
    protected static ?string $model = Page::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-document-text';

    public static function getNavigationBadge(): ?string
    {
        return  self::getModel()::count();
    }
    public static function getNavigationBadgeColor(): ?string
    {
        return  "info";
    }
    public static function getModelLabel():string
    {
        return trans_choice('dash.page',number: 1);
    }
    public static function getNavigationLabel():string
    {
        return trans_choice('dash.page',number: 2);
    }

    public static function getPluralModelLabel():string
    {
        return trans_choice('dash.page',2);
    }
    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
               Section::make()
               ->columns(2)
               ->schema([
                TextInput::make('title')->label(trans('dash.title'))
                ->required()
                ->live()
                ->afterStateUpdated(function (callable $set, $state) {
                    $set('slug', str()->slug($state));
                })
                ->maxLength(255),
                TextInput::make('slug')->label(trans('dash.slug'))
                    ->required()
                    ->maxLength(255),
               
                RichEditor::make('content')->label(trans('dash.content'))
                    ->required()
                    ->maxLength(65535)
                    ->columnSpanFull(),
                TextInput::make('title_ar')->label(trans('dash.title_ar'))
                    ->required(),
                RichEditor::make('content_ar')->label(trans('dash.content_ar'))
                    ->required()
                    ->maxLength(65535)
                    ->columnSpanFull(),
                Toggle::make('is_active')->label(trans('dash.active'))
                    ->columnSpanFull(),
               ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->label(trans('dash.title'))
                    ->searchable(),
                TextColumn::make('slug')
                    ->label(trans('dash.slug'))
                    ->searchable(),
                
                ToggleColumn::make('is_active')
                    ->label(trans('dash.active')),
                TextColumn::make('updated_at')
                    ->date()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
                Action::make('preview')->label(trans('dash.preview'))
                ->color('info')
                ->url(function (Page $record) {
                    return route('pages.show', $record->slug);
                })->openUrlInNewTab(true),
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
            'index' => ListPages::route('/'),
            'create' => CreatePage::route('/create'),
            'edit' => EditPage::route('/{record}/edit'),
        ];
    }
}
