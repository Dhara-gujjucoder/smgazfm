{{ view('emails.header') }}
@php
$emailBody = getemailnotification(23)->email_body;

// Summernote often wraps tokens in <span>/<b>; unwrap so block HTML is not nested in inline tags
$emailBody = preg_replace('/<(span|b|strong|font)[^>]*>\s*(\[(?:classes_in_series|add_to_calendar|action_buttons_or_text)\])\s*<\/\1>/i', '$2', $emailBody);

$emailBody = str_replace('[company_name]', get_general_settings()->company_name, $emailBody);
$emailBody = str_replace('[training_name]', $data['training_name'] , $emailBody);
$emailBody = str_replace('[date]', $data['date'] , $emailBody);
$emailBody = str_replace('[start_time] – [end_time]', $data['start_time'] . ' - ' . $data['end_time'] , $emailBody);
$emailBody = str_replace('[host_name]', $data['host_name'] , $emailBody);
$emailBody = str_replace('[class_detail]', $data['class_detail'] , $emailBody);
$emailBody = str_replace('[location_detail]', $data['location_detail'] , $emailBody);
$emailBody = str_replace('[meeting_detail]', $data['meeting_detail'] , $emailBody);
$emailBody = str_replace('[classes_in_series]', $data['classes_in_series'] ?? '', $emailBody);
$emailBody = str_replace('[action_buttons_or_text]', $data['action_buttons_or_text'] ?? '' , $emailBody);
$emailBody = str_replace('[add_to_calendar]', $data['add_to_calendar'] ?? '' , $emailBody);
@endphp

{!! $emailBody !!}

{{ view('emails.footer') }}
