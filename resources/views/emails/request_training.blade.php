{{ view('emails.header') }}

{{-- @php
    $emailBody = getemailnotification(12)->email_body;

    $emailBody = str_replace('[name]', $data['name'], $emailBody);
    // $emailBody = str_replace('[support_subject]', $data['support_subject'], $emailBody);
    $emailBody = str_replace('[support_description]', $data['support_description'], $emailBody);
    $emailBody = str_replace('[email]', $data['email'], $emailBody);
    $emailBody = str_replace('[date]', $data['date'], $emailBody);
@endphp

{!! $emailBody !!} --}}



<div style="font-family: Arial, Helvetica, sans-serif; font-size: 14px; color: #333; line-height: 1.6;">

    <div style="margin-bottom: 15px;">
        Hi Admin Team,
    </div>
    <div style="margin-bottom: 15px;">
        A new request training has been submitted. Please find the details below:
    </div>

    <div style="margin-bottom: 10px;">
        <strong>Request For:</strong> {{ $data['request_for'] }}
    </div>
    <div style="margin-bottom: 10px;">
        <strong>Subject:</strong> {{ $data['subject'] }}
    </div>
    <div style="margin-bottom: 10px;">
        <strong>Message:</strong><br>
        {{ $data['description'] }}
    </div>
    <div style="margin-bottom: 10px;">
        <strong>Request Type:</strong> {{ $data['request_type'] }}
    </div>
    <div style="margin-bottom: 20px;">
        <strong>Date:</strong> {{ $data['date'] }}
    </div>
    <div>
        Regards,<br>
        <strong>System Notification</strong>
    </div>
</div>




{{ view('emails.footer') }}
