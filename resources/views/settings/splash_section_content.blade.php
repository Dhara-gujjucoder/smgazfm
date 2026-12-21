@extends('layouts.main')
@section('content')
@section('title')
    {{ $page_title }}
@endsection

@section('custom_style')
<style>
    .setting-box-widht {
        max-width: 1072px;
        width: 100%;
    }
</style>
@endsection

<div class="setting-wrapper">
    <div class="setting-box-widht">
        <div class="backtopagelink">
            <a href="{{ route('settings.manager_splash_page') }}" class="common-btn">
                <i class="ti ti-chevron-left"></i> Back to Manager Splash Page  Settings
            </a>
        </div>
        <div class="sett-main-title"><h5>{{ $section_title }}</h5></div>

        <!-- <div class="editcont-title">
        </div> -->
        <form id="splash_section_form">
            @csrf
            <input type="hidden" name="section_key" value="{{ $section_key }}">

            <div class="edit-learner-form settings-editcontbox">
                <div class="form-setting subject-textarea">
                    <label>Heading <span class="text-danger">*</span></label>
                    <input type="text" class="form-control sm-h" name="heading"
                        placeholder="Enter Heading" value="{{ old('heading', $heading) }}">
                    <label class="error" style="display:none;"></label>
                </div>

                <div class="form-setting subject-textarea">
                    <label>Title <span class="text-danger">*</span></label>
                    <input type="text" class="form-control sm-h" name="title"
                        placeholder="Enter Title" value="{{ old('title', $title) }}">
                    <label class="error" style="display:none;"></label>
                </div>

                <div class="form-setting">
                    <label>Content <span class="text-danger">*</span></label>
                    <textarea class="form-control sm-h summernote" name="content" id="content">{{ old('content', $content) }}</textarea>
                    <label class="error" style="display:none;"></label>
                </div>
            </div>

            <div class="edit-lear-btn-form mt-4">
                <div class="form-setting mb-0">
                    <button type="submit" id="save-splash-section-btn" class="table-sm-btn big-btn bluebg">Save Changes</button>
                </div>
                <div class="clsloader" style="display: none;">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>

        </form>
        
    </div>
</div>

@endsection
@section('script')
<script>
    $(document).ready(function() {
        $('#content').summernote({
            height: 250,
            callbacks: {
                onChange: function() {
                    validateContent();
                }
            }
        });

        function validateContent() {
            var plainText = $('<div>').html($('#content').summernote('code')).text().trim();
            var $error = $('#content').closest('.form-setting').find('label.error');
            if (plainText === '') {
                $('#content').siblings('.note-editor').find('.note-editable').addClass('is-invalid');
                $error.text('Please enter Content.').show();
                return false;
            }
            $('#content').siblings('.note-editor').find('.note-editable').removeClass('is-invalid');
            $error.hide().text('');
            return true;
        }

        function validateForm() {
            var isValid = true;
            $('.error').hide().text('');
            $('.is-invalid').removeClass('is-invalid');

            var $heading = $('input[name="heading"]');
            var $title = $('input[name="title"]');

            if ($.trim($heading.val()) === '') {
                $heading.addClass('is-invalid');
                $heading.closest('.form-setting').find('label.error').text('Please enter Heading.').show();
                isValid = false;
            }
            if ($.trim($title.val()) === '') {
                $title.addClass('is-invalid');
                $title.closest('.form-setting').find('label.error').text('Please enter Title.').show();
                isValid = false;
            }
            if (!validateContent()) {
                isValid = false;
            }
            return isValid;
        }

        $('#splash_section_form').on('submit', function(e) {
            e.preventDefault();
            if (!validateForm()) {
                return;
            }

            $('#content').val($('#content').summernote('code'));
            var formData = $(this).serialize();

            $('#save-splash-section-btn').prop('disabled', true).text('Saving...');
            $('.clsloader').show();

            $.ajax({
                url: "{{ route('settings.splash_section.save') }}",
                type: 'POST',
                data: formData,
                success: function(response) {
                    $('.clsloader').hide();
                    $('#save-splash-section-btn').prop('disabled', false).text('Save Changes');
                    if (response.success) {
                        show_success(response.message);
                    } else {
                        show_error(response.message);
                    }
                },
                error: function(xhr) {
                    $('.clsloader').hide();
                    $('#save-splash-section-btn').prop('disabled', false).text('Save Changes');
                    if (xhr.status === 422) {
                        show_error(xhr.responseJSON.message || Object.values(xhr.responseJSON.errors)[0][0]);
                    } else {
                        show_error('Something went wrong. Please try again.');
                    }
                }
            });
        });
    });
</script>
@endsection
