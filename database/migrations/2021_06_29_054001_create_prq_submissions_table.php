<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePrqSubmissionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('prq_submissions', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger("prq_id");
            $table->unsignedInteger("user_id")->nullable();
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
        Schema::dropIfExists('prq_submissions');
    }
}
