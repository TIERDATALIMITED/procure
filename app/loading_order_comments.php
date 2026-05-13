<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class loading_order_comments extends Model
{
    protected $fillable = ["loading_id","comment","user_id"];
}
