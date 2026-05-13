<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePoPaymentsFilesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('po_payments_files', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger("po_id")->nullable();
            $table->unsignedInteger("invoice_id")->nullable();
            $table->unsignedInteger("payment_id")->nullable();
            $table->string("file_url")->nullable();
            $table->integer("user_id")->nullable();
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
        Schema::dropIfExists('po_payments_files');
    }
}
