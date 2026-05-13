<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class inventory_stock_history_files extends Model
{
    protected $fillable = ["stock_history_id","file_url","file_name"];
}
