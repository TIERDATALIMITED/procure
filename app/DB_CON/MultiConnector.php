<?php
/**
 * Created by PhpStorm.
 * User: emmanueljabez
 * Date: 2018-12-30
 * Time: 16:06
 */

namespace App\DB_CON;

use Illuminate\Support\Facades\App;

class MultiConnector
{
    public static function createDatabaseConnection($companyname)
    {
        $config = App::make('config');

        $connections = $config->get('database.connections');

        $defaultConnection = $connections[$config->get('database.default')];

        $newConnection = $defaultConnection;

        $newConnection['database'] = $companyname;

        App::make('config')->set('database.connections.'.$companyname, $newConnection);
    }

    public static function setTempConnection($companyname)
    {
        $config = App::make('config');

        $connections = $config->get('database.connections');

        $defaultConnection = $connections[$config->get('database.default')];

        $newConnection = $defaultConnection;

        $newConnection['database'] = $companyname;

        App::make('config')->set('database.connections.'.$companyname, $newConnection);

        return response()->json(App::make('config')->get('database.connections'));
    }
}