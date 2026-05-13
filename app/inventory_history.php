<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class inventory_history extends Model
{
    protected $fillable = ["inventory_id","lpo_no","lpo_url","units","user_id","supplier_id"];
}
