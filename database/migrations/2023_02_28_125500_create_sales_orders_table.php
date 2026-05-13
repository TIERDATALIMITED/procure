<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSalesOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sales_orders', function (Blueprint $table) {
            $table->increments('id');
            $table->integer("customer_id")->nullable();
            $table->integer("warehouse_id")->nullable();
            $table->date("submitted_on")->nullable();
            $table->string("so_number")->nullable();
            $table->integer("user_id");
            $table->enum('status', ['pending', 'approved','cancelled','delivered','rejected','paid'])->default('pending');
            $table->text("so_keywords")->nullable();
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
        Schema::dropIfExists('sales_orders');
    }
}
