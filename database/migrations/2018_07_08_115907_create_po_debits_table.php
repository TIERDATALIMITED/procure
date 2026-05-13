<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePoDebitsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('po_debits', function (Blueprint $table) {
            $table->increments('id');
            $table->integer("po_id");
            $table->integer("invoice_id");
            $table->integer("debit_amount")->nullable();
            $table->date("date_of_debit")->nullable();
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
        Schema::dropIfExists('po_debits');
    }
}
