<?php

namespace App\Repositories;

use Filament\Actions\Action;
use Exception;
use App\Models\File;
use App\Models\User;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Currency;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use App\Mail\Admin\NewPaymentEmail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Filament\Notifications\Notification;
use App\Notifications\NewPaymentNotification;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Torann\LaravelRepository\Repository as BaseRepository;
use PhpOffice\PhpSpreadsheet\Calculation\Financial\CashFlow\Constant\Periodic\Payments;

class PaymentRepository extends BaseRepository
{
    /**
     * Specify Model class name
     *
     * @return string
     */
    protected $model = Payment::class;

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
     * Get client orders with optional status filter
     * @param string|null $status
     * @param int $perPage
     * @return LengthAwarePaginator
     *  
     */
    public function fetchAll(?string $status = null, int $perPage = 10): LengthAwarePaginator
    {
    
        $query = $this->model::query()
            ->where('client_id', request()->user()?->client?->id)
            ->with('client')
            ->with('order');
     
        // Apply filters using `when`
        $query->when(request()->search, function ($query) {
            $query->where(function ($query) {
                $query->where('bank_name', 'like', '%' . request()->search . '%')
                      ->orWhere('account_number', 'like', '%' . request()->search . '%');
            });
        })
        ->when(request()->status && request()->status != 'all', function ($query) {
            $query->where('status', request()->status);
        })
        ->when(request()->type == "services", function ($query) {
            $query->where('type', request()->type);
        })
        ->when(!request()->type, function ($query) {
            $query->where('type','!=', 'services');
        })
        ->when(request()->sort, function ($query) {
            $query->orderBy('created_at', request()->sort == "latest" ? "desc" : "asc");
        });
    
      
        return $query->paginate($perPage);
    }
      /**
     * Get client payment using id
     * @param int $payment_id
     *  
     */
    public function show(int $id): Payment
    {
        try{
        $payment = Payment::with('client')
            ->where('client_id', request()->user()?->client?->id)->with('client')
            ->with('order')  
            ->findOrFail($id);  

        return $payment;
        }
        catch(ModelNotFoundException $e){
            throw new ModelNotFoundException($e);
        }
    }
      /**
     * Get client account statement
     *  
     */
    public function accountStatement():  LengthAwarePaginator
    {
        $payments = Payment::with('client')
            ->where('client_id', request()->user()?->client?->id)->with('client')
            ->with('order')  
            ->paginate(10);

        return $payments;
    }
    /**
     * create new payment
     * return payment
     *  
     */
    public function store(): Payment
    {
        try{
            DB::beginTransaction();
            $data = request()->all();
            $data['client_id'] = request()->user()?->client?->id;
            $data['bank_account_type'] = "USD";
           
            $documents = request()->documents;
            unset($data['documents']);
            $payment = Payment::create($data);
            if(isset($documents) && count($documents))
            {
                //upload documents
                $doc_list =[];
                foreach ($documents as $document) {
                    $path = Storage::put('clients_payments', $document);
                    array_push($doc_list, $path);
                }
                $payment->documents = $doc_list;
                $payment->save();
            }
          
            DB::commit();
            $payment->client?->user?->notify( new NewPaymentNotification($payment));
            $payment->client?->user?->notify( new \App\Notifications\Imediate\NewPaymentNotification($payment));
            $recipients = User::role(['super-admin', 'order_manager'])->get();

            foreach($recipients as $recipient){
                if($recipient->hasAnyRole(['super-admin', 'super_admin'])) Mail::to(Setting::first()->contact_email)->send( new NewPaymentEmail($payment));
                if($recipient->hasRole('order_manager')) Mail::to($recipient->email)->send( new NewPaymentEmail($payment));
                
                
                $recipient->notify(
                        Notification::make()
                            ->title(trans('dash.creation_success',['MODEL'=>trans_choice('payment',1)]))
                            ->body(trans('dash.payment_action_to_take'))
                            ->actions([
                                Action::make('view')
                                    ->button()
                                    ->url(route('filament.admin.resources.orders.view',['record'=>$payment->id])),
                            ])
                            ->toDatabase()
                    );
                    
            }
            
            return   $payment->fresh();

        }
        catch(Exception $ex)
        {
            DB::rollBack();
            throw $ex;
        }
    }
    /**
     * update a payment
     * return payment
     *  
     */
    public function update($id,$data): Payment
    {
        try{
            DB::beginTransaction();
            
            $documents = request()->documents ?? [];
            unset($data['documents']);
            $payment = Payment::whereClientId(request()->user()?->client?->id)->findOrFail($id);
            $payment->update($data);
            if(isset($documents) && count($documents))
            {
                //upload documents
                $doc_list =[];
                foreach ($documents as $document) {
                    $path = Storage::put('clients_payments', $document);
                    array_push($doc_list, $path);
                }
                $payment->documents = $doc_list;
                $payment->save();
            }
            DB::commit();
            return  $payment->fresh();

        }
        catch(Exception $ex)
        {
            DB::rollBack();
            throw $ex;
        }
    }

    /**
     * Delete a payment
     * @param int $id
     * @return bool
     */
    public function delete($id): bool
    {
        try {
            DB::beginTransaction();
            $payment = Payment::whereClientId(request()->user()?->client?->id)->findOrFail($id);
            $payment->delete();
            DB::commit();
            return true;
        } catch (Exception $ex) {
            DB::rollBack();
            throw $ex;
        }
    }

}