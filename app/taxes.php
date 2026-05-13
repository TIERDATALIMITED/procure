<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class taxes extends Model
{
    use SoftDeletes;

    protected $dates = ['deleted_at'];
}
