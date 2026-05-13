<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCompanyDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('company_details', function (Blueprint $table) {
            $table->increments('id');
            $table->string("company_name")->nullable();
            $table->string("company_logo")->nullable();
            $table->string("email_address")->nullable();
            $table->string("phone_number")->nullable();
            $table->string("default_currency")->nullable();
            $table->string("po_prefix")->nullable();
            $table->string("pref_suf")->nullable();
            $table->enum("po_date",["yes","no"])->default("no");
            $table->integer("user_id")->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('company_details');
    }
}
