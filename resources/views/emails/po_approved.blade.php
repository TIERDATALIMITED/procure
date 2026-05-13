@component('mail::message')

Hello <b>{{ $user->name }}</b>,

Purchase order number: <b>{{ $po->po_number }}</b> is fully approved.

@endcomponent
