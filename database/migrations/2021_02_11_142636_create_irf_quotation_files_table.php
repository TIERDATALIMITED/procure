<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateIrfQuotationFilesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('irf_quotation_files', function (Blueprint $table) {
            $table->increments('id');
            $table->string("file_url");
            $table->unsignedInteger("irf_id");
            $table->unsignedInteger("supplier_id");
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
        Schema::dropIfExists('irf_quotation_files');
    }
}
