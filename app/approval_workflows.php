<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;

class approval_workflows extends Model implements Auditable
{
    use \OwenIt\Auditing\Auditable;

    protected $fillable = ["workflow_name"];
}
