<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GemaCategory extends Model
{
    protected $table = 'gema_categories';

    protected $fillable = [
        'name',
    ];

    public function books()
    {
        return $this->belongsToMany(\App\Models\GemaBooks::class, 'gema_book_category', 'gema_category_id', 'gema_books_id');
    }
}
