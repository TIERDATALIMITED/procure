<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePurchaseOrderTrackingStatusesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('purchase_order_tracking_statuses', function (Blueprint $table) {
            $table->increments('id');
            $table->integer("po_id");
            $table->enum('pending', ['Yes', 'no'])->default('no')->nullable();
            $table->enum('approved', ['Yes', 'no'])->default('no')->nullable();
            $table->enum('paid', ['Yes', 'no'])->default('no')->nullable();
            $table->enum('delivered', ['Yes', 'no'])->default('no')->nullable();
            $table->dateTime('pending_date');
            $table->dateTime('approved_date');
            $table->dateTime('paid_date');
            $table->dateTime('delivered_date');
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
        Schema::dropIfExists('purchase_order_tracking_statuses');
    }
}
