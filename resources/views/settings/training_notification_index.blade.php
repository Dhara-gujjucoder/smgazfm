@extends('layouts.main')
@section('content')
@section('title')
    {{ $page_title }}
@endsection
<div class="setting-wrapper pt-4">
    {{-- <div class="setting-box-widht"> --}}
        <div class="setting-middle-sec setting-account-sec mb-0">
            <form id="email_send_index">
                @csrf
                <input type="hidden" name="training_due_date_send_email_type" value="onetime">

                <!-- When create new schedule training 23-->
                <div class="tabform-box">
                    <div class="tab-form-title">
                        <div class="d-flex align-items-center">
                            <h6 class="mb-0 me-2">When create new schedule training</h6>
                            <div class="form-check form-switch toggle-switch p-0 mb-0">
                                <input type="checkbox" name="email_status" value="1" class="form-check-input"
                                    id="email_status" data-id="23" onChange="changeStatus(this)"
                                    {{ get_email_status(23) == 1 ? 'checked' : '' }}>
                                <label class="form-check-label" for="email_status"></label>
                            </div>
                        </div>
                        <p>A notification will be sent to all learners and instructors regarding the newly created class schedule.</p>
                    </div>
                    <div class="tab-roundbox">
                        <div class="tab-flex-sec">
                            <div class="tablabel">
                                <div class="tab-sub-title">Schedule training</div>
                                <div class="form-info"><i class="ti ti-info-circle" data-bs-toggle="tooltip"
                                        data-bs-placement="top" title="A notification has been sent to all learners regarding the newly created class schedule"></i>
                                </div>
                            </div>
                            <div class="tab-rightlink">
                                <div class="linksdropdown"><a href="javascript:void(0);" class="email-preview"
                                        data-id="23">Send me a preview</a></div>
                                <div class="linksdropdown"><a href="{{ route('training.edit.notification', '23') }}">
                                        Edit content <i class="ti ti-chevron-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- When a learner self-enrolls in training 36-->
                <div class="tabform-box">
                    <div class="tab-form-title">
                        <div class="d-flex align-items-center">
                            <h6 class="mb-0 me-2">When a learner self-enrolls in training</h6>
                            <div class="form-check form-switch toggle-switch p-0 mb-0">
                                <input type="checkbox" name="email_status" value="1" class="form-check-input"
                                    id="email_status_self_enroll" data-id="36" onChange="changeStatus(this)"
                                    {{ get_email_status(36) == 1 ? 'checked' : '' }}>
                                <label class="form-check-label" for="email_status_self_enroll"></label>
                            </div>
                        </div>
                        <p>When a learner self-enrolls in a training schedule, a confirmation notification will be sent to the learner, and the instructors assigned to that class schedule will also be notified.</p>
                    </div>
                    <div class="tab-roundbox">
                        <div class="tab-flex-sec">
                            <div class="tablabel">
                                <div class="tab-sub-title">Self-enroll training</div>
                                <div class="form-info"><i class="ti ti-info-circle" data-bs-toggle="tooltip"
                                        data-bs-placement="top"
                                        title="A notification will be sent to the learner and instructors when a learner self-enrolls in a training schedule"></i>
                                </div>
                            </div>
                            <div class="tab-rightlink">
                                <div class="linksdropdown"><a href="javascript:void(0);" class="email-preview"
                                        data-id="36">Send me a preview</a></div>
                                <div class="linksdropdown">
                                    <a href="{{ route('training.edit.notification', '36') }}">Edit content<i
                                            class="ti ti-chevron-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- When a learner joins the training waitlist through self-enrollment 33-->
                <div class="tabform-box">
                    <div class="tab-form-title">
                        <div class="d-flex align-items-center">
                            <h6 class="mb-0 me-2">When a learner joins the training waitlist through self-enrollment</h6>
                            <div class="form-check form-switch toggle-switch p-0 mb-0">
                                <input type="checkbox" name="email_status" value="1" class="form-check-input"
                                    id="email_status_waitlist_self_enroll" data-id="33" onChange="changeStatus(this)"
                                    {{ get_email_status(33) == 1 ? 'checked' : '' }}>
                                <label class="form-check-label" for="email_status_waitlist_self_enroll"></label>
                            </div>
                        </div>
                        <p>A notification will be sent to the learner when they join the waitlist through self-enrollment because the class has reached its maximum capacity.</p>
                    </div>
                    <div class="tab-roundbox">
                        <div class="tab-flex-sec">
                            <div class="tablabel">
                                <div class="tab-sub-title">Waitlist training</div>
                                <div class="form-info"><i class="ti ti-info-circle" data-bs-toggle="tooltip"
                                        data-bs-placement="top"
                                        title="A notification will be sent to the learner when they are placed on the training waitlist through self-enrollment"></i>
                                </div>
                            </div>
                            <div class="tab-rightlink">
                                <div class="linksdropdown"><a href="javascript:void(0);" class="email-preview"
                                        data-id="33">Send me a preview</a></div>
                                <div class="linksdropdown">
                                    <a href="{{ route('training.edit.notification', '33') }}">Edit content<i
                                            class="ti ti-chevron-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- When learner accept training request 24-->
                <div class="tabform-box">
                    <div class="tab-form-title">
                        <div class="d-flex align-items-center">
                            <h6 class="mb-0 me-2">When learner accept training request</h6>
                            <div class="form-check form-switch toggle-switch p-0 mb-0">
                                <input type="checkbox" name="email_status" value="1" class="form-check-input"
                                    id="email_status" data-id="24" onChange="changeStatus(this)"
                                    {{ get_email_status(24) == 1 ? 'checked' : '' }}> <!-- checked -->
                                <label class="form-check-label" for="email_status"></label>
                            </div>
                        </div>
                        <p>When a learner accepts a training invitation or self enrolls, a confirmation notification will be sent to the learner, and the instructors assigned to that class schedule will also be notified.</p>
                    </div>
                    <div class="tab-roundbox">
                        <div class="tab-flex-sec">
                            <div class="tablabel">
                                <div class="tab-sub-title">Accept training request</div>
                                <div class="form-info"><i class="ti ti-info-circle" data-bs-toggle="tooltip"
                                        data-bs-placement="top" title="A notification will be sent to the instructors assigned to the class schedule when a learner accepts the training invitation"></i>
                                </div>
                            </div>
                            <div class="tab-rightlink">
                                <div class="linksdropdown"><a href="javascript:void(0);" class="email-preview"
                                        data-id="24">Send me a preview</a></div>
                                <div class="linksdropdown">
                                    <a href="{{ route('training.edit.notification', '24') }}">Edit content<i class="ti ti-chevron-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- When learner reject training request 25-->
                <div class="tabform-box">
                    <div class="tab-form-title">
                        <div class="d-flex align-items-center">
                            <h6 class="mb-0 me-2">When learner reject training request</h6>
                            <div class="form-check form-switch toggle-switch p-0 mb-0">
                                <input type="checkbox" name="email_status" value="1" class="form-check-input"
                                    id="email_status" data-id="25" onChange="changeStatus(this)"
                                    {{ get_email_status(25) == 1 ? 'checked' : '' }}> <!-- checked -->
                                <label class="form-check-label" for="email_status"></label>
                            </div>
                        </div>
                        <p>A notification will be sent to the instructors assigned to the class schedule when a learner rejects the training invitation.</p>
                    </div>
                    <div class="tab-roundbox">
                        <div class="tab-flex-sec">
                            <div class="tablabel">
                                <div class="tab-sub-title">Reject training request</div>
                                <div class="form-info"><i class="ti ti-info-circle" data-bs-toggle="tooltip"
                                        data-bs-placement="top"
                                        title="A notification will be sent to the instructors assigned to the class schedule when a learner rejects the training invitation"></i>
                                </div>
                            </div>
                            <div class="tab-rightlink">
                                <div class="linksdropdown"><a href="javascript:void(0);" class="email-preview"
                                        data-id="25">Send me a preview</a></div>
                                <div class="linksdropdown">
                                    <a href="{{ route('training.edit.notification', '25') }}">Edit content<i
                                            class="ti ti-chevron-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- When waiting list learner is invited 34-->
                <div class="tabform-box">
                    <div class="tab-form-title">
                        <div class="d-flex align-items-center">
                            <h6 class="mb-0 me-2">When a Learner Is Invited from the Waitlist</h6>
                            <div class="form-check form-switch toggle-switch p-0 mb-0">
                                <input type="checkbox" name="email_status" value="1" class="form-check-input"
                                    id="email_status" data-id="34" onChange="changeStatus(this)"
                                    {{ get_email_status(34) == 1 ? 'checked' : '' }}>
                                <label class="form-check-label" for="email_status"></label>
                            </div>
                        </div>
                        <p>A notification will be sent to the learner when a seat becomes available and they are automatically enrolled from the waitlist.</p>
                    </div>
                    <div class="tab-roundbox">
                        <div class="tab-flex-sec">
                            <div class="tablabel">
                                <div class="tab-sub-title">Waitlist learner invited</div>
                                <div class="form-info"><i class="ti ti-info-circle" data-bs-toggle="tooltip"
                                        data-bs-placement="top"
                                        title="A notification will be sent to the learner when they are automatically enrolled from the waitlist"></i>
                                </div>
                            </div>
                            <div class="tab-rightlink">
                                <div class="linksdropdown"><a href="javascript:void(0);" class="email-preview"
                                        data-id="34">Send me a preview</a></div>
                                <div class="linksdropdown">
                                    <a href="{{ route('training.edit.notification', '34') }}">Edit content<i
                                            class="ti ti-chevron-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                 <!-- When close training meeting 26-->
                <div class="tabform-box">
                    <div class="tab-form-title">
                        <div class="d-flex align-items-center">
                            <h6 class="mb-0 me-2">When complete training meeting</h6>
                            <div class="form-check form-switch toggle-switch p-0 mb-0">
                                <input type="checkbox" name="email_status" value="1" class="form-check-input"
                                    id="email_status" data-id="26" onChange="changeStatus(this)"
                                    {{ get_email_status(26) == 1 ? 'checked' : '' }}> <!-- checked -->
                                <label class="form-check-label" for="email_status"></label>
                            </div>
                        </div>
                        <p>A notification is sent to all admins, managers, and instructors when the training meeting is completed.</p>
                    </div>
                    <div class="tab-roundbox">
                        <div class="tab-flex-sec">
                            <div class="tablabel">
                                <div class="tab-sub-title">Completed training meeting</div>
                                <div class="form-info"><i class="ti ti-info-circle" data-bs-toggle="tooltip"
                                        data-bs-placement="top"
                                        title="A notification is sent to all admins, managers, and instructors when the training meeting is completed"></i>
                                </div>
                            </div>
                            <div class="tab-rightlink">
                                <div class="linksdropdown"><a href="javascript:void(0);" class="email-preview"
                                        data-id="26">Send me a preview</a></div>
                                <div class="linksdropdown">
                                    <a href="{{ route('training.edit.notification', '26') }}">Edit content<i
                                            class="ti ti-chevron-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                 <!-- When cancel training meeting 28-->
                <div class="tabform-box">
                    <div class="tab-form-title">
                        <div class="d-flex align-items-center">
                            <h6 class="mb-0 me-2">When cancel training meeting</h6>
                            <div class="form-check form-switch toggle-switch p-0 mb-0">
                                <input type="checkbox" name="email_status" value="1" class="form-check-input"
                                    id="email_status" data-id="28" onChange="changeStatus(this)"
                                    {{ get_email_status(28) == 1 ? 'checked' : '' }}> <!-- checked -->
                                <label class="form-check-label" for="email_status"></label>
                            </div>
                        </div>
                        <p>A notification is sent to all learners, scheduling admins, scheduling managers, and instructors when the training meeting is cancelled.</p>
                    </div>
                    <div class="tab-roundbox">
                        <div class="tab-flex-sec">
                            <div class="tablabel">
                                <div class="tab-sub-title">Cancel training meeting</div>
                                <div class="form-info"><i class="ti ti-info-circle" data-bs-toggle="tooltip"
                                        data-bs-placement="top"
                                        title="A notification is sent to all learners, scheduling admins, scheduling managers, and instructors when the training meeting is cancelled"></i>
                                </div>
                            </div>
                            <div class="tab-rightlink">
                                <div class="linksdropdown"><a href="javascript:void(0);" class="email-preview"
                                        data-id="28">Send me a preview</a></div>
                                <div class="linksdropdown">
                                    <a href="{{ route('training.edit.notification', '28') }}">Edit content<i
                                            class="ti ti-chevron-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Due shdedule training 27 -->
                <div class="tabform-box">
                    <div class="tab-form-title">
                        <div class="d-flex align-items-center">
                            <h6 class="mb-0 me-2 ">Before Due Date Email notifications</h6>
                            <div class="form-check form-switch toggle-switch p-0 mb-0 ">
                                <input type="checkbox" name="email_status" value="1" class="form-check-input"
                                    id="email_status" data-id="27" onChange="changeStatus(this)"
                                    {{ get_email_status(27) == 1 ? 'checked' : '' }}> <!-- checked -->
                                <label class="form-check-label" for="email_status"></label>
                            </div>
                        </div>
                        <p>Email Reminder Configuration: Before Due Date (This notification will be sent to all learners and instructors)</p>
                    </div>
                    <div class="tab-roundbox">
                        <div class="tab-flex-sec">
                            <div class="tablabel">
                                <div class="tab-sub-title">Due date approaching</div>
                                <div class="form-info"><i class="ti ti-info-circle" data-bs-toggle="tooltip"
                                        data-bs-placement="top"
                                        title="Confirmation email sent to learners or groups upon enrollment"></i>
                                </div>
                            </div>
                            <div class="tab-rightlink">
                                <div class="linksdropdown"><a href="javascript:void(0);" class="email-preview"
                                        data-id="27">Send me a preview</a></div>

                                <div class="linksdropdown"><a
                                        href="{{ route('training.edit.notification', '27') }}">Edit
                                        content <i class="ti ti-chevron-right"></i></a></div>
                            </div>
                        </div>
                        <div class="tab-add-sec">
                            <div class="fieldsGroup">
                                @foreach ($due_date_days as $due_date_day)
                                    <div class="tbContainer">
                                        <div class="fildaddlist"><span>Send reminder</span><label> <input
                                                    type="number" name=due_date[] class="form-control"
                                                    value="{{ $due_date_day }}"></label><span>day(s) before the due
                                                date.</span></div>
                                        @if (!$loop->first)
                                            <button class="removelistbtn table-sm-btn redbg">Remove</button>
                                        @endif
                                    </div>
                                @endforeach
                                <div id="duedateinput"></div>
                            </div>
                        </div>
                        <button type="button" class="addInput duedateaddinput bntsize table-sm-btn common-btn"><i class="ti ti-plus"></i>Add reminder</button>
                    </div>
                </div>

                <!-- Certificate Expiration Email -->
                <div class="tabform-box">
                    <div class="tab-form-title">
                        <div class="d-flex align-items-center">
                            <h6 class="mb-0 me-2">Before Due Date of Certificate Expiration Notification</h6>

                            <div class="form-check form-switch toggle-switch p-0 mb-0">
                                <input type="checkbox" name="email_status" value="1"
                                    class="form-check-input" id="email_status" data-id="29"
                                    onChange="changeStatus(this)"
                                    {{ get_email_status(29) == 1 ? 'checked' : '' }}> <!-- checked -->
                                <label class="form-check-label" for="email_status"></label>
                            </div>
                        </div>
                        <p>Email Reminder Configuration: Before Due Date of Certificate Expiration (This notification will be sent to all learners and instructors)</p>
                    </div>
                    <div class="tab-roundbox">
                        <div class="tab-flex-sec">
                            <div class="tablabel">
                                <div class="tab-sub-title">Certificate Expiration Email</div>
                                <div class="form-info"><i class="ti ti-info-circle" data-bs-toggle="tooltip"
                                        data-bs-placement="top"
                                        title="Email notification regarding certificate expiration status"></i>
                                </div>
                            </div>
                            <div class="tab-rightlink">
                                <div class="linksdropdown supportemaildropdown"><a href="javascript:void(0);">Send me a preview <i class="ti ti-chevron-down"></i></a></div>
                                <div class="linksdropdown"><a
                                        href="{{ route('training.edit.notification', '29') }}">Edit
                                        content <i class="ti ti-chevron-right"></i></a></div>
                                <div class="add-photolist supportopendropdown">
                                    <ul>
                                        <li><a href="javascript:void(0);" class="email-preview" data-id="29">For
                                                Instructor</a></li>
                                        <li><a href="javascript:void(0);" class="email-preview" data-id="31">For
                                                Learner</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="tab-add-sec">
                        <div class="fieldsGroup">
                                @foreach ($before_due_date_certificate_days as $before_due_date_certificate_day)
                                    <div class="tbContainer">
                                        <div class="fildaddlist"><span>Send reminder</span><label> <input
                                                    type="number" name=before_due_date_certificate[] class="form-control"
                                                    value="{{ $before_due_date_certificate_day }}"></label><span>day(s) before the due
                                                date.</span></div>
                                        @if (!$loop->first)
                                            <button class="removelistbtn table-sm-btn redbg">Remove</button>
                                        @endif
                                    </div>
                                @endforeach
                                <div id="beforeduedatecertificateduedate"></div>
                            </div>
                        </div>
                        <button type="button" class="addInput beforeduedatecertificate_addinput bntsize table-sm-btn common-btn"><i class="ti ti-plus"></i>Add reminder</button>
                    </div>
                </div>
                <div class="form-setting mb-0 d-flex justify-content-end">
                    <button type="submit" class="table-sm-btn big-btn bluebg" onclick="save_changes(event)">Save Changes</button>
                </div>
            </form>
        </div>
    {{-- </div> --}}
