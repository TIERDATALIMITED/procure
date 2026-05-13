<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSupplierPrequalificationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('supplier_prequalifications', function (Blueprint $table) {
            $table->increments('id');
            $table->string("name")->nullable();
            $table->string("start_date")->nullable();
            $table->string("closing_date")->nullable();
            $table->text("notes")->nullable();
            $table->double("fees")->nullable();
            $table->unsignedInteger("company_id")->nullable();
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
        Schema::dropIfExists('supplier_prequalifications');
    }
}
