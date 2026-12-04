<?php

namespace App\Http\Controllers\Api;

use Exception;
use App\Models\Complaint;
use App\Helpers\ApiResponse;
use App\Http\Requests\ComplaintRequest;
use App\Http\Resources\ComplaintResource;
use App\Repositories\ComplaintRepository;
use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\ModelNotFoundException;

/**
 * @OA\Tag(
 *     name="complaints",
 *     description="API Endpoints for client complaints"
 * )
 */
class ComplaintController extends Controller
{
    protected $repository;
    protected $api;

    public function __construct(ComplaintRepository $repository, ApiResponse $api)
    {
        $this->repository = $repository;
        $this->api = $api;
    }

    /**
     * @OA\Get(
     *     path="/api/v1/complaints",
     *     tags={"complaints"},
     *     summary="Get client complaints",
     *     description="Returns paginated list of client's complaints",
     *     operationId="getClientComplaints",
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
     *                    
     *           )
     *             ),
     *             @OA\Property(property="message", type="string", example="Complaints retrieved successfully")
     *         )
     *     )
     * )
     */
    public function index()
    {
        try {
            $complaints = $this->repository->fetchAll();
            return $this->api->success()
                        ->message(trans('api_responses.complaints_retrieved_successfully'))
                        ->payload([
                            'data' =>ComplaintResource::collection($complaints),
                            'pagination' => [
                                'current_page' => $complaints->currentPage(),
                                'last_page' => $complaints->lastPage(),
                                'per_page' => $complaints->perPage(),
                                'total' => $complaints->total(),
                        ]
                        ])
                        ->send();
        } 
        catch (Exception $e) {
            return $this->api->failed()
                        ->message($e->getMessage())
                        ->send();
        }
    }

    /**
     * @OA\Get(
     *     path="/api/v1/complaints/{id}",
     *     tags={"complaints"},
     *     summary="Get complaint details",
     *     description="Returns the details of a specific complaint",
     *     operationId="getComplaintDetails",
     *     security={ {"sanctum": {} }},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Complaint ID",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Complaint retrieved successfully")
     *         )
     *     )
     * )
     */
    public function show($id)
    {
        try {
            $complaint = $this->repository->show($id);
            return $this->api->success()
                        ->message(trans('api_responses.complaint_retrieved_successfully'))
                        ->payload(new ComplaintResource($complaint))
                        ->send();
        } catch (ModelNotFoundException $e) {
            return $this->api->failed()
                        ->message(trans('api_responses.complaint_not_found'))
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
     *     path="/api/v1/complaints/create",
     *     tags={"complaints"},
     *     summary="Create complaint",
     *     description="Create a new complaint",
     *     operationId="createComplaint",
     *     security={ {"sanctum": {} }},
     *     @OA\RequestBody(
     *         @OA\JsonContent(),
     *         @OA\MediaType(
     *             mediaType="application/x-www-form-urlencoded",
     *             @OA\Schema(
     *                 @OA\Property(property="order_id", type="integer", example=1, description="Order ID"),
     *                 @OA\Property(property="reason", type="string", example="Product quality issue", description="Complaint reason"),
     *                 @OA\Property(property="content", type="string", example="Detailed description of the issue", description="Complaint content"),
     *                 @OA\Property(
     *                     property="documents",
     *                     type="array",
     *                     @OA\Items(type="string", format="binary"),
     *                     description="Optional supporting documents"
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Complaint created successfully")
     *         )
     *     )
     * )
     */
    public function create(ComplaintRequest $request)
    {
        try {
            $complaint = $this->repository->store();
            return $this->api->success()
                        ->message(trans('api_responses.complaint_created_successfully'))
                        ->payload(new ComplaintResource($complaint))
                        ->send();
        } catch (Exception $e) {
            return $this->api->failed()
                        ->message($e->getMessage())
                        ->send();
        }
    }

    /**
     * @OA\Put(
     *     path="/api/v1/complaints/{id}/update",
     *     tags={"complaints"},
     *     summary="Update complaint",
     *     description="Update an existing complaint",
     *     operationId="updateComplaint",
     *     security={ {"sanctum": {} }},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Complaint ID",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         @OA\JsonContent(),
     *         @OA\MediaType(
     *             mediaType="application/x-www-form-urlencoded",
     *             @OA\Schema(
     *                 @OA\Property(property="reason", type="string", example="Updated reason", description="Updated complaint reason"),
     *                 @OA\Property(property="content", type="string", example="Updated description", description="Updated complaint content"),
     *                 @OA\Property(
     *                     property="documents",
     *                     type="array",
     *                     @OA\Items(type="string", format="binary"),
     *                     description="Optional supporting documents"
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Complaint updated successfully")
     *         )
     *     )
     * )
     */
    public function update($id, ComplaintRequest $request)
    {
        try {
            $complaint = $this->repository->update($id, $request->validated());
            return $this->api->success()
                        ->message(trans('api_responses.complaint_updated_successfully'))
                        ->payload(new ComplaintResource($complaint))
                        ->send();
        } catch (ModelNotFoundException $e) {
            return $this->api->failed()
                        ->message(trans('api_responses.complaint_not_found'))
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
     * @OA\Delete(
     *     path="/api/v1/complaints/{id}",
     *     tags={"complaints"},
     *     summary="Delete complaint",
     *     description="Delete a complaint",
     *     operationId="deleteComplaint",
     *     security={ {"sanctum": {} }},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Complaint ID",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Complaint deleted successfully")
     *         )
     *     )
     * )
     */
    public function delete($id)
    {
        try {
            $this->repository->delete($id);
            return $this->api->success()
                        ->message(trans('api_responses.complaint_deleted_successfully'))
                        ->send();
        } catch (ModelNotFoundException $e) {
            return $this->api->failed()
                        ->message(trans('api_responses.complaint_not_found'))
                        ->code(404)
                        ->send();
        } catch (Exception $e) {
            return $this->api->failed()
                        ->message($e->getMessage())
                        ->code(500)
                        ->send();
        }
    }
}