</div>

@endsection
@section('script')
<script>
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
                // alert('Email notification status updated successfully!');
                if (response.success) {
                    show_success(response.message);
                } else {
                    show_error(response.message);
                }
            },
            error: function(xhr) {
                alert('Something went wrong!');
            }
        });
    }


    $(document).ready(function() {
        $('.summernote').summernote({
            height: 200
        });

    });

    $.validator.addMethod("summernoteRequired", function(value, element) {
        let content = $(element).summernote('isEmpty') ? '' : $(element).summernote('code');
        return $.trim($(content).text()).length > 0;
    }, "This field is required.");

    let validator = $("#email_send_index").validate({
        ignore: [],
        rules: {
            footer_message: {
                summernoteRequired: true
            },
            copyright_message: {
                summernoteRequired: true
            },
            resend_note_message: {
                summernoteRequired: true
            }
        },
        messages: {
            footer_message: {
                summernoteRequired: "The Footer Message field is required."
            },
            copyright_message: {
                summernoteRequired: "The Copyright Message field is required."
            },
            resend_note_message: {
                summernoteRequired: "The Notification Message field is required."
            }
        },
        errorPlacement: function(error, element) {
            if (element.hasClass('summernote')) {
                error.insertAfter($(element).next('.note-editor'));
            } else {
                error.insertAfter(element);
            }
        },
        highlight: function(element) {
            $(element).addClass("is-invalid");
        },
        unhighlight: function(element) {
            $(element).removeClass("is-invalid");
        }
    });

    function save_changes(e) {
        e.preventDefault();

        let selectedOption = $('input[name="reminder_option"]:checked').val();
        let isValid = true;

        // First, run jQuery Validate on the whole form
        if (!$("#email_send_index").valid()) {
            isValid = false;
        }

        $('input[name="due_date[]"]').each(function() {
            if (!$(this).val() || parseInt($(this).val()) <= 0 || $(this).val().includes('.') || isNaN($(this)
                    .val())) {
                isValid = false;
                $(this).addClass('is-invalid');
            } else {
                $(this).removeClass('is-invalid');
            }
        });

        $('input[name="before_due_date_certificate[]"]').each(function() {
            if (!$(this).val() || parseInt($(this).val()) <= 0 || $(this).val().includes('.') || isNaN($(this)
                    .val())) {
                isValid = false;
                $(this).addClass('is-invalid');
            } else {
                $(this).removeClass('is-invalid');
            }
        });

        if (selectedOption === 'onetime') {
            $('input[name="after_due_date_sr[]"]').each(function() {
                if (!$(this).val() || parseInt($(this).val()) <= 0 || $(this).val().includes('.') || isNaN($(
                        this).val())) {
                    isValid = false;
                    $(this).addClass('is-invalid');
                } else {
                    $(this).removeClass('is-invalid');
                }
            });
        } else if (selectedOption === 'recurring') {
            let recurringField = $('input[name="after_due_date_rr"]');
            if (!recurringField.val() || parseInt(recurringField.val()) <= 0 || recurringField.val().includes('.') ||
                isNaN(recurringField.val())) {
                isValid = false;
                recurringField.addClass('is-invalid');
            } else {
                recurringField.removeClass('is-invalid');
            }
        }

        if (!isValid) {
            // show_error('Please fill in all required fields correctly.');
            return false;
        }


        $.ajax({
            type: "POST",
            url: "{{ route('settings.training_notification.update') }}",
            data: $('#email_send_index').serialize(),
            success: function(response) {
                if (response.success) {
                    show_success(response.message);
                } else {
                    show_error(response.message);
                }
            },
            error: function(response) {
                show_error(response.message);
            }
        });
        return false;
    }
