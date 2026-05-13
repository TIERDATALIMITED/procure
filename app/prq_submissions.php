<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class prq_submissions extends Model
{
    protected $fillable = ["prq_id","user_id","additional_fields"];
}
