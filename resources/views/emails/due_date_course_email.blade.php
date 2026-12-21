{{ view('emails.header') }}

@php
$emailBody = getemailnotification(4)->email_body;

$emailBody = str_replace('[course_name]', $data['course_name'], $emailBody);
$emailBody = str_replace('[learner_name]', $data['learner_name'], $emailBody);
$emailBody = str_replace('[due_date]', $data['due_date'], $emailBody);
@endphp

{!! $emailBody !!}

{{ view('emails.footer') }}