<?php
namespace App\Filament\Actions;

use Filament\Actions\RestoreAction;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Notification;

class RestoreClientWithRelation extends RestoreAction
{
    protected function setUp(): void
    {
        parent::setUp();
        
        $this->requiresConfirmation()
        ->modalHeading('Restore Client with All Related Records')
        ->modalSubheading('Are you sure you want to restore this client and all associated users, orders, quotations, payments, and shipping addresses?')
        ->modalButton('Yes, restore all')
        ->successNotificationTitle('Client and all related records have been restored');

        $this->action(function (Model $record) {
            DB::transaction(function () use ($record) {
                try {
                    $record->restore();
                    
                    // Array of relationships to restore
                    $relations = ['user', 'orders', 'quotations', 'payments', 'shippingAddresses'];
                    
                    foreach ($relations as $relation) {
                        if (method_exists($record, $relation)) {
                            $record->$relation()->withTrashed()->restore();
                        }
                    }
                    
                    Notification::make()
                        ->title('Restoration complete')
                        ->body('Client and all related records restored successfully')
                        ->success()
                        ->send();
                        
                } catch (Exception $e) {
                    Notification::make()
                        ->title('Restoration failed')
                        ->body('Error: ' . $e->getMessage())
                        ->danger()
                        ->send();
                        
                    throw $e;
                }
            });
        });
    }
}