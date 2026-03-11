<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Picture extends Model
{
    public function product(){
        $this->belongsTo('App\Product');
    }
}
