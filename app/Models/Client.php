<?php

namespace App\Models;

use Throwable;
use App\Models\Quota;
use App\Models\Product;
use App\Models\ShippingAddress;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Client extends Model
{
    
    use HasFactory;  use SoftDeletes;
    public static function booted()
    {
        parent::booted();
        // Will fire every time an User is created
        static::deleting(function (Client $client) {
           try {
            
            DB::beginTransaction();
            $client->user?->delete();
            $client->orders()?->delete();
            $client->quotations()?->delete();
            $client->payments()?->delete();
            $client->shippingAddresses()?->delete();
            $client->products()?->delete();

            DB::commit();
           } catch (Throwable $th) {
            DB::rollBack();
            throw $th;
           }
        });
        static::restored(function (Client $client) {
            $relations = ['user', 'orders', 'quotations', 'payments', 'shippingAddresses'];
            
            foreach ($relations as $relation) {
                if (method_exists($client, $relation)) {
                    $client->$relation()->withTrashed()->restore();
                }
            }
        });
        static::forceDeleting(function (Client $client) {
            $client->user?->forceDelete();
            $client->orders()?->forceDelete();
            $client->quotations()?->forceDelete();
            $client->payments()?->forceDelete();
            $client->shippingAddresses()?->forceDelete();
            $client->products()?->forceDelete();
        });
    }
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'user_id',
        'total_spent',
        'phone_number',
        'country',
        'city',
        'zip_code',
        'full_address',
        'commercial_register_number',
        'tax_number',
        'moderated_by',
        'reasons',
        'other_reason',
        'default_currency',
    ];
    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'id' => 'integer',
        'user_id' => 'integer',
        'moderated_by' => 'integer',
        'reasons' => 'array',
        'other_reason' => 'string',
    ];
    
    protected $hidden = ['created_at','updated_at' ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class)->withTrashed();
    }
    public function totalSpent():Attribute
    {
        return Attribute::make(
            get: function ($value) {
             
                return $value ." $";
            }
        );
    }
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class,'client_id','id');
    }
    public function quotations(): HasMany
    {
        return $this->hasMany(Quota::class,'client_id','id');
    }
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class,'client_id','id');
    }
    public function accountStatement(): HasMany
    {
        return $this->hasMany(Payment::class,'client_id','id');
    }


    public function shippingAddresses(): HasMany
    {
        return $this->hasMany(ShippingAddress::class);
    }
    
    public function products():HasMany
    {
        return $this->hasMany(Product::class);
    }
    public function moderatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class,'moderated_by','id');
    }
    
}
