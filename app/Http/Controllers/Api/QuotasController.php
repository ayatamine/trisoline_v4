<?php

namespace App\Http\Controllers\Api;

use Exception;
use Log;
use Dompdf\Dompdf;
use Dompdf\Options;
use App\Models\Quota;
use App\Helpers\ApiResponse;
use App\Http\Requests\MessageRequest;
use App\Http\Resources\QuotaResource;
use App\Repositories\QuotaRepository;
use App\Http\Resources\MessageResource;
use App\Http\Requests\CreateQuotaRequest;
use App\Http\Requests\UpdateQuotaRequest;
use App\Http\Resources\PreviewQuotaResource;
use Illuminate\Database\Eloquent\ModelNotFoundException;


/**
 * @OA\Tag(
 *     name="Authentication",
 *     description="API Endpoints for user authentication in Trisoline Client Panel"
 * )
 */
class QuotasController extends BaseController
{
    public function __construct(   protected QuotaRepository $repository ,ApiResponse $api){ parent::__construct($api);}
    /**
     * @OA\Get(
     *     path="/api/v1/quotas",
     *     tags={"quotas"},
     *     summary="Get authenticated client quota",
     *     description="Returns the authenticated client's quotas",
     *     operationId="getClientQuotas",
     *     security={ {"sanctum": {} }},
     *     @OA\Parameter(  name="search", in="query", description="search quotas"),
     *     @OA\Parameter(     @OA\Schema( default=false, type="string",
     *      enum={"latest","oldest"} ),
     *       description="sort quotas",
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
     *                 @OA\Property(property="legal_representative_name", type="string", example="amine"),
     *                 @OA\Property(property="country", type="string", example="SAUDI ARABIA"),
     *                 @OA\Property(property="Address", type="string", example="hdslf lskfsdf sdf 36412"),
     *                 @OA\Property(property="available_budget", type="float", example="458712"),
     *                 @OA\Property(property="currency", type="string", example="USD"),
     *                 @OA\Property(property="service_type", type="string", example="real estate"),
     *                 @OA\Property(property="status", type="string", example="pending"),
     *                 @OA\Property(property="created_at", type="string", example="25-05-2025"),
     *                 )

     *                 
     *             ),
     *             @OA\Property(property="message", type="string", example="quotas retrieved successfully")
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
          
            $quotas =$this->repository->fetchAll();  
            return $this->api->success()
                        ->message(trans('api_responses.quotas_retrieved_successfully'))
                        ->payload([
                            'data' => PreviewQuotaResource::collection($quotas->items())->resolve(),
                            'pagination' => [
                                'current_page' => $quotas->currentPage(),
                                'last_page' => $quotas->lastPage(),
                                'per_page' => $quotas->perPage(),
                                'total' => $quotas->total(),
                        ]
                        ])
                        ->code(200)
                        ->send();
        }
        catch (ModelNotFoundException $e)
        {
            return $this->api->failed()
                        ->message(trans('api_responses.quota_not_found'))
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
     *     path="/api/v1/quotas/{id}",
     *     tags={"quotas"},
     *     summary="Get client quota details",
     *     description="Returns the client's quota details",
     *     operationId="getClientQuotaDetails",
     *     security={ {"sanctum": {} }},
     *     @OA\Parameter(  name="id", in="path", description="quota id", required=true),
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
     *                 @OA\Property(property="legal_representative_name", type="string", example="amine"),
     *                 @OA\Property(property="country", type="string", example="SAUDI ARABIA"),
     *                 @OA\Property(property="Address", type="string", example="hdslf lskfsdf sdf 36412"),
     *                 @OA\Property(property="available_budget", type="float", example="458712"),
     *                 @OA\Property(property="currency", type="string", example="USD"),
     *                 @OA\Property(property="service_type", type="string", example="real estate"),
     *                 @OA\Property(property="status", type="string", example="pending"),
     *                 @OA\Property(property="created_at", type="string", example="25-05-2025"),
     *             ),
     *             @OA\Property(property="message", type="string", example="quota retrieved successfully")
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
            $quota =$this->repository->show($id);

            return $this->api->success()
                        ->message(trans('api_responses.quota_retrieved_successfully'))
                        ->payload(new QuotaResource($quota))
                        ->send();
        }
        catch (ModelNotFoundException $e)
        {
            return $this->api->failed()
                        ->message(trans('api_responses.quota_not_found'))
                        ->code(404)
                        ->send();
        }
        catch (Exception $e)
        {
            return $this->api->failed()
                        ->message($e->getMessage())
                        ->code(500)
                        ->send();
        }
    }
  
        /**
     * @OA\Post(
     *     path="/api/v1/quotas/create",
     *     tags={"quotas"},
     *     summary="Create quota",
     *     description="create a new quota",
     *     operationId="createQuota",
     *     @OA\RequestBody(
     *         @OA\JsonContent(),
     *            @OA\MediaType(
     *            mediaType="application/x-www-form-urlencoded",
     *            @OA\Schema(
     *                 @OA\Property(property="id", type="integer", example=1),
     *                 @OA\Property(property="name", type="string", example="John Doe"),
     *                 @OA\Property(property="legal_representative_name", type="string", example="amine"),
     *                 @OA\Property(property="country", type="string", example="SAUDI ARABIA"),
     *                 @OA\Property(property="Address", type="string", example="hdslf lskfsdf sdf 36412"),
     *                 @OA\Property(property="available_budget", type="float", example="458712"),
     *                 @OA\Property(property="currency", type="string", example="USD"),
     *                 @OA\Property(property="service_type", type="string", example="real estate"),
     *                 @OA\Property(property="status", type="string", example="pending"),
     *                 @OA\Property(property="created_at", type="string", example="25-05-2025"),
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
     *             @OA\Property(property="message", type="string", example="Quota created successfully")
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
    public function create(CreateQuotaRequest $request)
    {
        try{
            $quota = $this->repository->store();
            return $this->api->success()
                        ->message(trans('api_responses.quota_created_successfully'))
                        ->payload(new PreviewQuotaResource($quota))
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
     *     path="/api/v1/quotas/{id}/update",
     *     tags={"quotas"},
     *     summary="update quota",
     *     description="update an quota",
     *     operationId="upddateQuota",
     *     @OA\RequestBody(
     *         @OA\JsonContent(),
     *            @OA\MediaType(
     *            mediaType="application/x-www-form-urlencoded",
     *            @OA\Schema(
     *             @OA\Property(property="name", type="string",  example="quota name", description="quota name here"),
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
     *             @OA\Property(property="message", type="string", example="Quota updated successfully")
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
    public function update($id,UpdateQuotaRequest $request)
    {
        try{
            $quota = $this->repository->update($id,$request->validated());
            return $this->api->success()
                        ->message(trans('api_responses.quota_updated_successfully'))
                        ->payload(new PreviewQuotaResource($quota))
                        ->send();
        }
        catch (ModelNotFoundException $e)
        {
            return $this->api->failed()
                        ->message(trans('api_responses.quota_not_found'))
                        ->code(404)
                        ->send();
        }
        catch (Exception $e)
        {
            return $this->api->failed()
                        ->message($e->getMessage())
                        ->code(500)
                        ->send();
        }
    }
        /**
     * @OA\Post(
     *     path="/api/v1/quotas/{id}/add-file",
     *     tags={"quotas"},
     *     summary="add file to quota",
     *     description="add file to quota",
     *     operationId="addFileToQuota",
     *     @OA\RequestBody(
     *         @OA\JsonContent(),
     *            @OA\MediaType(
     *            mediaType="application/x-www-form-urlencoded",
     *            @OA\Schema(
     *             @OA\Property(property="file", type="string",  example="file.pdf", description="files updloaded in the quota details"),
     *            
     *            )
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful login",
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
    public function addFile($id)
    {
        try{
   
            $files = addExtraFiles( Quota::class,$id,request()->file('files'));
            return $this->api->success()
                        ->message(trans('api_responses.files_added_successfully'))
                        ->payload( $files)
                        ->send();
        }
        catch (ModelNotFoundException $e)
        {
            return $this->api->failed()
                        ->message(trans('api_responses.quota_not_found'))
                        ->code(404)
                        ->send();
        }
        catch (Exception $e)
        {
            return $this->api->failed()
                        ->message($e->getMessage())
                        ->code(500)
                        ->send();
        }
    }
        /**
     * @OA\Delete(
     *     path="/api/v1/quotas/{id}",
     *     tags={"quotas"},
     *     summary="Delete quota",
     *     description="Delete a quota",
     *     operationId="deleteQuota",
     *     security={ {"sanctum": {} }},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Quota ID",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Quota deleted successfully")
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
    public function delete($id)
    {
        try {
            if(Quota::findOrFail($id)) $this->repository->delete($id);
            return $this->api->success()
                        ->message(trans('api_responses.quota_deleted_successfully'))
                        ->send();
        } catch (ModelNotFoundException $e) {
            return $this->api->failed()
                        ->message(trans('api_responses.quota_not_found'))
                        ->code(404)
                        ->send();
        } catch (Exception $e) {
            return $this->api->failed()
                        ->message($e->getMessage())
                        ->code(500)
                        ->send();
        }
    }
    public function printPdf($id)
    {
        try {
            // Fetch the quota data
            $quota = $this->repository->show($id);
            // Initialize Dompdf
            $options = new Options();
            $options->set('defaultFont', 'Courier');
        $dompdf = new Dompdf($options);

        // Load HTML content
        $html = view('pdf.quota', compact('quota'))->render(); // Create a Blade view for the PDF layout
        $dompdf->loadHtml($html);

        // Set paper size and orientation
        $dompdf->setPaper('A4', 'portrait');

        // Render the PDF
        $dompdf->render();

        // Output the generated PDF to Browser
        return $dompdf->stream('quota.pdf', ['Attachment' => false]);
        } catch (ModelNotFoundException $e) {
            return $this->api->failed()
                        ->message(trans('api_responses.quota_not_found'))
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
     *     path="/api/v1/quotas/{id}/change-status/{status}",
     *     tags={"quotas"},
     *     summary="Approve an quota",
     *     description="Updates the status of the quota to approved / rejected",
     *     operationId="changeQuotaStatus",
     *     security={ {"sanctum": {} }},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Quota ID",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Parameter(
     *         name="status",
     *         in="path",
     *         description="Client Action to take on the quota : Approve / Reject",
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
    public function changeQuotaStatus($id,$status)
    {
        try {
            if(!in_array($status, ['approve', 'reject'])) 
            return $this->api->failed()
                ->message(trans('api_responses.invalid_status'))
                ->code(401)
                ->send();
            return $this->api->success()
                ->message($this->repository->changeQuotaStatus($id,$status))
                ->send();
        } catch (ModelNotFoundException $e) {
            return $this->api->failed()
                ->message(trans('api_responses.quota_not_found'))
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
     * @OA\Post(
     *     path="/api/v1/quotas/{id}/send-discussion-message",
     *     tags={"quotas"},
     *     summary="send a discussion message",
     *     description="send a discussion message",
     *     operationId="sendDiscussionMessage",
     *     security={ {"sanctum": {} }},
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
     *                 @OA\Property(property="content", type="string",example="The content field is required"),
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
                        ->message(trans('api_responses.quota_not_found'))
                        ->code(404)
                        ->send();
        }
        catch (Exception $e)
        {
            return $this->api->failed()
                        ->message($e->getMessage())
                        ->code(500)
                        ->send();
        }
    }
}