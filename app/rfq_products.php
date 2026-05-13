<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class rfq_products extends Model
{
    protected $fillable = ["product_name","product_id","rfq_id","qty","rfq_category_id"];
}
