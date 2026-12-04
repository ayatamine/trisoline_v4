<?php

namespace App\Models;

use App\Models\Quota;
use App\Models\Client;
use App\Models\Payment;
use App\Models\Product;
use App\Traits\HasFiles;
use App\Models\OrderProduct;
use App\Models\ShippingAddress;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Order extends Model
{
    use HasFactory, SoftDeletes;use HasFiles;
    // use Filterable,Sortable;

    
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'client_id',
        'status',
        'payment_status',
        'expected_delivery_date',
        'real_delivery_date',
        'shipping_address_id',
        'currency_id',
        'vendor_info',
        'containers',
        'approved_at',
        'inspected_at',
        'completed_at',
        'refuned_at',
        'quota_id',
        'rejected_at',
        'rejection_note',
        'exchange_rate',
        'was_added_by_client',
        'commission_percentage',
        'payment_partitions',
        'created_at',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'id' => 'integer',
        'name' => 'string',
        'client_id' => 'integer',
        'expected_delivery_date' => 'date',
        'real_delivery_date' => 'date',
        'shipping_address_id' => 'integer',
        'currency_id' => 'integer',
        'payment_status' => 'string',
        'vendor_info' => 'array',
        'containers' => 'array',
        'quota_id' => 'integer',
        'rejected_at' => 'date',
        'exchange_rate' => 'float',
        'was_added_by_client' => 'boolean',
        'commission_percentage' => 'float',
        'payment_partitions' => 'array',
    ];
    protected $hidden=['updated_at','deleted_at'];
    public function client()
    {
        return $this->belongsTo(Client::class,"client_id","id")->withDefault()->withTrashed();
    }

    public function currency(): BelongsTo
    {
        return $this->belongsTo(Currency::class);
    }

    public function shippingAddress(): BelongsTo
    {
        return $this->belongsTo(ShippingAddress::class,'shipping_address_id','id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class,'order_id','id');
    }
    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }
    public function createdAt():Attribute
    {
        return Attribute::make(
            get: function ($value) {
             
                return date('Y-m-d',strtotime($value));
            }
        );
    }
    public function expectedDeliveryDate():Attribute
    {
        return Attribute::make(
            get: function ($value) {
             
                return date('Y-m-d',strtotime($value));
            }
        );
    }
    public function RealDeliveryDate():Attribute
    {
        return Attribute::make(
            get: function ($value) {
             
                return date('Y-m-d',strtotime($value));
            }
        );
    }
    public function paymentStatus():Attribute
    {
        return Attribute::make(
            get: function ($value) {
             
                $partitions = $this->payment_partitions;
                $total_paid = 0;
                if(isset($partitions) && count($partitions))
                {
                    foreach ($partitions as $partition) {
                        if($partition['status'] == 'paid') $total_paid+= $partition['amount'];
                    }
                }
                if($total_paid == 0) return trans("dash.not_paid");
                if($total_paid >= $this->orderTotalAmount())
                {
                    return trans("dash.paid");
                }
                return trans("dash.partially_paid");
            }
        );
        
    }      
    public function name():Attribute
    {
        return Attribute::make(
            get: function ($value) {
             
                return $value ?? '/';
            }
        );
    }      
    public function shipping(): HasOne
    {
        return $this->hasOne(Shipping::class);
    }
    public function products():BelongsToMany
    {
        return $this->belongsToMany(Product::class)
            ->withPivot('quantity', 'price')
            ->withTimestamps();
    }
    public function discussion(): \Illuminate\Database\Eloquent\Relations\MorphOne
    {
        return $this->morphOne(Discussion::class, 'discussable');
    }
    public function quota(): BelongsTo
    {
        return $this->belongsTo(Quota::class);
    }
    public function orderTotalAmount():float
    {
        $total =0;
        foreach($this->products as $product)
        {
            $total+=$product->pivot->price * $product->pivot->quantity;
        }
        //
        return $total+ ($total * $this->commission_percentage / 100);
    }

}
