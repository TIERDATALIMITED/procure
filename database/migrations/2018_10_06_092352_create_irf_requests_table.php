<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateIrfRequestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('irf_requests', function (Blueprint $table) {
            $table->increments('id');
            $table->string("irf_no")->nullable();
            $table->integer("department_id")->nullable();
            $table->enum('status', ['pending','approved','not approved','issued','cancelled','rejected'])->default('pending')->nullable();
            $table->integer("from_user_id")->nullable();
            $table->text("irf_keywords")->nullable();
            $table->date("date_of_approval_hod")->nullable();
            $table->date("date_of_approval_senior_manager")->nullable();
            $table->date("date_of_approval_procurement")->nullable();
            $table->date("date_of_approval_operations")->nullable();
            $table->date("date_of_approval_finance")->nullable();
            $table->date("date_of_request")->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('irf_requests');
    }
}
