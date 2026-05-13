<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class rfq_mpesa_payments extends Model
{
    protected $fillable = ["amount","rfq_id","phone_number"];
}
