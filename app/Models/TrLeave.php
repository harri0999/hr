<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrLeave extends Model
{
    protected $guarded = [];

    public function employee() {
        return $this->belongsTo(MstEmployee::class, 'id_empl', 'id');
    }

}
