<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePurchaseOrderSettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */


    public function up()
    {
        Schema::create('purchase_order_settings', function (Blueprint $table){
            $table->enum("invoice_upload",["yes","no"])->default("no");
            $table->enum("approvers_required_login",["yes","no"])->default("no");
            $table->enum("approve_by_lowest_approver",["yes","no"])->default("no");
            $table->enum("budget_approvers",["yes","no"])->default("no");
            $table->enum("use_po_templates",["yes","no"])->default("no");
            $table->enum("recurring_purchase_order",["yes","no"])->default("no");
            $table->enum("use_approval_workflows",["yes","no"])->default("no");
            $table->unsignedInteger('payment_approver_id')->nullable();
            $table->integer("minimum_required_approvers")->nullable();
            $table->enum("post_on_qb",["yes","no"])->default("no");

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('purchase_order_settings');
    }
}
