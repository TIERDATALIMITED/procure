@component('mail::message')

#Hi There

The stock levels for the following items is running low.

<table class="table" border="1" style="border-collapse: collapse;width:100%; border-color: #000; ">
    <thead>
    <tr style="background-color: #ccc;" >
        <th style="padding: 10px;">Item Name</th>
        <th style="padding: 10px;">SKU</th>
        <th style="padding: 10px;">Cycle Stock</th>
        <th style="padding: 10px;">Reorder Level</th>
    </tr>
    </thead>
    <tbody>
    @foreach($inventory_items as $inventory_item)

        <tr style="padding: 10px;">
            <td style="padding: 10px;">{{ $inventory_item["item_name"] }}</td>
            <td style="padding: 10px;">{{ $inventory_item["product_code"] }}</td>
            <td style="padding: 10px;">{{ $inventory_item["available_balance"] }}</td>
            <td style="padding: 10px;">{{ $inventory_item["reorder_level"] }}</td>
        </tr>
    @endforeach
    </tbody>
</table>
@endcomponent
