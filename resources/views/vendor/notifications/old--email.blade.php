{{ view('emails.header') }}

{{-- Body Start --}}
<tr>
    <td style="padding:0px; background-color:#ffffff;">
        <table width="100%" cellpadding="0" cellspacing="0" style="border: none;">
            <tr>
                <td style="color: #000000;padding-bottom: 40px;">
                    <p style="font-size:18px;font-weight: 600;margin-bottom:12px;margin-top: 40px;">Hello,</p>
                    <p style="font-size: 16px;line-height: 24px;font-weight: 400;margin-top: 0;margin-bottom: 20px;">You
                        are receiving this email because we received a password reset request for your account.</p>
                    <p style="font-size: 16px;line-height: 24px;font-weight: 400;margin-top: 0;">If you have any
                        questions, please contact Chauhan at <a href="chauhansunilb@gmail.com"
                            style="text-decoration: none;color:#5271ff;">chauhansunilb@gmail.com</a> directly. To easily
                        log in later</p>
                    <p
                        style="font-size: 16px;background-color: #5271ff;margin: auto;border-radius: 10px;text-align: center;padding:8px;max-width: 150px;margin: auto;margin-top: 40px;">
                        <a href="{{ $actionUrl }}" style="color:#fff;text-decoration: none;">Log In</a></p>
                </td>
            </tr>
        </table>
    </td>
</tr>
{{-- Body End --}}

{{ view('emails.footer') }}
