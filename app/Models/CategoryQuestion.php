<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CategoryQuestion extends Model
{
    protected $table = 'category_question';
    protected $guarded = [];

    public function questions()
    {
        return $this->hasMany(Question::class, 'category_id');
    }
}
