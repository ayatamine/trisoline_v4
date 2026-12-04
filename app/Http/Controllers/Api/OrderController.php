<?php

namespace App\Http\Controllers\Api;

use Exception;
use Storage;
use Log;
use App\Models\Order;
use App\Helpers\ApiResponse;
use Illuminate\Http\Request;
use App\Http\Requests\MessageRequest;
use App\Http\Resources\OrderResource;
use App\Repositories\OrderRepository;
use App\Http\Resources\MessageResource;
use App\Http\Requests\CreateOrderRequest;
use App\Http\Requests\UpdateOrderRequest;
use App\Http\Resources\PreviewOrderResource;
use Illuminate\Database\Eloquent\ModelNotFoundException;


/**
 * @OA\Tag(
 *     name="Authentication",
 *     description="API Endpoints for user authentication in Trisoline Client Panel"
 * )
 */
class OrderController extends BaseController
{
    public function __construct(   protected OrderRepository $repository ,ApiResponse $api){ parent::__construct($api);}
    /**
     * @OA\Get(
     *     path="/api/v1/orders",
     *     tags={"orders"},
     *     summary="Get authenticated client order",
     *     description="Returns the authenticated client's orders",
     *     operationId="getClientOrders",
     *     security={ {"sanctum": {} }},
     *     @OA\Parameter(  name="search", in="query", description="search orders"),
     *     @OA\Parameter(     @OA\Schema( default=false, type="string",
     *      enum={"latest","oldest"} ),
     *       description="sort orders",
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
     *                  @OA\Property(property="id", type="integer", example=1),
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
     *                 @OA\Property(property="containers", type="array",  @OA\Items(type="string", example="Big(45):3")),
     *                 @OA\Property(property="approved_at", type="string", example="25-05-2025"),
     *                 @OA\Property(property="inspected_at", type="string", example="25-05-2025"),
     *                 @OA\Property(property="completed_at", type="string", example="25-05-2025"),
     *                 @OA\Property(property="refuned_at", type="string", example="25-05-2025"),
     *                 @OA\Property(property="rejected_at", type="string", example="25-05-2025"),
     *                 @OA\Property(property="rejection_note", type="string", example="rejection note"),
     *                 )

     *                 
     *             ),
     *             @OA\Property(property="message", type="string", example="orders retrieved successfully")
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
            $orders =$this->repository->fetchAll();
            return $this->api->success()
                        ->message(trans('api_responses.orders_retrieved_successfully'))
                        ->payload([
                            'data' => (OrderResource::collection($orders))->resolve(),
                            'pagination' => [
                                'current_page' => $orders->currentPage(),
                                'last_page' => $orders->lastPage(),
                                'per_page' => $orders->perPage(),
                                'total' => $orders->total(),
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
     *     path="/api/v1/orders/{id}",
     *     tags={"orders"},
     *     summary="Get client order details",
     *     description="Returns the client's order details",
     *     operationId="getClientOrderDetails",
     *     security={ {"sanctum": {} }},
     *     @OA\Parameter(  name="id", in="path", description="order id", required=true),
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
     *             @OA\Property(property="message", type="string", example="order retrieved successfully")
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
            $order =$this->repository->show($id);
            return $this->api->success()
                        ->message(trans('api_responses.order_retrieved_successfully'))
                        ->payload(new OrderResource($order))
                        ->send();
        }
        catch (ModelNotFoundException $e)
        {
            return $this->api->failed()
                        ->message(trans('api_responses.order_not_found'))
                        ->code(404)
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
     *     path="/api/v1/my-products",
     *     tags={"globals"},
     *     summary="Get client products",
     *     description="Returns the client's order products",
     *     operationId="getClientProducts",
     *     security={ {"sanctum": {} }},
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(
     *                 property="data",
     *                 type="object",
     *                 @OA\Property(property="id", type="integer", example=1),
     *                 @OA\Property(property="name", type="string", example="Product 1"),
     *                 @OA\Property(property="quantity", type="integer", example="2"),
     *                 @OA\Property(property="expected_price", type="string", example="14522"),
     *                 @OA\Property(property="image", type="string", example="image.png"),
     *             ),
     *             @OA\Property(property="message", type="string", example="client products retrieved successfully")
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

    public function myProducts()
    {
        try{
            $products = $this->repository->myProducts();
            return $this->api->success()
                        ->message(trans('api_responses.products_retrieved_successfully'))
                        ->payload($products->map(function ($product) {
                            return [
                                'id'=>$product->id,
                                'name'=>$product->name,
                                'price'=>$product->price,
                                'expected_price'=>$product->expected_price,
                                'quantity'=>$product->quantity,
                                'thumbnail'=>Storage::url($product->thumbnail),
                            ];
                        }))
                        ->send();
        }
        catch (ModelNotFoundException $e)
        {
            return $this->api->failed()
                        ->message(trans('api_responses.products_not_found'))
                        ->code(404)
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
     *     path="/api/v1/my-shipping-addresses",
     *     tags={"globals"},
     *     summary="Get client shippingAddress",
     *     description="Returns the client's order shippingAddress",
     *     operationId="getClientshippingAddress",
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
     *                 @OA\Property(property="full_address", type="string", example="china dio, ningbo 24510 315"),
     *              )
     *             ),
     *             @OA\Property(property="message", type="string", example="client products retrieved successfully")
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

    public function myShippingAddresses()
    {
        try{
            $addresses = $this->repository->myShippingAddresses();
            return $this->api->success()
                        ->message(trans('api_responses.shipping_addresses_retrieved_successfully'))
                        ->payload($addresses->map(function ($address) {
                            return [
                                'id'=>$address->id,
                                'full_address'=>$address->full_address
                            ];
                        }))
                        ->send();
        }
        catch (ModelNotFoundException $e)
        {
            return $this->api->failed()
                        ->message('Shipping addresses not found')
                        ->code(404)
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
     *     path="/api/v1/currencies",
     *     tags={"globals"},
     *     summary="Get available currencies",
     *     description="Returns the available currencies",
     *     operationId="getCurrencies",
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
     *             @OA\Property(property="message", type="string", example="currencies retrieved successfully")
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

    public function currencies()
    {
        try{
            $currencies = $this->repository->activeCurrencies();
            return $this->api->success()
                        ->message(trans('api_responses.currencies_retrieved_successfully'))
                        ->payload($currencies->map(function ($address) {
                            return [
                                'id'=>$address->id,
                                'name'=>$address->name,
                                'symbol'=>$address->symbol
                            ];
                        }))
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
     *     path="/api/v1/orders/create",
     *     tags={"orders"},
     *     summary="Create order",
     *     description="create a new order",
     *     operationId="createOrder",
     *     @OA\RequestBody(
     *         @OA\JsonContent(),
     *            @OA\MediaType(
     *            mediaType="application/x-www-form-urlencoded",
     *            @OA\Schema(
     *             @OA\Property(property="name", type="string",  example="order name", description="order name here"),
     *             @OA\Property(property="shipping_address_id", type="integer",  enum={"shipping address 1":1,"shipping address 2":2, "shipping address 3":3}, description="Client's shipping address id selected from client shipping addresses list"),
     *             @OA\Property(property="currency_id", type="string",  enum={"USD":1,"CNY":2}, description="currency id / if not usd then the exchange rate is required"),
     *             @OA\Property(property="exchange_rate", type="string",  example="0.14", description="exchange rate of registeration date"),
     *             @OA\Property(
     *             property="containers",
     *             type="array",
     *             @OA\Items(
     *                 type="object",
     *                 @OA\Property(property="type", type="string", example="big_container", enum={"big_container", "medium_container", "small_container"}, description="Container type"),
     *                 @OA\Property(property="count", type="integer", example=3, description="Number of containers")
     *             ),
     *             description="Array of containers with their types and counts"
     *              ),
     *              @OA\Property(
     *             property="products",
     *             type="array",
     *             @OA\Items(
     *                 type="object",
     *                 @OA\Property(property="id", type="integer", example="1", description="the selected product id"),
     *                 @OA\Property(property="quantity", type="integer", example="1254", description="the selected product quantity"),
     *                 @OA\Property(property="price", type="flaot", example="1", description="the selected product price"),
     *             ),
     *             description="Array of containers with their types and counts"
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
     *                 @OA\Property(property="name", type="array", @OA\Items(type="string", example="The name is require")),
     *                 @OA\Property(property="excchange_rate", type="array", @OA\Items(type="string", example="The exchange rate field is required"))
     *             )
     *         )
     *     )
     * )
     */
    public function create(CreateOrderRequest $request)
    {
        try{
            $order = $this->repository->store();
            return $this->api->success()
                        ->message(trans('api_responses.order_created_successfully'))
                        ->payload(new PreviewOrderResource($order))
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
     *     path="/api/v1/orders/{id}/update",
     *     tags={"orders"},
     *     summary="update order",
     *     description="update an order",
     *     operationId="upddateOrder",
     *     @OA\RequestBody(
     *         @OA\JsonContent(),
     *            @OA\MediaType(
     *            mediaType="application/x-www-form-urlencoded",
     *            @OA\Schema(
     *             @OA\Property(property="name", type="string",  example="order name", description="order name here"),
     *             @OA\Property(property="shipping_address_id", type="integer",  enum={"shipping address 1":1,"shipping address 2":2, "shipping address 3":3}, description="Client's shipping address id selected from client shipping addresses list"),
     *             @OA\Property(property="currency_id", type="string",  enum={"USD":1,"CNY":2}, description="currency id / if not usd then the exchange rate is required"),
     *             @OA\Property(property="exchange_rate", type="string",  example="0.14", description="exchange rate of registeration date"),
     *             @OA\Property(
     *             property="containers",
     *             type="array",
     *             @OA\Items(
     *                 type="object",
     *                 @OA\Property(property="type", type="string", example="big_container", enum={"big_container", "medium_container", "small_container"}, description="Container type"),
     *                 @OA\Property(property="count", type="integer", example=3, description="Number of containers")
     *             ),
     *             description="Array of containers with their types and counts"
     *            ),
     *            @OA\Property(
     *             property="products",
     *             type="array",
     *             @OA\Items(
     *                 type="object",
     *                 @OA\Property(property="id", type="integer", example="1", description="the selected product id"),
     *                 @OA\Property(property="quantity", type="integer", example="1254", description="the selected product quantity"),
     *                 @OA\Property(property="price", type="flaot", example="1", description="the selected product price"),
     *             ),
     *             description="Array of containers with their types and counts"
     *             )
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
     *                 @OA\Property(property="name", type="array", @OA\Items(type="string", example="The name is require")),
     *                 @OA\Property(property="excchange_rate", type="array", @OA\Items(type="string", example="The exchange rate field is required"))
     *             )
     *         )
     *     )
     * )
     */
    public function update($id,UpdateOrderRequest $request)
    {
        try{
            $order = $this->repository->update($id,$request->validated());
            return $this->api->success()
                        ->message(trans('api_responses.order_updated_successfully'))
                        ->payload(new PreviewOrderResource($order))
                        ->send();
        }
        catch (ModelNotFoundException $e)
        {
            return $this->api->failed()
                        ->message(trans('api_responses.order_not_found'))
                        ->code(404)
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
     *     path="/api/v1/orders/{id}/add-file",
     *     tags={"orders"},
     *     summary="add file to order",
     *     description="add file to order",
     *     operationId="addFileToOrder",
     *     @OA\RequestBody(
     *         @OA\JsonContent(),
     *            @OA\MediaType(
     *            mediaType="application/x-www-form-urlencoded",
     *            @OA\Schema(
     *             @OA\Property(property="file", type="string",  example="file.pdf", description="files updloaded in the order details"),
     *            
     *            )
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful done",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(
     *                 property="data",
     *                 type="object",
     *                 @OA\Property(property="id", type="integer", example=1),
     *             ),
     *             @OA\Property(property="message", type="string", example="file added successfully")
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
     *                 @OA\Property(property="file", type="string",example="The file field is required"),
     *             )
     *         )
     *     )
     * ))
     */
    public function addFile($id)
    {
        try{
            $files = addExtraFiles(Order::class,$id,request()->file('files'));
            return $this->api->success()
                        ->message(trans('api_responses.files_added_successfully'))
                        ->payload( payload: $files)
                        ->send();
        }
        catch (ModelNotFoundException $e)
        {
            return $this->api->failed()
                        ->message(trans('api_responses.order_not_found'))
                        ->code(404)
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
     *     path="/api/v1/orders/{id}/send-discussion-message",
     *     tags={"orders"},
     *     summary="send a discussion message",
     *     description="send a discussion message",
     *     operationId="sendOrderDiscussionMessage",
     *     @OA\RequestBody(
     *         @OA\JsonContent(),
     *            @OA\MediaType(
     *            mediaType="application/x-www-form-urlencoded",
     *            @OA\Schema(
     *             @OA\Property(property="content", type="string",  example="some content here", description="discussion message content"),
     *             @OA\Property(property="file", type="string",  example="file.pdf", description="attachments if exists"),
     *            
     *            )
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful sent",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(
     *                 property="data",
     *                 type="object",
     *                 @OA\Property(property="id", type="integer", example=1),
     *             ),
     *             @OA\Property(property="message", type="string", example="file added successfully")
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
     *                 @OA\Property(property="file", type="string",example="The file field is required"),
     *             )
     *         )
     *     )
     * )
     */
    public function sendDiscussionMessage($id,MessageRequest $request)
    {
        try
        {
            $message = $this->repository->sendDiscussionMessage($id,$request->validated());
            
            if(gettype($message) != 'string')
            {
            return $this->api->success()
                        ->message(trans('api_responses.message_send_successfully'))
                        ->payload(  new MessageResource($message))
                        ->send();
            }
            Log::info('$message',[$message]);
            return $this->api->success()
                        ->message(trans('api_responses.validation_error'))
                        ->payload(  $message)
                        ->code(403)
                        ->send();
        }
        catch (ModelNotFoundException $e)
        {
            return $this->api->failed()
                        ->message(trans('api_responses.order_not_found'))
                        ->code(404)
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
     *     path="/api/v1/orders/{id}",
     *     tags={"orders"},
     *     summary="Delete order",
     *     description="Delete an order",
     *     operationId="deleteOrder",
     *     security={ {"sanctum": {} }},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Order ID",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Order deleted successfully")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Order not found",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Order not found")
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
            if(Order::findOrFail($id)) $this->repository->delete($id);
            return $this->api->success()
                        ->message(trans('api_responses.order_deleted_successfully'))
                        ->code(200)
                        ->send();
        } catch (ModelNotFoundException $e) {
            return $this->api->failed()
                        ->message(trans('api_responses.order_not_found'))
                        ->code(404)
                        ->send();
        } catch (Exception $e) {
            return $this->api->failed()
                        ->message($e->getMessage())
                        ->code(500)
                        ->send();
        }
    }
    /**
     * @OA\patch(
     *     path="/api/v1/orders/{id}/change-status/{status}",
     *     tags={"orders"},
     *     summary="Approve / reject an order by client",
     *     description="Updates the status of the order to approved / rejected",
     *     operationId="changeOrderStatus",
     *     security={ {"sanctum": {} }},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Order ID",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Parameter(
     *         name="status",
     *         in="path",
     *         description="Client Action to take on the order : Approve / Reject",
     *         required=true,
     *         @OA\Schema(type="string", enum={"approve", "reject"})
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Quota approved / rejected successfully"),
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Quota not found",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Quota not found")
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
    public function processOrderState($id,$status)
    {
        try {
            if(!in_array($status, ['approve', 'reject'])) 
            return $this->api->failed()
                ->message(trans('api_responses.invalid_status'))
                ->code(400)
                ->send();
            return $this->api->success()
                ->message($this->repository->processOrderState($id,$status))
                ->send();
        } catch (ModelNotFoundException $e) {
            return $this->api->failed()
                ->message(trans('api_responses.order_not_found'))
                ->code(404)
                ->send();
        } catch (Exception $e) {
            return $this->api->failed()
                ->message($e->getMessage())
                ->code(500)
                ->send();
        }
    }
            /**
     * @OA\Get(
     *     path="/api/v1/orders/payment-partitions/list",
     *     tags={"orders"},
     *     summary="Get available payment partitions",
     *     description="Returns the available payment partitions",
     *     operationId="getPaymentPartitions",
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
     *             @OA\Property(property="message", type="string", example="partitions retrieved successfully")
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

     public function partitions()
     {
         try{
             $partitions = $this->repository->partitions();
             return $this->api->success()
                         ->message(trans('api_responses.partitions_retrieved_successfully'))
                         ->payload($partitions)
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