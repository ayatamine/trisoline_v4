<?php

namespace App\Filament\Admin\Resources;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use App\Filament\Admin\Resources\SettingResource\Pages\ListSettings;
use App\Filament\Admin\Resources\SettingResource\Pages\CreateSetting;
use App\Filament\Admin\Resources\SettingResource\Pages\EditSetting;
use Filament\Forms;
use Filament\Tables;
use App\Models\Setting;
use Filament\Tables\Table;
use Forms\Components\TagsInput;
use Filament\Resources\Resource;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Admin\Resources\SettingResource\Pages;
use App\Filament\Admin\Resources\SettingResource\RelationManagers;

class SettingResource extends Resource
{
    protected static ?string $model = Setting::class;

    protected static string | \BackedEnum | null $navigationIcon = 'icon-settings';
    protected static bool $shouldRegisterNavigation = false; 
    protected static ?string $slug = 'website-settings';

    public static function canCreate():bool
    {
        return false;
    }
public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                        Tabs::make('Tabs')
                        ->tabs([
                                Tab::make('General Settings')
                                ->icon('icon-settings')
                                ->schema([
                                    TextInput::make('app_name')
                                        ->required()
                                        ->maxLength(255),
                                    
                                    TextInput::make('phone_number')
                                        ->tel()
                                        ->maxLength(255),
                                    TextInput::make('turkey_phone_number')
                                        ->tel()
                                        ->maxLength(255),
                                    TextInput::make('address')
                                        ->required()
                                        ->maxLength(255),
                                    TextInput::make('contact_email')
                                        ->email()
                                        ->required()
                                        ->maxLength(255),
                                    TextInput::make('facebook_link')
                                        ->maxLength(255)
                                        ->url(),
                                    TextInput::make('youtube_link')
                                        ->maxLength(255)
                                        ->url(),
                                    TextInput::make('instagram_link')
                                        ->maxLength(255)
                                        ->url(),
                                    TextInput::make('linkedin_link')
                                        ->maxLength(255)
                                        ->url(),
                                    TextInput::make('twitter_link')
                                        ->maxLength(255)
                                        ->url(),
                                    FileUpload::make('app_logo')
                                        ->image()
                                        ->preserveFilenames()
                                        ->imageEditor()
                                        ->imageEditorViewportWidth('800')
                                        ->imageEditorViewportHeight('300'),
                                    TextInput::make('whatsapp_number')
                                        ->maxLength(255),
                                ]),
                                Tab::make('Landing page Content')
                                ->icon('icon-landing_page')
                                ->schema([
                                    TextInput::make('video_section_link')
                                        ->maxLength(255),
                                    RichEditor::make('intro_text')
                                        ->maxLength(16777215)
                                        ->columnSpanFull(),
                                    RichEditor::make('intro_text_ar')->label('Intro Text (Arabic)')
                                        ->maxLength(167755)
                                        ->columnSpanFull(),
                                    Forms\Components\TagsInput::make('intro_sliding_words')
                                        ->columnSpanFull(),
                                    Forms\Components\TagsInput::make('intro_sliding_words_ar')->label('Intro Sliding Words (Arabic)')
                                        ->columnSpanFull(),
                                    RichEditor::make('about_text')
                                        ->maxLength(167775)
                                        ->columnSpanFull(),
                                    RichEditor::make('about_text_ar')->label('About Text (Arabic)')
                                        ->maxLength(167715)
                                        ->columnSpanFull(),
                                    RichEditor::make('vision_text')
                                        ->maxLength(167715)
                                        ->columnSpanFull(),
                                    RichEditor::make('vision_text_ar')->label('Vision Text (Arabic)')
                                        ->maxLength(167715)
                                        ->columnSpanFull(),
                                    RichEditor::make('goals_text')
                                        ->maxLength(167215)
                                        ->columnSpanFull(),
                                    RichEditor::make('goals_text_ar')->label('Goals Text (Arabic)')
                                        ->maxLength(167215)
                                        ->columnSpanFull(),
                                    RichEditor::make('values_text')
                                        ->maxLength(167715)
                                        ->columnSpanFull(),
                                    RichEditor::make('values_text_ar')->label('Values Text (Arabic)')
                                        ->maxLength(167715)
                                        ->columnSpanFull(),
                                    Toggle::make('show_projects_section'),
                                    Toggle::make('show_testimonials_section'),
                                    Toggle::make('show_blog_section')
                                ]),
                                Tab::make('SEO Settings')
                                ->icon('icon-seo')
                                ->schema([
                                    Select::make('default_lang')
                                    ->options(['ar'=>'Arabic','en'=>'English'])
                                    ->default('ar'),
                                    
                                    TextInput::make('meta_title')
                                        ->maxLength(255),
                                    TextInput::make('meta_description')
                                        ->maxLength(255),
                                    Forms\Components\TagsInput::make('meta_keywords')
                                        ->columnSpanFull(),
                                    FileUpload::make('meta_image')
                                        ->preserveFilenames()
                                        ->columnSpanFull(),
                                    FileUpload::make('favicon')
                                        ->preserveFilenames()
                                        
                                        ->columnSpanFull(),
                                ])
                            ])
                            ->columnSpanFull(),

                
        

                
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('app_name')
                    ->searchable(),
                ImageColumn::make('app_logo')
                    ->searchable(),
                TextColumn::make('phone_number')
                    ->searchable(),
                TextColumn::make('turkey_phone_number')
                    ->searchable(),
                TextColumn::make('address')
                    ->searchable(),
                TextColumn::make('contact_email')
                    ->searchable(),
                TextColumn::make('facebook_link')
                    ->searchable(),
                TextColumn::make('youtube_link')
                    ->searchable(),
                TextColumn::make('instagram_link')
                    ->searchable(),
                TextColumn::make('linkedin_link')
                    ->searchable(),
                TextColumn::make('twitter_link')
                    ->searchable(),
                TextColumn::make('whatsapp_number')
                    ->searchable(),
                TextColumn::make('video_section_link')
                    ->searchable(),
                TextColumn::make('default_lang')
                    ->searchable(),
                TextColumn::make('updated_at')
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
            'index' => ListSettings::route('/'),
            'create' => CreateSetting::route('/create'),
            'edit' => EditSetting::route('/{record}/edit'),
        ];
    }
}
