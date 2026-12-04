<?php

namespace App\Repositories;

use Exception;
use App\Models\User;
use App\Models\Shipping;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Filament\Notifications\Notification;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Torann\LaravelRepository\Repository as BaseRepository;

class ShippingRepository extends BaseRepository
{
    /**
     * Specify Model class name
     *
     * @return string
     */
    protected $model = Shipping::class;

    protected array $fieldSearchable = [
        'reason',
        'content',
        'status',
    ];

    /**
     * Get client shippings with optional status filter
     * @param string|null $status
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function fetchAll(?string $status = null, int $perPage = 10): LengthAwarePaginator
    {
        $query = $this->model::query()
                    ->whereHas('order',function($query){
                        $query->whereClientId(request()->user()?->client?->id);
                    });

        if (request()->search) {
            $query->where('departure_port', 'like', '%' . request()->search . '%')
                ->orWhere('arrival_port', 'like', '%' . request()->search . '%')
                ->orWhere('note', 'like', '%' . request()->search . '%')
                ->orWhere('start_date', 'like', '%' . request()->search . '%')
                ->orWhere('delivery_duration', 'like', '%' . request()->search . '%');
        }

        if ($status && $status != 'all') {
            $query->where('status', $status);
        }

        return $query->latest()->paginate($perPage);
    }

    /**
     * Get client shipping using id
     * @param int $id
     * @return Shipping
     */
    public function show(int $id): Shipping
    {
        try {
                return Shipping::whereHas('order',function($query){
                    $query->whereClientId(request()->user()?->client?->id);
                })
                ->with([ 'containers','containers.products'])
                ->findOrFail($id);
        } catch (ModelNotFoundException $e) {
            throw new ModelNotFoundException($e);
        }
    }

    /**
     * Create new shipping
     * @return Shipping
     */
    public function store(): Shipping
    {
        try {
            DB::beginTransaction();
            $data = request()->all();
            $data['user_id'] = request()->user()?->id;
            $data['status'] = 'under_review';

            $documents = request()->documents;
            unset($data['documents']);

            $shipping = Shipping::create($data);

            if (isset($documents) && count($documents)) {
                $doc_list = [];
                foreach ($documents as $document) {
                    $path = Storage::put('shippings', $document);
                    array_push($doc_list, $path);
                }
                $shipping->documents = $doc_list;
                $shipping->save();
            }

            // Notify admins
            // $recipients = User::role(['super-admin', 'order_manager'])->get();
            // foreach ($recipients as $recipient) {
            //     $recipient->notify(
            //         Notification::make()
            //             ->title(trans('dash.new_shipping_received'))
            //             ->body(trans('dash.shipping_action_to_take'))
            //             ->actions([
            //                 \Filament\Notifications\Actions\Action::make('view')
            //                     ->button()
            //                     ->url(route('filament.admin.resources.shippings.view', ['record' => $shipping->id])),
            //             ])
            //             ->toDatabase()
            //     );
            // }

            DB::commit();
            return $shipping;
        } catch (Exception $ex) {
            DB::rollBack();
            throw $ex;
        }
    }

    /**
     * Update a shipping
     * @param int $id
     * @param array $data
     * @return Shipping
     */
    public function update($id, array $data): Shipping
    {
        try {
            DB::beginTransaction();
            
            $documents = request()->documents ?? [];
            unset($data['documents']);

            $shipping = Shipping::where('user_id', request()->user()?->id)
                ->findOrFail($id);
            
            $shipping->update($data);
           
            if (isset($documents) && count($documents)) {
                $doc_list = [];
                foreach ($documents as $document) {
                    $path = Storage::put('shippings', $document);
                    array_push($doc_list, $path);
                }
           
                $shipping->documents = $doc_list;
                $shipping->save();
            }

            DB::commit();
            return $shipping->fresh();
        } catch (Exception $ex) {
            DB::rollBack();
            throw $ex;
        }
    }

    /**
     * Delete a shipping
     * @param int $id
     * @return bool
     */
    public function delete($id): bool
    {
        try {
            DB::beginTransaction();
            $shipping = Shipping::where('user_id', request()->user()?->id)
                ->findOrFail($id);
            
            // Delete associated documents
            if (!empty($shipping->documents)) {
                foreach ($shipping->documents as $document) {
                    Storage::delete($document);
                }
            }
            
            $shipping->delete();
            DB::commit();
            return true;
        } catch (Exception $ex) {
            DB::rollBack();
            throw $ex;
        }
    }
}
