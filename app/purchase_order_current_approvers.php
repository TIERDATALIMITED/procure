<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class purchase_order_current_approvers extends Model
{
    protected $fillable = ["user_id","po_id","approval_status","approval_order"];
}
