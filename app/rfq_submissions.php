<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class rfq_submissions extends Model
{
    protected $fillable = ["rfq_id","supplier_id","additional_fields"];
}
