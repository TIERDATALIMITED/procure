<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDepartmentInventoryIssuesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('department_inventory_issues', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('department_id')->nullable();
            $table->integer('user_id')->nullable();
            $table->integer('item_id')->nullable();
            $table->integer('quantity_issued')->nullable();
            $table->string('hospital_no')->nullable();
            $table->enum('issue_type',['guest', 'employee']);
            $table->date("date_of_issue")->nullable();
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
        Schema::dropIfExists('department_inventory_issues');
    }
}
