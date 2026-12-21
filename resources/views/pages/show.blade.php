<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ $page->title }}">
    <meta name="author" content="{{ get_general_settings()->company_name }}">

    <link rel="shortcut icon" href="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}">
    <title>{{ get_general_settings()->company_name }} - {{ get_general_settings()->tagline }}</title>

    <link href="{{ asset('css/color-theme.css') }}" rel="stylesheet">
    <link href="{{ asset('css/scorm/style.css') }}" rel="stylesheet">

    {{-- Optional: Summernote or content styles if needed --}}
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote.min.css" rel="stylesheet">
</head>

<body>
    @include('layouts.page_header')


    <!-- Page Content -->
    <main class="page-content mt-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-10">
                    <div class="card">
                        {{-- <div class="card-header">
                            <h4 class="mb-0">{{ $page->title }}</h4>
                        </div> --}}
                        <div class="card-body gc-page-content" style="padding: 100px 0; font-size: 16px; line-height: 1.6;">
                            {!! $page->content !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <!-- End Page Content -->

    @include('layouts.page_footer')

</body>

</html>
