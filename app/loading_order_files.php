<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class loading_order_files extends Model
{
    protected $fillable = ["request_id","file_url","file_name"];
}
