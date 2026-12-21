{{ view('emails.header') }}
@php
$emailBody = getemailnotification(20)->email_body;

// $emailBody = str_replace('[document_name]', $data['course_name'], $emailBody);
// $emailBody = str_replace('[document_name]', 'Create document' , $emailBody);
 $emailBody = str_replace('[document_name]', $data['document_name'] , $emailBody);
// $emailBody = str_replace('[company_name]', get_general_settings()->company_name, $emailBody);
 $emailBody = str_replace('[user_name]', $data['user_name'], $emailBody);
@endphp

{!! $emailBody !!}

{{ view('emails.footer') }}