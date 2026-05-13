<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class irf_quotations extends Model
{
    protected $fillable = ["irf_id","irf_item_id","supplier_id","unit_cost","tax","qty","file_url","status"];
}
