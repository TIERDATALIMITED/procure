<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class pdf_settings extends Model
{
    protected $fillable = ["footer_text","company_name_on_pdf","budget_on_pdf","tax_on_pdf","requester_on_pdf","payment_status_on_pdf","department_on_pdf","fullfilment_on_pdf","purchase_order_on_pdf"];
}
