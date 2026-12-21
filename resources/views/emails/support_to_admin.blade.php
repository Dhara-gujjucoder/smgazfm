{{ view('emails.header') }}

@php
$emailBody = getemailnotification(12)->email_body;

$emailBody = str_replace('[name]', $data['name'], $emailBody);
$emailBody = str_replace('[support_subject]', $data['support_subject'], $emailBody);
$emailBody = str_replace('[support_description]', $data['support_description'], $emailBody);
$emailBody = str_replace('[email]', $data['email'], $emailBody);
$emailBody = str_replace('[date]', $data['date'], $emailBody);
@endphp

{!! $emailBody !!}

{{ view('emails.footer') }}