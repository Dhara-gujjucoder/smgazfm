<script src="{{ asset('js/sweetalert2@11.js') }}"></script>
<script>
    const payrollSwalClass = {
        popup: 'my-custom-popup cust-pop-mess delete-popup-note',
        title: 'my-custom-title',
        confirmButton: 'btn btn-primary table-sm-btn big-btn redbg',
        cancelButton: 'btn btn-secondary table-sm-btn big-btn blackbg',
        icon: 'my-custom-icon'
    };

    function showPayrollSwalError(message) {
        Swal.fire({
            title: 'Unable to Continue',
            html: message,
            icon: 'error',
            confirmButtonText: 'OK',
            customClass: payrollSwalClass
        });
    }

    function formatEnrollmentWhen(session) {
        if (!session) {
            return '';
        }
        if (session.date && session.time) {
            return `${session.date} (${session.time.replace(' - ', ' – ')})`;
        }
        return session.label || session.title || '';
    }

    function showTransferConfirm(response, onConfirm) {
        const currentWhen = formatEnrollmentWhen(response.current_session);
        const newWhen = formatEnrollmentWhen(response.alternate_session);

        const waitlistNotice = response.at_capacity
            ? '<p class="mb-3">This new session has reached its maximum capacity. You will be <strong>added to its waiting list</strong> instead, and your current enrollment will not be changed until a seat opens up.</p>'
            : '<p class="mb-3">If you continue, you will be <strong>unenrolled</strong> from your current session and <strong>enrolled</strong> in the new one.</p>';

        const html = `
            <p class="mb-2">You are already enrolled in a similar training session.</p>
            ${waitlistNotice}
            <div class="text-start mb-3">
                <p class="mb-1"><strong>Current Enrollment</strong></p>
                <p class="mb-0">${response.current_session.title}</p>
            </div>
            <div class="text-start mb-3">
                <p class="mb-1"><strong>New Enrollment</strong></p>
                <p class="mb-0">${response.alternate_session.title}</p>
            </div>
            <p class="mb-0">Are you sure you want to continue?</p>
        `;

        Swal.fire({
            title: 'Confirm Enrollment Change',
            html: html,
            showCancelButton: true,
            confirmButtonText: response.at_capacity ? 'Yes, Join Waitlist' : 'Yes, Change Enrollment',
            cancelButtonText: 'Cancel',
            customClass: payrollSwalClass
        }).then((result) => {
            if (result.isConfirmed) {
                onConfirm();
            }
        });
    }

    function normalizeSeriesMeetings(meetings) {
        if (!meetings) {
            return [];
        }
        if (Array.isArray(meetings)) {
            return meetings;
        }
        // PHP associative arrays can JSON-encode as objects.
        return Object.keys(meetings)
            .sort(function(a, b) { return Number(a) - Number(b); })
            .map(function(key) { return meetings[key]; })
            .filter(Boolean);
    }

    // Prefer API series_meetings; if missing, fall back to page calendar payload
    // (trainingEventsOriginal on My Class Schedule).
    function enrichEnrollResponseWithSeries(response, scheduleId) {
        if (!response || typeof response !== 'object') {
            return response;
        }

        const meetings = normalizeSeriesMeetings(response.series_meetings);
        if (meetings.length >= 2) {
            response.is_series = true;
            response.series_meetings = meetings;
            response.schedule_id = response.schedule_id || scheduleId;
            return response;
        }

        const events = (typeof trainingEventsOriginal !== 'undefined' && Array.isArray(trainingEventsOriginal))
            ? trainingEventsOriginal.filter(function(ev) {
                if (typeof isEventVisibleToViewer === 'function') {
                    return isEventVisibleToViewer(ev);
                }
                if (typeof ev.visible_to_viewer !== 'undefined') {
                    return !!ev.visible_to_viewer;
                }
                return !Number(ev.is_private);
            })
            : [];
        const event = events.find(function(ev) {
            return Number(ev.id) === Number(scheduleId);
        });

        if (event && event.is_series && normalizeSeriesMeetings(event.series_meetings).length >= 2) {
            response.is_series = true;
            response.series_meetings = normalizeSeriesMeetings(event.series_meetings);
            response.schedule_id = scheduleId;
            if (response.session && !response.session.id) {
                response.session.id = event.id;
            }
        }

        return response;
    }

    function getSeriesMeetingsConfirmHtml(response) {
        const meetings = normalizeSeriesMeetings(response.series_meetings);
        if (meetings.length < 2) {
            return '';
        }

        const currentId = response.session && response.session.id
            ? Number(response.session.id)
            : (response.schedule_id ? Number(response.schedule_id) : null);

        let cards = '';
        meetings.forEach(function(meeting) {
            const isActive = currentId !== null && Number(meeting.id) === currentId;
            const border = isActive ? '#198754' : '#e5e7eb';
            const background = isActive ? '#eafaf1' : '#fff';
            const dayColor = isActive ? '#198754' : '#374151';
            let badge = '';
            if (isActive) {
                badge = '<span class="badge bg-success" style="font-size:10px;">Current</span>';
            } else if (Number(meeting.is_last_occurrence) === 1) {
                badge = '<span class="badge bg-primary" style="font-size:10px;">Last</span>';
            }

            cards += ''
                + '<div class="recurring-series-item ' + (isActive ? 'active' : '') + '"'
                + ' aria-current="' + (isActive ? 'true' : 'false') + '"'
                + ' style="flex:0 0 auto;min-width:140px;border-radius:10px;padding:10px 12px;'
                + 'border:1px solid ' + border + ';background:' + background + ';'
                + 'box-shadow:0 1px 2px rgba(0,0,0,.04);text-align:left;">'
                + '<div class="d-flex align-items-center justify-content-between mb-1" style="gap:8px;">'
                + '<span style="font-size:12px;font-weight:700;color:' + dayColor + ';">Day ' + meeting.day + '</span>'
                + badge
                + '</div>'
                + '<div style="font-size:13.5px;font-weight:600;color:#111827;">' + meeting.date_display + '</div>'
                + '</div>';
        });

        return ''
            + '<div class="public-series-box mb-3 text-start series-action-swal-body"'
            + ' style="background:#fff;border:1px solid #e5e7eb;border-radius:12px;padding:12px 14px;box-shadow:0 1px 3px rgba(0,0,0,.04);">'
            + '<div class="d-flex align-items-center justify-content-between flex-wrap mb-2">'
            + '<h6 class="mb-0" style="font-size:15px;font-weight:700;">Classes in Series'
            + ' <span class="badge bg-secondary ms-1">' + meetings.length + '</span></h6>'
            + '</div>'
            + '<div class="recurring-series-scroll" style="display:flex;gap:10px;overflow-x:auto;padding:6px 2px 10px;">'
            + cards
            + '</div>'
            + '<div class="reservation_show_button mt-1 mb-0" style="text-align:left;">'
            + '<b>Note:</b> This class is a multi-day training course. Attendance are required to attend all scheduled training days.'
            + '</div>'
            + '</div>';
    }

    // isSelf: true when the logged-in user is enrolling themselves (My Class Schedule page) -
    // says "yourself" instead of their own name in third person.
    function showEnrollConfirm(response, onConfirm, isSelf) {
        isSelf = !!isSelf;
        response = enrichEnrollResponseWithSeries(
            response,
            response.schedule_id || (response.session && response.session.id)
        );

        const sessionWhen = formatEnrollmentWhen(response.session);
        const subject = isSelf ? 'yourself' : ('<strong>' + (response.employee_name || '') + '</strong>');
        const seriesHtml = getSeriesMeetingsConfirmHtml(response);
        const isSeries = !!response.is_series || seriesHtml !== '';
        const sessionTitle = (response.session && response.session.title) ? response.session.title : '';

        let html;
        if (response.at_capacity) {
            if (isSeries) {
                html = '<p class="mb-3" style="text-align:left !important;">This training series has reached its maximum capacity. Would you like to add '
                    + subject + ' to its waiting list instead?</p>'
                    + '<div class="text-start mb-3"><p class="mb-0" style="text-align:left !important;">' + sessionTitle + '</p></div>'
                    + seriesHtml
                    + '<p class="mb-0" style="text-align:left !important;">If a seat becomes available, you will be enrolled in <strong>all schedules</strong> of this series and receive an email notification.</p>';
            } else {
                html = '<p class="mb-3" style="text-align:left !important;">This training session has reached its maximum capacity. Would you like to add '
                    + subject + ' to its waiting list instead?</p>'
                    + '<div class="text-start mb-3"><p class="mb-0" style="text-align:left !important;">' + sessionTitle + '</p></div>'
                    + '<p class="mb-0" style="text-align:left !important;">You will receive an email notification if a seat becomes available.</p>';
            }
        } else if (isSeries) {
            html = '<p class="mb-3" style="text-align:left !important;">You are about to enroll ' + subject
                + ' in <strong>all schedules</strong> of this recurring series.</p>'
                + '<div class="text-start mb-3">'
                + '<p class="mb-0" style="text-align:left !important;">' + sessionTitle + '</p>'
                + (sessionWhen ? '<p class="mb-0 text-muted" style="text-align:left !important;">' + sessionWhen + '</p>' : '')
                + '</div>'
                + seriesHtml
                + '<p class="mb-0" style="text-align:left !important;">Are you sure you want to continue?</p>';
        } else {
            html = '<p class="mb-3">You are about to enroll ' + subject
                + ' in the following training session.</p>'
                + '<div class="text-start mb-3">'
                + '<p class="mb-0">' + sessionTitle + '</p>'
                + (sessionWhen ? '<p class="mb-0 text-muted">' + sessionWhen + '</p>' : '')
                + '</div>'
                + '<p class="mb-0">Are you sure you want to continue?</p>';
        }

        const popupClass = isSeries
            ? 'my-custom-popup cust-pop-mess delete-popup-note series-action-swal'
            : 'my-custom-popup cust-pop-mess delete-popup-note';

        Swal.fire({
            title: response.at_capacity ? 'Join Waitlist' : (isSeries ? 'Confirm Series Enrollment' : 'Confirm Self Enrollment'),
            html: html,
            showCancelButton: true,
            confirmButtonText: response.at_capacity
                ? 'Yes, Join Waitlist'
                : (isSeries ? 'Yes, Enroll in Entire Series' : 'Yes, Enroll'),
            cancelButtonText: 'Cancel',
            customClass: {
                popup: popupClass,
                title: 'my-custom-title',
                confirmButton: 'btn btn-primary table-sm-btn big-btn redbg',
                cancelButton: 'btn btn-secondary table-sm-btn big-btn blackbg',
                icon: 'my-custom-icon'
            }
        }).then(function(result) {
            if (result.isConfirmed) {
                onConfirm();
            }
        });
    }

    function setPayrollBtnLoading($btn, loadingText) {
        $btn.text(loadingText).prop('disabled', true);
        $btn.find('.spinner-border').remove();
        $btn.append(
            '<span class="spinner-border spinner-border-sm ms-2" role="status" aria-hidden="true"></span>'
        );
    }

    function resetPayrollBtn($btn, label) {
        $btn.text(label).prop('disabled', false);
        $btn.find('.spinner-border').remove();
    }

    function submitPayrollTransfer(form, options) {
        const $btn = $(options.submitBtn || '#submitBtn');
        const formData = new FormData(form);

        setPayrollBtnLoading($btn, 'Transferring...');

        $.ajax({
            url: "{{ route('general-enroll.transfer') }}",
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                resetPayrollBtn($btn, options.submitLabel || 'Self Enroll');
                if (response.success && typeof options.onTransferSuccess === 'function') {
                    options.onTransferSuccess(response);
                }
            },
            error: function(xhr) {
                resetPayrollBtn($btn, options.submitLabel || 'Self Enroll');
                showPayrollSwalError(xhr.responseJSON?.message || 'Transfer could not be completed.');
            }
        });
    }

    function submitPayrollEnroll(form, options) {
        const $btn = $(options.submitBtn || '#submitBtn');
        const formData = new FormData(form);

        setPayrollBtnLoading($btn, 'Enrolling...');

        $.ajax({
            url: "{{ route('general-enroll.selfEnroll') }}",
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                resetPayrollBtn($btn, options.submitLabel || 'Self Enroll');
                if (response.success && typeof options.onEnrollSuccess === 'function') {
                    options.onEnrollSuccess(response);
                }
            },
            error: function(xhr) {
                resetPayrollBtn($btn, options.submitLabel || 'Self Enroll');
                showPayrollSwalError(xhr.responseJSON?.message || 'Enrollment could not be completed.');
            }
        });
    }

    function initPayrollEnrollForm(options = {}) {
        const submitLabel = options.submitLabel || 'Self Enroll';

        return $('#EnrollviaPayrollForm').validate({
            rules: {
                payrollId: {
                    required: true,
                    maxlength: 255,
                },
            },
            messages: {
                payrollId: {
                    required: 'The Payroll ID field is required',
                    maxlength: 'Maximum length is 255 characters',
                },
            },
            errorPlacement: function(error, element) {
                error.insertAfter(element);
            },
            highlight: function(element) {
                $(element).addClass('is-invalid');
            },
            unhighlight: function(element) {
                $(element).removeClass('is-invalid');
            },
            submitHandler: function(form, event) {
                event.preventDefault();

                const $btn = $(options.submitBtn || '#submitBtn');
                const payrollId = $('#EnrollviaPayrollForm input[name=payrollId]').val();
                const scheduleId = $('#EnrollviaPayrollForm input[name=schedule_id]').val();

                setPayrollBtnLoading($btn, 'Checking...');

                $.ajax({
                    url: "{{ route('general-enroll.checkPayrollAction') }}",
                    method: 'POST',
                    data: {
                        _token: "{{ csrf_token() }}",
                        payrollId: payrollId,
                        schedule_id: scheduleId,
                    },
                    success: function(response) {
                        resetPayrollBtn($btn, submitLabel);

                        if (!response.success) {
                            showPayrollSwalError(response.message);
                            return;
                        }

                        if (response.action === 'transfer') {
                            showTransferConfirm(response, function() {
                                submitPayrollTransfer(form, options);
                            });
                            return;
                        }

                        showEnrollConfirm(response, function() {
                            submitPayrollEnroll(form, options);
                        });
                    },
                    error: function() {
                        resetPayrollBtn($btn, submitLabel);
                        showPayrollSwalError('Something went wrong while validating your Payroll ID.');
                    }
                });
            }
        });
    }
</script>
