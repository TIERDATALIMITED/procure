<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateIrfCommentsUploadsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('irf_comments_uploads', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger("irf_comment_id");
            $table->string("file_name");
            $table->string("file_content_type");
            $table->string("url");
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
        Schema::dropIfExists('irf_comments_uploads');
    }
}
