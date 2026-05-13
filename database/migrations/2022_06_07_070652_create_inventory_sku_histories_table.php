<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateInventorySkuHistoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inventory_sku_histories', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger("sku_id")->nullable();
            $table->double("qty")->nullable();
            $table->unsignedInteger("inventory_history_id");
            $table->foreign("inventory_history_id")->references('id')->on('inventory_histories')->onDelete('cascade');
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
        Schema::dropIfExists('inventory_sku_histories');
    }
}
