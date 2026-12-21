@extends('layouts.main')
@section('content')
@section('title')
    {{ $page_title }}
@endsection
<div class="setting-wrapper">
    <div class="setting-box-width pt-2">
        <div class="setting-middle-sec setting-account-sec mb-0">
            <form id="maintenance_setting" method="POST" enctype="multipart/form-data">
                <h6>Manage the content and design shown to users during maintenance mode.</h6>
                @csrf
                <div class="form-setting d-flex align-items-center mt-3 mb-2">
                    <label class="me-2" for="activeCheckbox" role="button">Maintenance Mode</label>
                    <div class="form-check form-switch toggle-switch p-0 mb-0">
                        <input name="status" type="checkbox" class="form-check-input" id="activeCheckbox" value="1"
                            {{ $maintenance->status == 1 ? 'checked' : '' }}>
                        <label class="form-check-label" for="email_status"></label>
                    </div>
                </div>
                <div class="note-box">
                    <strong>Note: </strong>Use this special URL to bypass maintenance mode — only
                    users with this link can access the site during maintenance.
                </div>
                @if ($maintenance->secret)
                    <div class="form-setting mt-3">
                        URL: <code class="mb-2"> <a
                                href="{{ url($maintenance->secret) }}">{{ url($maintenance->secret) }}</a></code>
                    </div>
                @endif
                <div class="form-setting">
                    <label>Title: <span class="text-danger">*</span></label>
                    <input type="text" id="maintenance_title" class="form-control" name="title"
                        placeholder="Enter maintenance title" value="{{ $maintenance->title }}" />
                </div>
                <div class="form-setting">
                    <label>Description: <span class="text-danger">*</span></label>
                    <textarea class="form-control sm-h summernote" name="description" id="summernote"
                        placeholder="Enter maintenance page description">{{ $maintenance->description }}</textarea>
                </div>
                <div class="edit-lear-btn-form mt-3">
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
    /* $('#type').on('change', function() {
        $("#maintenance_setting").valid();
    }); */
    
    $(document).ready(function() {
        $('.summernote').summernote({
            height: 300,
            callbacks: {
                onChange: function(contents, $editable) {
                    let plainText = $('<div>').html(contents).text().trim();
                    let $textarea = $('textarea[name="description"]');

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

        let validator = $("#maintenance_setting").validate({
            ignore: ':hidden:not(.summernote),.note-editable.card-block',
            rules: {
                title: {
                    required: true,
                    maxlength: 255,
                },
                description: {
                    summernoteRequired: true,
                    maxlength: 2000
                },
            },
            messages: {
                title: {
                    required: "Please enter maintenance Title",
                    maxlength: "Maximum length is 255 characters"
                },
                description: {
                    summernoteRequired: "Please enter Description",
                    maxlength: "Maximum length is 2000 characters"
                },
            },
            errorPlacement: function(error, element) {
                if (element.hasClass('summernote')) {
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
                let url = "{{ route('settings.maintenance.update') }}";
                let maintance_url = "{{ url($maintenance->secret) }}";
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
                            console.log(response);
                            if (response.status == 1) {
                                window.location.href = maintance_url;
                            }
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
