<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use OwenIt\Auditing\Contracts\Auditable;

class purchase_order extends Model implements Auditable
{
    use \OwenIt\Auditing\Auditable;

    use SoftDeletes;

    protected $fillable = ["id","irf_id","recurring_purchase_order_frequency","recurring_purchase_order_frequency_date","supplier_id","submitted_on","full_filled_on","po_number","user_id","status","payment_status","currency","notes","conversion_rate","department_id", "po_keywords","additional_fields","created_at","updated_at"];

    protected $dates = ['deleted_at'];
}
