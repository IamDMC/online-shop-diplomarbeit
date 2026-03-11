<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCustomersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    
     
    public function up()
    {
        //Schema::enableForeignKeyConstraints();
        Schema::create('customers', function (Blueprint $table) {                       
            $table->increments('id')->unsigned()->nullable();
            $table->string('lastname');
            $table->string('firstname');
            $table->string('phone')->nullable();
            $table->tinyInteger('active')->nullable()->default(1);
            $table->integer('adress_id')->unsigned()->nullable();
            $table->foreign('adress_id')->references('id')->on('adresses')
                ->onUpdate('cascade')->onDelete('set null');
            $table->timestamps();

                                     
        }); 
        /*
         Schema::table('customers', function(Blueprint $table){
            $table->foreign('user_id')->references('id')->on('users');
            
        });  
        //$table->foreign('adress_id')->references('id')->on('adresses');  */ 
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('customers');
    }
}
