{{ view('emails.header') }}
@php
$emailBody = getemailnotification(17)->email_body;

$emailBody = str_replace('[course_name]', $data['course_name'], $emailBody);
$emailBody = str_replace('[company_name]', get_general_settings()->company_name, $emailBody);
@endphp

{!! $emailBody !!}

{{ view('emails.footer') }}
