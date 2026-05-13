<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class employee_departments extends Model
{
    protected $fillable = ["user_id","department_id"];
}
