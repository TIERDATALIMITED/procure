<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;

class po_invoices extends Model implements Auditable
{
    use \OwenIt\Auditing\Auditable;
    protected $fillable = ["name","amount","invoice_num","invoice_url","status","po_id","file_name","uploaded_by","created_at"];
}
