<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAdressesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
     
     
    public function up()
    {
        //Schema::enableForeignKeyConstraints();
        Schema::create('adresses', function (Blueprint $table) {
            $table->increments('id')->unsigned()->nullable();
            $table->string('streetname');
            $table->string('housenumber');
            $table->string('floor')->nullable();
            $table->string('door')->nullable();
            $table->integer('plz');            
            $table->string('city');            
            $table->string('country');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('adresses');
    }
}
