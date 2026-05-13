<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class rfq_supplier_attachments extends Model
{
    protected $fillable = ["attachment_name","rfq_id"];
}
