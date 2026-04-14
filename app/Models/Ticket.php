<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $casts = [
        'resolved_at'     => 'datetime',
        'taken_over_at'   => 'datetime',
        'first_response_at' => 'datetime',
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
        'handled_by',
        'taken_over_from',
        'taken_over_at',
        'taken_over_reason',
        'resolved_at',
        'first_response_at',
        'closed_by',
    ];

    // Petugas yang sedang menangani (assigned)
    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    // Petugas yang pertama membalas (pemilik completion rate)
    public function handler()
    {
        return $this->belongsTo(User::class, 'handled_by');
    }

    // Petugas yang digantikan saat takeover
    public function takenOverFrom()
    {
        return $this->belongsTo(User::class, 'taken_over_from');
    }

    // Petugas yang menutup tiket
    public function closedBy()
    {
        return $this->belongsTo(User::class, 'closed_by');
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
