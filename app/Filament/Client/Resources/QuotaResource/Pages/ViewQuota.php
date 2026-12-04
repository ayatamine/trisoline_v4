<?php

namespace App\Filament\Client\Resources\QuotaResource\Pages;

use Filament\Actions\Action;
use Exception;
use App\Models\User;
use App\Models\Quota;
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
use App\Notifications\NewDiscussionMessage;
use App\Filament\Client\Resources\QuotaResource;

class ViewQuota extends ViewRecord
{
    use WithFilePond;use UseDiscussion;use WithFileUploads;

    protected static string $resource = QuotaResource::class;
    protected string $view = 'filament.resources.quota.pages.view-quota';

    #[Validate('required|string|min:5')] 
    public $messageContent = '';
 
    public $attachments = [];
 
    public function sendMessage()
    {
      try{
            $this->validate([ 
                'messageContent' => 'required|min:3|string',
                'attachments' => 'sometimes|nullable|array',
                'attachments.*' => 'max:2048',
            ]);
            DB::beginTransaction();

          
            $discussion = $this->record?->discussion;
            
            if(!$discussion)
            {
                $discussion = Discussion::create([
                    'discussable_id' =>$this->record->id,
                    'discussable_type' =>Quota::class,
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
            DB::commit();
            broadcast(new MessageSent($message))->toOthers();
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
                                ->url(route('filament.admin.resources.quotas.view', ['record' => $this->record?->id])),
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

    }
}
