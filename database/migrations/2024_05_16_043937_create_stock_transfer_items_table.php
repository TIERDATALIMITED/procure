<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStockTransferItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('stock_transfer_items', function (Blueprint $table) {
            $table->increments('id');
            $table->integer("item_id")->nullable();
            $table->double("unit_price")->nullable();
            $table->double("unit_cost")->nullable();
            $table->double("gross_price")->nullable();
            $table->integer("qty")->nullable();
            $table->integer("pieces")->nullable();
            $table->unsignedInteger("transfer_id")->nullable();
            $table->unsignedInteger("tax_id");
            $table->foreign("transfer_id")->references('id')->on('stock_transfers')->onDelete('cascade');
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
        Schema::dropIfExists('stock_transfer_items');
    }
}
