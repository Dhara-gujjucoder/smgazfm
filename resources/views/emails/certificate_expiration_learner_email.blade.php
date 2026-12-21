{{ view('emails.header') }}
@php
    $emailBody = getemailnotification(31)->email_body;

    $emailBody = str_replace('[certificate_name]', $data['certificate_name'], $emailBody);
    $emailBody = str_replace('[company_name]', get_general_settings()->company_name, $emailBody);
    $emailBody = str_replace('[learner_name]', $data['learner_name'], $emailBody);
    $emailBody = str_replace('[expire_date]', $data['expire_date'], $emailBody);
@endphp

{!! $emailBody !!}

{{ view('emails.footer') }}
