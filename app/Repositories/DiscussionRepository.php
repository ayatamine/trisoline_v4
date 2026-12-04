<?php

namespace App\Repositories;

use Filament\Actions\Action;
use Exception;
use App\Models\File;
use App\Models\User;
use App\Models\Order;
use App\Models\Message;
use App\Models\Product;
use App\Models\Currency;
use App\Models\discussion;
use App\Events\MessageSent;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Filament\Notifications\Notification;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Notifications\NewdiscussionNotification;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Torann\LaravelRepository\Repository as BaseRepository;
use PhpOffice\PhpSpreadsheet\Calculation\Financial\CashFlow\Constant\Periodic\discussions;

class DiscussionRepository extends BaseRepository
{
    /**
     * Specify Model class name
     *
     * @return string
     */
    protected $model = discussion::class;

    /**
     * Orderable columns.
     */
    protected array $orderable = [
        'created_at',
    ];
    protected array $searchable = [
        'query' => [
            'id',
        ],
    ];

    /**
     * create new discussion
     * return discussion
     *  
     */
    public function sendMessage()
    {
      try{
            $this->validate([ 
                'content' => 'required|min:3|string',
                'attachments' => 'sometimes|nullable',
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
                
                    array_push($attachments_names,$attachment->store( 'discussions','public'));
                }
            }
            $message = new Message;
            $message->discussion_id = $discussion->id;
            $message->sender_id = auth()->user()->id;
            $message->content = $this->content;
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
            $this->reset(['content', 'attachments']);
            $this->resetFilePond('attachments');
      }
      catch(Exception $ex)
      {
            DB::rollBack();
            throw $ex;
      }
    }


}