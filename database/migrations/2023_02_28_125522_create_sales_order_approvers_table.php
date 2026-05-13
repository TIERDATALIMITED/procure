<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSalesOrderApproversTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sales_order_approvers', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('user_id');
            $table->integer('so_id');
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
        Schema::dropIfExists('sales_order_approvers');
    }
}
