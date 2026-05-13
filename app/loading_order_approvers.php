<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class loading_order_approvers extends Model
{
    protected $fillable = ["user_id","request_id","approval_order","approval_status"];
}
