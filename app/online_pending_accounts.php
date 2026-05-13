<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class online_pending_accounts extends Model
{
    protected $fillable = ["name","email_address","phone_number","company_name","company_size"];
}
