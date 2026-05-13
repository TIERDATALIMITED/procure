<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class stock_transfers extends Model
{
    protected $fillable = ["station_id","warehouse_id","submitted_on","delivery_cost","user_id","status"];
}
