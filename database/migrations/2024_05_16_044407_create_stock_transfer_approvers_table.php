<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStockTransferApproversTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('stock_transfer_approvers', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('user_id');
            $table->integer('transfer_id');
            $table->integer('approval_order')->nullable();
            $table->enum('approval_status',["pending","approved","rejected"])->default("pending");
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
        Schema::dropIfExists('stock_transfer_approvers');
    }
}
