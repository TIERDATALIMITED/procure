<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class supplier_rfq_submissions_attachment extends Model
{
    protected $fillable = ["supplier_id","rfq_id","attachment_id","file_name","document_url"];
}
