<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class inventory_skus extends Model
{
    protected $fillable = ["name","qty","inventory_id","product_code"];
}
