<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class sales_order_approvers extends Model
{
    protected $fillable = ["user_id","so_id","approval_order","approval_status"];
}
