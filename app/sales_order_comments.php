<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class sales_order_comments extends Model
{
    protected $fillable = ["user_id","so_id","so_comment"];
}
