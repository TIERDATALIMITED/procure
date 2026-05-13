<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSupplierAttachmentsPqConditionalsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('supplier_attachments_pq_conditionals', function (Blueprint $table) {
            $table->increments('id');
            $table->string("supplier_prequalification_attachment_id");
            $table->string("supplier_category_id");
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
        Schema::dropIfExists('supplier_attachments_pq_conditionals');
    }
}
