{{ view('emails.header') }}

@php
$emailBody = getemailnotification(11)->email_body;

$emailBody = str_replace('[name]', $data['name'], $emailBody);
$emailBody = str_replace('[support_subject]', $data['support_subject'], $emailBody);
$emailBody = str_replace('[support_description]', $data['support_description'], $emailBody);
$emailBody = str_replace('[date]', $data['date'], $emailBody);
$emailBody = str_replace('[company_name]', get_general_settings()->company_name, $emailBody);
@endphp

{!! $emailBody !!}

{{ view('emails.footer') }}