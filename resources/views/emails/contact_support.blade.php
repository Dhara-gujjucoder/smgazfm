{{ view('emails.header') }}

@php
$emailBody = getemailnotification(35)->email_body;

$emailBody = str_replace('[name]', $data['name'], $emailBody);
$emailBody = str_replace('[email]', $data['email'], $emailBody);
$emailBody = str_replace('[phone]', $data['phone'], $emailBody);
$emailBody = str_replace('[company]', $data['company'], $emailBody);
$emailBody = str_replace('[description]', $data['description'], $emailBody);
$emailBody = str_replace('[date]', $data['date'], $emailBody);
@endphp

{!! $emailBody !!}

{{ view('emails.footer') }}
