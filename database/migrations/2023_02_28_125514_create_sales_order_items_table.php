<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSalesOrderItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sales_order_items', function (Blueprint $table) {
            $table->increments('id');
            $table->integer("item_id")->nullable();
            $table->double("unit_price")->nullable();
            $table->double("gross_price")->nullable();
            $table->integer("qty")->nullable();
            $table->unsignedInteger("so_id")->nullable();
            $table->unsignedInteger("tax_id");
            $table->foreign("so_id")->references('id')->on('sales_orders')->onDelete('cascade');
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
        Schema::dropIfExists('sales_order_items');
    }
}
