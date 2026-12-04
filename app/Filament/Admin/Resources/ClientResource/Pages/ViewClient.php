<?php

namespace App\Filament\Admin\Resources\ClientResource\Pages;

use Filament\Actions\EditAction;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use App\Filament\Admin\Resources\ClientResource;
use App\Filament\Admin\Resources\ClientResource\Widgets\StatementOverview;
use App\Filament\Admin\Resources\ClientResource\RelationManagers\ProductsRelationManager;

class ViewClient extends ViewRecord
{
    public static function getNavigationLabel(): string
    {
        return trans('extra_dash.view_client');
    }

    protected static string $resource = ClientResource::class;
    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
    public static function getRelations(): array
    {
        return [
            ProductsRelationManager::class
        ];
    }
    public  function mutateFormDataBeforeFill(array $data): array
    {
        $data['name'] = $this->record?->user?->name;
        $data['email'] = $this->record?->user?->email;
        return $data;
        
    }
    protected function getHeaderWidgets(): array
    {
        return [
            StatementOverview::make([
                'record' => $this->record,
            ])
        ];
    }
}

