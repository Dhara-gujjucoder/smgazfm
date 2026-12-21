<style>
    @charset "utf-8";
    @import url('https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap');
</style>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Login</title>
</head>

<body>
    <table width="600px" cellpadding="0" cellspacing="0"
        style="font-family: Inter, sans-serif; margin: 0 auto; color: #000000; font-size: 14px; font-weight: 400; border: none; line-height: 24px;">
        <tbody style="background: #fff;padding: 15px;display: block;border: 1px solid #ddd;">
            <tr style="padding:10px 20px;background-color:#888;text-align: center; display:flex;">
                <td style="width: 100%;">
                    <table width="100%" cellpadding="0" cellspacing="0" style="border: none; flex: 1;">
                        <tr>
                            <td style="text-align: center; padding-top: 10px; padding-bottom: 10px;"> <img
                                    src="{{ getCompanylogo(get_general_settings()->company_logo) }}" width="150"
                                    height="80" style="object-fit: contain;"></td>
                        </tr>
                    </table>
                </td>
            </tr>
            @if (!app()->isProduction())
                <tr>
                    <td style="padding-top:15px;font-weight: bold;color: #FF0000;">
                        {{ __('This email is from staging server. Please ignore.') }}
                    </td>
                </tr>
            @endif
           
