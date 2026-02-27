<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    protected $casts = [
        'is_published' => 'boolean',
        'sort_order' => 'integer',
    ];

    protected $fillable = [
        'question',
        'answer',
        'category_id',
        'sort_order',
        'is_published',
    ];
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
