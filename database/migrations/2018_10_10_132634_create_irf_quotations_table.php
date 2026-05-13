<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateIrfQuotationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('irf_quotations', function (Blueprint $table) {
            $table->increments('id');
            $table->integer("irf_id");
            $table->integer("irf_item_id");
            $table->integer("supplier_id");
            $table->integer("unit_cost");
            $table->integer("qty")->nullable();
            $table->double("tax")->nullable();
            $table->string("file_url")->nullable();
            $table->string("additional_comments")->nullable();
            $table->enum('status', ['yes', 'no'])->default('no')->nullable();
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
        Schema::dropIfExists('irf_quotations');
    }
}
