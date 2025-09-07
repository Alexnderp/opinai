<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Survey extends Model
{
    public function asks(){
        return $this->hasMany(Ask::class);
    }

    public function user(){
        return $this->belongsTo(User::class);
    }
}
