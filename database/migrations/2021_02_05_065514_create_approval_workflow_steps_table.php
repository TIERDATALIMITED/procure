<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateApprovalWorkflowStepsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('approval_workflow_steps', function (Blueprint $table) {
            $table->increments('id');
            $table->string("step_name");
            $table->integer("step_order");
            $table->unsignedInteger("approval_workflow_id");
            $table->foreign("approval_workflow_id")->references('id')->on('approval_workflows')->onDelete('cascade');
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
        Schema::dropIfExists('approval_workflow_steps');
    }
}
