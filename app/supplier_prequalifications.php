<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class supplier_prequalifications extends Model
{
    protected $fillable = ["name","start_date","closing_date","notes","fees","company_id"];
}
