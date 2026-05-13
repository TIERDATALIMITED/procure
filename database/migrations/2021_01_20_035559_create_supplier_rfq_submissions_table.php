<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSupplierRfqSubmissionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('supplier_rfq_submissions', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger("rfq_id")->nullable();
            $table->unsignedInteger("supplier_id")->nullable();
            $table->unsignedInteger("rfq_product_id")->nullable();
            $table->double("cost")->nullable();
            $table->integer("qty")->nullable();
            $table->double("tax")->nullable();
            $table->unsignedInteger("irf_id")->nullable();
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
        Schema::dropIfExists('supplier_rfq_submissions');
    }
}
