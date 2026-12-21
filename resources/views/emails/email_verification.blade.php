{{ view('emails.header') }}
@php
$emailBody = getemailnotification(19)->email_body;

$verify_button = '<p style="font-size: 16px; background-color: #d22730; margin: auto; border-radius: 10px; text-align: center; padding: 8px; max-width: 150px; margin-top: 40px;">
    <a href="' . $data['url'] . '" target="_blank" style="color: #fff; text-decoration: none;">Confirm Your Email</a>
</p>';

$emailBody = str_replace('[verify_button]', $verify_button, $emailBody);
$emailBody = str_replace('[name]', $data['name'], $emailBody);
$emailBody = str_replace('[url]', $data['url'], $emailBody);
$emailBody = str_replace('[company_name]', get_general_settings()->company_name, $emailBody);
@endphp

{!! $emailBody !!}

{{ view('emails.footer') }}












{{-- {{ view('emails.header') }}

<h3>Hello, {{ $data['name'] }}</h3>
<br>
<p>Welcome aboard! We are excited to have you as part of the {{ get_general_settings()->company_name }} community.</p>

<p>Your account has been successfully created, and you are all set to start exploring everything we have to offer.we are
    here to support you every step of the way.</p>

<p>Before you start learning, please click the link in this email to verify your email address.</p>

<p style="text-align:center; margin:22px 0;">
<p
    style="font-size: 16px;background-color: #d22730;margin: auto;border-radius: 10px;text-align: center;padding:8px;max-width: 150px;margin: auto;margin-top: 40px;">
    <a href="{{ $data['url'] }}" target="_blank" style="color:#fff;text-decoration: none;">Confirm Your Email</a></p>
</p>

<p>Thank You,</p>

<p>The {{ get_general_settings()->company_name }} Team.</p>


{{ view('emails.footer') }} --}}
