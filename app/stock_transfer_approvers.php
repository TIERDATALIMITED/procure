<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class stock_transfer_approvers extends Model
{
    protected $fillable = ["user_id","transfer_id","approval_order","approval_status"];
}
