<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class rfq_files extends Model
{
    protected $fillable = ["document_name","document_url","rfq_id"];
}
