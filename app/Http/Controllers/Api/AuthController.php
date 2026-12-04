<?php

namespace App\Http\Controllers\Api;

use Exception;
use Throwable;
use App\Models\User;
use App\Models\Client;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Notifications\OtpVerification;
use Illuminate\Support\Facades\Validator;
use App\Http\Resources\NotificationResource;
use App\Http\Resources\ClientProfileResource;
use App\Filament\Admin\Resources\ClientResource;

/**
 * @OA\Tag(
 *     name="Authentication",
 *     description="API Endpoints for user authentication in Trisoline Client Panel"
 * )
 */
class AuthController extends BaseController
{
    /**
     * @OA\Post(
     *     path="/api/v1/auth/login",
     *     tags={"Authentication"},
     *     summary="Login to client panel",
     *     description="Authenticate user and receive access token",
     *     operationId="clientLogin",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"email","password"},
     *             @OA\Property(property="email", type="string", format="email", example="client@example.com", description="Client's email address"),
     *             @OA\Property(property="password", type="string", format="password", example="password123", description="Client's password")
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
     *                 @OA\Property(property="token", type="string", example="2|laravel_sanctum_token..."),
     *                 @OA\Property(property="name", type="string", example="John Doe"),
     *                 @OA\Property(property="email", type="string", example="client@example.com")
     *             ),
     *             @OA\Property(property="message", type="string", example="Login successful")
     *         )
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Invalid credentials",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Invalid credentials"),
     *             @OA\Property(
     *                 property="errors",
     *                 type="object",
     *                 @OA\Property(property="error", type="string", example="Unauthorised")
     *             )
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
     *                 @OA\Property(property="email", type="array", @OA\Items(type="string", example="The email field is required")),
     *                 @OA\Property(property="password", type="array", @OA\Items(type="string", example="The password field is required"))
     *             )
     *         )
     *     )
     * )
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email',
            'password' => 'required|string|min:6',
        ]);

        if ($validator->fails()) {
                return $this->api->failed()->code(422)
                    ->message(trans('api_responses.validation_error'))
                    ->payload( $validator->errors()->toArray())
                    ->send();
        }

        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            $user = Auth::user();
            
            // Check if user has client role/relationship
            if (!$user->client || $user->deleted_at) {
                return $this->api->failed()->code(403)
                                  ->message(trans('api_responses.unauthorized'))
                                  ->payload(['error' => 'User is not a client'])
                                  ->send();
            }
            if (!$user->email_verified_at) {
                return $this->api->failed()->code(403)
                                  ->message(trans('api_responses.unauthorized'))
                                  ->payload(['error' => 'Your email is not verified, Please use the Otp page to verify it'])
                                  ->send();
            }

            $success['token'] = $user->createToken('TrisoleineClientPanel')->plainTextToken;
            $success['name'] = $user->name;
            $success['email'] = $user->email;

            return $this->api->success()
                    ->message(trans('api_responses.login_successful'))
                    ->payload( $success)
                    ->send();

        }
        

        return $this->api->failed()->code(401)
                    ->message(trans('api_responses.unauthorized'))
                    ->payload(['error' => 'Invalid credentials'])
                    ->send();
    }
    /**
     * @OA\Post(
     *     path="/api/v1/auth/register",
     *     tags={"Authentication"},
     *     summary="Register to client panel",
     *     description="Register user and receive access token",
     *     operationId="clientRegister",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"email","password"},
     *             @OA\Property(property="name", type="string", format="text", example="Name example", description="Client's name"),
     *             @OA\Property(property="email", type="string", format="email", example="client@example.com", description="Client's email address"),
     *             @OA\Property(property="password", type="string", format="password", example="password123", description="Client's password"),
     *             @OA\Property(property="password_confirmation", type="string", format="password", example="password123", description="Client's password confirmation")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful register",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="You have been successfully registered, please verify otp sent to your email")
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
     *                 @OA\Property(property="email", type="array", @OA\Items(type="string", example="The email field is required")),
     *                 @OA\Property(property="password", type="array", @OA\Items(type="string", example="The password field is required"))
     *             )
     *         )
     *     )
     * )
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        if ($validator->fails()) {
                return $this->api->failed()->code(422)
                    ->message(trans('api_responses.validation_error'))
                    ->payload( $validator->errors()->toArray())
                    ->send();
        }
        try{
            DB::beginTransaction();
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'otp_code' => Str::random(6),
                'otp_code_expires_at' => now()->addMinutes(10),
            ]);
           
            DB::commit();
            //send otp via notification email
            $user->notify(new OtpVerification());
            return $this->api->success()
                        ->message(trans('api_responses.you_have_been_successfully_registered'))
                        ->code(200)
                        ->send();
        }
        catch(Exception $ex)
        {
            DB::rollBack();
            return $this->api->failed()
                        ->message(trans('api_responses.unauthorized'))
                        ->send();
        }
    }
    /**
     * @OA\Post(
     *     path="/api/v1/auth/otp/verify",
     *     tags={"Authentication"},
     *     summary="verify client otp",
     *     description="verify client otp",
     *     operationId="clientRegister",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"email","password"},
     *             @OA\Property(property="email", type="string", format="email", example="client@example.com", description="Client's email address"),
     *             @OA\Property(property="otp_code", type="string", format="text", example="96974", description="Client's otp code"),
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful verification",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Verification successful")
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
     *                 @OA\Property(property="otp_code", type="array", @OA\Items(type="string", example="The otp_code field is required")),
     *             )
     *         )
     *     )
     * )
     */
    public function verifyOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email',
            'otp_code' => 'required|string|max:6',
        ]);
       
        if ($validator->fails()) {
                return $this->api->failed()->code(422)
                    ->message(trans('api_responses.validation_error'))
                    ->payload( $validator->errors()->toArray())
                    ->send();
        }
        
        try{
            DB::beginTransaction();
            $user = User::with('client')->where('email', $request->email)->first();
            if (!$user) {
                return $this->api->failed()->code(404)
                                ->message(trans('api_responses.user_not_found'))
                                ->send();
            }
   
            if($user->otp_code_expires_at < now() || $user->otp_code_expires_at == null)
            {
                $user->otp_code = Str::random(6);
                $user->otp_code_expires_at = now()->addMinutes(10);
                $user->save();
                $user->notify(new OtpVerification());
                DB::commit();
                return $this->api->failed()->code(401)
                                ->message(trans('api_responses.otp_expired'))
                                ->send();
            }
            if($user->otp_code != $request->otp_code)
            {
                return $this->api->failed()->code(401)
                                ->message(trans('api_responses.invalid_otp'))
                                ->send();
            }
            $user->email_verified_at = now();
            $user->otp_code = null;
            $user->otp_code_expires_at = null;
            $user->save();
           
            //generate token
            $success['token'] = $user->createToken('TrisoleineClientPanel')->plainTextToken;
            $success['name'] = $user->name;
            $success['email'] = $user->email;

            DB::commit();
            return $this->api->success()
                        ->message(trans('api_responses.otp_verified_successfully'))
                        ->payload($success)
                        ->code(200)
                        ->send();
        }
        catch(Exception $ex)
        {
            DB::rollBack();
            return $this->api->failed()
                        ->message($ex->getMessage())
                        ->send();
        }
    }
    /**
     * @OA\Post(
     *     path="/api/v1/auth/logout",
     *     tags={"Authentication"},
     *     summary="Logout from client panel",
     *     description="Revoke the current access token",
     *     operationId="clientLogout",
     *     security={ {"sanctum": {} }},
     *     @OA\Response(
     *         response=200,
     *         description="Successfully logged out",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Successfully logged out")
     *         )
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Unauthenticated",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Unauthorized")
     *         )
     *     )
     * )
     */
    public function logout(Request $request)
    {
        try{
            if(request()->user())
            
            {   auth('sanctum')->user()->tokens()->delete();
                return $this->api->success()
                            ->message('Successfully logged out')
                            ->code(200)
                            ->send();
            }
           
             return $this->api->failed()
                        ->code(401)
                        ->message(trans('api_responses.unauthorized'))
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
     *     path="/api/v1/auth/delete-account",
     *     tags={"Authentication"},
     *     summary="Delete client account",
     *     description="Delete the authenticated client's account",
     *     operationId="deleteClientAccount",
     *     security={ {"sanctum": {} }},
     *     @OA\Response(
     *         response=200,
     *         description="Successfully deleted account",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Successfully deleted account")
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
    public function deleteAccount(Request $request)
    {
        try{
            DB::beginTransaction();
            $validated = $request->validate([
                'reasons' => 'nullable|array|min:1',
                'reasons.*' => 'nullable|string|max:255',
                'other_reason' => 'nullable|string|max:500',
            ]);

            if(request()->user())
            {
                auth('sanctum')->user()?->client()?->update([
                    'reasons' => $validated['reasons'] ?? null,
                    'other_reason' => $validated['other_reason'] ?? null,
                ]);
    
                auth('sanctum')->user()->tokens()->delete();
                auth('sanctum')->user()?->client()?->delete();
                auth('sanctum')->user()?->delete();
                DB::commit();
                return $this->api->success()
                            ->message(trans('api_responses.successfully_deleted_account'))
                            ->send();
            }
            return $this->api->failed()
                        ->code(401)
                        ->message(trans('api_responses.unauthorized'))
                        ->send();
        }
        catch (Exception $e)
        {
            DB::rollBack();
            return $this->api->failed()
                        ->code(500)
                        ->message($e->getMessage())
                        ->send();
        }
    }

    /**
     * @OA\Get(
     *     path="/api/v1/auth/me",
     *     tags={"Authentication"},
     *     summary="Get authenticated client profile",
     *     description="Returns the authenticated client's profile information",
     *     operationId="getClientProfile",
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
     *                 @OA\Property(property="name", type="string", example="John Doe"),
     *                 @OA\Property(property="email", type="string", example="client@example.com"),
     *                 @OA\Property(property="client", type="object",
     *                     @OA\Property(property="id", type="integer", example=1),
     *                     @OA\Property(property="company_name", type="string", example="ABC Company"),
     *                     @OA\Property(property="phone", type="string", example="+1234567890")
     *                 )
     *             ),
     *             @OA\Property(property="message", type="string", example="Profile retrieved successfully")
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
    public function me(Request $request)
    {
       
        try{
            if(request()->user())
            {
                $user = $request->user()->load('client');
    
                return $this->api->success()
                            ->message('Profile retrieved successfully')
                            ->payload(new ClientProfileResource($user))
                            ->send();
            }
            return $this->api->failed()
                        ->code(401)
                        ->message(trans('api_responses.unauthorized'))
                        ->send();
        }
        catch (Exception $e)
        {
            return $this->api->failed()
                        ->code(500)
                        ->message($e->getMessage())
                        ->send();
        }
    }
    /**
     * @OA\Post(
     *     path="/api/v1/auth/profile/udpate",
     *     tags={"Authentication"},
     *     summary="Update client profile",
     *     description="update client profile",
     *     operationId="clientUpdate",
     *     security={ {"sanctum": {} }},
     *     @OA\Response(
     *         response=200,
     *         description="Successfully logged out",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Successfully logged out")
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
    public function updateProfile(Request $request)
    {
        try{
            $validated = $this->validate($request, [
                'name' => 'required|string|max:255',
                'email' => 'sometimes|string|email',
                'old_password' => 'required|string|min:6',
                'password' => 'required|string|min:6|confirmed',
            ]);

            // Check if the old password is correct
            if (!Hash::check($validated['old_password'], auth()->user()->password)) {
                return $this->api->failed()
                            ->message(trans('api_responses.old_password_is_incorrect'))
                            ->send();
            }
            
            // Update user profile
            $user = request()->user();
            $user->name = $validated['name'] ?? $user->name;
            $user->email = $validated['email'] ?? $user->email;

            if ($validated['password']) {
                $user->password = Hash::make($validated['password']);
            }
            $user->save();

            // Send verification email if email has changed
            if($request->email !== auth()->user()->email) {
               $user->email_verified_at = null;
               $user->sendEmailVerificationNotification();
            }

            return $this->api->success()
                        ->message(trans('api_responses.profile_successfully_updated'))
                        ->send();

        }
        catch (Exception $e)
        {
            return $this->api->failed()
                        ->code(500)
                        ->message($e->getMessage())
                        ->send();
        }
    }
    /**
     * @OA\Get(
     *     path="/api/v1/auth/notifications",
     *     tags={"Authentication"},
     *     summary="Get user notifications",
     *     description="Retrieve notifications for the authenticated user",
     *     operationId="getUserNotifications",
     *     security={ {"sanctum": {} }},
     *     @OA\Response(
     *         response=200,
     *         description="Successful retrieval of notifications",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="array",
     *                 @OA\Items(
     *                     @OA\Property(property="id", type="integer", example=1),
     *                     @OA\Property(property="message", type="string", example="You have a new message"),
     *                     @OA\Property(property="created_at", type="string", format="date-time", example="2024-12-19T14:34:15+08:00")
     *                 )
     *             ),
     *             @OA\Property(property="message", type="string", example="Notifications retrieved successfully")
     *         )
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Unauthenticated",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Unauthenticated")
     *         )
     *     )
     * )
     */
    public function notifications()
    {
        try {
            
            if(request()->user())
            {
                $notifications = request()->user()->notifications()->where('type', '!=', 'Filament\Notifications\DatabaseNotification')
                                ->get(); 
        
                return $this->api->success()
                            ->payload(NotificationResource::collection($notifications))
                            ->message(trans('api_responses.notifications_retrieved_successfully'))
                            ->send();
            }
            else 
            {
                return $this->api->failed()
                ->code(401)
                ->message(trans('api_responses.unauthorized'))
                ->send();
            }
        } catch (Throwable $th) {
            return $this->api->failed()
                        ->code(500)
                        ->message($th->getMessage())
                        ->send();
        }
    }
    /**
     * @OA\Post(
     *     path="/api/v1/notifications/{id}/mark-as-read",
     *     tags={"Authentication"},
     *     summary="Mark notification as read",
     *     description="Marks a specific notification as read",
     *     operationId="markNotificationAsRead",
     *     security={ {"sanctum": {} }},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Notification marked as read",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Notification marked as read")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Notification not found",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Notification not found")
     *         )
     *     )
     * )
     */
    public function markAsRead($id)
    {
        if(request()->user())
        {
        $notification = request()->user()->notifications()->find($id);

        if (!$notification) {
            return $this->api->failed()
                        ->code(404)
                        ->message(trans('api_responses.notification_not_found'))
                        ->send();
        }

        $notification->markAsRead(); // Mark the notification as read

        return $this->api->success()
                    ->message(trans('api_responses.notification_marked_as_read'))
                    ->code(200)
                    ->send();
        }
        return $this->api->failed()
                        ->code(401)
                        ->message(trans('api_responses.unauthorized'))
                        ->send();
    }
    /**
     * @OA\Post(
     *     path="/api/v1/notifications/mark-all-as-read",
     *     tags={"Authentication"},
     *     summary="Mark all notifications as read",
     *     description="Marks all notifications for the authenticated user as read",
     *     operationId="markAllNotificationsAsRead",
     *     security={ {"sanctum": {} }},
     *     @OA\Response(
     *         response=200,
     *         description="All notifications marked as read",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="All notifications marked as read")
     *         )
     *     )
     * )
     */
    public function markAllAsRead()
    {
        if(request()->user())
        {
            $user = request()->user();
            $user->notifications()->update(['read_at' => now()]); // Mark all notifications as read
        
            return $this->api->success()
                        ->message(trans('api_responses.all_notifications_marked_as_read'))
                        ->code(200)
                        ->send();
        }
        return $this->api->failed()
                            ->code(401)
                            ->message(trans('api_responses.unauthorized'))
                            ->send();
    }
        /**
     * @OA\Post(
     *     path="/api/v1/notifications/mark-all-as-read",
     *     tags={"Authentication"},
     *     summary="Mark all notifications as read",
     *     description="Marks all notifications for the authenticated user as read",
     *     operationId="markAllNotificationsAsRead",
     *     security={ {"sanctum": {} }},
     *     @OA\Response(
     *         response=200,
     *         description="All notifications marked as read",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="All notifications marked as read")
     *         )
     *     )
     * )
     */
    public function storeFcmToken(Request $request)
    {   
        
        try {
           
            if(request()->user())
            {
               $request->validate([
                    'token' => 'required|string',
                ]);
        
                $user = auth()->user();
                $user->fcm_tokens()->updateOrCreate(
                    ['token' => $request->token],
                    ['token' => $request->token]
                );
        
                return $this->api->success()
                                    ->message(trans('api_responses.fcm_token_stored_successfully'))
                                    ->code(200)
                                    ->send();
            }
            else 
            {
                return $this->api->failed()
                ->code(401)
                ->message(trans('api_responses.unauthorized'))
                ->send();
            }
        } catch (Throwable $th) {
            return $this->api->failed()
                        ->code(500)
                        ->message($th->getMessage());
        }
          
        
    }
}