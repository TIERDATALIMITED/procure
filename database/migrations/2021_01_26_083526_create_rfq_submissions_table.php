<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRfqSubmissionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('rfq_submissions', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger("rfq_id");
            $table->unsignedInteger("supplier_id");
            $table->double("marks")->nullable();
            $table->json("additional_fields")->nullable();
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
        Schema::dropIfExists('rfq_submissions');
    }
}
