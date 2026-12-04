<?php

namespace App\Filament\Client\Resources\ServicesPaymentResource\Pages;

use Filament\Actions;
use App\Models\Payment;
use Filament\Actions\Action;
use Filament\Resources\Pages\ViewRecord;
use App\Filament\Client\Resources\ServicesPaymentResource;

class ViewServicesPayment extends ViewRecord
{
    protected static string $resource = ServicesPaymentResource::class;
    protected string $view = "filament.client.pages.view-services-payments";
    
    protected function getHeaderActions(): array
    {
        return [

            Action::make('print_payment')
            ->visible(fn(Payment $record) =>  $record->type == 'services')
            ->icon('heroicon-o-printer')
            ->color('info')
            ->label(trans('dash.print_payment'))
            ->url(fn(Payment $record) =>route('print_pdf',['type'=> 'services_payments','id'=> $record->id])),
        ];
    }
}
