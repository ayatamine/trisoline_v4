<?php

namespace App\Filament\Client\Resources\ComplaintResource\Pages;

use Illuminate\Database\Eloquent\Model;
use Filament\Actions\Action;
use App\Models\User;
use Filament\Actions;
use App\Models\Complaint;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use App\Notifications\NewComplaintNotification;
use App\Filament\Client\Resources\ComplaintResource;

class CreateComplaint extends CreateRecord
{
    protected static string $resource = ComplaintResource::class;
    protected static bool $canCreateAnother = false;
    public function mutateFormDataBeforeCreate(array $data): array
    {
        if(isset($data['reason2']))
        {
            $data['reason'] =$data['reason2'];
        }
        $data['user_id'] = auth()->user()->id;
        
        return $data;
    }
    public function handleRecordCreation(array $data): Model
    {
            $record = Complaint::create($data);


            $recipients = User::role(['super-admin', 'order_manager'])->get();

            foreach($recipients as $recipient){
                $recipient->notify(new NewComplaintNotification($record, $data['order_id'] ?? null, $data['payment_id'] ?? null));
                $recipient->notify(
                        Notification::make()
                            ->title(trans('dash.complaint_has_been_created'))
                            ->body(trans('dash.complaint_action_to_take'))
                            ->actions([
                                Action::make('view')
                                    ->button()
                                    ->url(route('filament.admin.resources.complaints.view',['record'=>$record->id])),
                            ])
                            ->toDatabase()
                    );
                    
            }
        return $record;
    }

}
