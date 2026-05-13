<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSupplierRfqSubmissionsAttachmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('supplier_rfq_submissions_attachments', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger("supplier_id")->nullable();
            $table->unsignedInteger("rfq_id")->nullable();
            $table->unsignedInteger("attachment_id")->nullable();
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
        Schema::dropIfExists('supplier_rfq_submissions_attachments');
    }
}
