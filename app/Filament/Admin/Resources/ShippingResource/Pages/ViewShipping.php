<?php

namespace App\Filament\Admin\Resources\ShippingResource\Pages;

use Filament\Actions\EditAction;
use App\Filament\Admin\Resources\ShippingResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewShipping extends ViewRecord
{
    protected static string $resource = ShippingResource::class;
    protected string $view = 'filament.resources.shipping.pages.view-shipping';
    protected function getHeaderActions(): array
    {
        return [
            EditAction::make()->visible(auth()->user()->is_admin),
        ];
    }
}
