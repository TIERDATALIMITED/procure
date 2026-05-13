<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRfqsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('rfqs', function (Blueprint $table) {
            $table->increments('id');
            $table->string("rfq_name")->nullable();
            $table->string("start_date")->nullable();
            $table->string("closing_date")->nullable();
            $table->string("currency")->nullable();
            $table->string("rfq_type")->nullable();
            $table->text("notes")->nullable();
            $table->double("rfq_fees")->nullable();
            $table->double("document_fees")->nullable();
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
        Schema::dropIfExists('rfqs');
    }
}
