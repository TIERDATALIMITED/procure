@component('mail::message')


#Your request of the following item(s) has been approved.

<table class="table" border="1" style="border-collapse: collapse;width:100%; border-color: #000; ">
    <thead>
    <tr style="background-color: #ccc;" >
        <th style="padding: 10px;">Item Name</th>
        <th style="padding: 10px;">Qty</th>
    </tr>
    </thead>
    <tbody>
    @foreach($inventory_items as $inventory_item)

        <tr style="padding: 10px;">
            <td style="padding: 10px;">{{ $inventory_item->item_name }}</td>
            <td style="padding: 10px;">{{ $inventory_item->quantity_requested }}</td>
        </tr>
    @endforeach
    </tbody>
</table>

@component('mail::button', ['url' => ''])

@endcomponent

@endcomponent
