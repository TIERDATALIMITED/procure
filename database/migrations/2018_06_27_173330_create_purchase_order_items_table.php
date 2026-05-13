<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePurchaseOrderItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('purchase_order_items', function (Blueprint $table) {
            $table->increments('id');
            $table->string("item_name")->nullable();
            $table->double("unit_price")->nullable();
            $table->integer("qty")->nullable();
            $table->unsignedInteger("po_id")->nullable();
            $table->unsignedInteger("tax_id");
            $table->unsignedInteger("user_id");
            $table->unsignedInteger("uom_id")->nullable();
            $table->integer('qty_delivered')->nullable();
            $table->integer("inventory_item_id")->nullable();
            $table->date('date_delivered')->nullable();
            $table->unsignedInteger("budget_id");
            $table->enum("payment_status",["paid","not paid"])->default("not paid");
            $table->foreign("po_id")->references('id')->on('purchase_orders')->onDelete('cascade');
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
        Schema::dropIfExists('purchase_order_items');
    }
}
