<?php

namespace App\Models;

use App\Models\Message;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Discussion extends Model
{
    use HasFactory;
    
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'discussable_id',
        'discussable_type',
        'is_open',
        'active_viewers'
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'id' => 'integer',
        'is_open' => 'boolean',
        'active_viewers' => 'array',
    ];
    public function scopeOpen()
    {
        return $this->whereIsOpen(true); 
    }
    public function messages():HasMany
    {
        return $this->hasMany(Message::class); 
    }


    public function addViewer($userId)
    {
        $viewers = $this->active_viewers ?? [];
        if (!in_array($userId, $viewers)) {
            $viewers[] = $userId;
            $this->update(['active_viewers' => $viewers]);
        }
    }

    public function removeViewer($userId)
    {
        $viewers = $this->active_viewers ?? [];
        $this->update([
            'active_viewers' => array_diff($viewers, [$userId])
        ]);
    }

    public function shouldNotifyReceiver($message)
    {
        return !in_array($message->receiver_id, $this->active_viewers ?? []);
    }
    
    public function shouldNotifySender($message)
    {
        return !in_array($message->sender_id, $this->active_viewers ?? []);
    }
}
