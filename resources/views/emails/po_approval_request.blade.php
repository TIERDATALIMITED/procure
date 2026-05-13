@component('mail::message')

Hello <b>{{ $user->name }}</b>,

A Purchase order : <b>{{ $po->po_number }}</b> has been raised by <strong>{{ $raised_by->name }} - {{ $department->department_name }}</strong> waiting for your approval.

@endcomponent
