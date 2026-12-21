

@include('emails.header')

@php
$emailBody = getemailnotification(18)->email_body;

$emailBody = str_replace('[company_name]', get_general_settings()->company_name, $emailBody);
$emailBody = str_replace('[name]', $data['name'], $emailBody);
$emailBody = str_replace('[phone_number]', $data['phone_number'], $emailBody);
$emailBody = str_replace('[email]', $data['email'], $emailBody);
@endphp

{!! $emailBody !!}

{{-- <table width="100%" cellpadding="0" cellspacing="0" role="presentation">
    <tr>
        <td style="padding: 20px; font-family: Arial, sans-serif; font-size: 14px; color: #333;">
            
            <h3 style="margin-top: 0; font-size: 18px; color: #111;">Hello Admin,</h3>

            <p>
                We have a new learner requesting access to the portal. Kindly review the details below 
                and approve access so they can begin their courses:
            </p>

            <h4 style="margin-bottom: 5px;">Learner Details:</h4>
            <p><strong>Name:</strong> {{ $data['name'] }}</p>
            <p><strong>Phone Number:</strong> {{ $data['phone'] }}</p>
            <p><strong>Email:</strong> {{ $data['email'] }}</p>

            <p>
                Your prompt approval will help the learner start their training without delay.
            </p>

            <p style="margin-bottom: 0;">Thank you for your support and cooperation.</p>

            <br>

            <p style="margin-top: 0;">
                Best regards, <br>
                The {{ get_general_settings()->company_name }} Team
            </p>
        </td>
    </tr>
</table> --}}

{{-- Include footer --}}
@include('emails.footer')
