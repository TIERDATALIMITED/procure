<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class supplier_prequalification_payments extends Model
{
    protected $fillable = ["user_id","prq_id","phone_number","amount","status"];
}
