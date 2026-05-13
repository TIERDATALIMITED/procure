@component('mail::message')

Hello,

<br/>

It appears that you have requested a password reset. To reset your password, please click the link below. Link expires in 48 hours.

<br/>

@component('mail::button', ['url' =>  $link ])
    Reset Password
@endcomponent

<b> Note: </b> If this e-mail does not apply to you please ignore it.

<br/>

@endcomponent
