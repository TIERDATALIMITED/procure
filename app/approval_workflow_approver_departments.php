<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class approval_workflow_approver_departments extends Model
{
    protected $fillable = ["approver_id","user_id","department_id","step_id"];
}
