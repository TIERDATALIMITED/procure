<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class rfqs extends Model
{
    protected $fillable = ["rfq_name","start_date","closing_date","currency","rfq_type","notes","rfq_fees","document_fees","tender_document","evaluation_criteria"];
}
