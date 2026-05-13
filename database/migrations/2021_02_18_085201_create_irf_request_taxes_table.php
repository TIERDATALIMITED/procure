<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateIrfRequestTaxesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('irf_request_taxes', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger("irf_id");
            $table->unsignedInteger('tax_id');
            $table->foreign("irf_id")->references('id')->on('irf_requests')->onDelete('cascade');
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
        Schema::dropIfExists('irf_request_taxes');
    }
}
