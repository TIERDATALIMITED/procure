<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateInventorySkusesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inventory_skuses', function (Blueprint $table){
            $table->increments('id');
            $table->string("name");
            $table->string("qty");
            $table->string("product_code");
            $table->unsignedInteger("inventory_id");
            $table->foreign("inventory_id")->references('id')->on('inventory_items')->onDelete('cascade');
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
        Schema::dropIfExists('inventory_skuses');
    }
}
