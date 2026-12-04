<?php

namespace App\Models;

use App\Models\Product;
use App\Models\Container;
use Spatie\MediaLibrary\HasMedia;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\InteractsWithMedia;
use App\Notifications\NewShippingNotification;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Shipping extends Model implements HasMedia
{
    use HasFactory,InteractsWithMedia;
    //boot after created 
    protected static function booted()
    {
        parent::boot();
        static::created(function ($model) {
            $model->order->client?->user?->notify(
                new NewShippingNotification($model)
            );
        });
    }
      /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'start_date',
        'arrival_date',
        // 'delivery_duration',
        'departure_port',
        'arrival_port',
        'attachments',
        'note',
        'order_id',
        'tracking_number',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'id' => 'integer',
        'order_id' => 'integer',
        'arrival_date' => 'date',
        // 'delivery_duration' => 'integer',
        'start_date' => 'date',
        'attachments' => 'array',
    ];

    public function order():BelongsTo
    {
        return $this->belongsTo(Order::class,'order_id','id')->withDefault()->withTrashed();
    }
    public function containers():HasMany
    {
        return $this->hasMany(Container::class)->with('products');
    }
    public function products():HasManyThrough
    {
        return $this->hasManyThrough(Product::class, Container::class);
    }
    public function getStatusAttribute(): string
    {
        return $this->arrival_date
            ? (now() >= $this->arrival_date ? 'arrived' : 'on_way')
            : 'not_scheduled';
    }
}
