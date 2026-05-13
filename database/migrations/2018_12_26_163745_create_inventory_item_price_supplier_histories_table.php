<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateInventoryItemPriceSupplierHistoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inventory_item_price_supplier_histories', function (Blueprint $table) {
            $table->increments('id');
            $table->integer("po_id")->nullable();
            $table->integer("item_id")->nullable();
            $table->integer("qty_received")->nullable();
            $table->date("date_received")->nullable();
            $table->double("price")->nullable();
            $table->integer("supplier_id")->nullable();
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
        Schema::dropIfExists('inventory_item_price_supplier_histories');
    }
}
