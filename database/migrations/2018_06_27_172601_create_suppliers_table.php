<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSuppliersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('suppliers', function (Blueprint $table) {
            $table->increments('id');
            $table->string("supplier_name")->nullable();
            $table->string("email_address")->nullable();
            $table->string("phone_number")->nullable();
            $table->string("kra_pin")->nullable();
            $table->string("payment_details")->nullable();
            $table->string("tax_pin_url")->nullable();
            $table->string("cert_of_registration_url")->nullable();
            $table->string("identification_url")->nullable();
            $table->string("srf_url")->nullable();
            $table->enum("supplier_status",["active","inactive"])->default("active");
            $table->integer("user_id")->nullable();
            $table->json("additional_fields")->nullable();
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
        Schema::dropIfExists('suppliers');
    }
}
