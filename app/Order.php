<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    public function shoppingcart(){
        $this->hasOne('App\User');
    }

    protected $fillable = [
        'user_id', 'cart', 'total_price', 'payment_id', 'status_id'
    ];
}
