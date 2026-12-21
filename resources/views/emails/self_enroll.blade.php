{{ view('emails.header') }}
@php
$emailBody = getemailnotification(13)->email_body;

$emailBody = str_replace('[name]', $data['name'], $emailBody);
$emailBody = str_replace('[course_name]', $data['course_name'], $emailBody);
$emailBody = str_replace(
    '[category_name]',
    !empty($data['category_name']) ? 'Category: ' . $data['category_name'] : '',
    $emailBody
);
$emailBody = str_replace('[company_name]', get_general_settings()->company_name, $emailBody);
@endphp

{!! $emailBody !!}

{{ view('emails.footer') }}
