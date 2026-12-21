{{ view('emails.header') }}
@php
    $emailBody = getemailnotification(29)->email_body;

    $emailBody = str_replace('[certificate_name]', $data['certificate_name'], $emailBody);
    $emailBody = str_replace('[company_name]', get_general_settings()->company_name, $emailBody);
    $emailBody = str_replace('[totalmembers]', $data['totalmembers'], $emailBody);
@endphp

{!! $emailBody !!}

{{ view('emails.footer') }}
