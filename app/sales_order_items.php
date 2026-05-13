<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class sales_order_items extends Model
{
    protected $fillable = ["item_id","unit_price","unit_cost","gross_price","qty","so_id","tax_id"];
}
