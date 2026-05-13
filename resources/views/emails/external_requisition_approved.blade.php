@component('mail::message')

Hello <b>{{ $user->name }}</b>,

External requisition number: <b>{{ $irf->irf_no }}</b> has been fully approved.

@endcomponent
