<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSupplierPrqAttachmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('supplier_prq_attachments', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger("prq_id")->nullable();
            $table->unsignedInteger("prq_submission_id")->nullable();
            $table->string("attachment_name")->nullable();
            $table->string("file_name")->nullable();
            $table->string("document_url")->nullable();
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
        Schema::dropIfExists('supplier_prq_attachments');
    }
}
