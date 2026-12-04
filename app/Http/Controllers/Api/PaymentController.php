<?php

namespace App\Http\Controllers\Api;

use Exception;
use App\Http\Resources\AccountStatementResource;
use App\Models\Order;
use App\Models\Payment;
use App\Helpers\ApiResponse;
use App\Http\Requests\PaymentRequest;
use App\Http\Resources\OrderResource;
use App\Http\Resources\PaymentResource;
use App\Repositories\PaymentRepository;
use App\Http\Requests\CreateOrderRequest;
use App\Http\Requests\UpdateOrderRequest;
use App\Http\Resources\PreviewOrderResource;
use App\Http\Resources\PreviewPaymentResource;
use Illuminate\Database\Eloquent\ModelNotFoundException;


/**
 * @OA\Tag(
 *     name="Authentication",
 *     description="API Endpoints for user authentication in Trisoline Client Panel"
 * )
 */
class PaymentController extends BaseController
{
    public function __construct(   protected PaymentRepository $repository ,ApiResponse $api){ parent::__construct($api);}
    /**
     * @OA\Get(
     *     path="/api/v1/payments",
     *     tags={"payments"},
     *     summary="Get authenticated client payments",
     *     description="Returns the authenticated client's payments",
     *     operationId="getClientpayments",
     *     security={ {"sanctum": {} }},
     *     @OA\Parameter(  name="search", in="query", description="search payments"),
     *     @OA\Parameter(     @OA\Schema( default=false, type="string",
     *      enum={"latest","oldest"} ),
     *       description="sort payments",
     *       example="latest", in="query", name="sort",
     *      ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(
     *                 property="data",
     *                 type="array",
     *                 @OA\Items(
     *                 @OA\Property(property="id", type="integer", example=1),
     *                 @OA\Property(property="destination", type="string", example="John Doe"),
     *                 @OA\Property(property="payment_type", type="string", example="pending"),
     *                 @OA\Property(property="payment_reason", type="string", example="paid"),
     *                 @OA\Property(property="order", type="string", example="25-05-2025"),
     *                 @OA\Property(property="amount", type="string", example="25-05-2025"),
     *                 @OA\Property(property="status", type="string", example="Example of shipping address"),
     *                 @OA\Property(property="transfered_at", type="string", example="USD"),
     *                 @OA\Property(property="arrived_at", type="integer", example=1)
     *                 )
     *                 
     *             ),
     *             @OA\Property(property="message", type="string", example="payments retrieved successfully")
     *         )
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Unauthenticated",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Unauthenticated")
     *         )
     *     )
     * )
     */

    public function index()
    {
        try{
            $payments =$this->repository->fetchAll();
            return $this->api->success()
                        ->message(trans('api_responses.payments_retrieved_successfully'))
                        ->payload([
                            'data' => (PreviewPaymentResource::collection($payments))->resolve(),
                            'pagination' => [
                                'current_page' => $payments->currentPage(),
                                'last_page' => $payments->lastPage(),
                                'per_page' => $payments->perPage(),
                                'total' => $payments->total(),
                        ]
                        ])
                        ->send();
        }
        catch (Exception $e)
        {
            return $this->api->failed()
                        ->message($e->getMessage())
                        ->send();
        }
    }
    /**
     * @OA\Get(
     *     path="/api/v1/payments/{id}",
     *     tags={"payments"},
     *     summary="Get client payment details",
     *     description="Returns the client's payment details",
     *     operationId="getClientpaymentDetails",
     *     security={ {"sanctum": {} }},
     *     @OA\Parameter(  name="id", in="path", description="payment id", required=true),
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(
     *                 property="data",
     *                 type="object",
     *                 @OA\Property(property="id", type="integer", example=1),
     *                 @OA\Property(property="name", type="string", example="John Doe"),
     *                 @OA\Property(property="client", type="object",
     *                     @OA\Property(property="id", type="integer", example=1),
     *                     @OA\Property(property="name", type="string", example="Client 1"),
     *                     @OA\Property(property="email", type="string", example="email@email.com")
     *                 ),
     *                 @OA\Property(property="status", type="string", example="pending"),
     *                 @OA\Property(property="payment_status", type="string", example="paid"),
     *                 @OA\Property(property="expected_delivery_date", type="string", example="25-05-2025"),
     *                 @OA\Property(property="real_delivery_date", type="string", example="25-05-2025"),
     *                 @OA\Property(property="shipping_address", type="string", example="Example of shipping address"),
     *                 @OA\Property(property="currency", type="string", example="USD"),
     *                 @OA\Property(property="exchange_rate", type="integer", example=1),
     *                 @OA\Property(property="total", type="integer", example=1),
     *                 @OA\Property(property="containers", type="array",  @OA\Items(type="string", example="Big(45):3") ),
     *                 @OA\Property(property="approved_at", type="string", example="25-05-2025"),
     *                 @OA\Property(property="inspected_at", type="string", example="25-05-2025"),
     *                 @OA\Property(property="completed_at", type="string", example="25-05-2025"),
     *                 @OA\Property(property="refuned_at", type="string", example="25-05-2025"),
     *                 @OA\Property(property="rejected_at", type="string", example="25-05-2025"),
     *                 @OA\Property(property="rejection_note", type="string", example="rejection note"),

     *                 
     *             ),
     *             @OA\Property(property="message", type="string", example="payment retrieved successfully")
     *         )
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Unauthenticated",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Unauthenticated")
     *         )
     *     )
     * )
     */

