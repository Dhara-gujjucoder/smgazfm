<script>
    $(document).on('click', '.view-recurring-btn', function() {
        var id = $(this).data('id');
        var defaultIcon = '{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}';
        $('#recurringModalContent').hide();
        $('#recurringModalLoader').show();
        $('#recurringModalTitle').text('Recurring Details');
        $('#recurringModalSubtitle').text('View the current meeting and other meetings in this series.');
        $('#recurringModalIcon').attr('src', defaultIcon);
        $('#r-current-meeting').empty();
        $('#r-occurrences-cards').empty();
        $('#recurringDetailsModal').modal('show');

        $.ajax({
            url: '{{ route('class_schedule.recurring_details', ':id') }}'.replace(':id', id),
            type: 'GET',
            success: function(res) {
                $('#recurringModalLoader').hide();
                if (!res.success) {
                    show_error(res.message || 'Error loading details.');
                    return;
                }
                $('#recurringModalTitle').text(res.title || 'Recurring Details');
                $('#recurringModalSubtitle').text(res.subtitle || 'View the current meeting and other meetings in this series.');
                if (res.icon_url) {
                    $('#recurringModalIcon').attr('src', res.icon_url);
                }
                $('#r-current-meeting').html(res.current_html || '');
                $('#r-occurrences-cards').html(res.html || '');
                $('#recurringModalContent').show();
            },
            error: function() {
                $('#recurringModalLoader').hide();
                show_error('Failed to load recurring schedule details.');
            }
        });
    });

    $(document).on('click', '.accept-btn', function(e) {
        e.preventDefault();
        let id = $(this).data('id');
        let url = "{{ route('class_schedule.accept', ':id') }}".replace(':id', id);

        Swal.fire({
            title: `<div class="modal-header"> <div class="mod-hed-flex"> <div class="mod-title-logo"><img src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}"></div> <div class="modal-main-title"> <h5 class="modal-title">Class Schedule</h5> <span>Acceptance of this class schedule.</span></div></div></div>`,
            text: "Kindly confirm whether you are willing to accept this class schedule so that we can finalize your enrollment.",
            showCloseButton: true,
            confirmButtonText: 'Yes, Accept it!',
            customClass: {
                popup: 'my-custom-popup cust-pop-mess larger-pop-mess',
                title: 'my-custom-title p-0',
                confirmButton: 'btn btn-primary table-sm-btn big-btn redbg',
                cancelButton: 'btn btn-secondary table-sm-btn big-btn blackbg',
                icon: 'my-custom-icon swal2-warning'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: url,
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        show_success(response.message || 'Class schedule accepted successfully.');
                        loadData();
                        window.location.reload();
                    },
                    error: function(xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: xhr.responseJSON?.message || 'Something went wrong. Please try again.'
                        });
                    }
                });
            }
        });
    });

    $(document).on('click', '.decline-btn', function(e) {
        e.preventDefault();
        let id = $(this).data('id');
        let url = "{{ route('class_schedule.decline', ':id') }}".replace(':id', id);

        Swal.fire({
            title: `<div class="modal-header">
                <div class="mod-hed-flex">
                    <div class="mod-title-logo"><img src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}"></div>
                    <div class="modal-main-title">
                        <h5 class="modal-title">Class Schedule</h5>
                        <span>Decline of this class schedule.</span>
                    </div>
                </div>
            </div>`,
            text: "Please review the class schedule provided and confirm if you would like to decline it. If so, we can work with you to find a more suitable time.",
            showCloseButton: true,
            confirmButtonText: 'Yes, Decline it!',
            customClass: {
                popup: 'my-custom-popup cust-pop-mess larger-pop-mess',
                title: 'my-custom-title p-0',
                confirmButton: 'btn btn-primary table-sm-btn big-btn redbg',
                cancelButton: 'btn btn-secondary table-sm-btn big-btn blackbg',
                icon: 'my-custom-icon swal2-warning'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: url,
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        show_success(response.message || 'Class schedule declined successfully.');
                        loadData();
                        window.location.reload();
                    },
                    error: function(xhr) {
                        show_error(xhr.responseJSON?.message || 'Something went wrong. Please try again.');
                    }
                });
            }
        });
    });

    $(document).on('click', '.self-enroll-btn', function(e) {
        e.preventDefault();
        const $btn = $(this);
        let id = $btn.data('id');
        let payrollId = $('#EnrollviaPayrollForm input[name="payrollId"]').val();

        $('#EnrollviaPayrollForm input[name="schedule_id"]').val(id);

        $.ajax({
            url: "{{ route('general-enroll.checkPayrollAction') }}",
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                payrollId: payrollId,
                schedule_id: id,
            },
            success: function(response) {
                if (!response.success) {
                    showPayrollSwalError(response.message);
                    return;
                }

                const form = document.getElementById('EnrollviaPayrollForm');

                if (response.action === 'transfer') {
                    showTransferConfirm(response, function() {
                        submitPayrollTransfer(form, {
                            onTransferSuccess: function(resp) {
                                show_success(resp.message);
                                loadData(currentPageUrl);
                            }
                        });
                    });
                    return;
                }

                showEnrollConfirm(response, function() {
                    submitPayrollEnroll(form, {
                        onEnrollSuccess: function(resp) {
                            show_success(resp.message);
                            $btn.removeClass('self-enroll-btn').addClass('only-visible-btn').text('Self Enrolled');
                            loadData(currentPageUrl);
                        }
                    });
                }, true);
            },
            error: function(xhr) {
                show_error(xhr.responseJSON?.message || 'Something went wrong while checking your enrollment.');
            }
        });
    });
</script>
