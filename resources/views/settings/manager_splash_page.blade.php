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
                <li><a href="{{ route('settings.notice') }}">Notice Settings</a></li>
                {{-- <li><a href="{{ route('settings.msha_form_settings') }}">MSHA Form Settings</a></li> --}}
                <li><a href="{{ route('settings.manager_splash_page') }}" class="active">Manage Splash Page</a></li>
            </ul>
        </div>
        <div class="setting-middle-sec setting-account-sec mb-0">
            <form id="manager_splash_form">
                @csrf

                <div class="tabform-box">
                    <div class="tab-form-title">
                        <div class="d-flex align-items-center">
                            <h6 class="mb-0 me-2">Splash Welcome</h6>
                        </div>
                        <p>Manage the splash welcome content displayed on the manager splash page.</p>
                    </div>
                    <div class="tab-roundbox">
                        <div class="tab-flex-sec">
                            <div class="tablabel">
                                <div class="tab-sub-title">Splash Welcome</div>
                                <div class="form-info">
                                    <i class="ti ti-info-circle" data-bs-toggle="tooltip" data-bs-placement="top"
                                        title="Manage the splash welcome content displayed on the manager splash page."></i>
                                </div>
                            </div>
                            <div class="tab-rightlink">
                                <div class="linksdropdown">
                                    <a href="{{ route('settings.splash_welcome.edit') }}">Edit content <i class="ti ti-chevron-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tabform-box">
                    <div class="tab-form-title">
                        <div class="d-flex align-items-center">
                            <h6 class="mb-0 me-2">Salaried ASARCO Employee</h6>
                        </div>
                        <p>Manage the salaried ASARCO employee content displayed on the manager splash page.</p>
                    </div>
                    <div class="tab-roundbox">
                        <div class="tab-flex-sec">
                            <div class="tablabel">
                                <div class="tab-sub-title">Salaried ASARCO Employee</div>
                                <div class="form-info">
                                    <i class="ti ti-info-circle" data-bs-toggle="tooltip" data-bs-placement="top"
                                        title="Manage the salaried ASARCO employee content displayed on the manager splash page."></i>
                                </div>
                            </div>
                            <div class="tab-rightlink">
                                <div class="linksdropdown">
                                    <a href="{{ route('settings.salaried_asarco_employee.edit') }}">Edit content <i class="ti ti-chevron-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tabform-box">
                    <div class="tab-form-title">
                        <div class="d-flex align-items-center">
                            <h6 class="mb-0 me-2">Hourly ASARCO Employee</h6>
                        </div>
                        <p>Manage the hourly ASARCO employee content displayed on the manager splash page.</p>
                    </div>
                    <div class="tab-roundbox">
                        <div class="tab-flex-sec">
                            <div class="tablabel">
                                <div class="tab-sub-title">Hourly ASARCO Employee</div>
                                <div class="form-info">
                                    <i class="ti ti-info-circle" data-bs-toggle="tooltip" data-bs-placement="top"
                                        title="Manage the hourly ASARCO employee content displayed on the manager splash page."></i>
                                </div>
                            </div>
                            <div class="tab-rightlink">
                                <div class="linksdropdown">
                                    <a href="{{ route('settings.hourly_asarco_employee.edit') }}">Edit content <i class="ti ti-chevron-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tabform-box">
                    <div class="tab-form-title">
                        <div class="d-flex align-items-center">
                            <h6 class="mb-0 me-2">External Contractor</h6>
                        </div>
                        <p>Manage the external contractor content displayed on the manager splash page.</p>
                    </div>
                    <div class="tab-roundbox">
                        <div class="tab-flex-sec">
                            <div class="tablabel">
                                <div class="tab-sub-title">External Contractor</div>
                                <div class="form-info">
                                    <i class="ti ti-info-circle" data-bs-toggle="tooltip" data-bs-placement="top"
                                        title="Manage the external contractor content displayed on the manager splash page."></i>
                                </div>
                            </div>
                            <div class="tab-rightlink">
                                <div class="linksdropdown">
                                    <a href="{{ route('settings.external_contractor.edit') }}">Edit content <i class="ti ti-chevron-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tabform-box">
                    <div class="tab-form-title">
                        <div class="d-flex align-items-center">
                            <h6 class="mb-0 me-2">Frequently Asked Questions</h6>
                            {{-- <div class="form-check form-switch toggle-switch p-0 mb-0">
                                <input type="checkbox" name="faq_status" value="1" class="form-check-input" id="faq_status">
                                <label class="form-check-label" for="faq_status"></label>
                            </div> --}}
                        </div>
                        <p>Manage the FAQ content displayed on the manager splash page.</p>
                    </div>
                    <div class="tab-roundbox">
                        <div class="tab-flex-sec">
                            <div class="tablabel">
                                <div class="tab-sub-title">FAQs</div>
                                <div class="form-info">
                                    <i class="ti ti-info-circle" data-bs-toggle="tooltip" data-bs-placement="top"
                                        title="Manage the FAQ content displayed on the manager splash page."></i>
                                </div>
                            </div>
                            <div class="tab-rightlink">
                                <div class="linksdropdown">
                                    <a href="{{ route('settings.faq_settings.edit') }}">Edit content <i class="ti ti-chevron-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tabform-box">
                    <div class="tab-form-title">
                        <div class="d-flex align-items-center">
                            <h6 class="mb-0 me-2">Quick Links</h6>
                        </div>
                        <p>Manage the quick links content displayed on the manager splash page.</p>
                    </div>
                    <div class="tab-roundbox">
                        <div class="tab-flex-sec">
                            <div class="tablabel">
                                <div class="tab-sub-title">Quick Links</div>
                                <div class="form-info">
                                    <i class="ti ti-info-circle" data-bs-toggle="tooltip" data-bs-placement="top"
                                        title="Manage the quick links content displayed on the manager splash page."></i>
                                </div>
                            </div>
                            <div class="tab-rightlink">
                                <div class="linksdropdown">
                                    <a href="{{ route('settings.quick_links.edit') }}">Edit content <i class="ti ti-chevron-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tabform-box">
                    <div class="tab-form-title">
                        <div class="d-flex align-items-center">
                            <h6 class="mb-0 me-2">Need assistance?</h6>
                        </div>
                        <p>Manage the need assistance content displayed on the manager splash page.</p>
                    </div>
                    <div class="tab-roundbox">
                        <div class="tab-flex-sec">
                            <div class="tablabel">
                                <div class="tab-sub-title">Need assistance?</div>
                                <div class="form-info">
                                    <i class="ti ti-info-circle" data-bs-toggle="tooltip" data-bs-placement="top"
                                        title="Manage the need assistance content displayed on the manager splash page."></i>
                                </div>
                            </div>
                            <div class="tab-rightlink">
                                <div class="linksdropdown">
                                    <a href="{{ route('settings.need_assistance.edit') }}">Edit content <i class="ti ti-chevron-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tabform-box">
                    <div class="tab-form-title">
                        <div class="d-flex align-items-center">
                            <h6 class="mb-0 me-2">Need Help signing in?</h6>
                        </div>
                        <p>Manage the need help signing in content displayed on the manager splash page.</p>
                    </div>
                    <div class="tab-roundbox">
                        <div class="tab-flex-sec">
                            <div class="tablabel">
                                <div class="tab-sub-title">Need Help signing in?</div>
                                <div class="form-info">
                                    <i class="ti ti-info-circle" data-bs-toggle="tooltip" data-bs-placement="top"
                                        title="Manage the need help signing in content displayed on the manager splash page."></i>
                                </div>
                            </div>
                            <div class="tab-rightlink">
                                <div class="linksdropdown">
                                    <a href="{{ route('settings.need_help_signing_in.edit') }}">Edit content <i class="ti ti-chevron-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tabform-box">
                    <div class="tab-form-title">
                        <div class="d-flex align-items-center">
                            <h6 class="mb-0 me-2">Contact Support Email</h6>
                        </div>
                        <p>Manage the Manager Splash page and automatically send Contact Support form details to the support email.</p>
                    </div>
                    <div class="tab-roundbox">
                        <div class="form-setting mb-2">
                            <label>Contact Support Email <span class="text-danger">*</span>
                                <i class="ti ti-info-circle" data-bs-toggle="tooltip" data-bs-placement="top"
                                    title="Manage the Manager Splash page and automatically send Contact Support form details to the support email."></i>
                            </label>
                            <input type="email" class="form-control" name="contact_support_email"
                                id="contact_support_email" placeholder="Enter Email"
                                value="{{ old('contact_support_email', $settings->contact_support_email ?? '') }}">
                            <label class="error text-danger contact_support_email_error" style="display:none;"></label>
                        </div>
                        <div class="edit-lear-btn-form justify-content-end">
                            <div class="form-setting mb-0 ms-auto">
                                <button type="button" id="save-contact-support-email-btn" class="table-sm-btn big-btn bluebg">Save Changes</button>
                            </div>
                            <div class="clsloader contact-support-email-loader" style="display: none;">
                                <div class="spinner-border text-primary" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tabform-box">
                    <div class="tab-form-title">
                        <div class="d-flex align-items-center">
                            <h6 class="mb-0 me-2">Contact Support Notification</h6>
                            <div class="form-check form-switch toggle-switch p-0 mb-0">
                                <input type="checkbox" name="email_status" value="1" class="form-check-input"
                                    id="contact_support_email_status" data-id="35" onChange="changeStatus(this)"
                                    {{ get_email_status(35) == 1 ? 'checked' : '' }}>
                                <label class="form-check-label" for="contact_support_email_status"></label>
                            </div>
                        </div>
                        <p>Email sent to the Contact Support Email when a guest submits the Contact Support form.</p>
                    </div>
                    <div class="tab-roundbox">
                        <div class="tab-flex-sec">
                            <div class="tablabel">
                                <div class="tab-sub-title">Contact Support Notification</div>
                                <div class="form-info">
                                    <i class="ti ti-info-circle" data-bs-toggle="tooltip" data-bs-placement="top"
                                        title="Email sent to the Contact Support Email when a guest submits the Contact Support form."></i>
                                </div>
                            </div>
                            <div class="tab-rightlink">
                                <div class="linksdropdown">
                                    <a href="javascript:void(0);" class="email-preview" data-id="35">Send me a preview</a>
                                </div>
                                <div class="linksdropdown">
                                    <a href="{{ route('settings.edit.notification', '35') }}">Edit content <i class="ti ti-chevron-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
