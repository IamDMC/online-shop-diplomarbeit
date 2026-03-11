<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    public function category(){
        $this->hasOne('App\Category');
    }

    public function picture(){
        $this->hasOne('App\Picture');
    }

    protected $fillable = ["picture_id", "name", "description", "color", "catagory_id", "size", "price"];
   
    public $timestamps = false;
}
