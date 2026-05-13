<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDbTestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('db_tests', function (Blueprint $table) {
            $table->increments('id');
            $table->date("date")->nullable();
            $table->string("responsible")->nullable();
            $table->string("database_backup")->nullable();
            $table->string("status")->nullable();
            $table->string("comments")->nullable();

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('db_tests');
    }
}