@section('script')
<script>
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    })

    function isValidContactSupportEmail(email) {
        return /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/.test(email);
    }

    function validateContactSupportEmail(showEmptyError) {
        var $email = $('#contact_support_email');
        var email = $.trim($email.val());
        var $error = $('.contact_support_email_error');

        $error.hide().text('');
        $email.removeClass('is-invalid');

        if (email === '') {
            if (showEmptyError) {
                $email.addClass('is-invalid');
                $error.text('Please enter Email.').show();
            }
            return false;
        }

        if (!isValidContactSupportEmail(email)) {
            $email.addClass('is-invalid');
            $error.text('Please enter a valid Email (e.g. name@example.com).').show();
            return false;
        }

        return true;
    }

    $('#contact_support_email').on('blur input', function() {
        var email = $.trim($(this).val());
        if (email === '') {
            $('.contact_support_email_error').hide().text('');
            $(this).removeClass('is-invalid');
            return;
        }
        validateContactSupportEmail(false);
    });

    $('#save-contact-support-email-btn').on('click', function() {
        if (!validateContactSupportEmail(true)) {
            return;
        }

        var email = $.trim($('#contact_support_email').val());
        var $btn = $(this);
        $btn.prop('disabled', true).text('Saving...');
        $('.contact-support-email-loader').show();

        $.ajax({
            url: "{{ route('settings.contact_support_email.save') }}",
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                contact_support_email: email
            },
            success: function(response) {
                $btn.prop('disabled', false).text('Save Changes');
                $('.contact-support-email-loader').hide();
                if (response.success) {
                    show_success(response.message);
                } else {
                    show_error(response.message || 'Something went wrong.');
                }
            },
            error: function(xhr) {
                $btn.prop('disabled', false).text('Save Changes');
                $('.contact-support-email-loader').hide();
                var msg = xhr.responseJSON?.message || 'Something went wrong.';
                var $email = $('#contact_support_email');
                $email.addClass('is-invalid');
                $('.contact_support_email_error').text(msg).show();
                show_error(msg);
            }
        });
    });

    function changeStatus(element) {
        let route = "{{ route('settings.edit.change_status') }}";
        let email_status = $(element).is(':checked') ? 1 : 0;
        let id = $(element).data('id');

        $.ajax({
            url: route,
            type: 'GET',
            data: {
                _token: "{{ csrf_token() }}",
                email_status: email_status,
                id: id
            },
            success: function(response) {
                if (response.success) {
                    show_success(response.message);
                } else {
                    show_error(response.message);
                }
            },
            error: function() {
                show_error('Something went wrong!');
            }
        });
    }

    $('.email-preview').on('click', function(e) {
        e.preventDefault();

        let link = $(this);
        let id = link.data('id');
        let url = "{{ route('setting.learner_notification.preview', ['id' => ':id']) }}".replace(':id', id);
        let container = link.closest('.tab-rightlink');
        let loader = $('<div class="clsloader">' +
            '<div class="spinner-border text-primary" role="status">' +
            '<span class="visually-hidden">Loading...</span>' +
            '</div>' +
            '</div>');

        container.append(loader);
        link.addClass('disabled').css('pointer-events', 'none').css('opacity', '0.6');

        $.ajax({
            url: url,
            type: 'POST',
            data: {
                _token: "{{ csrf_token() }}"
            },
            success: function(response) {
                if (response.success) {
                    show_success(response.message);
                } else {
                    show_error(response.message || 'Failed to send preview.');
                }
            },
            error: function() {
                show_error('Something went wrong!');
            },
            complete: function() {
                loader.remove();
                link.removeClass('disabled').css('pointer-events', '').css('opacity', '');
            }
        });
    });
</script>
@endsection
