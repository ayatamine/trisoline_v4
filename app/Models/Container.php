<?php

namespace App\Models;

use App\Models\Product;
use App\Models\Shipping;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Container extends Model
{
    use HasFactory;
    protected $fillable=[  'number','load_weight','shipping_id','box_count'];
     /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'load_weight' => 'float',
        'shipping_id' => 'integer',
        'box_count' => 'integer',
    ];
    protected $hidden = ['created_at','updated_at'];

    public function shipping():BelongsTo
    {
        return $this->belongsTo( Shipping::class);
    }
    public function products():HasMany
    {
        return $this->hasMany(Product::class);
    }
}
