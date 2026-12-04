<?php

use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\ShippingController;
use App\Models\Order;
use App\Models\Quota;
use App\Models\Payment;
use App\Models\Discussion;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QuotaController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\QuotasController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\ComplaintController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::prefix('auth')->group(function () {
    Route::post('login', [AuthController::class, 'login']);
    Route::post('register', [AuthController::class, 'register']);
    Route::post('otp/verify', [AuthController::class, 'verifyOtp']);
    
    Route::middleware('custom_token_auth')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::get('me', [AuthController::class, 'me']);
        Route::put('profile/update', [AuthController::class, 'updateProfile']);
        Route::get('notifications', [AuthController::class, 'notifications']);
        Route::post('notifications/{id}/mark-as-read', [AuthController::class, 'markAsRead']);
        Route::post('notifications/mark-all-as-read', [AuthController::class, 'markAllAsRead']);
        Route::post('account/delete', [AuthController::class, 'deleteAccount']);
        Route::post('fcm-token/store', [AuthController::class, 'storeFcmToken']);
        Route::post('/fcm-token', [AuthController::class, 'storeFcmToken']);
    });
});
Route::middleware('custom_token_auth')->group(function () {
        Route::get('/my-products',  [OrderController::class,'myProducts']);
        Route::get('/my-shipping-addresses',  [OrderController::class,'myShippingAddresses']);
        Route::get('/currencies', [OrderController::class,'currencies']);
        Route::get('/add-shipping-address', [OrderController::class,'addShippingAddress']);

        Route::controller(DashboardController::class)->prefix('dashboard')->group(function () {
            Route::get('/orders-chart',  'ordersChart');
            Route::get('/quotas-chart',  'quotasChart');
            Route::get('/orders',   'orders');
            Route::get('/cards-statistics',   'cardsStatistics');
        });
        Route::controller(OrderController::class)->prefix('orders')->group(function () {
            Route::get('/',  'index');
            Route::get('/{id}',  'show');
            Route::post('/{id}/add-files',  'addFile');
            Route::post('/create',  'create');
            Route::put('/{id}/update',  'update');
            Route::delete('/{id}',  'delete');
            Route::post('/{id}/discussion/send-message',  'sendDiscussionMessage');
            Route::patch('/{id}/change-status/{status}',    'processOrderState');
            Route::get('/payment-partitions/list', 'partitions');

        });
        Route::controller(PaymentController::class)->prefix('payments')->group(function () {
            Route::get('/',  'index');
            Route::get('/{id}',  'show');
            Route::post('/create',  'create');
            Route::post('/{id}/update',  'update');
            Route::delete('/{id}',  'delete');
            Route::get('/accont-statement/print',function(Request $request){
                $request['from'] = request()['from'];
                $request['to'] = request()['to'];
                return print_account_statement($request);
            });
            Route::get('/account-statement/list', 'accountStatement');
        });
        Route::controller(ComplaintController::class)->prefix('complaints')->group(function () {
            Route::get('/',  'index');
            Route::get('/{id}',  'show');
            Route::post('/create',  'create');
            Route::post('/{id}/update',  'update');
            Route::delete('/{id}',  'delete');
        });
        Route::controller(QuotasController::class)->prefix('quotas')->group(function () {
            Route::get('/',  'index');
            Route::get('/{id}',  'show');
            Route::post('/{id}/add-files',  'addFile');
            Route::post('/create',  'create');
            Route::post('/{id}/update',  'update');
            Route::delete('/{id}',  'delete');
            Route::patch('/{id}/change-status/{status}',    'changeQuotaStatus');
            Route::post('/{id}/discussion/send-message',  'sendDiscussionMessage');
        });
        Route::controller(ShippingController::class)->prefix('shippings')->group(function () {
            Route::get('/',  'index');
            Route::get('/{id}',  'show');
            Route::post('/create',  'create');
            Route::post('/{id}/update',  'update');
            Route::delete('/{id}',  'delete');
            Route::post('/tracking',  'tracking');
        });
        Route::get('/print-pdf/{type}/{id}',function($type,$id=null){
            $file_name="";$pdf=null;
            switch ($type) {
                case 'payment':
                        $payment = Payment::findOrFail($id);
                        $pdf = Pdf::loadView('pdf.payment', ['payment'=>$payment]);
                        $file_name = "payment_".(intval($payment->id) + 1000).".pdf";
                    break;
                case 'services_payments':
                        $payment = Payment::findOrFail($id);
                        $pdf = Pdf::loadView('pdf.services_payments', ['payment'=>$payment]);
                        $file_name = "services_payments_and_statements_".(intval($payment->id) + 1000).".pdf";
                    break;
                case 'quota':
                        $quota = Quota::findOrFail($id);
                        $pdf = Pdf::loadView('pdf.quota', ['quota'=>$quota]);
                        $file_name = "quota_".(intval($quota->id) + 1000).".pdf";
                    break;
                case 'order':
                        $order = Order::findOrFail($id);
                        $pdf = Pdf::loadView('pdf.order', ['order'=>$order]);
                        $file_name = "order_".(intval($order->id) + 1000).".pdf";
                    break;
                case 'account_statement':
                        $data['from'] = request()->query()['from'] ?? null;
                        $data['to'] = request()->query()['to'] ?? null;
                        $pdf = Pdf::loadView('pdf.account_statement', $data);
                        $file_name = trans('extra_dash.account_statement').".pdf";
                    break;
                default:
                    break;
            }
           
            return $pdf->download($file_name);
            // return view('pdf.quota',);
        });
           
        
});
