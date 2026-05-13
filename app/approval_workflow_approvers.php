<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;

class approval_workflow_approvers extends Model implements Auditable
{
    use \OwenIt\Auditing\Auditable;
    protected $fillable = ["user_id","threshold","threshold_minimum","threshold_maximum","approval_workflow_step_id"];
}
