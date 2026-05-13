<?php

use Illuminate\Http\Request;
use App\Http\Controllers\MpesaController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/


Route::post("/createNewDemoAccountRequest","AdminController@createNewDemoAccountRequest");
Route::post("/reconcileRFQPayments","PurchaseOrdersController@reconcileRFQPayments");
Route::post("/confirmPQPayments","SuppliersController@confirmPQPayments");
Route::post("/connectWifi","AdminController@connectWifi");
Route::post("/recoverPo","PurchaseOrdersController@savePurchaseOrderRecovery");
Route::post("/poSystemApproval","PurchaseOrdersController@poSystemApproval");

Route::post('/mpesa/stkpush', [MpesaController::class, 'stkPush']);
Route::post('/mpesa/callback', [MpesaController::class, 'mpesaCallback']);
Route::post('/mpesa/callback', [MpesaController::class, 'mpesaCallback']);

