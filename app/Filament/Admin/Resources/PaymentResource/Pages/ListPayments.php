<?php

namespace App\Filament\Admin\Resources\PaymentResource\Pages;

use Filament\Actions\CreateAction;
use Filament\Actions;
use App\Models\Payment;
use Filament\Resources\Pages\ListRecords;
use App\Filament\Admin\Resources\PaymentResource;

class ListPayments extends ListRecords
{
    protected static string $resource = PaymentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->visible( auth()->user()->can('update_payment')),
        ];
    }
}
