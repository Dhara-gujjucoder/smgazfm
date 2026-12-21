{{ view('emails.header') }}
@php
$emailBody = getemailnotification(15)->email_body;

$emailBody = str_replace('[category_name]', $data['category_name'], $emailBody);
$emailBody = str_replace('[company_name]', get_general_settings()->company_name, $emailBody);
@endphp

{!! $emailBody !!}

{{ view('emails.footer') }}
