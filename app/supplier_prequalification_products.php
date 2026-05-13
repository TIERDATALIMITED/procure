<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class supplier_prequalification_products extends Model
{
    protected $fillable = ["product_name","product_code","supplier_pre_id","supplier_pre_category_id"];
}
