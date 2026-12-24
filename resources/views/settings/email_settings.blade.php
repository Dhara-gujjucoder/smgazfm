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
                <li><a href="{{ route('settings.edit.email_cred') }}" class="active">Email Settings</a></li>
                <li><a href="{{ route('settings.support_settings') }}">Support Settings</a></li>
                <li><a href="{{ route('settings.request_training_setting') }}">Request Training Settings</a></li>
                <li><a href="{{ route('settings.notice') }}">Notice Settings</a></li>
                {{-- <li><a href="{{ route('settings.msha_form_settings') }}">MSHA Form Settings</a></li> --}}
                <li><a href="{{ route('settings.manager_splash_page') }}">Manage Splash Page</a></li>
            </ul>
        </div>
        <div class="setting-middle-sec setting-account-sec mb-0">
            <form id="email_cred_setting">
                @csrf
                <input type="hidden" name="email_cred_id" value="1">
                <div class="form-setting">
                    <label>Notification Email: <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="notification_email"
                        placeholder="Enter Notification Email" value="{{ $email_settings->notification_email }}">
                    <div class="note-box">Note: This email is used to receive all notifications from the portal.</div>
                </div>
                <div>
                    <h4>Email Credentials</h4>
                </div>

                <div class="form-setting">
                    <label>From Name: <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="from_name" placeholder="Enter From Name"
                        value="{{ $email_settings->from_name }}">
                </div>
                <div class="form-setting">
                    <label>From Email: <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="from_email" placeholder="Enter From Email"
                        value="{{ $email_settings->from_email }}">
                    <div class="note-box" id="sendgridnote"
                        style="{{ $email_settings->smtp == 0 ? 'display: block;' : 'display: none;' }}">Note: This
                        email should be the same as the SendGrid account.</div>
                    <div class="note-box" id="smtpnote"
                        style="{{ $email_settings->smtp == 1 ? 'display: block;' : 'display: none;' }}">Note: This
                        email should be the same as the Office 365 account.</div>
                </div>

                <div class="status-radio">
                    <div class="form-check radio-div">
                        <input type="radio" name="smtp" value="0" id="chkSendGrid" class="form-check-input"
                            {{ $email_settings->smtp == 0 ? 'checked' : '' }}>
                        <label for="chkSendGrid" class="form-check-label">SendGrid</label>
                    </div>
                    <div class="form-check radio-div">
                        <input type="radio" name="smtp" value="1" id="chkSMTP" class="form-check-input"
                            {{ $email_settings->smtp == 1 ? 'checked' : '' }}>
                        <label for="chkSMTP" class="form-check-label">Office 365</label>
                    </div>
                </div>
                <div id="show-smtp-settings" class="mt-3"
                    style="{{ $email_settings->smtp == 1 ? 'display: block;' : 'display: none;' }}">
                    <div class="form-setting">
                        <label>Host: <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="host" placeholder="Enter Host"
                            value="{{ $email_settings->host ?? '' }}">
                    </div>
                    <div class="form-setting">
                        <label>Port: <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" name="port" placeholder="Enter Port"
                            value="{{ $email_settings->port ?? '' }}">
                    </div>
                    <div class="form-setting">
                        <label>Encryption: <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="encryption" placeholder="Enter encryption"
                            value="{{ $email_settings->encryption ?? '' }}">
                    </div>
                    <div class="form-setting">
                        <label>Username: <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="username" placeholder="Enter Username"
                            value="{{ $email_settings->username ?? '' }}">
                    </div>
                    <div class="form-setting">
                        <label>Password: <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" id="smtp_password" name="smtp_password"
                            placeholder="Enter Password" value="{{ $email_settings->smtp_password ?? '' }}">
                        <div>
                            <button type="button" class="table-sm-btn big-btn blackbg mt-3"
                                id="view_smtp_password">View Password</button>
                        </div>
                    </div>
                </div>
                <div id="smtpsection" class="my-3"
                    style="{{ $email_settings->smtp == 0 ? 'display: block;' : 'display: none;' }}">
                    <div class="form-setting">
                        <label>SendGrid API KEY: <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" id="password" name="password"
                            placeholder="Enter SendGrid API KEY" value="{{ $email_settings->password ?? '' }}">
                    </div>
                    <div>
                        <button type="button" class="table-sm-btn big-btn blackbg" id="view_password">View SendGrid
                            API KEY</button>
                    </div>
                </div>
                <div class="form-setting d-flex align-items-center mb-2">
                    <label class="me-2" for="disableCheckbox" role="button">Disable notification</label>
                    <div class="form-check form-switch toggle-switch p-0 mb-0">
                        <input type="checkbox" class="form-check-input" id="disableCheckbox"
                            {{ $email_settings->email_disable == 1 ? 'checked' : '' }}>
                        <label class="form-check-label" for="email_status"></label>
                    </div>
                    <input type="hidden" name="email_disable" id="activeHidden"
                        value="{{ $email_settings->email_disable }}">
                </div>
                <div class="form-setting" id="disable_email"
                    style="display: {{ $email_settings->email_disable == 1 ? 'block' : 'none' }};">
                    <div class="mb-2 note-box">Note: When notifications are disabled, all portal emails will be redirected to the email address below.</div>
                    <label>Redirect Email: <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="mail_redirect_to"
                        value="{{ $email_settings->mail_redirect_to }}" />
                    <div class="note-box">Note: Enter multiple email addresses separated by commas.</div>
                </div>
                <div class="form-setting mb-0 d-flex justify-content-end">
                    <button type="submit" class="table-sm-btn big-btn bluebg">Save Changes</button>
                </div>
                <!-- <div class="reload-btn-set">
            <a href="javascript:void(0);" onclick="reload()" class="text-link-unline"><i class="ti ti-refresh"></i>Refresh</a>
            </div> -->
            </form>
        </div>
    </div>
