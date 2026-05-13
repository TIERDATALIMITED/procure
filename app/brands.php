<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class brands extends Model
{

    protected $fillable = ["brand_name","standard"];
}
