<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSupplierPrequalificationAttachmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('supplier_prequalification_attachments', function (Blueprint $table) {
            $table->increments('id');
            $table->string("attachment_name");
            $table->string("is_mandatory")->nullable();
            $table->unsignedInteger("supplier_pre_id");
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
        Schema::dropIfExists('supplier_prequalification_attachments');
    }
}
