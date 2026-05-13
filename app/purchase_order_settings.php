<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;


class purchase_order_settings extends Model implements Auditable
{
    use \OwenIt\Auditing\Auditable;

    public $timestamps = false;

    protected $fillable = ["recurring_purchase_order","invoice_upload","approvers_required_login","approve_by_lowest_approver","budget_approvers","minimum_required_approvers","payment_approver_id","use_po_templates","use_approval_workflows","post_on_qb"];
}
