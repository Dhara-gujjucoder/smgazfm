{{ view('emails.header') }}

@php
$emailBody = getemailnotification(5)->email_body;

$emailBody = str_replace('[course_name]', $data['course_name'], $emailBody);
$emailBody = str_replace('[learner_name]', $data['learner_name'], $emailBody);
$emailBody = str_replace('[due_date]', $data['due_date'], $emailBody);
$emailBody = str_replace('[learning_path_name]', $data['learning_path_name'], $emailBody);
@endphp

{!! $emailBody !!}

{{ view('emails.footer') }}