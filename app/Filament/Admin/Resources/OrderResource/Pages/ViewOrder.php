<?php

namespace App\Filament\Admin\Resources\OrderResource\Pages;

use Filament\Actions\EditAction;
use Filament\Actions\Action;
use Exception;
use App\Models\Order;
use Filament\Actions;
use App\Models\Message;
use Illuminate\Http\File;
use App\Models\Discussion;
use App\Events\MessageSent;
use Illuminate\Support\Str;
use App\Traits\UseDiscussion;
use Livewire\WithFileUploads;
use Livewire\Attributes\Validate;
use Illuminate\Support\Facades\DB;
use Filament\Forms\Components\Select;
use Illuminate\Support\Facades\Storage;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use Spatie\LivewireFilepond\WithFilePond;
use App\Filament\Admin\Resources\OrderResource;
use App\Notifications\ShippedOrderNotification;
use App\Notifications\ApprovedOrderNotification;
use App\Notifications\InspectedOrderNotification;
use App\Notifications\ResendOrderApprovalRequest;

class ViewOrder extends ViewRecord
{
    use UseDiscussion;  use WithFilePond;use WithFileUploads;
    protected static string $resource = OrderResource::class;
  
    #[Validate('required|string|min:5')] 
    public $messageContent = '';
 
    public $attachments = [];

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make()
            ->color('info')
            ->visible(fn(Order $order)=>auth()->user()->can('update_order') || auth()->user()->hasAnyRole(['super-admin', 'super_admin']))            ,
            Action::make('delete')
                            ->label(trans('dash.delete'))
                            ->color('danger')
                            ->requiresConfirmation()
                            ->visible(fn(Order $order)=> auth()->user()->hasRole('order_manager') || auth()->user()->hasAnyRole(['super-admin', 'super_admin']) || (!in_array($order->status,['inspected','completed'])))
                            ->action(function (array $data,Order $record): void {
                                try
                                {
                                  DB::beginTransaction();
                                  //delete attached products
                                  $record->products()->delete();
                                  $record->discussion?->delete();
                                  $record->delete();
                                  DB::commit();
                                 
                                }
                                catch(Exception $ex)
                                {
                                  DB::rollBack();
                                  throw $ex;
                                }
            })  
            ->after(function (Action $action) {
                Notification::make()
                    ->title(trans('dash.deleted_successfully'))
                    ->icon('heroicon-o-document-text')
                    ->iconColor('danger')
                    ->send();
                    
                $action->redirect(OrderResource::getUrl('index'));
            }),
         
