@extends('layouts.main')
@section('content')
@section('title')
    {{ $page_title }}
@endsection

<div class="setting-wrapper">
    {{-- <div class="setting-box-widht"> --}}
        <div class="setting-middle-sec setting-account-sec">
            <form id="email_send_index">
                @csrf
                <input type="hidden" name="due_date_send_email_type" value="onetime">

                <!-- When create document -->
                <div class="tabform-box">
                    <div class="tab-form-title">
                        <div class="d-flex align-items-center">
                            <h6 class="mb-0 me-2">When Create Document</h6>
                            <div class="form-check form-switch toggle-switch p-0 mb-0">
                                <input type="checkbox" name="email_status" value="1" class="form-check-input"
                                    id="email_status" data-id="20" onChange="changeStatus(this)"
                                    {{ get_email_status(20) == 1 ? 'checked' : '' }}>
                                <label class="form-check-label" for="email_status"></label>
                            </div>
                        </div>
                        <p>Send to email all learner.</p>
                    </div>
                    <div class="tab-roundbox">
                        <div class="tab-flex-sec">
                            <div class="tablabel">
                                <div class="tab-sub-title">Create document</div>
                                <div class="form-info"><i class="ti ti-info-circle" data-bs-toggle="tooltip"
                                        data-bs-placement="top" title="Send to email all learner"></i>
                                </div>
                            </div>
                            <div class="tab-rightlink">
                                <div class="linksdropdown"><a href="javascript:void(0);" class="email-preview"
                                        data-id="20">Send me a preview</a></div>
                                <div class="linksdropdown"><a href="{{ route('resources.edit.notification', '20') }}">
                                        Edit content <i class="ti ti-chevron-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- When Read Document -->
                <div class="tabform-box">
                    <div class="tab-form-title">
                        <div class="d-flex align-items-center">
                            <h6 class="mb-0 me-2">When Read Document</h6>
                            <div class="form-check form-switch toggle-switch p-0 mb-0">
                                <input type="checkbox" name="email_status" value="1" class="form-check-input"
                                    id="email_status" data-id="21" onChange="changeStatus(this)"
                                    {{ get_email_status(21) == 1 ? 'checked' : '' }}> <!-- checked -->
                                <label class="form-check-label" for="email_status"></label>
                            </div>
                        </div>
                        <p>Send email to Admin when learner read document.</p>
                    </div>
                    <div class="tab-roundbox">
                        <div class="tab-flex-sec">
                            <div class="tablabel">
                                <div class="tab-sub-title">Read document</div>
                                <div class="form-info"><i class="ti ti-info-circle" data-bs-toggle="tooltip"
                                        data-bs-placement="top"
                                        title="Send email to Admin when learner read document"></i>
                                </div>
                            </div>
                            <div class="tab-rightlink">
                                <div class="linksdropdown"><a href="javascript:void(0);" class="email-preview"
                                        data-id="21">Send me a preview</a></div>
                                <div class="linksdropdown">
                                    <a href="{{ route('resources.edit.notification', '21') }}">Edit content<i class="ti ti-chevron-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- When Acknowledged Document -->
                <div class="tabform-box">
                    <div class="tab-form-title">
                        <div class="d-flex align-items-center">
                            <h6 class="mb-0 me-2">When Acknowledged Document</h6>
                            <div class="form-check form-switch toggle-switch p-0 mb-0">
                                <input type="checkbox" name="email_status" value="1" class="form-check-input"
                                    id="email_status" data-id="22" onChange="changeStatus(this)"
                                    {{ get_email_status(22) == 1 ? 'checked' : '' }}> <!-- checked -->
                                <label class="form-check-label" for="email_status"></label>
                            </div>
                        </div>
                        <p>Send email to Admin when learner Acknowledge document.</p>
                    </div>
                    <div class="tab-roundbox">
                        <div class="tab-flex-sec">
                            <div class="tablabel">
                                <div class="tab-sub-title">Acknowledged document</div>
                                <div class="form-info"><i class="ti ti-info-circle" data-bs-toggle="tooltip"
                                        data-bs-placement="top"
                                        title="Send email to Admin when learner Acknowledge document"></i>
                                </div>
                            </div>
                            <div class="tab-rightlink">
                                <div class="linksdropdown"><a href="javascript:void(0);" class="email-preview"
                                        data-id="22">Send me a preview</a></div>
                                <div class="linksdropdown">
                                    <a href="{{ route('resources.edit.notification', '22') }}">Edit content<i class="ti ti-chevron-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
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
            url: "{{ route('settings.learner_notification.update') }}",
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



        var $addInput_sr = $('button.afterduedate_addinput_sr');
        $addInput_sr.on("click", function(e) {
            e.preventDefault();

            var html = `
         <div class="tbContainer after_due_date_sr">
            <div class="fildaddlist">
            <span>Send reminder</span>
            <label><input type="number" name="after_due_date_sr[]" class="form-control" value="0"></label>
            <span>day(s) before the due date.</span>
            </div>
            <button class="removelistbtn table-sm-btn redbg">Remove</button>
         </div>
      `;

            $('#afterduedate').append(html);
        });

        $(document).on('input',
            'input[name="due_date[]"], input[name="after_due_date_sr[]"], input[name="after_due_date_rr"]',
            function() {
                if ($(this).val() && parseInt($(this).val()) > 0) {
                    $(this).removeClass('is-invalid');
                }
            });

        $(document).on('keydown',
            'input[name="due_date[]"], input[name="after_due_date_sr[]"], input[name="after_due_date_rr"]',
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
