@extends('layouts.main')
@section('content')
@section('title')
    {{ $page_title }}
@endsection

<div class="setting-wrapper">
    <div class="setting-box-widht">
        <div class="setting-tabs">
            <ul>
                <li><a href="{{ route('settings.index') }}">General Settings</a></li>
                <li><a href="{{ route('settings.learner_notification') }}">Learner Notifications</a></li>
                <li><a href="{{ route('settings.portal_notification') }}">Portal Notifications</a></li>
                <li><a href="{{ route('settings.edit.email_cred') }}">Email Settings</a></li>
                <li><a href="{{ route('settings.support_settings') }}">Support Settings</a></li>
                <li><a href="{{ route('settings.request_training_setting') }}">Request Training Settings</a></li>
                <li><a href="{{ route('settings.notice') }}" class="active">Notice Settings</a></li>
                {{-- <li><a href="{{ route('settings.msha_form_settings') }}">MSHA Form Settings</a></li> --}}
                <li><a href="{{ route('settings.manager_splash_page') }}">Manage Splash Page</a></li>
            </ul>
        </div>
        <div class="setting-middle-sec setting-account-sec mb-0">
            <form id="notice_setting">
                @csrf

                <div class="form-setting">
                    <label>Notice Title: <span class="text-danger">*</span></label>
                    <input type="text" id="notice_title" class="form-control" name="title"
                        placeholder="Enter Notice Title" value="{{ $notice->title }}" />
                </div>

                <div class="form-setting">
                    <label>Description: <span class="text-danger">*</span></label>
                    <textarea class="form-control sm-h summernote" name="details" id="summernote">{{ $notice->details }}</textarea>
                </div>

                <div class="form-setting">
                    <label>Select Type: <span class="text-danger">*</span></label>
                    <select name="type" id="type" class="form-select">
                        <option value="">Select Type</option>
                        <option value="1" {{ $notice->type == 1 ? 'selected' : '' }}>Information</option>
                        <option value="2" {{ $notice->type == 2 ? 'selected' : '' }}>Warning</option>
                        <option value="3" {{ $notice->type == 3 ? 'selected' : '' }}>Urgent</option>
                    </select>
                </div>

                <div class="form-setting d-flex align-items-center">
                    <label class="me-2" for="activeCheckbox" role="button">Show notification</label>
                    <div class="form-check form-switch toggle-switch p-0 mb-0">
                        <!-- <input type="checkbox" id="activeCheckbox" {{ $notice->status == 1 ? 'checked' : '' }}> -->
                        <input type="checkbox" class="form-check-input" id="activeCheckbox"
                            {{ $notice->status == 1 ? 'checked' : '' }}>
                        <label class="form-check-label" for="email_status"></label>
                    </div>
                    <input type="hidden" name="status" id="activeHidden" value="{{ $notice->status ? '1' : '0' }}">
                </div>

                <div class="edit-lear-btn-form">
                    <div class="form-setting mb-0">
                        <button type="submit" class="table-sm-btn big-btn bluebg">Save Changes</button>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
@section('script')
<script>
    $('#activeCheckbox').on('change', function() {
        $('#activeHidden').val(this.checked ? 1 : 0);
    });

    $('#type').on('change', function() {
        $("#notice_setting").valid();
    });

    $('#notice_title').on('keyup', function() {
        $("#notice_setting").valid();
    });
</script>

<script>
    $(document).ready(function() {
        $('.summernote').summernote({
            height: 300,
            callbacks: {
                onChange: function(contents, $editable) {
                    let plainText = $('<div>').html(contents).text().trim();
                    let $textarea = $('textarea[name="details"]');

                    $textarea.val(plainText === '' ? '' : contents);
                    $textarea.valid(); // This triggers highlight/unhighlight
                }
            }
        });

        $.validator.addMethod("summernoteRequired", function(value, element) {
            let content = $(element).summernote('code');
            let plainText = $('<div>').html(content).text().trim();
            return plainText.length > 0;
        }, "Please enter Description");

        let validator = $("#notice_setting").validate({
            ignore: ':hidden:not(.summernote),.note-editable.card-block',
            rules: {
                title: {
                    required: true,
                    maxlength: 255,
                },
                details: {
                    summernoteRequired: true,
                    maxlength: 2000
                },
                type: {
                    required: true,
                }
            },
            messages: {
                title: {
                    required: "Please enter Notice Title",
                    maxlength: "Maximum length is 255 characters"
                },
                details: {
                    summernoteRequired: "Please enter Description",
                    maxlength: "Maximum length is 2000 characters"
                },
                type: {
                    required: "Please Select a Type",
                }
            },

            errorPlacement: function(error, element) {

                if (element.attr('name') === 'support_image') {
                    $('.companylogo').addClass('upload-file-error');
                    error.insertAfter(element);
                } else if (element.hasClass('summernote')) {
                    error.insertAfter(element.next('.note-editor'));
                } else {

                    error.insertAfter(element);
                }
            },
            highlight: function(element) {
                if ($(element).hasClass('summernote')) {
                    $(element).siblings('.note-editor').find('.note-editable').addClass(
                        'form-control is-invalid');
                } else {
                    $(element).addClass("is-invalid");
                }
            },
            unhighlight: function(element) {
                if ($(element).hasClass('summernote')) {
                    $(element).siblings('.note-editor').find('.note-editable').removeClass(
                        'form-control is-invalid');
                } else {
                    $(element).removeClass("is-invalid");
                }
            },
            submitHandler: function(form, event) {
                event.preventDefault();

                let url = "{{ route('settings.notice-update') }}";
                let method = "PUT";

                // Create FormData object
                let formData = new FormData(form);
                formData.append("_method", method);

                $.ajax({
                    url: url,
                    method: "POST",
                    data: formData,
                    processData: false, // Prevent jQuery from processing data
                    contentType: false, // Prevent jQuery from setting contentType
                    success: function(response) {
                        if (response.success) {
                            show_success(response.message);
                        }
                    },
                    error: function(response) {
                        if (response.status == 422) {
                            display_errors(response.responseJSON.errors);
                        } else {
                            show_error(response.message);
                        }
                    }
                });
            }

        });
    });
</script>
@endsection
