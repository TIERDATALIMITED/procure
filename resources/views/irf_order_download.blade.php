
<?php
use Carbon\Carbon;
?>
    <!DOCTYPE html>

    <html lang="en">

    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
        <link href="/css/pdf.css" rel="stylesheet" media="screen" />

        <style>
            body {
                margin: 10mm 10mm 10mm 10mm;
            }

            table tr td,table tr th {
                font-family: "Helvetica", sans-serif;
                padding: 5px;
                font-size:14px;
            }
        </style>
    </head>
    <body>

    <div class="invoiceWrapper" id="invoiceWrapper">

        <table style="width: 100%;margin-bottom: 20px;">

            <tr style="margin-bottom: 100px;">

                <td style="text-align: left;">
                    <img style="height: 70px;width: 200px;" src="{{ public_path('/logo.jpg') }}" />
                </td>

                <td style="font-size: 1em;font-family: 'Helvetica', sans-serif;">
                    PROCURE.KE
                    <br/>
                    EXTERNAL REQUISITION FORM
                </td>
            </tr>

            <tr style="width:100%;margin-bottom: 40px;">
                <table  style="width: 100%;border-collapse: collapse;margin-bottom: 20px" border="1">
                    <tr>
                        <th>IRF No.</th>
                        <td>{{ $item_request_details_arr["item_details"][0]->irf_no  }}</td>
                        <th>Dept. Code</th>
                        <td>{{ $item_request_details_arr["item_details"][0]->dept_code  }}</td>
                    </tr>
                    <tr>
                        <th>Date:</th>
                        <td>{{ Carbon::parse($item_request_details_arr["item_details"][0]->date_of_request )->format('d M Y')  }}</td>
                        <th>Dept. HOD</th>
                        <td>{{ $item_request_details_arr["item_details"][0]->name  }}</td>
                    </tr>
                </table>
            </tr>
        </table>

        <table style="width: 100%;border-collapse: collapse;margin-top: 20px;" border="1" class="table">
            <thead>
            <tr>
                <th>No.</th>
                <th>IRF Item / Service Description </th>
                <th >Qty</th>
                <th >Comments / Remarks</th>
            </tr>
            </thead>
            <tbody>
            <?php
                $irf_count = 1;
            ?>
            @foreach($item_request_details_arr["items"] as $request_item)
                <tr>
                    <td style="padding: 10px;">{{ $irf_count }}</td>
                    <td style="padding: 10px;">{{ $request_item["item_desc"] }}</td>
                    <td style="padding: 10px;">{{ $request_item["quantity_requested"] }}</td>
                    <td style="padding: 10px;">{{ $request_item["item_remarks"] }}</td>

                </tr>

                <?php
                $irf_count++
                ?>
            @endforeach
            </tbody>
        </table>

        <table  style="width: 100%;border-collapse: collapse;margin-top:20px;margin-bottom: 20px" >
            <tr>
                <th style="text-align: center;">FOR OFFICIAL  USE</th>
            </tr>
        </table>

        <table  style="width: 100%;border-collapse: collapse;margin-top:20px;margin-bottom: 20px" border="1">
            <tr>
                <th style="padding: 10px;">Designation</th>
                <th style="padding: 10px;">Date</th>
                <th style="padding: 10px;">Signature</th>
            </tr>

            @foreach($item_request_details_arr["approvers"] as $approver)

                <tr>
                    <td style="padding: 10px;"> <strong>{{ $approver["role"] }} </strong> -  {{ $approver["name"] }}  </td>
                    <td style="padding: 10px;"> {{ $approver["date_of_approval"] }} </td>
                    <th style="padding: 10px;"> {{ $approver["action_type"] }}</th>
                </tr>
            @endforeach

        </table>



    </div>
    </body>
    </html>


