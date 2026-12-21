{{ view('emails.header') }}
@php
$emailBody = getemailnotification(14)->email_body;

$emailBody = str_replace('[name]', $data['name'], $emailBody);
$emailBody = str_replace('[learner_name]', $data['learner_name'], $emailBody);
@endphp

{!! $emailBody !!}

{{ view('emails.footer') }}
