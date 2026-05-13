<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePurchaseOrderCurrentApproversTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('purchase_order_current_approvers', function (Blueprint $table){
            $table->increments('id');
            $table->integer('user_id');
            $table->integer('po_id');
            $table->integer('approval_order')->nullable();
            $table->enum('approval_status',["pending","approved","rejected"])->default("pending");
            $table->string("ip_address")->nullable();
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
        Schema::dropIfExists('purchase_order_current_approvers');
    }
}
