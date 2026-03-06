<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $casts = [
        'resolved_at' => 'datetime',
    ];

    protected $fillable = [
        'ticket_number',
        'requester_name',
        'requester_email',
        'requester_whatsapp',
        'subject',
        'description',
        'status',
        'priority',
        'category_id',
        'user_id',
        'assigned_to',
        'resolved_at',
    ];

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function attachments()
    {
        return $this->hasMany(Attachment::class);
    }
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function replies()
    {
        return $this->hasMany(Reply::class);
    }
}
