<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class supplier_prq_attachments extends Model
{
    protected $fillable = ["prq_id","prq_submission_id","attachment_name","file_name","document_url"];
}
