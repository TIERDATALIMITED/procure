<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class purchase_order_custom_fields extends Model
{
    protected $fillable = ["name","type","schema"];
}
