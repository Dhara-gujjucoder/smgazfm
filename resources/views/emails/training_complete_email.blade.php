{{ view('emails.header') }}

@php
$emailBody = getemailnotification(8)->email_body;


// $emailBody = str_replace('[download_button]', $downloadButton, $emailBody);

$emailBody = str_replace('[company_name]', get_general_settings()->company_name, $emailBody);
$emailBody = str_replace('[name]', $data['learner_name'], $emailBody);
$emailBody = str_replace('[course_name]', $data['course_name'], $emailBody);
@endphp
{!! $emailBody !!}

{{ view('emails.footer') }}