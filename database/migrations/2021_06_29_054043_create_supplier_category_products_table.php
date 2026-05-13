<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSupplierCategoryProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('supplier_category_products', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger("prq_id")->nullable();
            $table->unsignedInteger("prq_submission_id")->nullable();
            $table->unsignedInteger("prq_product_id")->nullable();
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
        Schema::dropIfExists('supplier_category_products');
    }
}
