<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'type',
    ];
    public function faqs()
    {
        return $this->hasMany(Faq::class);
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }
}
