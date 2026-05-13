<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class po_comments extends Model
{
    protected $fillable = ["po_id","po_comment","user_id","created_at"];
}
