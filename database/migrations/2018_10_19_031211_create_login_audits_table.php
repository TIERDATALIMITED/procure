<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLoginAuditsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('login_audits', function (Blueprint $table) {
            $table->increments('id');
            $table->integer("user_id")->nullable();
            $table->string("geotag")->nullable();
            $table->ipAddress("ip_address")->nullable();
            $table->string("session_id")->nullable();
            $table->enum("status",["active","inactive"])->default("inactive")->nullable();
            $table->string("login_details")->nullable();
            $table->timestamp('time_of_exit')->nullable();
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
        Schema::dropIfExists('login_audits');
    }
}
