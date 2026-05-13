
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
                    <span style="font-size:2em;"> Expenditure  Report </span>
                </td>
            </tr>

            <tr style="margin-bottom: 100px;">
                <td colspan="2">
                    <span>From: {{ $requests["from"] }}  &nbsp;&nbsp;&nbsp;&nbsp; To: {{ $requests["to"] }}</span>
                </td>
            </tr>
        </table>

        <table style="width: 100%;border-collapse: collapse;margin-top: 20px;" border="1">
            <tr>
                <th >Department</th>
                <th >Item name</th>
                <th >Qty</th>
                <th >Unit Cost</th>
                <th> Total </th>
            </tr>
            <tbody>
                <?php
                    $total = 0
                ?>
                    @foreach($requests["requests"] as $request)

                        <tr>

                            <td>
                                {{ $request["department_name"] }}
                            </td>
                            <td>
                                {{ $request["item_name"] }}
                            </td>
                            <td>
                                {{ $request["quantity_requested"] }}
                            </td>
                            <td>
                               KES {{ number_format($request["unit_cost"])   }}
                            </td>
                            <td>
                                KES {{ number_format($request["quantity_requested"] * $request["unit_cost"])  }}
                            </td>
                        </tr>

                        <?php
                            $total += $request["quantity_requested"] * $request["unit_cost"];
                        ?>
                    @endforeach

                    <tr>
                        <th colspan="4"><strong><span class="text-right">Total:</span></strong></th>
                        <th> KES. {{ number_format($total)  }}</th>
                    </tr>
            </tbody>
        </table>

    </div>
    </body>
    </html>


