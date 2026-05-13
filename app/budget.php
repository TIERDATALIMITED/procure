<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use OwenIt\Auditing\Contracts\Auditable;

class budget extends Model implements Auditable
{
    use \OwenIt\Auditing\Auditable;
    use SoftDeletes;

    protected $fillable = ["budget_name","allocation","start_date","end_date","user_id","cost_code","budget_overrun","departmental_budget"];

    protected $dates = ['deleted_at'];

}
