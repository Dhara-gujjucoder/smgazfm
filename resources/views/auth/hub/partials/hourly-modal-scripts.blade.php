<script>
$(document).ready(function() {
    function clearHourlyErrors() {
        $('#hourly-employee-access-form .validation-msg').text('');
        $('#hourly-employee-access-form .is-invalid').removeClass('is-invalid');
        $('#hourly-form-alert').addClass('d-none').empty();
    }

    function showHourlyFormAlert(message) {
        $('#hourly-form-alert')
            .removeClass('d-none')
            .html('<div class="alert alert-danger mb-3" role="alert">' + message + '</div>');
    }

    function showHourlyBackendErrors(errors) {
        $.each(errors, function(field, messages) {
            const message = messages[0];
            if (field === 'form') {
                showHourlyFormAlert(message);
                return;
            }
            const $input = $('#hourly-employee-access-form [name="' + field + '"]').first();
            if ($input.length) {
                $input.addClass('is-invalid');
                const $msg = $('#' + $input.attr('id') + '-msg');
                if ($msg.length) {
                    $msg.text(message).addClass('d-block');
                } else {
                    showHourlyFormAlert(message);
                }
            } else {
                showHourlyFormAlert(message);
            }
        });
    }

    $('#hourlyEmployeeAccessModal').on('hidden.bs.modal', function() {
        $('#hourly-employee-access-form')[0].reset();
        clearHourlyErrors();
    });

    $('#hourly_payroll_id, #hourly_last_name, #hourly_email').on('input', function() {
        $(this).removeClass('is-invalid');
        $('#' + this.id + '-msg').text('').removeClass('d-block');
    });

    $('#hourly-employee-access-form').on('submit', function(e) {
        e.preventDefault();
        clearHourlyErrors();

        const payrollId = $('#hourly_payroll_id').val().trim();
        const lastName = $('#hourly_last_name').val().trim();
        const email = $('#hourly_email').val().trim();
        let hasError = false;

        if (payrollId === '') {
            $('#hourly_payroll_id-msg').text('Payroll ID is required.').addClass('d-block');
            $('#hourly_payroll_id').addClass('is-invalid');
            hasError = true;
        }
        if (lastName === '') {
            $('#hourly_last_name-msg').text('Last Name is required.').addClass('d-block');
            $('#hourly_last_name').addClass('is-invalid');
            hasError = true;
        }
        if (email === '') {
            $('#hourly_email-msg').text('Email is required.').addClass('d-block');
            $('#hourly_email').addClass('is-invalid');
            hasError = true;
        } else if (!/^[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,}$/.test(email)) {
            $('#hourly_email-msg').text('Please enter a valid email address.').addClass('d-block');
            $('#hourly_email').addClass('is-invalid');
            hasError = true;
        }

        if (hasError) {
            return;
        }

        const $btn = $('#hourly-submit');
        $btn.prop('disabled', true).val('Submitting…');

        $.ajax({
            url: "{{ route('hourly-employee-access.store') }}",
            method: 'POST',
            data: new FormData(this),
            processData: false,
            contentType: false,
            success: function(res) {
                if (res.success) {
                    window.location.href = "{{ route('login') }}";
                }
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON?.errors || {};
                    showHourlyBackendErrors(errors);
                } else if (xhr.status === 429) {
                    showHourlyFormAlert(xhr.responseJSON?.message ||
                        'Too many attempts. Please wait and try again.');
                } else {
                    showHourlyFormAlert('Something went wrong. Please try again.');
                }
            },
            complete: function() {
                $btn.prop('disabled', false).val('Verify and Update Email');
            }
        });
    });
});
</script>
