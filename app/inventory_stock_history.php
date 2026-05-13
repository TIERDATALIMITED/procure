<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class inventory_stock_history extends Model
{
    protected $fillable = ["current_stock","num_of_items_added","inventory_item_id","user_id"];
}