            Action::make('resend_approvel_request')
            ->label(trans('dash.resend_approvel_request'))
            ->color('info')
            ->requiresConfirmation()
            ->visible(fn(Order $order)=>$order->status =="rejected" &&  auth()->user()->can('resend_approvel_request') && !$order->was_added_by_client)
            ->action(function(Order $order){
               try{
                    DB::beginTransaction();

                    $order->update(['status'=>"pending",'pending_at'=>now()]);  
                    auth()->user()->notify( new ResendOrderApprovalRequest($order));
                    $order->client?->user?->notify(
                        Notification::make()
                            ->title(trans('dash.resend_approvel_request_text'))
                            // ->body(trans('dash.order_action_to_take'))
                            ->actions([
                                Action::make('view')
                                    ->button()
                                    ->url(route('filament.client.resources.orders.view',['record'=>$order->id])),
                            ])
                            ->toDatabase()
                    );
                    DB::commit();
                    Notification::make()
                            ->title(trans('dash.order_reapproval_send'))
                            ->color('success')
                            ->send();
               }
               catch(Exception $ex)
               {
                    DB::rollBack();
                    throw $ex;
               }
            })
            ,
            Action::make('updateStatus')
                ->visible(auth()->user()->hasRole('order_manager')  || auth()->user()->hasAnyRole(['super-admin', 'super_admin']) || auth()->user()->can('update_status_order'))
                ->label(trans('dash.updateStatus'))
                ->schema([
                    Select::make('status')
                            ->label(trans('dash.status'))
                            ->options(function(Order $order){
                                $statuses = [
                                    'approved' => trans('dash.order_approved'),
                                    'inspected' => trans('dash.inspected'),
                                    'completed' => trans('dash.order_completed'),
                                    'refunded' => trans('dash.refunded'),
                                    'rejected' => trans('dash.rejected'),
                                ];
                                switch ($order->status) {
                                    case 'approved':
                                            unset($statuses['approved']);
                                        break;
                                    case 'inspected':
                                            unset($statuses['approved'],$statuses['inspected']);
                                        break;
                                    case 'completed':
                                            unset($statuses['approved'],$statuses['inspected'],$statuses['completed']);
                                        break;
                                    
                                    default:
                                        # code...
                                        break;
                                }
                                
                                return $statuses;
                            })
                ])
                ->action(function (array $data,Order $record): void {
                    try{
                        DB::beginTransaction();
                        if($data['status'] == "approved") 
                        {
                            if(!$record->discussion) Discussion::create(['discussable_type'=>Order::class,'discussable_id'=>$record->id,'is_open'=>1]);
                            $data['refunded_at'] = null;
                            $data['completed_at'] = null;
                            $data['approved_at'] = now();
                        }
                        if($data['status'] == "inspected") {
                            $data['completed_at'] = null;
                            $data['inspected_at'] = now();
                        }
                        if($data['status'] == "completed") {
                            $data['completed_at'] = now();
                        }
                        if($data['status'] == "refunded") {
                            $data['completed_at'] = null;
                            $data['refunded_at'] = now();
                        }
                        $record->update($data);
                        DB::commit();
                        Notification::make()
                        ->title(trans('dash.status_updated_successfully'))
                        ->icon('heroicon-o-document-text')
                        ->iconColor('success')
                        ->send();
                        if($data['status'] == "approved")   $record->client->user->notify( new   ApprovedOrderNotification($record,'admin'));
                        if($data['status'] == "inspected")   $record->client->user->notify( new   InspectedOrderNotification($record));
                        if($data['status'] == "completed")   $record->client->user->notify( new ShippedOrderNotification($record));
                    }catch(Exception $exc)
                    {
                        DB::rollBack();
                        Notification::make()
                        ->title(trans('dash.error'))
                        ->icon('heroicon-o-document-text')
                        ->iconColor('danger')
                        ->send();
                    }
                }),
        ];
    }
    
    public function mutateFormDataBeforeFill(array $data): array
    {

        $data['products_info'] = $this->record->products;

        return $data;
    }
    public function sendMessage()
    {
      try{
            $this->validate([ 
                'messageContent' => 'required|string|min:3',
                'attachments' => 'sometimes|nullable|array',
                'attachments.*' => 'max:2048',
            ]);
            DB::beginTransaction();

            $discussion = $this->record?->discussion;
            
            if(!$discussion)
            {
                $discussion = Discussion::create([
                    'discussable_id' =>$this->record->id,
                    'discussable_type' =>Order::class,
                ]);
            }
            $attachments_names=[];
            if($this->attachments)
            {
                
                foreach ($this->attachments as $attachment) {
                    //TODO: fix this cause it is not efficient
                    $tempPath = $attachment['path'];

                    // Define the final S3 path
                    $finalPath =  'public/discussions/' . $attachment['tmpFilename'];

                    $fileStream = Storage::disk('s3')->readStream($tempPath);


                    // Move the file to S3
                    Storage::disk('s3')->put($finalPath, stream_get_contents($fileStream));

                    // Set the file visibility to public (if needed)
                    Storage::disk('s3')->setVisibility($finalPath, 'public');


                    array_push($attachments_names, $finalPath);
                    // file_name = Storage::putFile('public/discussions', new File($attachment['path']));
                    // array_push($attachments_names, Str::replace('public/', '', $finalPath));
                }
            }
            $message = new Message;
            $message->discussion_id = $discussion->id;
            $message->sender_id = auth()->user()->id;
            $message->content = $this->messageContent;
            $message->receiver_id = $this->record?->client?->user_id;
            $message->attachments = $attachments_names;
            $message->save();

            broadcast(new MessageSent($message))->toOthers();
            
            DB::commit();

            //notify the client
            if ($discussion->shouldNotifyReceiver($message)) {
                $this->record?->client?->user?->notify(
                    Notification::make()
                        ->title(trans('dash.new_message_discussion'))
                        ->body($message->content)
                        ->iconColor('info')
                        ->actions([
                            Action::make('view')
                                ->button()
                                ->url(route('filament.admin.resources.orders.view', ['record' => $this->record?->id])),
                        ])
                        ->toDatabase()
                );
            }
            $this->reset(['messageContent', 'attachments']);
            $this->resetFilePond('attachments');
      }
      catch(Exception $ex)
      {
            DB::rollBack();
            throw $ex;
      }

    }
}
