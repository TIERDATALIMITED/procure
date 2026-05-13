<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDepartmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('departments', function (Blueprint $table) {

            $table->increments('id');
            $table->string("department_name")->nullable();
            $table->string("dept_code")->nullable();
            $table->string("email_address")->nullable();
            $table->integer("department_head_id")->nullable();
            $table->integer("warehouse_id")->nullable();
            $table->integer("user_id")->nullable();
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
        Schema::dropIfExists('departments');
    }
}
