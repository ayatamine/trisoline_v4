<?php

namespace App\Filament\Admin\Resources;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\CheckboxList;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Actions\BulkActionGroup;
use App\Filament\Admin\Resources\UserResource\Pages\ListUsers;
use App\Filament\Admin\Resources\UserResource\Pages\CreateUser;
use App\Filament\Admin\Resources\UserResource\Pages\EditUser;
use Filament\Forms;
use App\Models\User;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Admin\Resources\UserResource\Pages;
use App\Filament\Admin\Resources\UserResource\RelationManagers;
use BezhanSalleh\FilamentShield\Traits\HasShieldFormComponents;

class UserResource extends Resource
{
    use HasShieldFormComponents;

    public static function getEssentialsPlugin(): ?\BezhanSalleh\FilamentShield\FilamentShieldPlugin
    {
        return \BezhanSalleh\FilamentShield\FilamentShieldPlugin::get();
    }
    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-user';
    protected static ?string $model = User::class;
    protected static string | \UnitEnum | null $navigationGroup = 'Admin';
    public static function getNavigationGroup():string
    {
        return trans_choice('dash.user',number: 2);
    }
    public static function getModelLabel():string
    {
        return trans_choice('dash.employee',number: 1);
    }
    public static function getNavigationLabel():string
    {
        return trans_choice('dash.employee',number: 2);
    }
    public static function shouldRegisterNavigation():bool
    {
        return auth()->user()->can('view_any_user') ;
    }
public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make()
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label(trans('dash.name'))
                            ->required(),
                        TextInput::make('email')
                            ->label(trans('dash.just_email'))
                            ->email()
                            ->required()
                            ->unique(ignoreRecord: true), 
                        TextInput::make('password')
                            ->password()
                            ->revealable()
                            ->maxLength(255)
                            ->label(trans('dash.password')),
                        TextInput::make('password_confirmation')
                            ->password()
                            ->revealable()
                            ->hiddenOn(['edit','view'])
                            ->maxLength(255)
                            ->same('password')
                            ->dehydrated()
                            ->label(trans('dash.password_confirmation')),

                    ]),
                    Section::make(trans('filament-shield::filament-shield.resource.label.roles'))
                    ->collapsed()
                    ->schema([
                        CheckboxList::make(name: 'roles')
                            ->label(trans('filament-shield::filament-shield.resource.label.roles'))
                            ->relationship('roles', 'name')
                    ]),
                    static::getShieldFormComponents(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table->recordAction(null)
        //deselect super admin
            ->query(User::whereDoesntHave('client')->whereDoesntHave('roles',function($query)
            {
                $query->where('name','super_admin')
                ->orWhere('name','super-admin');
            }))
            ->columns([
                TextColumn::make('id')->label(trans('dash.id'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('name')->label(trans('dash.name'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('email')->label(trans('dash.email_only'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('roles')->label(trans('filament-shield::filament-shield.resource.label.roles'))
                    ->state(fn (User $user): string => implode(', ', $user->roles()->pluck('name')->all()))
                    ->color('info'),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
                ViewAction::make(),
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
            'index' => ListUsers::route('/'),
            'create' => CreateUser::route('/create'),
            'edit' => EditUser::route('/{record}/edit'),
        ];
    }
}
