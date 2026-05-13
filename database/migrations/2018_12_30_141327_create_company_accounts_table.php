<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCompanyAccountsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('company_accounts', function (Blueprint $table) {
            $table->increments('id');
            $table->string("email_address")->nullable();
            $table->integer("phone_number")->nullable();
            $table->string("company_name")->nullable();
            $table->string("name")->nullable();
            $table->enum('account_status', ['active','not active','suspended'])->default('active')->nullable();
            $table->enum('payment_status', ['paid','not paid'])->default('not paid')->nullable();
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
        Schema::dropIfExists('company_accounts');
    }
}
