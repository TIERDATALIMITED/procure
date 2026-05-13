<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class supplier_settings extends Model
{
    protected $fillable = ["prq_prefix","pref_suf","prq_year"];
}
