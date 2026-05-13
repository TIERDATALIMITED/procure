<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateBudgetSettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('budget_settings', function (Blueprint $table) {
            $table->enum("calculation",["gross","net"])->default("net");
            $table->enum("display_on_email",["yes","no"])->default("yes");
            $table->enum("budget_overrun",["yes","no"])->default("yes");
            $table->enum("view_budget_remaining",["yes","no"])->default("yes");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('budget_settings');
    }
}
