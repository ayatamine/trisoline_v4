<?php

namespace App\Http\Controllers\Api;

use App\Models\Shipping;
use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\ShippingRequest;
use App\Http\Resources\ShippingResource;
use App\Repositories\DiscussionRepository;
use App\Http\Resources\PreviewShippingResource;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use App\Http\Controllers\Api\ShippingController;

/**
 * @OA\Tag(
 *     name="shippings",
 *     description="API Endpoints for client shippings"
 * )
 */
class DiscussionController extends Controller
{
    protected $repository;
    protected $api;

    public function __construct(DiscussionRepository $repository, ApiResponse $api)
    {
        $this->repository = $repository;
        $this->api = $api;
    }



    
}
