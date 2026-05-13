<?php
/**
 * Created by PhpStorm.
 * User: emmanueljabez
 * Date: 2018-12-24
 * Time: 16:04
 */

namespace  App\Exports;

use App\budget;
use App\irf_requests;
use App\po_taxes;
use App\purchase_order;
use App\purchase_order_approval_list;
use App\purchase_order_current_approvers;
use App\purchase_order_items;
use App\suppliers;
use App\taxes;
use App\user_roles;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithHeadings;
use App\User;



class SuppliersExport implements FromCollection, WithHeadings
{
    use Exportable;

    /**
     * Purchase Order constructor.
     * @param $budget
     * @param $supplier
     * @param $status
     * @param $requester
     * @param $duration
     * @param $payment_status
     * @param $delivery_status
     */
    public function __construct()
    {

    }

    public function collection()
    {
        $suppliers = suppliers::orderBy("supplier_name","asc")->get();

        $suppliers_arr = array();

        foreach ($suppliers as $supplier){

            array_push($suppliers_arr, array(
                "Created" => $supplier->created_at,
                "Name" => $supplier->supplier_name,
                "Email" => $supplier->email_address,
                "phoneNumber" => $supplier->phone_number,
                "KRA pin" => $supplier->kra_pin,
                "Payment Details" => $supplier->payment_details,
                "Tax Pin" => $supplier->tax_pin_url,
                "Certificate Of Registration" => $supplier->cert_of_registration_url,
                "Identification" => $supplier->identification_url,
                "SRF" => $supplier->srf_url
            ));

        }



        return collect($suppliers_arr);
    }

    public function headings(): array
    {
        return [
            'Created',
            'Name',
            'Email',
            'phoneNumber',
            "KRA pin",
            "Payment Details",
            "Tax Pin",
            "Certificate Of Registration",
            "Identification",
            "SRF"
        ];
    }
}