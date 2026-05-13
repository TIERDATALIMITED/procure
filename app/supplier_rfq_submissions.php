<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class supplier_rfq_submissions extends Model
{
    protected $fillable = ["rfq_id","supplier_id","rfq_product_id","cost","qty","tax","irf_id"];
}
