<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use OwenIt\Auditing\Contracts\Auditable;

class budget_approvers extends Model implements Auditable
{

    use \OwenIt\Auditing\Auditable;

    protected $fillable = ["approver_id","budget_id","user_id"];

    protected $dates = ['deleted_at'];
}
