@component('mail::message')

Hello <b>{{ $user->name }}</b>,

External requisition number: <b>{{ $irf->irf_no }}</b> has been rejected by <b>{{ $rejected_by }}</b> with the following comments:

<i><b>{{ $comments }}</b></i>

@endcomponent
