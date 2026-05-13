<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSupplierPrequalificationProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('supplier_prequalification_products', function (Blueprint $table) {
            $table->increments('id');
            $table->string("product_name")->nullable();
            $table->string("product_code")->nullable();
            $table->unsignedInteger("supplier_pre_id")->nullable();
            $table->unsignedInteger("supplier_pre_category_id")->nullable();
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
        Schema::dropIfExists('supplier_prequalification_products');
    }
}
