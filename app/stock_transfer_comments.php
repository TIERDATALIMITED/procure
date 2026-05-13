<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class stock_transfer_comments extends Model
{
    protected $fillable = ["user_id","transfer_id","transfer_comment"];
}
