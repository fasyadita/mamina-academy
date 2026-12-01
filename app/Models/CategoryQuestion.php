<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CategoryQuestion extends Model
{
    protected $table = 'category_question';
    protected $fillable = ['category_name', 'role'];
    protected $guarded = [];

    public function questions()
    {
        return $this->hasMany(Question::class, 'category_id');
    }
}
