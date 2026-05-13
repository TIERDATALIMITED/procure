<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;

class alternate_approvers extends Model implements Auditable
{
    use \OwenIt\Auditing\Auditable;

    protected $fillable = ["approval_workflow_id", "alternate_approver_user_id", "approval_workflow_approver_user_id", "approval_workflow_step_id"];
}