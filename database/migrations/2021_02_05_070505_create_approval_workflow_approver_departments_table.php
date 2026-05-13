<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateApprovalWorkflowApproverDepartmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('approval_workflow_approver_departments', function (Blueprint $table){
            $table->increments('id');
            $table->unsignedInteger("approver_id");
            $table->unsignedInteger("user_id");
            $table->unsignedInteger("department_id");
            $table->unsignedInteger("step_id");
            $table->foreign("approver_id")->references('id')->on('approval_workflow_approvers')->onDelete('cascade');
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
        Schema::dropIfExists('approval_workflow_approver_departments');
    }
}
