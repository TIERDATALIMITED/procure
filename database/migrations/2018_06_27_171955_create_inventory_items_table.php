<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateInventoryItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inventory_items', function (Blueprint $table){

            $table->increments('id');
            $table->string("item_name")->nullable();
            $table->string("product_code")->nullable();
            $table->integer("opening_stock")->nullable();
            $table->integer("available_balance")->nullable();
            $table->integer("reorder_level")->nullable();
            $table->integer("initial_cost")->nullable();
            $table->string("currency")->nullable();
            $table->string("image_file_path")->nullable();
            $table->text("description")->nullable();
            $table->date("expiration_date")->nullable();
            $table->integer("user_id")->nullable();
            $table->integer("warehouse_id")->nullable();
            $table->integer("qb_vendor_id")->nullable();
            $table->integer("inventory_group_id")->nullable();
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
        Schema::dropIfExists('inventory_items');
    }
}
