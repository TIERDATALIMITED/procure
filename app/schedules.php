<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class schedules extends Model
{
    protected $fillable = ["user_id","start_date","end_date","desk_id"];
}
