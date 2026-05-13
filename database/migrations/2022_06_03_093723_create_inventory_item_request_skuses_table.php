<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateInventoryItemRequestSkusesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inventory_item_request_skuses', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger("sku_id");
            $table->unsignedInteger("qty");
            $table->unsignedInteger("inventory_request_id");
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
        Schema::dropIfExists('inventory_item_request_skuses');
    }
}
