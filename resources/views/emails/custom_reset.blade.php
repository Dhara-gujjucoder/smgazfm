{{ view('emails.header') }}

{{-- Body Start --}}
@php
$emailBody = getemailnotification(10)->email_body;

$resetButton = '<p style="font-size: 16px;background-color: #d22730;margin: auto;border-radius: 10px;text-align: center;padding:8px;max-width: 150px;margin: auto;margin-top: 40px;"><a href="' . $data['actionUrl'] . '" style="color:#fff;text-decoration: none;">Reset Password</a></p>';

$emailBody = str_replace('[reset_password_button]', $resetButton, $emailBody);
$emailBody = str_replace('[name]', $data['name'], $emailBody);
$emailBody = str_replace('[company_name]', get_general_settings()->company_name, $emailBody);
@endphp

{!! $emailBody !!}
{{--Body End--}}

{{ view('emails.footer') }}