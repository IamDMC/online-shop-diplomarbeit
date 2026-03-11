<?php

namespace App;

use Illuminate\Database\Eloquent\Model;


class Adress extends Model
{
    public function customer(){
        $this->belongsTo('App\Customer');
    }

    protected $fillable = [
         'streetname', 'housenumber', 'floor', 'door', 'plz', 'city', 'country'
    ];

    public $timestamps = false;
}
           