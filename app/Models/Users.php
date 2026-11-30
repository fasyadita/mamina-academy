<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssessmentUser extends Model
{
    protected $table = 'users';

    protected $guarded = ['id'];

    // Jika di tabel users kolom update-nya bernama 'update_at' (tanpa huruf 'd')
    const UPDATED_AT = 'update_at';

    public function businessType()
    {
        return $this->belongsTo(BusinessType::class, 'type_id');
    }

    public function categoryResult()
    {
        return $this->belongsTo(CategoryResult::class, 'result_id');
    }
}