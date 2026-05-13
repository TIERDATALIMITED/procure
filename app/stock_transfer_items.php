<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class stock_transfer_items extends Model
{
    protected $fillable = ["item_id","unit_price","unit_cost","gross_price","qty","pieces","transfer_id","tax_id"];
}
