<?php
namespace App\Http\Controllers\Api;

use App\Models\Order;
use App\Models\Quota;
use App\Helpers\ApiResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Repositories\DashboardRepository;

/**
 * @OA\Tag(
 *     name="dashboard charts",
 *     description="API Endpoints for client dashboard charts"
 * )
 */
class DashboardController extends Controller
{
    protected $repository;
    protected $api;

    public function __construct(DashboardRepository $repository, ApiResponse $api)
    {
        $this->repository = $repository;
        $this->api = $api;
    }
    /**
     * @OA\Get(
     *     path="/api/v1/dashboard/orders-chart",
     *     tags={"dashboardCharts"},
     *     summary="Get client orders dashboard charts",
     *     description="Returns list of client's orders dashboard  charts",
     *     operationId="getClientOrdersdashboard charts",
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
     *             @OA\Property(property="message", type="string", example="dashboard charts, retrieved successfully")
     *         )
     *     )
     * )
     */
    public function ordersChart(Request $request)
    {
        $orders = $this->repository->ordersChart();
            return $this->api->success()
                        ->message(trans('api_responses.orders_stats_retrieved_successfully'))
                        ->payload($orders)
                        ->send();
    }
    /**
     * @OA\Get(
     *     path="/api/v1/dashboard/quotas-chart",
     *     tags={"dashboardCharts"},
     *     summary="Get client quotas dashboard charts",
     *     description="Returns list of client's quotas dashboard charts",
     *     operationId="getClientQuotasDashboard charts",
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
     *             @OA\Property(property="message", type="string", example="quotas charts retrieved successfully")
     *         )
     *     )
     * )
     */
    public function quotasChart(Request $request)
    {
        $quotas = $this->repository->quotasChart();
            return $this->api->success()
                        ->message(trans('api_responses.quotas_stats_retrieved_successfully'))
                        ->payload($quotas)
                        ->send();
    }
    /**
     * @OA\Get(
     *     path="/api/v1/dashboard/orders",
     *     tags={"dashboardCharts"},
     *     summary="Get client orders dashboard charts",
     *     description="Returns paginated list of latest client's orders dashboard charts",
     *     operationId="getClientOrders latest",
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
     *             @OA\Property(property="message", type="string", example="orders charts, retrieved successfully")
     *         )
     *     )
     * )
     */
    public function orders(Request $request)
    {
        $orders = $this->repository->orders();
            return $this->api->success()
                        ->message(trans('api_responses.orders_retrieved_successfully'))
                        ->payload([
                            'data' => $orders->map(fn($item)=>[
                                    'id'=> $item->id,
                                    'name'=> $item->name, 
                                    'expected_delivery_date'=> $item->expected_delivery_date,
                                    'real_delivery_date'=> $item->real_delivery_date,
                                    'shipping_address'=> $item->shippingAddress?->fullAddress,
                                    'currency'=> $item->currency?->symbol,
                                    "status" => $item->status,
                                    "created_at"=>  $item->created_at,
                            ]), 
                            'pagination' => [
                                'current_page' => $orders->currentPage(),
                                'last_page' => $orders->lastPage(),
                                'per_page' => $orders->perPage(),
                                'total' => $orders->total(),
                            ],

                        ])
                        ->send();
    }
    /**
     * @OA\Get(
     *     path="/api/v1/dashboard/cards-statistics",
     *     tags={"dashboardstatistics"},
     *     summary="Get client cards statistics",
     *     description="Returns paginated list of latest client's cards statistics",
     *     operationId="getClientCardsStatistics latest",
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
     *             @OA\Property(property="message", type="string", example="orders charts, retrieved successfully")
     *         )
     *     )
     * )
     */
    public function cardsStatistics()
    {
        $statistics = $this->repository->dashboardStatistics();
        return $this->api->success()
                    ->message(trans('api_responses.cards_statistics_retrieved_successfully'))
                    ->payload($statistics)
                    ->send();
    }
    

}
