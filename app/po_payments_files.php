<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class po_payments_files extends Model
{
    protected $fillable = ["po_id","invoice_id","payment_id","file_url","user_id"];
}
