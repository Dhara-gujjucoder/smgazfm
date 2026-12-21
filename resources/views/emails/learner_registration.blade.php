{{ view('emails.header') }}
@php
$emailBody = getemailnotification(1)->email_body;

$loginButton = '<p style="font-size: 16px;background-color: #d22730;margin: auto;border-radius: 10px;text-align: center;padding:8px;max-width: 150px;margin: auto;margin-top: 40px;"><a href="' . route('login') . '" style="color:#fff;text-decoration: none;">Log In</a></p>';

$emailBody = str_replace('[login_button]', $loginButton, $emailBody);
$emailBody = str_replace('[name]', $data['name'], $emailBody);
$emailBody = str_replace('[email]', $data['email'], $emailBody);
$emailBody = str_replace('[password]', $data['password'], $emailBody);
$emailBody = str_replace('[company_name]', get_general_settings()->company_name, $emailBody);
@endphp

{!! $emailBody !!}

{{ view('emails.footer') }}