</div>

@endsection
@section('script')
<script>
    $(document).ready(function() {
        // email_setting_show();
        $('input[name="smtp"]').change(function() {
            console.log($(this).val());
            if ($(this).val() == '1') {
                $('#show-smtp-settings').slideDown();
                $('#smtpsection').slideUp();
                $('#sendgridnote').hide();
                $('#smtpnote').show();
            } else {
                $('#show-smtp-settings').slideUp();
                $('#smtpsection').slideDown();
                $('#sendgridnote').show();
                $('#smtpnote').hide();
            }
        });
    });
    // function email_setting_show(){
    //     let setting_id = $('input[name="email_cred_id"]').val();
    //     if(setting_id){
    //         $.ajax({
    //             url: "{{ route('settings.show.email_cred', ['id' => ':id']) }}".replace(':id', setting_id),
    //             type: "GET",
    //             success: function(response) {
    //                 if (response.success) {
    //                 $('input[name=notification_email]').val(response.data.notification_email);
    //                 $('input[name=from_name]').val(response.data.from_name);
    //                 $('input[name=from_email]').val(response.data.from_email);
    //                 // if(response.data.smtp == 1)
    //                 // {
    //                 //     $('#flexSwitchCheckDefault').prop('checked', true);
    //                 //     $('#show-smtp-settings').slideDown(); 
    //                 //     $('input[name="smtp"]').val('1');
    //                 //     $('input[name="host"]').val(response.data.host);
    //                 //     $('input[name="port"]').val(response.data.port);
    //                 //     $('input[name="username"]').val(response.data.username);
    //                 //     $('input[name="password"]').val(response.data.password);
    //                 // }
    //                 // else
    //                 // {
    //                 //     $('#flexSwitchCheckDefault').prop('checked', false);
    //                 //     $('#show-smtp-settings').slideUp();
    //                 //     $('input[name="host"]').val('');
    //                 //     $('input[name="port"]').val('');
    //                 //     $('input[name="username"]').val('');
    //                 //     $('input[name="password"]').val('');
    //                 // }

    //                 } else {
    //                 show_error(response.message);
    //                 }
    //             },
    //             error: function(xhr) {
    //                 show_error(xhr.responseJSON.message);
    //             }
    //         });
    //     }
    // }
    $('#view_password').on('click', function() {
        let passField = $('#password');
        let currentType = passField.attr('type');
        passField.attr('type', currentType === 'password' ? 'text' : 'password');
    })

    $('#view_smtp_password').on('click', function() {
        let passField = $('#smtp_password');
        let currentType = passField.attr('type');
        passField.attr('type', currentType === 'password' ? 'text' : 'password');
    })
