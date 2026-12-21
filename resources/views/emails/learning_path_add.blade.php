{{ view('emails.header') }}
@php
$emailBody = getemailnotification(16)->email_body;

$emailBody = str_replace('[learning_path_name]', $data['learning_path_name'], $emailBody);
$emailBody = str_replace('[company_name]', get_general_settings()->company_name, $emailBody);
@endphp

{!! $emailBody !!}

{{ view('emails.footer') }}
