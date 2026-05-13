<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePharmacyItemsIssuedsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pharmacy_items_issueds', function (Blueprint $table) {
            $table->increments('id');
            $table->integer("item_id");
            $table->integer("quantity_issued");
            $table->string("hospital_no")->nullable();
            $table->integer("employee_id")->nullable();
            $table->string("issue_type")->nullable();
            $table->date("date_of_issue");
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
        Schema::dropIfExists('pharmacy_items_issueds');
    }
}
