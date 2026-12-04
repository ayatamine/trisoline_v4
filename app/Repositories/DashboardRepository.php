<?php

namespace App\Repositories;

use Exception;
use Carbon\Carbon;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Shipping;
use App\Models\Quota;
use App\Models\Complaint;
use Flowframe\Trend\Trend;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Torann\LaravelRepository\Repository as BaseRepository;

class DashboardRepository extends BaseRepository
{
    /**
     * Specify Model class name
     *
     * @return string
     */
    protected $model = Complaint::class;



    /**
     * Get client complaints with optional status filter
     * @param date|null $date_start
     * @param date|null $date_end
     * @return array
     */
    public function ordersChart():array
    {
     
            $dateStart = request()->date_start ? Carbon::createFromDate(request()->date_start) : now()->startOfMonth();
            $dateEnd =   request()->date_end ? Carbon::createFromDate(request()->date_end) : now()->endOfMonth();
            
            $completed = Trend::model(Order::class)
            ->query(  
                Order::query()
                ->whereClientId(request()->user()->client->id)->status('approved')
            )
            ->between(
                start: $dateStart ?? now()->startOfYear(),
                end: $dateEnd ?? now()->endOfYear(),
            )
            ->perDay()
            ->count();
            $incompleted = Trend::model(Order::class)
            ->query(  
                Order::query()
                ->whereClientId(request()->user()->client->id)->status('approved')
                ->orWhere('status','inspected')
            )
            ->between(
                start: $dateStart ?? now()->startOfYear(),
                end: $dateEnd  ?? now()->endOfYear(),
            )
            ->perDay()
            ->count();
            $pending = Trend::model(Order::class)
            ->query(  
                Order::query()
                ->whereClientId(request()->user()->client->id)->status('pending')
            )
            ->between(
                start: $dateStart ?? now()->startOfYear(),
                end: $dateEnd  ?? now()->endOfYear(),
            )
            ->perDay()
            ->count();
            
             return array('completed'=>$completed,'incompleted'=>$incompleted,"pending"=>$pending);
    }
    public function quotasChart():array
    {
     
            $dateStart = request()->date_start ? Carbon::createFromDate(request()->date_start) : now()->startOfMonth();
            $dateEnd =   request()->date_end ? Carbon::createFromDate(request()->date_end) : now()->endOfMonth();
            
            $completed = Trend::model(Quota::class)
            ->query(  
                Quota::query()
                ->whereClientId(request()->user()->client->id)->status('approved')
            )
            ->between(
                start: $dateStart ?? now()->startOfYear(),
                end: $dateEnd ?? now()->endOfYear(),
            )
            ->perDay()
            ->count();
            $incompleted = Trend::model(Quota::class)
            ->query(  
                Quota::query()
                ->whereClientId(request()->user()->client->id)->status('approved')
                ->orWhere('status','inspected')
            )
            ->between(
                start: $dateStart ?? now()->startOfYear(),
                end: $dateEnd  ?? now()->endOfYear(),
            )
            ->perDay()
            ->count();
            $pending = Trend::model(Quota::class)
            ->query(  
                Quota::query()
                ->whereClientId(request()->user()->client->id)->status('pending')
            )
            ->between(
                start: $dateStart ?? now()->startOfYear(),
                end: $dateEnd  ?? now()->endOfYear(),
            )
            ->perDay()
            ->count();
            
             return array('completed'=>$completed,'incompleted'=>$incompleted,"pending"=>$pending);
    }


       /**
     * Get client orders with optional status filter
     * @param string|null $status
     * @param int $perPage
     * @return LengthAwarePaginator
     *  
     */
    public function orders(?string $status = null, int $perPage = 4): LengthAwarePaginator
    {

        $query = Order::query()
            ->where('client_id', request()->user()?->client?->id)->with('client')
            ->with('currency')
            ->with('shippingAddress')            ;  

        if (request()->search) {
            $query->where('name', 'like', '%' . request()->search . '%');
        }
        if ($status) {
            $query->where('status', $status);
        }
        if (request()->sort) {
            $query->orderBy('created_at', request()->sort =="latest" ? "desc":"asc");
        }

        return $query->select(['id','name','expected_delivery_date','real_delivery_date','shipping_address_id','currency_id','created_at','status'])->paginate($perPage);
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
        /**
     * Get client dashboard cards statistics 
     * @return array
     */
    public function dashboardStatistics()
    {
        return [
            'total_payments' => Payment::whereClientId(request()->user()->client->id)->count(),
            'total_quotations' => Quota::whereClientId(request()->user()->client->id)->count(),
            'total_orders' => Order::whereClientId(request()->user()->client->id)->count(),
            'total_shippings' =>Shipping::whereHas('order',function($query){
                $query->whereClientId(request()->user()?->client?->id);
             })->count(),
        ];
    }
}
