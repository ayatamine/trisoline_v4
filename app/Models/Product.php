<?php

namespace App\Models;

use Str;
use App\Models\File;
use App\Models\Order;
use App\Models\Quota;
use App\Traits\HasFiles;
use App\Models\Container;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Livewire\Features\SupportAttributes\Attribute;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Product extends Model
{
    use HasFactory;use HasFiles;
    use SoftDeletes;
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'client_id',
        'order_id',
        'name',
        'price',
        'expected_price',
        'description',
        'quantity',
        'thumbnail',
        'quota_id',
        'container_id',
    ];
    protected $appends=['images'];
    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'id' => 'integer',
        'client_id' => 'integer',
        'quota_id' => 'integer',
        'order_id' => 'integer',
        'price' => 'decimal:2',
        'container_id' => 'integer',
    ];
    public function quota(): BelongsTo
    {
        return $this->belongsTo(Quota::class,'quota_id','id');
    }
    public function orders(): BelongsToMany
    {
        return $this->belongsToMany(Order::class)
            ->withPivot('quantity', 'price')
            ->withTimestamps();
    }
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class,'client_id','id');
    }
    public function container(): BelongsTo
    {
        return $this->belongsTo(Container::class);
    }

    public function getImagesAttribute()
    {
               return $this->files()->get()->pluck('file');
    }
    public function getThumbnailAttribute($value)
    {
            if(Str::contains(url()->previous(),"containers"))  return url(asset("storage/$value"));
            return $value;
    }
}
