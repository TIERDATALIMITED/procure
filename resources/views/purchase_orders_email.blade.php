@component('mail::message')


Greetings {{ $purchase_order_arr["po_details"][0]->supplier_name }},<br/>

Please supply the below mentioned goods/services against your invoice quoting this purchase order number and date. Attached find the Purchase Order Note

<br/>
@php
    $total_tax = 0;
    $sub_total = 0;
    $total = 0;
    $currency = "";
@endphp


<table class="table" border="1" style="border-collapse: collapse;width:100%; border-color: #000; ">
        <thead>
        <tr style="background-color: #ccc;" >
            <th style="padding: 10px;">Item</th>
            <th style="padding: 10px;">Unit Price</th>
            <th style="padding: 10px;">Qty</th>
            <th style="padding: 10px;">Tax</th>
            <th style="padding: 10px;">Total</th>
        </tr>
        </thead>
        <tbody>
            @foreach($purchase_order_arr["items"] as $po_item)

                @php

                    $total_tax +=  ($po_item->value / 100 ) * ($po_item->unit_price * $po_item->qty);
                    $sub_total +=  $po_item->unit_price * $po_item->qty;
                    $total += ((100 + $po_item->value) / 100 ) * ($po_item->unit_price * $po_item->qty);

                    $currency = $po_item->currency;

                @endphp
                <tr style="padding: 10px;">
                    <td style="padding: 10px;">{{ $po_item->item_name }}</td>
                    <td style="padding: 10px;">{{ number_format($po_item->unit_price) }}</td>
                    <td style="padding: 10px;">{{ $po_item->qty }}</td>
                    <td style="padding: 10px;">{{ $po_item->name }} - {{ $po_item->value }}%</td>
                    <td style="padding: 10px;"> {{ $po_item->currency }} {{  number_format(((100 + $po_item->value) / 100 ) * ($po_item->unit_price * $po_item->qty)) }}</td>
                </tr>
            @endforeach
            <tr style="border:1px solid #000;">
                <th style="padding: 10px;" colspan="4">
                    Total
                </th>
                <th style="padding: 10px;"> {{ $currency }} {{ number_format($total) }} </th>
            </tr>
        </tbody>
    </table>

@endcomponent
