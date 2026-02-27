<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attachment extends Model
{
    protected $fillable = ['ticket_id', 'file_path', 'file_name'];

    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }
}
