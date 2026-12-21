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
                <i class="ti ti-chevron-left"></i> Back to Manager Splash Page Settings
            </a>
        </div>
        <div class="sett-main-title"><h5>Need assistance?</h5></div>

        <form id="need_assistance_form">
            @csrf
            <div class="edit-learner-form settings-editcontbox">
                <div class="form-setting subject-textarea">
                    <label>Title <span class="text-danger">*</span></label>
                    <input type="text" class="form-control sm-h" name="title"
                        placeholder="Enter Title" value="{{ old('title', $settings->assistance_title) }}">
                    <label class="error" style="display:none;"></label>
                </div>

                <div class="form-setting subject-textarea">
                    <label>Email <span class="text-danger">*</span></label>
                    <input type="email" class="form-control sm-h" name="email"
                        placeholder="Enter Email" value="{{ old('email', $settings->assistance_email) }}">
                    <label class="error" style="display:none;"></label>
                </div>
            </div>

            <div class="edit-lear-btn-form mt-4">
                <div class="form-setting mb-0">
                    <button type="submit" id="save-need-assistance-btn" class="table-sm-btn big-btn bluebg">Save Changes</button>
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

        function validateForm() {
            var isValid = true;
            $('.error').hide().text('');
            $('.is-invalid').removeClass('is-invalid');

            var $title = $('input[name="title"]');
            var $email = $('input[name="email"]');

            if ($.trim($title.val()) === '') {
                $title.addClass('is-invalid');
                $title.closest('.form-setting').find('label.error').text('Please enter Title.').show();
                isValid = false;
            }
            if ($.trim($email.val()) === '') {
                $email.addClass('is-invalid');
                $email.closest('.form-setting').find('label.error').text('Please enter Email.').show();
                isValid = false;
            } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test($.trim($email.val()))) {
                $email.addClass('is-invalid');
                $email.closest('.form-setting').find('label.error').text('Please enter a valid Email.').show();
                isValid = false;
            }
            return isValid;
        }

        $('#need_assistance_form').on('submit', function(e) {
            e.preventDefault();
            if (!validateForm()) {
                return;
            }

            var formData = new FormData(this);
            $('#save-need-assistance-btn').prop('disabled', true).text('Saving...');
            $('.clsloader').show();

            $.ajax({
                url: "{{ route('settings.need_assistance.save') }}",
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    $('.clsloader').hide();
                    $('#save-need-assistance-btn').prop('disabled', false).text('Save Changes');
                    if (response.success) {
                        show_success(response.message);
                        setTimeout(function() { window.location.reload(); }, 800);
                    } else {
                        show_error(response.message);
                    }
                },
                error: function(xhr) {
                    $('.clsloader').hide();
                    $('#save-need-assistance-btn').prop('disabled', false).text('Save Changes');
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