</script>

<script>
    $.validator.addMethod("strictEmail", function(value, element) {
        return this.optional(element) || /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/.test(value);
    }, "Please enter a valid Email");

    $.validator.addMethod("multiemail", function(value, element) {
        const emails = value.split(',');
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        return emails.every(function(email) {
            return emailRegex.test(email.trim());
        });
    }, "Please enter valid email addresses separated by commas");

    let validator = $("#email_cred_setting").validate({
        rules: {
            notification_email: {
                required: true,
                strictEmail: true,
                maxlength: 255,
            },
            from_name: {
                required: true,
                maxlength: 255,
            },
            from_email: {
                required: true,
                strictEmail: true,
                maxlength: 255,
            },
            host: {
                required: function() {
                    return $('input[name="smtp"]:checked').val() == '1';
                },
                maxlength: 255,
            },
            port: {
                required: function() {
                    return $('input[name="smtp"]:checked').val() == '1';
                },
                digits: true,
                maxlength: 255,
            },
            username: {
                required: function() {
                    return $('input[name="smtp"]:checked').val() == '1';
                },
                maxlength: 255,
            },
            encryption: {
                required: function() {
                    return $('input[name="smtp"]:checked').val() == '1';
                },
            },
            smtp_password: {
                required: function() {
                    return $('input[name="smtp"]:checked').val() == '1';
                },
            },
            password: {
                required: function() {
                    return $('input[name="smtp"]:checked').val() == '0';
                },
                maxlength: 255,
            },
            mail_redirect_to: {
                required: function() {
                    return $('input[name="email_disable"]').val() == '1';
                },
                multiemail: true,
                maxlength: 255,
            }
        },
        messages: {
            notification_email: {
                required: "The Notification Email field is required",
                maxlength: "Maximum length is 255 characters"
            },
            from_name: {
                required: "The From Name field is required",
                maxlength: "Maximum length is 255 characters"
            },
            from_email: {
                required: "The From Email field is required",
                maxlength: "Maximum length is 255 characters"
            },
            host: {
                required: "The Host field is required",
                maxlength: "Maximum length is 255 characters"
            },
            port: {
                required: "The Port field is required",
                digits: "The Port field must be a whole number",
                maxlength: "Maximum length is 255 characters"
            },
            username: {
                required: "The Username field is required",
                maxlength: "Maximum length is 255 characters"
            },
            smtp_password: {
                required: "The Password field is required",
            },
            encryption: {
                required: "The Encryption field is required",
            },
            password: {
                required: "The SendGrid API KEY field is required",
                maxlength: "Maximum length is 255 characters"
            },
            mail_redirect_to: {
                required: "The Redirect Email is required",
                multiemail: "Please enter valid email addresses separated by commas",
                maxlength: "Maximum length is 255 characters"
            }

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

            let email_setting_id = $("#email_cred_setting input[name=email_cred_id]").val();
            let url = "{{ route('settings.update.email_cred', ['id' => ':id']) }}".replace(':id',
                email_setting_id);
            let method = "POST";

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
                        // email_setting_show(); 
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

    $('#disableCheckbox').on('change', function() {
        let value = this.checked ? 1 : 0;

        $('#activeHidden').val(value);

        if (value === 1) {
            $('#disable_email').show();
        } else {
            $('#disable_email').hide();
        }
    });
</script>
@endsection
