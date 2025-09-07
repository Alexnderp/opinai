<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ask extends Model
{
    public function answers(){
        return $this->hasMany(Ask::class);
    }

    public function survey(){
        return $this->belongsTo(Survey::class);
    }
}
