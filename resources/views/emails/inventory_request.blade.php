@component('mail::message')


#Hello {{ $name }} made an internal request for the following items



@component('mail::button', ['url' => 'http://197.248.78.138:84'])
Login
@endcomponent

@endcomponent
