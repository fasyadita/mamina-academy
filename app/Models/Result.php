<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Result extends Model
{
    protected $table = 'result';
    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'update_at';
    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(AssessmentUser::class, 'user_id');
    }

    public function question()
    {
        return $this->belongsTo(Question::class, 'question_id');
    }
}
