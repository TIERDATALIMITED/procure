<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateInventoryHistoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inventory_histories', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('inventory_id')->nullable();
            $table->string("lpo_no")->nullable();
            $table->string("lpo_url")->nullable();
            $table->string("comments")->nullable();
            $table->double("units")->nullable();
            $table->unsignedInteger("user_id")->nullable();
            $table->unsignedInteger("supplier_id")->nullable();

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
        Schema::dropIfExists('inventory_histories');
    }
}
