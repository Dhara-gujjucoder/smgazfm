<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>We'll Be Back Soon</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap');

        body {
            margin: 0;
            padding: 0;
            /*  font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif; */
            font-family: "Inter", sans-serif;
            /*background: #f5f6fa;*/
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            text-align: center;
            color: #fff;
        }

        .main-box-sec {
            padding: 15px;
        }

        .container {
            max-width: 640px;
            padding: 30px 15px;
            border-radius: 16px;
            background: #545859;
            border: 1px solid rgba(12, 17, 29, .1);
            box-shadow: 0 2px 4px -2px rgba(16, 24, 40, .06), 0 12px 32px 0 rgba(16, 24, 40, .1);
            animation: fadeIn 0.7s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(15px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .logo img {
            max-width: 220px;
            margin-bottom: 20px;
        }

        h1 {
            font-size: 26px;
            margin-bottom: 10px;
            color: #fff;
            font-weight: 500;
            line-height: 1.4;
            font-family: "Inter", sans-serif;
        }

        h2 {
            font-size: 20px;
            font-weight: 500;
            font-family: "Inter", sans-serif;
        }

        p {
            font-size: 16px;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .loader {
            margin: 20px auto 0;
            border: 5px solid #ddd;
            border-top: 5px solid #3498db;
            border-radius: 50%;
            width: 45px;
            height: 45px;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        .small-note {
            margin-top: 15px;
            font-size: 13px;
            color: #c2c2c2;
        }
    </style>
</head>

<body>
    <div class="main-box-sec">
        <div class="container">
            <div class="logo">
                <img src="{{ getCompanylogo(get_general_settings()->company_logo) ?? asset('images/logo.svg') }}" alt="Logo">
            </div>
            {{-- <h1>{{ get_general_settings()->company_name ?? '' }} - {{ get_general_settings()->tagline ?? ''}}</h1>
            <h2>We're Updating Things</h2> 
            <p> Our website is currently undergoing scheduled maintenance.<br>
                We’ll be back online shortly. Thank you for your patience! </p> --}}

            <h1>{{ get_maintenance_settings()->title ?? '' }}</h1>
            {!! get_maintenance_settings()->description ?? '' !!}

            <div class="small-note">
                &copy; {{ date('Y') }} {{ get_general_settings()->company_name ?? 'Your Company' }}. All rights
                reserved.
            </div>
        </div>
    </div>
</body>

</html>
