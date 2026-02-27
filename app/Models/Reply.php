<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reply extends Model
{
    protected $casts = [
        'is_staff_reply' => 'boolean',
    ];

    protected $fillable = [
        'ticket_id',
        'user_id',
        'is_staff_reply',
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
