<?php

namespace App;

use App\DB_CON\MultiConnector;
use Illuminate\Database\Eloquent\Model;

class BaseModel extends Model
{

    /**
     * BaseModel constructor.
     */
    public function __construct()
    {
        MultiConnector::createDatabaseConnection(auth()->user()->storage);
        $this->setConnection(auth()->user()->storage);
    }
}
