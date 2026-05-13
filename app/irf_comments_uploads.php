<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class irf_comments_uploads extends Model
{
    protected $fillable = ["irf_comment_id","file_name","file_content_type","url"];
}
