<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class company_details extends Model
{
    use SoftDeletes;

    protected $fillable = ["database_name","name","account_id"];

    protected $dates = ['deleted_at'];
}
