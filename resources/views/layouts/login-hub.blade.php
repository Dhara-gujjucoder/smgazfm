<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="shortcut icon" href="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}">
    <title>{{ get_general_settings()->company_name }} - {{ get_general_settings()->tagline }}</title>

    <link href="{{ asset('css/bootstrap.css') }}" rel="stylesheet">
    <link href="{{ asset('css/tabler-icons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/login-hub.css') }}" rel="stylesheet">
    @yield('styles')
</head>
<body class="layout-login-hub">
    @yield('content')

    <div id="hub-page-loader" class="hub-page-loader" aria-hidden="true">
      <img src="{{ asset('images/li_loader.gif') }}" alt="Loading">
    </div>

    <script src="{{ asset('js/jquery.min.js') }}"></script>
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('js/sweetalert2@11.js') }}"></script>
    @include('layouts.partials.styled-flash-helpers')
    @yield('scripts')
</body>
</html>
