@extends('layouts.module')

@section('custom_style')
    <link href="{{ asset('css/support.css') }}" rel="stylesheet">
    <link href="{{ asset('css/support_responsive.css') }}" rel="stylesheet">
@endsection
@section('title')
    {{ $page_title }}
@endsection

@section('content')
    <div class="contact-container mt-0">
        <div class="contact-image">
            <img src="{{ $supportSettings->support_image ? asset('storage/' . $supportSettings->support_image) : '' }}">
        </div>

        <div class="contact-card">
            <form id="support-form">
                @csrf
                <h2 class="section-title">{{ $supportSettings->support_page_title }}</h2>
                <div class="contact-subtext">
                    @php
                        $support_description = $supportSettings->support_page_description;
                        $support_description = str_replace(
                            '[company_name]',
                            get_general_settings()->company_name,
                            $support_description,
                        );
                    @endphp
                    {!! $support_description !!}
                </div>

                <div class="">
                    <label class="" for="contact-subject">Subject <span class="contact-required">*</span></label>
                    <input type="text" name="subject" id="contact-subject" class="contact-input form-control"
                        placeholder="Subject">
                </div>

                <div class="">
                    <label class="" for="contact-message">Description <span class="contact-required">*</span></label>
                    <textarea class="contact-textarea form-control" id="description" name="description" placeholder="Description"></textarea>
                </div>

                <div class="sumit-cls">
                    <button type="submit" class="upload-btn bntsize table-sm-btn big-btn bluebg" id="submitBtn">Send</button>
                </div>
            </form>
        </div>
    </div>
@endsection
@section('script')
    <script>
        let validator = $("#support-form").validate({
            rules: {
                subject: {
                    required: true,
                    maxlength: 255
                },
                description: {
                    required: true,
                    maxlength: 1000
                },

            },
            messages: {
                subject: {
                    required: "The Subject field is required",
                    maxlength: "Maximum length is 255 characters"
                },
                description: {
                    required: "The Description field is required",
                    maxlength: "Maximum length is 1000 characters"
                },
            },

            errorPlacement: function(error, element) {
                error.insertAfter(element);
            },
            highlight: function(element) {
                $(element).addClass("is-invalid");
            },
            unhighlight: function(element) {
                $(element).removeClass("is-invalid");
            },
            submitHandler: function(form, event) {
                event.preventDefault();
                $('#screenLoader').show();
                let url = "{{ route('support.send.email') }}";
                let method = "POST";

                // Create FormData object
                let formData = new FormData(form);

                $.ajax({
                    url: url,
                    method: "POST",
                    data: formData,
                    processData: false, // Prevent jQuery from processing data
                    contentType: false, // Prevent jQuery from setting contentType
                    success: function(response) {
                        if (response.success) {
                            $('#support-form')[0].reset(); // Reset the form
                            $('#screenLoader').hide();
                            show_success(response.message);
                        } else {
                            $('#support-form')[0].reset(); // Reset the form
                            $('#screenLoader').hide();
                            show_error(response.message);
                        }
                    },
                    error: function(response) {
                        $('#screenLoader').hide();
                        if (response.status == 422) {
                            display_errors(response.responseJSON.errors);
                        } else {
                            show_error(response.message);
                        }
                    }
                });
            }
        });
    </script>
@endsection
