<?php

namespace App\Filament\Admin\Resources;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\FileUpload;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use App\Filament\Admin\Resources\TestimonialResource\Pages\ListTestimonials;
use App\Filament\Admin\Resources\TestimonialResource\Pages\CreateTestimonial;
use App\Filament\Admin\Resources\TestimonialResource\Pages\EditTestimonial;
use App\Filament\Admin\Resources\TestimonialResource\Pages;
use App\Filament\Admin\Resources\TestimonialResource\RelationManagers;
use App\Models\Testimonial;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class TestimonialResource extends Resource
{
    protected static ?string $model = Testimonial::class;

    protected static string | \BackedEnum | null $navigationIcon = 'icon-testimonials';
    public static function getModelLabel():string
    {
        return trans_choice('dash.client_review',number: 1);
    }
    public static function getNavigationLabel():string
    {
        return trans_choice('dash.client_review',number: 2);
    }

    public static function getPluralModelLabel():string
    {
        return trans_choice('dash.client_review',2);
    }
public static function shouldRegisterNavigation():bool
    {
        return auth()->user()->can('view_any_testimonial') ;
    }
    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Textarea::make('content')->label(trans('dash.content'))
                    ->required()
                    ->maxLength(400)
                    ->columnSpanFull()
                    ,
                TextInput::make('client_name')->label(trans_choice('dash.client',1))
                    ->required()
                    ->maxLength(255)
                    ->default('Unknown'),
                Select::make('client_country')->label(trans('dash.country'))
                    ->options(get_countries()),
                FileUpload::make('client_thumbnail')->label(trans('dash.thumbnail'))
                    ->required()
                    ->directory('testimonials')
                    ->image()
                    ->imageResizeTargetWidth('250')
                    ->imageResizeTargetHeight('250')
                    ->imageEditor()
                    ->avatar()
                    ->preserveFilenames(),
             
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                TextColumn::make('client_name')->label(trans_choice('dash.client',1))
                    ->searchable(),
                ImageColumn::make('client_thumbnail')->label(trans('dash.thumbnail'))
                    ->searchable(),
                TextColumn::make('client_country')->label(trans('dash.country'))
                    ->searchable(),
                TextColumn::make('created_at')->label(trans('dash.created_at'))
                    ->date()
                    ->sortable(),
                TextColumn::make('updated_at')->label(trans('dash.updated_at'))
                    ->date()
                    ->sortable(),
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
            'index' => ListTestimonials::route('/'),
            'create' => CreateTestimonial::route('/create'),
            'edit' => EditTestimonial::route('/{record}/edit'),
        ];
    }
}
