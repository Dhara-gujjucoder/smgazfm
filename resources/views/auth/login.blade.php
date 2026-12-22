@extends('layouts.login-hub')
@section('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
@endsection
@section('content')
<div class="page">
  <div class="page-shade"></div>

  <div class="page-inner container">

    <div class="top-row">

      @include('auth.hub.partials.welcome')

      <div class="signin-col">
        <div class="signin-card">
          <h2>Sign in to your learner dashboard</h2>
          <p class="signin-sub">Sign into your learner dashboard.</p>

          @if (session('status'))
            <div class="alert alert-success" role="alert"><img src="{{ asset('images/login-hub/check-circle-green.svg') }}" alt=""> {{ session('status') }}</div>
          @endif
          @if (request('message'))
            <div class="alert alert-success" role="alert"><img src="{{ asset('images/login-hub/check-circle-green.svg') }}" alt=""> {{ request('message') }}</div>
          @endif
          @error('email')
            <div class="alert alert-danger" role="alert">{{ $message }}</div>
          @enderror
          @error('password')
            <div class="alert alert-danger" role="alert">{{ $message }}</div>
          @enderror

          <form method="POST" action="{{ route('login') }}" id="login-form" autocomplete="off">
            @csrf
            <label class="field-label" for="email">Email</label>
            <div class="field">
              <i class="ti ti-mail field-icon"></i>
              <input type="email" id="email" name="email" value="{{ old('email') }}"
                placeholder="Enter your Copper Core Email" class="@error('email') is-invalid @enderror">
            </div>
            <strong class="invalid-feedback validation-msg" id="email-msg"></strong>

            <label class="field-label" for="password">Password</label>
            <div class="field">
              <i class="ti ti-lock field-icon"></i>
              <input type="password" id="password" name="password" placeholder="Enter your password"
                class="@error('password') is-invalid @enderror">
              <i class="ti ti-eye-off field-toggle" id="password-toggle" role="button" tabindex="0" aria-label="Show password"></i>
            </div>
            <strong class="invalid-feedback validation-msg" id="password-msg"></strong>

            <div class="field-row">
              <label class="remember">
                <input type="checkbox" id="remember-checkbox" name="remember" value="1">
                <span>Remember me for 30 days</span>
              </label>
              <a href="{{ route('password.request') }}" class="forgot">Forgot password?</a>
            </div>

            <button type="submit" class="btn-red w-100" id="submit">Sign In</button>
          </form>

          <div class="or">
            <span>OR</span>
            <div class="or-down-arrow"><i class="ti ti-arrow-narrow-down"></i></div>
        </div>
          
        </div>
      </div>

      <div class="employee-communication-sec">

        @include('auth.hub.partials.help-card')
        
        {{-- <div class="employee-communication">
          <div class="emp-comm-head">
            <h3 class="emp-comm-title">Employee Communication Center</h3>
            <p class="emp-comm-sub">See it. Say it. Improve it.</p>
            <!-- <p class="emp-comm-text">Your voice helps us work safer and better every day.</p> -->
          </div>
          <div class="emp-comm-qr">
            <img src="{{ asset('images/login-hub/employee-communication-qr.png') }}" alt="Scan the QR code to access the Employee Communication Center">
            <span class="emp-comm-qr-note">Scan the QR code on any board to access this page.</span>
          </div>
          <button type="button" class="btn-red w-100 emp-comm-btn py-2" data-bs-toggle="modal" data-bs-target="#employeeCommunicationModal">
            Open Employee Communication
          </button>
        </div> --}}
      </div>

    </div>

    <div class="main-card">
      @include('auth.hub.partials.roles-footer', ['section' => 'roles'])
      <div class="card-divider"></div>
      @include('auth.hub.partials.faq-assist')
    </div>

  </div>
</div>

@include('auth.hub.partials.roles-footer', ['section' => 'footer'])
@include('auth.hub.partials.hourly-modal')
@include('auth.hub.partials.employee-communication-modal')
@include('auth.hub.partials.recognize-coworker-modal')
@include('auth.hub.partials.employee-board-modal')
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
$(document).ready(function() {
    // Flatpickr datepicker (same setup as the certificates page)
    $(".datepicker").flatpickr({
        disableMobile: "true",
        dateFormat: "Y-m-d",
        enableTime: false,
    });

    $('#password-toggle').on('click keypress', function(e) {
        if (e.type === 'keypress' && e.which !== 13 && e.which !== 32) return;
        e.preventDefault();
        const $input = $('#password');
        const $icon = $(this);
        if ($input.attr('type') === 'password') {
            $input.attr('type', 'text');
            $icon.removeClass('ti-eye-off').addClass('ti-eye');
        } else {
            $input.attr('type', 'password');
            $icon.removeClass('ti-eye').addClass('ti-eye-off');
        }
    });

    $('#submit').on('click', function(e) {
        let email = $('#email').val().trim();
        let password = $('#password').val().trim();
        let hasError = false;

        $('.validation-msg').text('');
        $('#email, #password').removeClass('is-invalid');

        if (email === '') {
            $('#email-msg').text('The Email field is required');
            $('#email').addClass('is-invalid');
            hasError = true;
        }

        if (password === '') {
            $('#password-msg').text('The Password field is required');
            $('#password').addClass('is-invalid');
            hasError = true;
        }

        if (hasError) {
            e.preventDefault();
        }
    });

    $('#email, #password').on('input', function() {
        $(this).removeClass('is-invalid');
        $('#' + this.id + '-msg').text('');
    });

    // Closing "Recognize a Coworker" re-opens the Employee Communication modal
    // (same pattern as the certificate page's MSHA modal -> Add Certificate).
    $('.recognizeClose, .boardClose').on('click', function() {
        $('#employeeCommunicationModal').modal('show');
    });

    const $nomForm = $('#recognize-coworker-form');
    const requiredMsg = 'This field is required.';

    function hideNomAlert() {
        $('#nom-form-alert').addClass('d-none').removeClass('alert-success alert-danger').text('');
    }

    function showNomAlert(message, type) {
        $('#nom-form-alert')
            .removeClass('d-none alert-success alert-danger')
            .addClass('alert-' + type)
            .text(message);
    }

    function showNomFieldError($input, $msg, message) {
        $input.addClass('is-invalid');
        $msg.text(message).addClass('d-block');
    }

    function showNomGroupError($msg, message) {
        $msg.text(message).addClass('d-block');
    }

    function clearNomGroupError($msg) {
        $msg.text('').removeClass('d-block');
    }

    function clearNomErrors() {
        $nomForm.find('.is-invalid').removeClass('is-invalid');
        $nomForm.find('.invalid-feedback').text('').removeClass('d-block');
        hideNomAlert();
    }

    function resetNomForm() {
        $nomForm[0].reset();
        clearNomErrors();
        $('#employee_values-card .nom-required-star, #leader_goals-card .nom-required-star').addClass('d-none');
        $('#employee_values-card .nom-emp-value, #leader_goals-card .nom-leader-goal').prop('disabled', false);
        $('#nom_date').val('{{ \Carbon\Carbon::today()->toDateString() }}');
        if ($('#nom_date')[0] && $('#nom_date')[0]._flatpickr) {
            $('#nom_date')[0]._flatpickr.setDate('{{ \Carbon\Carbon::today()->toDateString() }}', true);
        }
        syncNominatedForVisibility(false);
    }

    $('#recognizeCoworkerModal').on('hidden.bs.modal', function () {
        resetNomForm();
    });

    function closeAllHubPopups() {
        $('#recognizeCoworkerModal, #employeeCommunicationModal, #hourlyEmployeeAccessModal, #employeeBoardModal')
            .modal('hide');
        $('.modal-backdrop').remove();
        $('body').removeClass('modal-open').css({ overflow: '', 'padding-right': '' });
    }

    function applyNominatedForMute() {
        const employeeType = $('#nom_type_employee').is(':checked');
        const leaderType = $('#nom_type_leader').is(':checked');
        const noneSelected = !employeeType && !leaderType;

        const muteEmployee = !noneSelected && !employeeType;
        const muteLeader = !noneSelected && !leaderType;

        $('#employee_values-col, #employee_values-card').toggleClass('is-muted', muteEmployee);
        $('#leader_goals-col, #leader_goals-card').toggleClass('is-muted', muteLeader);
        $('#employee_values-card .nom-emp-value').prop('disabled', muteEmployee);
        $('#leader_goals-card .nom-leader-goal').prop('disabled', muteLeader);
        if (muteEmployee) {
            $('#employee_values-card .nom-emp-value').prop('checked', false);
        }
        if (muteLeader) {
            $('#leader_goals-card .nom-leader-goal').prop('checked', false);
        }

        $('#employee_values-card .nom-required-star').toggleClass('d-none', !employeeType);
        $('#leader_goals-card .nom-required-star').toggleClass('d-none', !leaderType);
    }

    function syncNominatedForVisibility(clearChildren) {
        if (clearChildren) {
            $('#employee_values-card .nom-emp-value, #leader_goals-card .nom-leader-goal').prop('checked', false);
            clearNomGroupError($('#employee_values-msg'));
            clearNomGroupError($('#leader_goals-msg'));
        }
        applyNominatedForMute();
    }

    function syncDependentGroupErrors() {
        const employeeType = $('#nom_type_employee').is(':checked');
        const leaderType = $('#nom_type_leader').is(':checked');
        let valid = true;

        applyNominatedForMute();

        if (employeeType && $('#employee_values-card .nom-emp-value:checked').length === 0) {
            showNomGroupError(
                $('#employee_values-msg'),
                'Please select at least one Employee of the Month value.'
            );
            valid = false;
        } else {
            clearNomGroupError($('#employee_values-msg'));
        }

        if (leaderType && $('#leader_goals-card .nom-leader-goal:checked').length === 0) {
            showNomGroupError(
                $('#leader_goals-msg'),
                'Please select at least one Leader of the Month goal.'
            );
            valid = false;
        } else {
            clearNomGroupError($('#leader_goals-msg'));
        }

        return valid;
    }

    function validateNomForm() {
        $nomForm.find('.form-control.is-invalid').removeClass('is-invalid');
        $('#nom_nominee-msg, #nom_date-msg, #nom_submission-msg, #nom_examples-msg, #nom_is_confirmed-msg, #nomination_type-msg, #employee_values-msg, #leader_goals-msg')
            .text('').removeClass('d-block');
        hideNomAlert();
        let valid = true;

        if ($.trim($('#nom_nominee').val()) === '') {
            showNomFieldError($('#nom_nominee'), $('#nom_nominee-msg'), requiredMsg);
            valid = false;
        }
        if ($.trim($('#nom_date').val()) === '') {
            showNomFieldError($('#nom_date'), $('#nom_date-msg'), requiredMsg);
            valid = false;
        }
        if ($.trim($('#nom_submission').val()) === '') {
            showNomFieldError($('#nom_submission'), $('#nom_submission-msg'), requiredMsg);
            valid = false;
        }
        if ($.trim($('#nom_examples').val()) === '') {
            showNomFieldError($('#nom_examples'), $('#nom_examples-msg'), requiredMsg);
            valid = false;
        }
        if (!$('#nom_is_confirmed').is(':checked')) {
            showNomGroupError($('#nom_is_confirmed-msg'), 'Please confirm this nomination is accurate.');
            valid = false;
        }

        const employeeType = $('#nom_type_employee').is(':checked');
        const leaderType = $('#nom_type_leader').is(':checked');
        if (!employeeType && !leaderType) {
            showNomGroupError($('#nomination_type-msg'), 'Please select a nomination type.');
            valid = false;
        }

        if (!syncDependentGroupErrors()) {
            valid = false;
        }

        return valid;
    }

    function paintNomServerErrors(errors) {
        const fieldMap = {
            nominee_name: { input: '#nom_nominee', msg: '#nom_nominee-msg' },
            nomination_date: { input: '#nom_date', msg: '#nom_date-msg' },
            submission_month_year: { input: '#nom_submission', msg: '#nom_submission-msg' },
            examples: { input: '#nom_examples', msg: '#nom_examples-msg' },
            nomination_type: { msg: '#nomination_type-msg' },
            employee_values: { msg: '#employee_values-msg' },
            leader_goals: { msg: '#leader_goals-msg' },
            is_confirmed: { msg: '#nom_is_confirmed-msg' }
        };

        $.each(errors, function (field, messages) {
            const key = field.split('.')[0];
            const map = fieldMap[key];
            const message = messages[0];
            if (!map) return;
            if (map.input) {
                showNomFieldError($(map.input), $(map.msg), message);
            } else {
                showNomGroupError($(map.msg), message);
            }
        });
    }

    $nomForm.on('submit', function (e) {
        e.preventDefault();
        if (!validateNomForm()) {
            const $firstError = $nomForm.find('.is-invalid, .invalid-feedback.d-block').first();
            if ($firstError.length) {
                $firstError[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
            return;
        }

        const $btn = $('#nom_submit');
        $btn.prop('disabled', true).text('Submitting…');

        $.ajax({
            url: $nomForm.attr('action'),
            method: 'POST',
            data: $nomForm.serialize(),
            dataType: 'json',
            headers: { 'Accept': 'application/json' },
            beforeSend: function () {
                $('#hub-page-loader').addClass('is-on');
            },
            success: function (res) {
                $('#hub-page-loader').removeClass('is-on');
                resetNomForm();
                closeAllHubPopups();
                if (typeof show_success === 'function') {
                    show_success(res.message || 'Your nomination has been submitted.');
                }
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON && xhr.responseJSON.errors ? xhr.responseJSON.errors : {};
                    if (Object.keys(errors).length) {
                        hideNomAlert();
                        paintNomServerErrors(errors);
                    } else if (typeof show_error === 'function') {
                        show_error((xhr.responseJSON && xhr.responseJSON.message) || 'Submission failed. Please try again.');
                    } else {
                        showNomAlert((xhr.responseJSON && xhr.responseJSON.message) || 'Submission failed. Please try again.', 'danger');
                    }
                } else if (xhr.status === 429) {
                    const tooMany = (xhr.responseJSON && xhr.responseJSON.message) || 'Too many attempts. Please wait and try again.';
                    if (typeof show_error === 'function') {
                        show_error(tooMany);
                    } else {
                        showNomAlert(tooMany, 'danger');
                    }
                } else if (typeof show_error === 'function') {
                    show_error('Something went wrong. Please try again.');
                } else {
                    showNomAlert('Something went wrong. Please try again.', 'danger');
                }
            },
            complete: function () {
                $('#hub-page-loader').removeClass('is-on');
                $btn.prop('disabled', false).text('Submit Nomination');
            }
        });
    });

    $('#nom_type_employee, #nom_type_leader').on('change', function () {
        clearNomGroupError($('#nomination_type-msg'));
        syncNominatedForVisibility(true);
    });

    $nomForm.on('change', '.nom-emp-value, .nom-leader-goal', function () {
        syncDependentGroupErrors();
    });

    $nomForm.on('input change', '#nom_nominee, #nom_date, #nom_submission, #nom_examples', function () {
        $(this).removeClass('is-invalid');
        $('#' + this.id + '-msg').text('').removeClass('d-block');
    });

    $nomForm.on('change', '#nom_is_confirmed', function () {
        clearNomGroupError($('#nom_is_confirmed-msg'));
    });

    syncNominatedForVisibility(false);
});
</script>
@include('auth.hub.partials.hourly-modal-scripts')
@endsection
