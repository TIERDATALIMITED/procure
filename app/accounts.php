<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class accounts extends Model
{
    protected $fillable = ["name","phone_number","email_address","status","expiry_date","company_name","no_of_licences","smtp_email_provider","smtp_host","smtp_port","smtp_email","smtp_password"];
}
