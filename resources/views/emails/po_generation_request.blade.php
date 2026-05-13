@component('mail::message')

Hello <b>{{ $user->name }}</b>,

An External requisition: <b>{{ $irf->irf_no }}</b> has been fully approved. You can now  generate a purchase order.

@endcomponent
