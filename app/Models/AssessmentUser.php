<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssessmentUser extends Model
{
    protected $table = 'users';
    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'update_at';
    protected $guarded = [];

    public function businessType()
    {
        return $this->belongsTo(BusinessType::class, 'type_id');
    }

    public function categoryResult()
    {
        return $this->belongsTo(CategoryResult::class, 'result_id');
    }

    public function results()
    {
        return $this->hasMany(Result::class, 'user_id');
    }
}