    public function show($id)
    {
        try{
            $payment =$this->repository->show($id);
            return $this->api->success()
                        ->message(trans('api_responses.payment_retrieved_successfully'))
                        ->payload(new PaymentResource($payment))
                        ->send();
        }
        catch (ModelNotFoundException $e)
        {
            return $this->api->failed()
                        ->message($e->getMessage())
                        ->send();
        }
        catch (Exception $e)
        {
            return $this->api->failed()
                        ->message($e->getMessage())
                        ->send();
        }
    }
   
        /**
     * @OA\Post(
     *     path="/api/v1/payment/create",
     *     tags={"payments"},
     *     summary="Create payment",
     *     description="create a new payment",
     *     operationId="createpayment",
     *     @OA\RequestBody(
     *         @OA\JsonContent(),
     *            @OA\MediaType(
     *            mediaType="application/x-www-form-urlencoded",
     *            @OA\Schema(
     *             @OA\Property(property="type", type="string",  enum={"direct","order"}, description="payment type"),
     *             @OA\Property(property="payment_reason", type="integer",  example="payment reason if type is direct", description="payment reason if type is direct"),
     *             @OA\Property(property="payment_id", type="integer",  example="1", description="optional if type is order"),
     *             @OA\Property(property="transfered_at", type="date",  example="25-04-2023", description="date of transfer"),
     *             @OA\Property(property="note", type="string",  example="here is a note", description="optional"),
     *             @OA\Property(property="bank_name", type="string",  example="client bank name", description="client bank name"),
     *             @OA\Property(property="account_number", type="string",  example="client account number", description="client account number"),
     *             @OA\Property(property="swift_code", type="string",  example="client swift_code", description="client swift_code"),
     *             @OA\Property(property="beneficiary_name", type="string",  example="client beneficiary_name", description="client beneficiary_name"),
     *             @OA\Property(property="beneficiary_address", type="string",  example="client beneficiary_address", description="client beneficiary_address"),
     *              @OA\Property(
     *             property="documents",
     *             type="array",
     *             @OA\Items(
     *                 type="object",
     *                 @OA\Property(property="document_name", type="string", example="file.pdf", description="document name")
     *             ),
     *             description="Array of documents"
     *          )
     *            )
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful create",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(
     *                 property="data",
     *                 type="object",
     *                 @OA\Property(property="id", type="integer", example=1),
     *             ),
     *             @OA\Property(property="message", type="string", example="Order created successfully")
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Validation Error"),
     *             @OA\Property(
     *                 property="errors",
     *                 type="object",
     *                 @OA\Property(property="payment_id", type="array", @OA\Items(type="string", example="The payment_id field is required when type is order")),
     *                 @OA\Property(property="type", type="array", @OA\Items(type="string", example="The payment field is required"))
     *             )
     *         )
     *     )
     * )
     */
    public function create(PaymentRequest $request)
    {
        try{
            $payment = $this->repository->store();
            return $this->api->success()
                        ->message(trans('api_responses.payment_created_successfully'))
                        ->payload(new PaymentResource($payment))
                        ->send();
        }
        catch (Exception $e)
        {
            return $this->api->failed()
                        ->message($e->getMessage())
                        ->send();
        }
    }
    /**
     * @OA\Post(
     *     path="/api/v1/payments/{id}/update",
     *     tags={"payments"},
     *     summary="update payment",
     *     description="update an payment",
     *     operationId="upddatePayment",
     *     @OA\RequestBody(
     *         @OA\JsonContent(),
     *            @OA\MediaType(
     *            mediaType="application/x-www-form-urlencoded",
     *            @OA\Schema(
     *             @OA\Property(property="type", type="string",  enum={"direct","order"}, description="payment type"),
     *             @OA\Property(property="payment_reason", type="integer",  example="payment reason if type is direct", description="payment reason if type is direct"),
     *             @OA\Property(property="payment_id", type="integer",  example="1", description="optional if type is order"),
     *             @OA\Property(property="transfered_at", type="date",  example="25-04-2023", description="date of transfer"),
     *             @OA\Property(property="note", type="string",  example="here is a note", description="optional"),
     *             @OA\Property(property="bank_name", type="string",  example="client bank name", description="client bank name"),
     *             @OA\Property(property="account_number", type="string",  example="client account number", description="client account number"),
     *             @OA\Property(property="swift_code", type="string",  example="client swift_code", description="client swift_code"),
     *             @OA\Property(property="beneficiary_name", type="string",  example="client beneficiary_name", description="client beneficiary_name"),
     *             @OA\Property(property="beneficiary_address", type="string",  example="client beneficiary_address", description="client beneficiary_address"),
     *              @OA\Property(
     *             property="documents",
     *             type="array",
     *             @OA\Items(
     *                 type="object",
     *                 @OA\Property(property="document_name", type="string", example="file.pdf", description="document name")
     *             ),
     *             description="Array of documents"
     *          )
     *            )
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful update",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(
     *                 property="data",
     *                 type="object",
     *                 @OA\Property(property="id", type="integer", example=1),
     *             ),
     *             @OA\Property(property="message", type="string", example="Order updated successfully")
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Validation Error"),
     *             @OA\Property(
     *                 property="errors",
     *                 type="object",
     *                 @OA\Property(property="payment_id", type="array", @OA\Items(type="string", example="The payment_id field is required when type is order")),
     *                 @OA\Property(property="type", type="array", @OA\Items(type="string", example="The payment field is required"))
     *             )
     *         )
     *     )
     * )
     */
    public function update($id,PaymentRequest $request)
    {
        try{
            $payment = $this->repository->update($id,$request->validated());
            return $this->api->success()
                        ->message(trans('api_responses.payment_updated_successfully'))
                        ->payload(new PreviewPaymentResource($payment))
                        ->send();
        }
        catch (ModelNotFoundException $e)
        {
            return $this->api->failed()
                        ->message(trans('api_responses.payment_not_found'))
                        ->send();
        }
        catch (Exception $e)
        {
            return $this->api->failed()
                        ->message($e->getMessage())
                        ->send();
        }
    }

