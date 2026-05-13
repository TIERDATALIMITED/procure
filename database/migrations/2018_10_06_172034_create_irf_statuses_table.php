<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateIrfStatusesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('irf_statuses', function (Blueprint $table) {
            $table->increments('id');
            $table->enum('hod_approval', ['pending', 'approved','rejected'])->default('pending')->nullable();
            $table->enum('senior_manager_approval', ['pending', 'approved','rejected'])->default('pending')->nullable();
            $table->enum('procurement_approval', ['pending', 'approved','rejected'])->default('pending')->nullable();
            $table->enum('operations_head_approval', ['pending', 'approved','rejected'])->default('pending')->nullable();
            $table->enum('finance_approval', ['pending', 'approved','rejected'])->default('pending')->nullable();
            $table->integer("irf_id");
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
        Schema::dropIfExists('irf_statuses');
    }
}
