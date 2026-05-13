<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateInventoryRequestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inventory_requests', function (Blueprint $table) {
            $table->increments('id');
            $table->enum('status', ['pending','approved','not approved','issued','cancelled'])->default('pending')->nullable();
            $table->integer("from_user_id")->nullable();
            $table->string("comments")->nullable();
            $table->string("loading_no")->nullable();
            $table->unsignedInteger("customer_id")->nullable();
            $table->integer("approver_user_id")->nullable();
            $table->date("date_of_approval")->nullable();
            $table->date("date_of_request")->nullable();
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
        Schema::dropIfExists('inventory_requests');
    }
}
