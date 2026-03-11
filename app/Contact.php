<?php

namespace App;

use Illuminate\Database\Eloquent\Model;


class Contact extends Model
{
    protected $fillable = [ "name", "email", "phone", "phone", "question", "status_id"];

    //public $timestamps = false;
}
