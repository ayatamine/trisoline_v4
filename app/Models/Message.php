<?php

namespace App\Models;

use Spatie\MediaLibrary\HasMedia;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\InteractsWithMedia;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Message extends Model implements HasMedia
{
    use HasFactory,InteractsWithMedia;
        /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'discussion_id',
        'sender_id',
        'receiver_id',
        'content',
        'attachments',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'discussion_id' => 'integer',
        'sender_id' => 'integer',
        'receiver' => 'integer',
        'attachments' => 'array',
    ];
    public function discussion()
    {
        return $this->belongsTo(Discussion::class); 
    }
    public function registerMediaConversions(Media $media = null): void
    {
    $this->addMediaConversion('thumb')
        ->width(700)
        ->height(350)
        ->optimize();
    }
}
