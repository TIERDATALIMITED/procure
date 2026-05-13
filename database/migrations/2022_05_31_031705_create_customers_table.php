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
        Schema::create('customers', function (Blueprint $table){
            $table->increments('id');
            $table->string("company_name")->nullable();
            $table->string("name_of_customer")->nullable();
            $table->string("phone_number")->nullable();
            $table->string("acc_number")->nullable();
            $table->string("email_address")->nullable();
            $table->double("credit_limit")->nullable();
            $table->text("list_of_directors")->nullable();
            $table->string("account_opening_form")->nullable();
            $table->string("certificate_of_incorporation")->nullable();
            $table->timestamps();
        });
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
