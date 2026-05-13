<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateApprovalWorkflowApproversTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('approval_workflow_approvers', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger("user_id");
            $table->string("threshold");
            $table->double("threshold_minimum")->nullable();
            $table->double("threshold_maximum")->nullable();
            $table->unsignedInteger("approval_workflow_step_id");
            $table->foreign("approval_workflow_step_id")->references('id')->on('approval_workflow_steps')->onDelete('cascade');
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
        Schema::dropIfExists('approval_workflow_approvers');
    }
}
