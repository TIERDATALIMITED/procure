<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class db_tests extends Model
{
    protected $fillable = ["responsible","database_backup","status","comments"];
}
