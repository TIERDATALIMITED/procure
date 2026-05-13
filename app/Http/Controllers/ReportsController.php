<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportsController extends Controller
{
    public function getAllReports()
    {
        return view("reports");
    }

    public function getPoReport()
    {
        return view("po_reports");
    }

    public function inventoryReport()
    {
        return view("inventory_reports");
    }

    public function stockTakeReports()
    {
        return view("stock_take_reports");
    }

    public function departmentRequests()
    {
        return view("department_request_reports");
    }

    public function expenditureReports()
    {
        return view("expenditure_reports");
    }

    public function getPaymentsReport(){
        return view("payments_report");
    }

}
