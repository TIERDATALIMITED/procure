<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePoInvoicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('po_invoices', function (Blueprint $table) {
            $table->increments('id');
            $table->double("amount");
            $table->string("invoice_url")->nullable();
            $table->string("invoice_num")->nullable();
            $table->string("file_name")->nullable();
            $table->enum("status",["Aprroved","Declined","Pending"]);
            $table->string("name")->nullable();
            $table->unsignedInteger("po_id");
            $table->unsignedInteger("uploaded_by");
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('po_invoices');
    }
}
