<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class sales_orders extends Model
{
    protected $fillable = ["customer_id","warehouse_id","submitted_on","delivery_cost","user_id","status", "kebs_checked", "payment_method"];	
}
