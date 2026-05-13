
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
                font-size:10px;
            }

        </style>
    </head>
    <body>

    <div class="invoiceWrapper" id="invoiceWrapper">

        <table style="width: 100%;">

            <tr style="width:100%;margin-bottom: 40px;">
                <td colspan="2" style="text-align: center;" >
                    <span style="font-size:2em;"> Purchase Order Report </span>
                </td>
            </tr>

            <tr style="margin-bottom: 100px;">
                <td style="text-align: center;">

                    @if(!empty($purchase_order_details["company_details"][0]->company_logo))

                    <?php
                        $img_arr = explode("/",$purchase_order_details["company_details"][0]->company_logo);
                    ?>

                    <img src="{{ public_path('/logo/'.$img_arr[count($img_arr) - 1]) }}"  />

                    @endif

                </td>
                <td>
                    <span>From: {{ $purchase_order_details["from"] }}  <br/> To: {{ $purchase_order_details["to"] }}</span>
                </td>
            </tr>

        </table>

        <table style="width: 100%;border-collapse: collapse;margin-top: 20px;" border="1">
            <tr style="background-color: #ccc;">
                <th >Date Submitted</th>
                <th >PO #</th>
                <th >PO Amount</th>
                <th >From</th>
                <th >Supplier</th>
            </tr>
            <tbody>
                    @foreach($purchase_order_details["pos"] as $po)

                        <tr>
                            <td>{{ $po["submitted_on"] }}</td>
                            <td>{{ $po["po_number"] }}</td>
                            <td>{{ $po["total"] }}</td>
                            <td>{{ $po["from"] }}</td>
                            <td> {{ $po["supplier_name"] }}</td>
                        </tr>
                    @endforeach
            </tbody>
        </table>

    </div>
    </body>
    </html>


