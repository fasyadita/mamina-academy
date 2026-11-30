<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $table = 'question';
    protected $guarded = [];

    public function category()
    {
        return $this->belongsTo(CategoryQuestion::class, 'category_id');
    }
}
