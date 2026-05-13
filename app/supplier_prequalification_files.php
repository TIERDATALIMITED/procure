<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class supplier_prequalification_files extends Model
{
    protected $fillable = ["document_name","document_url","supplier_pre_id"];
}
