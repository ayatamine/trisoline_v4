<?php

namespace App\Filament\Admin\Resources\ComplaintResource\Pages;

use App\Filament\Admin\Resources\ComplaintResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewComplaint extends ViewRecord
{
    protected static string $resource = ComplaintResource::class;
    public function mutateFormDataBeforeFill(array $data): array
    {

            $data['reason2'] =$data['reason'];
            
            $data['type'] = 'other';

            if($data['order_id']) $data['type'] = 'order';
            if($data['payment_id']) $data['type'] = 'payment';

        
        return $data;
    }
}
