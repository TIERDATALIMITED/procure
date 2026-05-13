<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class inventory_item_request_skus extends Model
{
    protected $fillable = ["sku_id","qty","inventory_request_id"];
}