</script>
<script>
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    })
</script>

<script>
    $('.email-preview').on('click', function(e) {
        e.preventDefault();

        let link = $(this);
        let id = link.data('id');
        let url = "{{ route('setting.learner_notification.preview', ':id') }}";
        url = url.replace(':id', id);


        // console.log(id);

        let loader = $('<div class="clsloader">' +
            '<div class="spinner-border text-primary" role="status">' +
            '<span class="visually-hidden">Loading...</span>' +
            '</div>' +
            '</div>');
        // link.before(loader);
        let container = link.closest('.tab-rightlink');
        container.append(loader);
        link.addClass('disabled').css('pointer-events', 'none').css('opacity', '0.6');
        if (id == '2' || id == '3') {
            const dropdown = container.find('.welcomeemaildropdown');
            dropdown.addClass('disabled').css({
                'pointer-events': 'none',
                'opacity': '0.6'
            });

            container.find('.welcomeopendropdown').addClass('disabled').css({
                'pointer-events': 'none',
                'opacity': '0.5'
            });
        }

        if (id == '4' || id == '5') {
            const dropdown = container.find('.trainingdropdown');
            dropdown.addClass('disabled').css({
                'pointer-events': 'none',
                'opacity': '0.6'
            });

            container.find('.trainingopendropdown').addClass('disabled').css({
                'pointer-events': 'none',
                'opacity': '0.5'
            });
        }

        if (id == '6' || id == '7') {
            const dropdown = container.find('.afterdatedropdown');
            dropdown.addClass('disabled').css({
                'pointer-events': 'none',
                'opacity': '0.6'
            });

            container.find('.afterdateopendropdown').addClass('disabled').css({
                'pointer-events': 'none',
                'opacity': '0.5'
            });
        }

        if (id == '8' || id == '9') {
            const dropdown = container.find('.completeemaildropdown');
            dropdown.addClass('disabled').css({
                'pointer-events': 'none',
                'opacity': '0.6'
            });

            container.find('.completeopendropdown').addClass('disabled').css({
                'pointer-events': 'none',
                'opacity': '0.5'
            });
        }

        if (id == '11' || id == '12') {
            const dropdown = container.find('.supportemaildropdown');
            dropdown.addClass('disabled').css({
                'pointer-events': 'none',
                'opacity': '0.6'
            });

            container.find('.supportopendropdown').addClass('disabled').css({
                'pointer-events': 'none',
                'opacity': '0.5'
            });
        }

        $.ajax({
            type: "POST",
            url: url,
            data: {
                "_token": "{{ csrf_token() }}",
            },
            success: function(response) {
                loader.remove();
                link.removeClass('disabled').css('pointer-events', '').css('opacity', '');

                reloadthedropdown();

                if (response.success) {
                    show_success(response.message);
                } else {
                    show_error(response.message);
                }
            },
            error: function(response) {
                loader.remove();
                link.removeClass('disabled').css('pointer-events', '').css('opacity', '');

                const container = link.closest('.tab-rightlink');

                reloadthedropdown();

                show_error(response.message);
            }
        });

        function reloadthedropdown() {
            //Re-enable the 1st dropdown
            const dropdown = container.find('.welcomeemaildropdown');
            dropdown.removeClass('disabled').css({
                'pointer-events': '',
                'opacity': ''
            });

            container.find('.welcomeopendropdown').removeClass('disabled').css({
                'pointer-events': '',
                'opacity': ''
            });
            //

            //Re-enable the 2nd dropdown
            const dropdown2 = container.find('.trainingdropdown');
            dropdown2.removeClass('disabled').css({
                'pointer-events': '',
                'opacity': ''
            });

            container.find('.trainingopendropdown').removeClass('disabled').css({
                'pointer-events': '',
                'opacity': ''
            });
            //

            //Re-enable the 3rd dropdown
            const dropdown3 = container.find('.afterdatedropdown');
            dropdown3.removeClass('disabled').css({
                'pointer-events': '',
                'opacity': ''
            });
            container.find('.afterdateopendropdown').removeClass('disabled').css({
                'pointer-events': '',
                'opacity': ''
            });
            //


            //Re-enable the 4th dropdown
            const dropdown4 = container.find('.completeemaildropdown');
            dropdown4.removeClass('disabled').css({
                'pointer-events': '',
                'opacity': ''
            });
            container.find('.completeopendropdown').removeClass('disabled').css({
                'pointer-events': '',
                'opacity': ''
            });

            const dropdown5 = container.find('.supportemaildropdown');
            dropdown5.removeClass('disabled').css({
                'pointer-events': '',
                'opacity': ''
            });
            container.find('.supportopendropdown').removeClass('disabled').css({
                'pointer-events': '',
                'opacity': ''
            });
        }
    });
