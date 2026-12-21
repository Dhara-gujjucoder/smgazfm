{{ view('emails.header') }}
@php
$emailBody = getemailnotification(36)->email_body;

// Summernote often wraps tokens in <span>/<b>; unwrap so block HTML is not nested in inline tags
$emailBody = preg_replace('/<(span|b|strong|font)[^>]*>\s*(\[classes_in_series\])\s*<\/\1>/i', '$2', $emailBody);

$emailBody = str_replace('[training_name]',   $data['training_name'],                          $emailBody);
$emailBody = str_replace('[company_name]',    get_general_settings()->company_name,            $emailBody);
$emailBody = str_replace('[date]',            $data['date'],                                   $emailBody);
$emailBody = str_replace('[start_time]',      $data['start_time'],                             $emailBody);
$emailBody = str_replace('[end_time]',        $data['end_time'],                               $emailBody);
$emailBody = str_replace('[learner_name]',    $data['learner_name'],                           $emailBody);
$emailBody = str_replace('[host_name]',       $data['host_name'],                              $emailBody);
$emailBody = str_replace('[class_detail]',    $data['class_detail'],                           $emailBody);
$emailBody = str_replace('[location_detail]', $data['location_detail'],                        $emailBody);
$emailBody = str_replace('[meeting_detail]',  $data['meeting_detail'],                         $emailBody);
$emailBody = str_replace('[classes_in_series]', $data['classes_in_series'] ?? '',              $emailBody);
@endphp

{!! $emailBody !!}

{{ view('emails.footer') }}
