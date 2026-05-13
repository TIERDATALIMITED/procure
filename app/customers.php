<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;

class customers extends Model implements Auditable
{
    use \OwenIt\Auditing\Auditable;

    protected $fillable = ["company_name","name_of_customer","phone_number","email_address","credit_limit","list_of_directors","account_opening_form","certificate_of_incorporation","acc_number","credit_days"];
}
