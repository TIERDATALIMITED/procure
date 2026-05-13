<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePurchaseOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('purchase_orders', function (Blueprint $table){

            $table->increments('id');
            $table->integer("supplier_id")->nullable();
            $table->bigInteger("department_id")->nullable();
            $table->date("submitted_on")->nullable();
            $table->date("full_filled_on")->nullable();
            $table->string("po_number")->nullable();
            $table->string("recurring_purchase_order_frequency")->nullable();
            $table->date("recurring_purchase_order_frequency_date")->nullable();
            $table->integer("user_id");
            $table->enum('status', ['pending', 'approved','cancelled','delivered','rejected','paid'])->default('pending');
            $table->enum('payment_status',['paid','not paid','partially paid'])->default('not paid');
            $table->enum('delivery_status', ['delivered', 'not delivered'])->default('not delivered');
            $table->string("currency")->nullable();
            $table->text("po_keywords")->nullable();
            $table->double("conversion_rate")->nullable();
            $table->text("notes")->nullable();
            $table->unsignedInteger("irf_id");
            $table->json("additional_fields")->nullable();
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
        Schema::dropIfExists('purchase_orders');
    }
}
