<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class irf_quotation_files extends Model
{
    protected $fillable = ["file_url","irf_id","supplier_id"];
}
