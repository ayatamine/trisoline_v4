<?php

namespace App\Filament\Admin\Resources\ContainerResource\Pages;

use Filament\Actions\DeleteAction;
use Filament\Actions\Action;
use Filament\Actions;
use App\Models\Container;
use Filament\Resources\Pages\EditRecord;
use App\Filament\Admin\Resources\ShippingResource;
use App\Filament\Admin\Resources\ContainerResource;

class EditContainer extends EditRecord
{
    protected static string $resource = ContainerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            Action::make('back')
            ->label(trans('dash.back'))
            ->url(fn(Container $container)=>ShippingResource::getUrl('edit',['record'=>$container->shipping_id]))
            ->button()
            ->icon('heroicon-o-chevron-left')
            ->color('info'),
            // Actions\Action::make('view')
            // ->label(trans('dash.view_shippment'))
            // ->url(fn(Container $container)=>ShippingResource::getUrl('view',['record'=>$container->shipping_id]))
            // ->button()
            // ->icon('heroicon-o-eye')
            // ->color('gray'),
        ];
    }
}
