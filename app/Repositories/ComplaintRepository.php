<?php

namespace App\Repositories;

use Exception;
use App\Models\User;
use App\Models\Complaint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Filament\Notifications\Notification;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Torann\LaravelRepository\Repository as BaseRepository;

class ComplaintRepository extends BaseRepository
{
    /**
     * Specify Model class name
     *
     * @return string
     */
    protected $model = Complaint::class;

    protected array $fieldSearchable = [
        'reason',
        'content',
        'status',
    ];

    /**
     * Get client complaints with optional status filter
     * @param string|null $status
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function fetchAll(?string $status = null, int $perPage = 10): LengthAwarePaginator
    {
        $query = $this->model::query()
            ->where('user_id', request()->user()?->id)
            ->when($status = request()->status, function($query) use ($status){
                 $query->where('status', $status);
            })
            ->with(['order', 'user']);

        if (request()->search) {
            $query->where('reason', 'like', '%' . request()->search . '%')
                ->orWhere('content', 'like', '%' . request()->search . '%');
        }


        return $query->latest()->paginate($perPage);
    }

    /**
     * Get client complaint using id
     * @param int $id
     * @return Complaint
     */
    public function show(int $id): Complaint
    {
        try {
            return Complaint::where('user_id', request()->user()?->id)
                ->with(['order', 'user'])
                ->findOrFail($id);
        } catch (ModelNotFoundException $e) {
            throw new ModelNotFoundException($e);
        }
    }

    /**
     * Create new complaint
     * @return Complaint
     */
    public function store(): Complaint
    {
        try {
            DB::beginTransaction();
            $data = request()->all();
            $data['user_id'] = request()->user()?->id;
            $data['status'] = 'under_review';

            $documents = request()->documents;
            unset($data['documents']);

            $complaint = Complaint::create($data);

            if (isset($documents) && count($documents)) {
                $doc_list = [];
                foreach ($documents as $document) {
                    $path = Storage::put('complaints', $document);
                    array_push($doc_list, $path);
                }
                $complaint->documents = $doc_list;
                $complaint->save();
            }

            // Notify admins
            // $recipients = User::role(['super-admin', 'order_manager'])->get();
            // foreach ($recipients as $recipient) {
            //     $recipient->notify(
            //         Notification::make()
            //             ->title(trans('dash.new_complaint_received'))
            //             ->body(trans('dash.complaint_action_to_take'))
            //             ->actions([
            //                 \Filament\Notifications\Actions\Action::make('view')
            //                     ->button()
            //                     ->url(route('filament.admin.resources.complaints.view', ['record' => $complaint->id])),
            //             ])
            //             ->toDatabase()
            //     );
            // }

            DB::commit();
            return $complaint;
        } catch (Exception $ex) {
            DB::rollBack();
            throw $ex;
        }
    }

    /**
     * Update a complaint
     * @param int $id
     * @param array $data
     * @return Complaint
     */
    public function update($id, array $data): Complaint
    {
        try {
            DB::beginTransaction();
            
            $documents = request()->documents ?? [];
            unset($data['documents']);

            $complaint = Complaint::where('user_id', request()->user()?->id)
                ->findOrFail($id);
            $complaint->order_id=null;
            $complaint->payment_id=null;
            $complaint->update($data);
           
            if (isset($documents) && count($documents)) {
                $doc_list = [];
                foreach ($documents as $document) {
                    $path = Storage::put('complaints', $document);
                    array_push($doc_list, $path);
                }
           
                $complaint->documents = $doc_list;
                $complaint->save();
            }

            DB::commit();
            return $complaint->fresh();
        } catch (Exception $ex) {
            DB::rollBack();
            throw $ex;
        }
    }

    /**
     * Delete a complaint
     * @param int $id
     * @return bool
     */
    public function delete($id): bool
    {
        try {
            DB::beginTransaction();
            $complaint = Complaint::where('user_id', request()->user()?->id)
                ->findOrFail($id);
            
            // Delete associated documents
            if (!empty($complaint->documents)) {
                foreach ($complaint->documents as $document) {
                    Storage::delete($document);
                }
            }
            
            $complaint->delete();
            DB::commit();
            return true;
        } catch (Exception $ex) {
            DB::rollBack();
            throw $ex;
        }
    }
}
