<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class inventory_sku_history extends Model
{
    protected $fillable = ["sku_id","qty","inventory_history_id"];
}
