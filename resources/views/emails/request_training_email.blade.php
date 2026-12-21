{{ view('emails.header') }}
@php

    $emailBody = getemailnotification(30)->email_body;
    $emailBody = str_replace('[company_name]', get_general_settings()->company_name, $emailBody);
    $emailBody = str_replace('[request_for]', $data['request_for'] ?? '', $emailBody);
    $emailBody = str_replace('[subject]', $data['subject'] ?? '', $emailBody);
    $emailBody = str_replace('[description]', $data['description'] ?? '', $emailBody);
    $emailBody = str_replace('[request_type]', $data['request_type'] ?? '', $emailBody);
    $emailBody = str_replace('[sender_name]', $data['sender_name'] ?? '', $emailBody);
    $emailBody = str_replace('[sender_role]', $data['sender_role'] ?? '', $emailBody);

    // $emailBody = str_replace('[request_for]', $data['request_for'], $emailBody);
    // $emailBody = str_replace('[company_name]', get_general_settings()->company_name, $emailBody);
    // $emailBody = str_replace('[subject]', $data['subject'], $emailBody);

@endphp

{!! $emailBody !!}

{{ view('emails.footer') }}
