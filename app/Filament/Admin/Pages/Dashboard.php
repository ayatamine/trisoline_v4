<?php

namespace App\Filament\Admin\Pages;

use Filament\Pages\Dashboard as BasePage;

class Dashboard extends BasePage
{
    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-home';

    protected function getHeaderActions(): array
    {
        return [
            \Filament\Actions\Action::make('createOrder')
                ->label(trans('dash.place_new_order'))
                ->icon('heroicon-o-plus')
                ->url(\App\Filament\Admin\Resources\OrderResource::getUrl('create'))
                ->visible(fn (): bool => \App\Filament\Admin\Resources\OrderResource::canCreate()),
        ];
    }

    public function getColumns(): int | array
    {
        return ['default' => 1, 'xl' => 2];
    }
}
