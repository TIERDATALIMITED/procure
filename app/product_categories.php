<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class product_categories extends Model
{


    protected $fillable = ["category_name"];
}
