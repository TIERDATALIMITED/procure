<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePdfSettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pdf_settings', function (Blueprint $table) {
            $table->increments('id');
            $table->text("footer_text")->nullable();
            $table->enum("company_name_on_pdf",["yes","no"])->default("no");
            $table->enum("budget_on_pdf",["yes","no"])->default("no");
            $table->enum("tax_on_pdf",["yes","no"])->default("no");
            $table->enum("requester_on_pdf",["yes","no"])->default("no");
            $table->enum("payment_status_on_pdf",["yes","no"])->default("no");
            $table->enum("department_on_pdf",["yes","no"])->default("no");
            $table->enum("fullfilment_on_pdf",["yes","no"])->default("no");
            $table->enum("purchase_order_on_pdf",["yes","no"])->default("no");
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
        Schema::dropIfExists('pdf_settings');
    }
}
