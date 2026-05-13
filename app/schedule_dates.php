<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class schedule_dates extends Model
{
    protected $fillable = ["shift_date","user_id","schedule_day_id"];
}
