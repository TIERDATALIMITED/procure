<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class department_budget extends Model
{

    protected $fillable = ["department_id","budget_id","user_id"];

    protected $dates = ['deleted_at'];
}
