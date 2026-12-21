{{ view('emails.header') }}

@php
$emailBody = getemailnotification(14)->email_body;

$emailBody = str_replace('[share_type]', $data['share_type'], $emailBody);
$emailBody = str_replace('[from_name]',$data['from_name'], $emailBody);
$emailBody = str_replace('[to_name]', $data['to_name'], $emailBody);
$emailBody = str_replace('[doc_name]', $data['doc_name'], $emailBody);
$emailBody = str_replace('[title]', $data['title'], $emailBody);
$emailBody = str_replace('[comment]', $data['comment'], $emailBody);
$emailBody = str_replace('[date_time]', $data['date_time'], $emailBody);

Log::info($data);
@endphp

{!! $emailBody !!}

{{ view('emails.footer') }}