<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateApprovalWorkflowsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('approval_workflows', function (Blueprint $table) {
            $table->increments('id');
            $table->string("workflow_name")->unique();
            $table->timestamps();
        });

        \Illuminate\Support\Facades\DB::table("approval_workflows")->insert(array(
            "workflow_name" => "Purchase_orders",
        ));

        \Illuminate\Support\Facades\DB::table("approval_workflows")->insert(array(
            "workflow_name" => "Purchase_requests",
        ));

        \Illuminate\Support\Facades\DB::table("approval_workflows")->insert(array(
            "workflow_name" => "Quotations_approval",
        ));

        \Illuminate\Support\Facades\DB::table("approval_workflows")->insert(array(
            "workflow_name" => "Inventory_requests",
        ));
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('approval_workflows');
    }
}
