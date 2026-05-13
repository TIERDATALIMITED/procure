<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;

class approval_workflow_steps extends Model implements Auditable
{
    use \OwenIt\Auditing\Auditable;
    protected $fillable = ["step_name","step_order","approval_workflow_id"];
}