    /**
     * @OA\Delete(
     *     path="/api/v1/payments/{id}",
     *     tags={"payments"},
     *     summary="Delete payment",
     *     description="Delete a payment",
     *     operationId="deletePayment",
     *     security={ {"sanctum": {} }},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Payment ID",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Payment deleted successfully")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Payment not found",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Payment not found")
     *         )
     *     ),
     *     @OA\Response(
     *         response=403,
     *         description="Unauthorized",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Unauthorized action")
     *         )
     *     )
     * )
     */
    public function delete($id)
    {
        try {
            $this->repository->delete($id);
            return $this->api->success()
                        ->message(trans('api_responses.payment_deleted_successfully'))
                        ->send();
        } catch (ModelNotFoundException $e) {
            return $this->api->failed()
                        ->message(trans('api_responses.payment_not_found'))
                        ->send();
        } catch (Exception $e) {
            return $this->api->failed()
                        ->message($e->getMessage())
                        ->send();
        }
    }
    /**
     * @OA\Get(
     *     path="/api/v1/payments/account-statement/list",
     *     tags={"payments"},
     *     summary="Get account statement list",
     *     description="Returns the account statement list",
     *     operationId="getAccountStatementList",
     *     security={ {"sanctum": {} }},
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(
     *                 property="data",
     *                 type="array",
     *                 @OA\Items(
     *                 @OA\Property(property="id", type="integer", example=1),
     *                 @OA\Property(property="symbol", type="string", example="USD"),
     *              )
     *             ),
     *             @OA\Property(property="message", type="string", example="account statement list retrieved successfully")
     *         )
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Unauthenticated",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Unauthenticated")
     *         )
     *     )
     * )
     */

     public function accountStatement()
     {
         try{
             $payments = $this->repository->accountStatement();
             return $this->api->success()
                         ->message(trans('api_responses.account_statement_retrieved_successfully'))
                         ->payload([
                            'data' => (AccountStatementResource::collection($payments))->resolve(),
                            'pagination' => [
                                    'current_page' => $payments->currentPage(),
                                    'last_page' => $payments->lastPage(),
                                    'per_page' => $payments->perPage(),
                                    'total' => $payments->total(),
                            ]
                        ])
                         ->send();
         }
         catch (Exception $e)
         {
             return $this->api->failed()
                         ->message($e->getMessage())
                         ->send();
         }
     }
}