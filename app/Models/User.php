<?php

namespace App\Models;

use Exception;
use Filament\Panel;
use App\Models\Client;
use App\Models\FcmToken;
use Illuminate\Support\Str;
use Filament\Facades\Filament;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Traits\HasRoles;
use Firefly\FilamentBlog\Traits\HasBlog;
use Illuminate\Notifications\Notifiable;
use Filament\Models\Contracts\FilamentUser;
use Spatie\Permission\Traits\HasPermissions;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable implements MustVerifyEmail,FilamentUser
{
    
    use HasRoles,HasPermissions;
    use HasApiTokens, HasFactory, Notifiable;
    use HasBlog;
    use SoftDeletes;
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    public function routeNotificationForFcm()
    {
        return $this->fcm_tokens()->pluck('token')->toArray();
    }
    public function fcm_tokens()
    {
        return $this->hasMany(FcmToken::class,'user_id','id');
    }
    protected $fillable = [
        'id',
        'name',
        'email',
        'password',
        'is_admin',
        'email_verified_at',
        'otp_code',
        'otp_code_expires_at',
    ];
    public function routeNotificationForFirebase()
    {
      return $this->fcm_tokens()->pluck('token')->toArray();
    }
    public static function booted()
    {
        parent::booted();
        // Will fire every time an User is created
        static::created(function (User $user) {
            if (!$user->is_admin && ! Str::contains(url()->previous(), 'admin'))
            {
                DB::beginTransaction();
                $user->save();
                $user->refresh();
                
            if(!$user->is_admin && !$user->client ) 
            {
                try{
                
                    
                    $client = new Client;
                    $client->user_id = $user->id;
                    $client->save();

                    Filament::auth()->logout();
                    
                    DB::commit();
                    
                    return redirect()->route('filament.client.auth.login');

                    
                }
                catch(Exception $ex)
                {
                    DB::rollBack();
                    $user->delete();
                }

            }
            }

            
        });
    }
    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
    public function canAccessPanel(Panel $panel): bool
    {
        return $this->hasVerifiedEmail();
    }
    public function canComment(): bool
    {
        // your conditional logic here
        return true;
    }
    public function client(): HasOne     
    {
        return $this->hasOne(Client::class,'user_id','id')->withTrashed();
    }
}
