<?php

namespace App\Filament\Client\Resources\OrderResource\Pages;

use Filament\Actions\Action;
use Exception;
use Filament\Forms;
use App\Models\User;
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
use Illuminate\Support\Facades\Storage;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use Spatie\LivewireFilepond\WithFilePond;
use App\Filament\Client\Resources\OrderResource;
use App\Notifications\ApprovedOrderNotification;
use App\Notifications\RejectedOrderNotification;

class ViewOrder extends ViewRecord
{
    use WithFilePond;use UseDiscussion;use WithFileUploads;
    protected static string $resource = OrderResource::class;

    #[Validate('required|string|min:5')] 
    public $messageContent = '';
 
    public $attachments = [];
    protected function getHeaderActions(): array
    {
        return [
            // Actions\EditAction::make()->visible(fn(Order $order)=>$order->status =="pending" && $order->was_added_by_client),
            // Actions\DeleteAction::make()->visible(fn(Order $order)=>$order->status =="pending" && $order->was_added_by_client),
            approveOrder($this->record)->hidden(fn(Order $order)=>$order->status !="pending"),
            rejectOrder($this->record)->hidden(fn(Order $order)=>$order->status !="pending"),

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
            $message->attachments = $attachments_names;
            $message->save();
            broadcast(new MessageSent($message))->toOthers();
            DB::commit();

            $admins = User::whereHas('roles', function($query) {
                $query->whereIn('name', ['super-admin', 'order_manager']);
            })->get();
            // Notify each admin
            foreach ($admins as $admin) {
                if ($discussion->shouldNotifyReceiver($message)) {

                    // $admin->notify(new NewDiscussionMessage($message, $discussion));
                    $admin->notify(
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
            }
            $this->reset(['messageContent', 'attachments']);
            $this->resetFilePond('attachments');
      }
      catch(Exception $ex)
      {
            DB::rollBack();
            throw $ex;
      }

        // 'discussion_id',
        // 'content',
        // 'attachment',
        // $this->validate();
        // dd($thi);
    }
}
