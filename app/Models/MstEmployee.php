<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MstEmployee extends Model
{
    protected $guarded = [];
    public function dept() {
        return $this->belongsTo(MstDept::class, 'dept_id', 'id');
    }
}
