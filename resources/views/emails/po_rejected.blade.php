@component('mail::message')

Hello <b>{{ $user->name }}</b>,

Purchase order number: <b>{{ $po->po_number }}</b> has been rejected by <b>{{ $rejected_by }}</b> with the following comments:

<i><b>{{ $comments }}</b></i>

@endcomponent