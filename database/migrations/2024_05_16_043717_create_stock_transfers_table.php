<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStockTransfersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('stock_transfers', function (Blueprint $table) {
            $table->increments('id');
            $table->integer("customer_id")->nullable();
            $table->integer("warehouse_id")->nullable();
            $table->double('delivery_cost')->nullable();
            $table->date("submitted_on")->nullable();
            $table->string("transfer_number")->nullable();
            $table->integer("user_id");
            $table->enum('status', ['pending', 'approved','cancelled','delivered','rejected','paid'])->default('pending');
            $table->text("transfer_keywords")->nullable();
            $table->text("notes")->nullable();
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
        Schema::dropIfExists('stock_transfers');
    }
}
