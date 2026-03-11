<?php

namespace App;

use Illuminate\Database\Eloquent\Model;


class Customer extends Model
{

    public function user(){
        $this->belongsTo('App\User');
    }

    public function adress(){
        $this->hasOne('App\Adress');
    }
    protected $fillable = [
         'lastname', 'firstname', 'phone', 'active', 'adress_id'
    ];
    
    public $timestamps = false;
}
