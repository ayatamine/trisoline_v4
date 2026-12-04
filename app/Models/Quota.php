<?php

namespace App\Models;

use App\Models\Order;
use App\Models\Client;
use App\Models\Product;
use App\Traits\HasFiles;
use App\Models\Discussion;
use App\Models\QuotaProduct;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Quota extends Model
{
    use HasFactory;use HasFiles;
    use SoftDeletes;
 
     /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'business_name',
        'legal_representative_name',
        'country',
        'full_address',
        'phone_number',
        'email',
        'commercial_register_number',
        'tax_number',
        'available_budget',
        'currency',
        'service_type',
        'products',
        'status',
        'rejection_note',
        'client_id',
        'rejected_at',
        'processing_at',
        'processed_at',
        'containers',
        'was_added_by_client'
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */ 
    protected $casts = [
        'id' => 'integer',
        'client_id' => 'integer',
        'is_customs_clearance_available' => 'bool',
        'containers' => 'array',
        'was_added_by_client' => 'bool',
    ];
    public function products():BelongsToMany
    {
        return $this->belongsToMany(Product::class,'quota_product'
            , 'quota_id', 'product_id', 'id', 'id')
            ->withTimestamps()->withPivot(['quantity', 'expected_price']);
    }
    
    public function discussion(): HasOne
    {
        return $this->hasOne(Discussion::class,'discussable_id','id')->where('discussable_type',Quota::class);
    }
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class)->withTrashed();
    }
    public function getClientIdAttribute($attribute)
    {
        return $attribute ?? 0;
    }
    public function order():HasOne
    {
        return $this->hasOne(Order::class,'quota_id','id');
    }
    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }


}