</script>

<script>
    $(document).ready(function() {
        $(".welcomeemaildropdown a").click(function() {
            $('.welcomeopendropdown').slideToggle(300);
        });
        $('body').click(function(evt) {
            if ($(evt.target).closest('.welcomeemaildropdown a').length)
                return;
            $('.welcomeopendropdown').slideUp(300);
        });

        $(".trainingdropdown a").click(function() {
            $('.trainingopendropdown').slideToggle(300);
        });
        $('body').click(function(evt) {
            if ($(evt.target).closest('.trainingdropdown a').length)
                return;
            $('.trainingopendropdown').slideUp(300);
        });

        $(".afterdatedropdown a").click(function() {
            $('.afterdateopendropdown').slideToggle(300);
        });
        $('body').click(function(evt) {
            if ($(evt.target).closest('.afterdatedropdown a').length)
                return;
            $('.afterdateopendropdown').slideUp(300);
        });

        $(".completeemaildropdown a").click(function() {
            $('.completeopendropdown').slideToggle(300);
        });
        $('body').click(function(evt) {
            if ($(evt.target).closest('.completeemaildropdown a').length)
                return;
            $('.completeopendropdown').slideUp(300);
        });

        $(".supportemaildropdown a").click(function() {
            $('.supportopendropdown').slideToggle(300);
        });
        $('body').click(function(evt) {
            if ($(evt.target).closest('.supportemaildropdown a').length)
                return;
            $('.supportopendropdown').slideUp(300);
        });
    });
