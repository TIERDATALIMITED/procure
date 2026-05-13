<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class supplier_prequalification_attachments extends Model
{
    protected $fillable = ["attachment_name","supplier_pre_id","is_mandatory"];
}
