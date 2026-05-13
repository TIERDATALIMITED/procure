<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePurchaseOrderApprovalListsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('purchase_order_approval_lists', function (Blueprint $table) {
            $table->increments('id');
            $table->integer("user_id")->nullable();
            $table->integer("po_id")->nullable();
            $table->enum("action_type",["approved","rejected"])->default("rejected");
            $table->string("current_user_role")->nullable();
            $table->dateTime("po_date_time")->nullable();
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
        Schema::dropIfExists('purchase_order_approval_lists');
    }
}
