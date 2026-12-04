<?php

namespace App\Http\Controllers\Api;

use Exception;
use GuzzleHttp\Client;
use App\Models\Shipping;
use App\Helpers\ApiResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\ShippingRequest;
use App\Http\Resources\ShippingResource;
use App\Repositories\ShippingRepository;
use App\Http\Resources\PreviewShippingResource;
use Illuminate\Database\Eloquent\ModelNotFoundException;

/**
 * @OA\Tag(
 *     name="shippings",
 *     description="API Endpoints for client shippings"
 * )
 */
class ShippingController extends Controller
{
    protected $repository;
    protected $api;

    public function __construct(ShippingRepository $repository, ApiResponse $api)
    {
        $this->repository = $repository;
        $this->api = $api;
    }

    /**
     * @OA\Get(
     *     path="/api/v1/shippings",
     *     tags={"shippings"},
     *     summary="Get client shippings",
     *     description="Returns paginated list of client's shippings",
     *     operationId="getClientShippings",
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
     *             @OA\Property(property="message", type="string", example="Shippings retrieved successfully")
     *         )
     *     )
     * )
     */
    public function index()
    {
        try {
            $shippings = $this->repository->fetchAll();
            return $this->api->success()
                        ->message('Shippings retrieved successfully')
                        ->payload([
                            'data' => PreviewShippingResource::collection($shippings),
                            'pagination' => [
                                'current_page' => $shippings->currentPage(),
                                'last_page' => $shippings->lastPage(),
                                'per_page' => $shippings->perPage(),
                                'total' => $shippings->total(),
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
     *     path="/api/v1/shippings/{id}",
     *     tags={"shippings"},
     *     summary="Get shipping details",
     *     description="Returns the details of a specific shipping",
     *     operationId="getShippingDetails",
     *     security={ {"sanctum": {} }},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Shipping ID",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Shipping retrieved successfully")
     *         )
     *     )
     * )
     */
    public function show($id)
    {
        try {
            $shipping = $this->repository->show($id);
            return $this->api->success()
                        ->message(trans('api_responses.shipping_retrieved_successfully'))
                        ->payload(new ShippingResource($shipping))
                        ->send();
        } catch (ModelNotFoundException $e) {
            return $this->api->failed()
                        ->message(trans('api_responses.shipping_not_found'))
                        ->send();
        } catch (Exception $e) {
            return $this->api->failed()
                        ->message($e->getMessage())
                        ->send();
        }
    }
 /**
     * @OA\Post(
     *     path="/api/v1/shippings/tracking",
     *     tags={"shippings"},
     *     summary="Get shipping tracking",
     *     description="Returns the tracking of a specific shipping",
     *     operationId="getShippingtracking",
     *     security={ {"sanctum": {} }},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Shipping ID",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Shipping retrieved successfully")
     *         )
     *     )
     * )
     */
    public function tracking(Request $request)
    {
            // $request->validate([
            //     'trackingId' => 'required|string',
            //     'destinationCountry' => 'required|string',
            //     'zipcode' => 'required|string',
            //     'language' => 'required|string',
            // ]);
            $trackingId = "MEDUYY613968";
            $destinationCountry = "saudi arabia";
            // Prepare the payload
            $payload = [
                'shipments' => [
                    [
                        'trackingId' => $trackingId,
                        'destinationCountry' => $destinationCountry,
                        // 'zipcode' => $request->zipcode,
                    ]
                ],
                'language' => 'en',
                'apiKey' => env('PARCELSAPP_API_KEY'), // Store your API key in .env
            ];
    
            // Send the POST request to the API
            $client = new Client();
    
            try {
                $response = $client->post('https://parcelsapp.com/api/v3/shipments/tracking', [
                    'json' => $payload,
                    'headers' => [
                        'Accept' => 'application/json',
                    ],
                ]);
    
                $statusCode = $response->getStatusCode();
                $body = $response->getBody()->getContents();
                $data = json_decode($body, true);
                dd($data);
                $getshipping = $client->request('GET', 'https://parcelsapp.com/api/v3/shipments/tracking', [
                    'query' => [
                        'uuid' => $data['uuid'],
                        'apiKey' => env('PARCELSAPP_API_KEY'),
                    ],
                    'headers' => [
                        'Accept' => 'application/json',
                    ],
                ]);
            
                $statusCode = $response->getStatusCode();
                $body = $response->getBody()->getContents();
                $data = json_decode($body, true);
                // Return the UUID to the client
                return response()->json([
                    'status' => $statusCode,
                    'data' => $data,
                ]);
    
            $shipping = $this->repository->show($id);
            return $this->api->success()
                        ->message(trans('api_responses.shipping_retrieved_successfully'))
                        ->payload(new ShippingResource($shipping))
                        ->send();
        } catch (ModelNotFoundException $e) {
            return $this->api->failed()
                        ->message(trans('api_responses.shipping_not_found'))
                        ->send();
        } catch (Exception $e) {
            return $this->api->failed()
                        ->message($e->getMessage())
                        ->send();
        }
    }
    
}
