@component('mail::message')

Hello <b>{{ $user->name }}</b>,

An External requisition: <b>{{ $irf->irf_no }}</b> has been raised by <strong>{{ $raised_by->name }} - {{ $department->department_name }}</strong>. Kindly add quotations from suppliers.

@endcomponent

