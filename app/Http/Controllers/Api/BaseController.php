<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;

/**
 * @OA\Info(
 *     version="1.0.0",
 *     title="Trisoline API Documentation",
 *     description="API documentation for Trisoline client panel",
 *     @OA\Contact(
 *         email="api@trisoline.com"
 *     )
 * )
 * 
 * @OA\Server(
 *     url=L5_SWAGGER_CONST_HOST,
 *     description="API Server"
 * )
 */
class BaseController extends Controller
{


    public function __construct(public ApiResponse $api)
    {
    }
    /**
     * Success response method.
     *
     * @param  array  $result
     * @param  string  $message
     * @return JsonResponse
     */
    public function sendResponse($result, $message)
    {
        $response = [
            'success' => true,
            'data'    => $result,
            'message' => $message,
        ];

        return response()->json($response, 200);
    }

    /**
     * Error response method.
     *
     * @param  string  $error
     * @param  array  $errorMessages
     * @param  int  $code
     * @return JsonResponse
     */
    public function sendError($error, $errorMessages = [], $code = 404)
    {
        $response = [
            'success' => false,
            'message' => $error,
        ];

        if (!empty($errorMessages)) {
            $response['data'] = $errorMessages;
        }

        return response()->json($response, $code);
    }
}