</script>

<script>
    $(document).ready(function() {
        var $addInput = $('button.duedateaddinput');
        var $addInput_sr = $('button.beforeduedatecertificate_addinput');
        $addInput.on("click", function(e) {
            e.preventDefault();

            var html = `
         <div class="tbContainer duedate">
            <div class="fildaddlist">
            <span>Send reminder</span>
            <label><input type="number" name="due_date[]" class="form-control" value="0"></label>
            <span>day(s) before the due date.</span>
            </div>
            <button class="removelistbtn table-sm-btn redbg">Remove</button>
         </div>
      `;

            $('#duedateinput').append(html);
        });



        var $addInput_sr = $('button.beforeduedatecertificate_addinput');
        $addInput_sr.on("click", function(e) {
            e.preventDefault();

            var html = `
         <div class="tbContainer beforeduedatecertificate_due_date">
            <div class="fildaddlist">
            <span>Send reminder</span>
            <label><input type="number" name="before_due_date_certificate[]" class="form-control" value="0"></label>
            <span>day(s) before the due date.</span>
            </div>
            <button class="removelistbtn table-sm-btn redbg">Remove</button>
         </div>
      `;

            $('#beforeduedatecertificateduedate').append(html);
        });

        $(document).on('input',
            'input[name="due_date[]"], input[name="before_due_date_certificate[]"], input[name="after_due_date_rr"]',
            function() {
                if ($(this).val() && parseInt($(this).val()) > 0) {
                    $(this).removeClass('is-invalid');
                }
            });

        $(document).on('keydown',
            'input[name="due_date[]"], input[name="before_due_date_certificate[]"], input[name="after_due_date_rr"]',
            function(e) {
                const key = e.key;
                const val = this.value;


                if (key === "Backspace" || key === "Delete" || key === "ArrowLeft" || key ===
                    "ArrowRight") {
                    return;
                }

                if (key === '.' || (this.value.length === 0 && key === '0')) {
                    e.preventDefault();
                    return;
                }

                if (val.length >= 2) {
                    e.preventDefault();
                    return;
                }
            });

    });

    $('.fieldsGroup').on('click', 'button.removelistbtn', function() {
        $(this).closest('.tbContainer').remove();
    });
</script>

<script>
    // Show/hide After due date section based on selected radio button
    $(document).ready(function() {
        $('input[name="reminder_option"]').on('change', function() {
            var selected = $(this).val();
            $('.reminder-section').slideUp();

            if (selected === 'onetime') {
                $('#section-fixed').slideDown();
                $('input[name="after_due_date_sr[]"]').val('0');

            } else if (selected === 'recurring') {
                $('#section-recurring').slideDown();
                $('input[name="after_due_date_rr"]').val('0');

                //Remove all extra divs from fixed section
                $('.tbContainer.after_due_date_sr').filter(function() {
                    return $(this).css('display') !== 'none';
                }).remove();
            }
        });
    });
</script>
@endsection
