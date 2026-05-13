<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePoApprovalStatusesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('po_approval_statuses', function (Blueprint $table) {
            $table->increments('id');
            $table->integer("p_id");
            $table->enum('proc_approval', ['pending', 'approved','cancelled','rejected'])->default('pending')->nullable();
            $table->enum('operations_head_approval', ['pending', 'approved','cancelled','rejected'])->default('pending')->nullable();
            $table->enum('finance_approval', ['pending', 'approved','cancelled','rejected'])->default('pending')->nullable();
            $table->date("proc_approval_date")->nullable();
            $table->date("finance_approval_date")->nullable();
            $table->date("operations_head_approval_date")->nullable();
            $table->integer("user_id")->nullable();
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
        Schema::dropIfExists('po_approval_statuses');
    }
}
