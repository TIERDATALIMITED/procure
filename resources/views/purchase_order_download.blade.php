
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
                font-size:12px;
            }

            <?php
                    if($purchase_order_arr["po_details"]->status == "pending"){
                ?>


                    div.invoiceWrapper{
                        background-image: url("/pending_bg.png");
                        background-repeat: no-repeat;
                        background-position: center;
                        background-size:auto;
                        z-index: 10000;
                    }
            <?php
            }
            ?>

        </style>
    </head>
    <body>

    <div class="invoiceWrapper" id="invoiceWrapper">

        <?php
            if( trim($purchase_order_arr["logo"]) != ""){
        ?>
            <table style="width: 100%;border-collapse: collapse;margin-top: -60px;" border="0" >
                <tr>
                    <td>
                        <img style="height: 200px;width: 100%;" src="{{ $purchase_order_arr["logo"] }}" />
                    </td>
                </tr>
            </table>
        <?php
            }
            else{
        ?>

            <table style="width: 100%;border-collapse: collapse;margin-top: -60px;" border="0" >
                <tr>
                    <td style="text-align: center;">
                        <h1 style="font-size: 2.3em">{{ $purchase_order_arr["company_details"]->company_name  }}</h1>
                    </td>
                </tr>
            </table>
            <?php
                }
            ?>



        <table style="width: 100%;border-collapse: collapse;margin-bottom: 20px;" border="0">
            <tr>
                <td>
                    <h2 style="margin-bottom: 0px;font-size: 2em;">Purchase Order # <?php if($purchase_order_arr["po_details"]->status != "pending") {?> {{ $purchase_order_arr["po_details"]->po_number }} <?php } ?></h2>
                </td>
            </tr>
        </table>

        <table style="width: 100%;border-collapse: collapse;margin-bottom: 20px;" border="0">
            <tr>
                <td>
                    Date: {{ $purchase_order_arr["po_details"]->submitted_on }}
                </td>
            </tr>
        </table>



        <table style="width: 100%;border-collapse: collapse;" border="1">

            <tr>
                <td >
                    <div style="clear: both;"><strong>Purchaser: </strong> <span style="float:right;">{{ $purchase_order_arr["purchase"] }}</span></div>
                    <div style="clear: both;"><strong>Created By: </strong>  <span style="float:right;">{{ $purchase_order_arr["po_details"]->created_by }}</span></div>
                    <?php
                        if($purchase_order_arr["po_details"]->status == "approved"){
                    ?>
                        <div style="clear: both;"><strong>Approved By: </strong> <span style="float:right;">{{ $purchase_order_arr["po_approvers"] }}</span></div>
                    <?php
                            }
                        ?>

                    <div style="clear: both;"><strong>Department: </strong> <span style="float:right;"></span></div>
                    <div style="clear: both;"> <strong>Phone Number: </strong> <span style="float:right;">{{ $purchase_order_arr["po_details"]->phone_number }}</span></div>

                </td>
                <td>
                    <strong>Supplier :</strong> {{ $purchase_order_arr["po_details"]->supplier_name }}
                </td>

            </tr>

        </table>


        <table style="margin-top:30px;width: 100%;border-collapse: collapse;table-layout: fixed;" border="1">
            <tr>
                <th >No:</th>
                <th >Item Description</th>
                <th >Qty</th>
                <th >Unit Cost</th>
                <th > Tax</th>
                <th >Line Total</th>
            </tr>
            <tbody>
            @php
                $no = 1;
                $total_tax = 0;
                $sub_total = 0;
                $total = 0;
            @endphp
            @foreach($purchase_order_arr["items"] as $po_item)
                @php
                    $sub_total +=  $po_item->unit_price * $po_item->qty;
                @endphp
                <tr >
                    <td >{{ $no }}</td>
                    <td style="word-wrap: break-word">{{ $po_item->item_name }}</td>
                    <td >{{ $po_item->qty }}</td>
                    <td >{{ $purchase_order_arr["po_details"]->currency." ". number_format($po_item->unit_price, 4) }}</td>
                    <td >{{ $po_item->value }} %</td>
                    <td > {{ $purchase_order_arr["po_details"]->currency }} {{  number_format( $po_item->unit_price * $po_item->qty) }}</td>

                </tr>
                @php
                    $total_tax += ($po_item->value / 100) * ($po_item->unit_price * $po_item->qty);
                        $no++
                @endphp
            @endforeach

            </tbody>
        </table>


        <table style="margin-top:30px;width: 50%; float: right;">
            <tr>
                <td >
                    GROSS TOTAL
                </td>
                <td style="text-align: right;"> {{ $purchase_order_arr["po_details"]->currency }} {{ number_format($sub_total, 4) }} </td>
            </tr>
            <tr>
                <td >
                    TAX
                </td>
                <td style="text-align: right;"> {{ $purchase_order_arr["po_details"]->currency }} {{ number_format($total_tax, 4) }} </td>
            </tr>

            <tr>
                <td >
                    NET Total
                </td>
                <td style="text-align: right;"> {{  $purchase_order_arr["po_details"]->currency }} {{ number_format( $sub_total  + $total_tax, 4) }} </td>
            </tr>
        </table>





        <table style="width: 100%;border-collapse: collapse;margin-top: 5px;clear: both;" border="1">
            <tr>
                <td colspan="4">
                    <strong>Notes:</strong>
                    <br/>
                    {{ $purchase_order_arr["po_details"]->notes }}
                </td>
            </tr>
        </table>
            <table style="width: 100%;border-collapse: collapse;margin-top: 20px;" border="0" >
                <tr>
                    <td><strong>Authorised Signature &amp; Stamp</strong></td>
                </tr>
                <tr>
                    <td>
                        <img  src="{{ $purchase_order_arr["signature"]  }}" />

                        <br/>

                        <img  src="{{ $purchase_order_arr["stamp"]  }}" />
                    </td>

                </tr>
            </table>

            <br/>
            <br/>
            <br/>
            <br/>


            <?php
            if(!empty($purchase_order_arr["pdf_settings"])){
            ?>

            <table style="width: 100%;border-collapse: collapse;margin-top: 20px;clear: both;" >
                <tr>
                    <td >

                        <span style="font-size: 1.3em;font-weight: bolder;"> {!!   $purchase_order_arr["pdf_settings"]["footer_text"] !!}</span>
                    </td>
                </tr>
            </table>

            <?php
            }
            ?>




    </div>
    </body>
    </html>


