<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateExternalRequisitionCurrentApproversTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('external_requisition_current_approvers', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('user_id');
            $table->integer('irf_id');
            $table->integer('order');
            $table->enum('approval_status',["pending","approved","rejected"])->default("pending");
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
        Schema::dropIfExists('external_requisition_current_approvers');
    }
}
