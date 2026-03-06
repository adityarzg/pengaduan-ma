<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reply extends Model
{
    protected $casts = [
        'is_staff_reply' => 'boolean',
        'is_internal' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();

        static::created(function ($reply) {
            $ticket = $reply->ticket;
            
            if ($reply->is_staff_reply) {
                // Jangan ubah status jika hanya catatan internal
                if (!$reply->is_internal) {
                    $ticket->update(['status' => 'answered']);
                }
            } else {
                // Jika pengadu yang membalas
                $ticket->update(['status' => 'customer-reply']);
            }
        });
    }

    protected $fillable = [
        'ticket_id',
        'user_id',
        'is_staff_reply',
        'is_internal',
        'message',
        'attachment',
    ];
    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }
}
