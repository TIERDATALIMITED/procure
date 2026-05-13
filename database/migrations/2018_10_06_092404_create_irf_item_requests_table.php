<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateIrfItemRequestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('irf_item_requests', function (Blueprint $table) {
            $table->increments('id');

            $table->integer("irf_request_id")->nullable();
            $table->string("item_desc")->nullable();
            $table->integer("inventory_item_id")->nullable();
            $table->integer("quantity_requested")->nullable();
            $table->integer("quantity_delivered")->nullable();
            $table->integer("uom_id")->nullable();
            $table->string("item_remarks")->nullable();
            $table->enum("is_inventory_item",["yes", "no"])->default("no");
            $table->enum("po_status",["yes","no"])->default("no");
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
        Schema::dropIfExists('irf_item_requests');
    }
}
