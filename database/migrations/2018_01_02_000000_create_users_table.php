<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
   
     
    public function up()
    {
        //Schema::enableForeignKeyConstraints();
        
        Schema::create('users', function (Blueprint $table) {           
            $table->increments('id')->unsigned()->nullable();
            $table->tinyInteger('admin')->nullable()->default(0);
            $table->string('email');
            $table->string('password');
            $table->integer('customer_id')->unsigned()->nullable();
            $table->foreign('customer_id')->references('id')->on('customers')
                  ->onUpdate('cascade')->onDelete('set null');
            $table->rememberToken();
            $table->timestamps();
        });
        /* 
         Schema::table('users', function(Blueprint $table){
            
            $table->foreign('customer_id')->references('id')->on('customers');
        });     */  
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('users');
    }
}
