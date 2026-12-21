@extends('layouts.login-hub')

@section('styles')
<link href="{{ asset('css/select2.min.css') }}" rel="stylesheet">
@endsection

@section('content')
<div class="page">
  <div class="page-shade"></div>

  <div class="page-inner container">

    <div class="top-row">

      @include('auth.hub.partials.welcome')

      <div class="signin-col signin-col--wide">
        <div class="signin-card">
          <h2>Create your account</h2>
          <p class="signin-sub">Please enter your details below.</p>
          <div class="hub-note">If you are an ASARCO employee, please contact your supervisor for enrolment details.</div>

          <form method="POST" action="{{ route('register.store') }}" id="Registerform" autocomplete="off">
            @csrf
            <div style="display:none;" aria-hidden="true">
              <input type="text" name="website" tabindex="-1" autocomplete="off" value="">
            </div>

            <div class="row">
					<div class="col-xl-6">
						<label class="field-label" for="first_name">First Name *</label>
						<div class="form-input-icon">
							<input id="first_name" type="text" class="form-control @error('first_name') is-invalid @enderror"
							name="first_name" value="{{ old('first_name') }}" placeholder="Enter First Name" autofocus>
							@error('first_name')
							<span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
							@enderror
						</div>
					</div>
					<div class="col-xl-6">
						<label class="field-label" for="last_name">Last Name *</label>
						<div class="form-input-icon">
						<input id="last_name" type="text" class="form-control @error('last_name') is-invalid @enderror"
							name="last_name" value="{{ old('last_name') }}" placeholder="Enter Last Name">
						@error('last_name')
							<span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
						@enderror
						</div>
					</div>
					<div class="col-lg-12">
						<div class="d-flex justify-content-between align-items-center">
							<label class="field-label" for="company_select">Company</label>
							<button type="button" id="showAddCompanyInput" class="btn btn-sm-hub">
								<i class="ti ti-plus"></i> Add Company
							</button>
						</div>
						<div class="form-input-icon">
							<select id="company_select" name="company_id" class="form-control select2">
								<option value="">Select an existing Company</option>
								@foreach($companies as $company)
									<option value="{{ $company->id }}">{{ $company->name }}</option>
								@endforeach
							</select>

							<div id="new-company-inline" class="input-group" style="display: none;">
								<input type="text" class="form-control" name="company_name" id="inline_company_name" placeholder="Enter new company name">
								<button type="button" class="btn company-cancel-btn" id="cancelNewCompanyBtn" title="Cancel">
									<i class="ti ti-x"></i>
								</button>
							</div>
						</div>
					</div>
					<div class="col-xl-6">
						<label class="field-label" for="phone">Phone Number</label>
						<div class="form-input-icon">
							<input id="phone" type="text" class="form-control @error('phone') is-invalid @enderror"
								name="phone" value="{{ old('phone') }}" placeholder="Enter Phone Number">
							@error('phone')
								<span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
							@enderror
						</div>
					</div>
					<div class="col-xl-6">
						<label class="field-label" for="email">Email *</label>
						<div class="form-input-icon">
							<input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
								name="email" value="{{ old('email') }}" placeholder="Enter Email">
							@error('email')
								<span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
							@enderror
						</div>
					</div>
					<div class="col-xl-6">
						<label class="field-label" for="password">Password *</label>
						<div class="form-input-icon">
							<input id="password" type="password" class="form-control @error('password') is-invalid @enderror"
								name="password" placeholder="Enter password" autocomplete="new-password">
							@error('password')
								<span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
							@enderror
						</div>
					</div>
					<div class="col-xl-6">
						<label class="field-label" for="password-confirm">Confirm Password *</label>
						<div class="form-input-icon">
							<input id="password-confirm" type="password" class="form-control"
							name="password_confirmation" placeholder="Enter confirm password" autocomplete="new-password">
						</div>
					</div>
					<div class="col-lg-12">
						<div class="cov-photo mb-3">
							{!! NoCaptcha::renderJs() !!}
							{!! NoCaptcha::display() !!}
							<div id="recaptcha-error"></div>
						</div>
					</div>
					<div class="col-xl-6 m-auto">
						<button type="submit" class="btn-red w-100" id="submit">Register</button>
						
						<a href="{{ route('login') }}" class="back-link">Back to Sign in</a>
					</div>

            </div>
          </form>

        </div>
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
@endsection

@section('scripts')
<script src="{{ asset('js/select2.min.js') }}"></script>
<script src="{{ asset('js/jquery.validate.min.js') }}"></script>
<script>
$(document).ready(function () {

    $('.select2').each(function () {
        $(this).select2({ placeholder: $(this).data('placeholder') || 'Select an option' });
    });

    const $selectField      = $('#company_select');
    const $inlineInputGroup = $('#new-company-inline');
    const $inlineInput      = $('#inline_company_name');
    const $addButton        = $('#showAddCompanyInput');

    function toggleCompanyInput(showInline) {
        const $s2 = $selectField.siblings('.select2-container');
        if (showInline) {
            $s2.hide(); $inlineInputGroup.show(); $addButton.hide();
        } else {
            $s2.show(); $inlineInputGroup.hide(); $addButton.show();
            $inlineInput.val('');
        }
    }
    $addButton.on('click', function (e) { e.preventDefault(); toggleCompanyInput(true); });
    $('#cancelNewCompanyBtn').on('click', function () { toggleCompanyInput(false); });
    $selectField.on('change', function () {
        if ($(this).val()) { $inlineInput.val(''); $inlineInputGroup.hide(); }
    });
    $inlineInput.on('input', function () {
        if ($(this).val().length > 0) { $selectField.val('').trigger('change'); }
    });

    $.validator.addMethod('strictEmail', function (value, element) {
        return this.optional(element) || /^[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,}$/.test(value);
    }, 'Please enter a valid email address.');

    $.validator.addMethod('lettersOnly', function (value, element) {
        return this.optional(element) || /^[\p{L}\s\-']+$/u.test(value);
    }, 'Only letters, spaces, hyphens and apostrophes are allowed.');

    $.validator.addMethod('digitsExact', function (value, element, length) {
        return this.optional(element) || (value.replace(/\D/g, '').length === length);
    }, $.validator.format('Must be exactly {0} digits.'));

    $.validator.addMethod('passwordStrength', function (value, element) {
        if (value === '') return true;
        return value.length >= 8 && value.length <= 16
            && /[A-Z]/.test(value)
            && /[a-z]/.test(value)
            && /\d/.test(value)
            && /[^A-Za-z\d@]/.test(value)
            && !/@/.test(value);
    }, 'Password must be 8–16 characters and include uppercase, lowercase, number, and special character (no @).');

    $.validator.addMethod('recaptchaRequired', function () {
        return typeof grecaptcha !== 'undefined' && grecaptcha.getResponse() !== '';
    }, 'Please verify that you are not a robot.');

    $("#Registerform").validate({
        ignore: '#inline_company_name, #company_select',

        rules: {
            first_name: { required: true, minlength: 2, maxlength: 100, lettersOnly: true },
            last_name:  { required: true, minlength: 2, maxlength: 100, lettersOnly: true },
            phone:      { required: false, digitsExact: 10 },
            email: {
                required: true,
                strictEmail: true,
                maxlength: 255,
                remote: {
                    url: "{{ route('check-email') }}",
                    type: 'POST',
                    data: { email: () => $('#email').val(), _token: '{{ csrf_token() }}' }
                }
            },
            password:             { required: true, passwordStrength: true },
            password_confirmation: { required: true, equalTo: '#password' },
            'g-recaptcha-response': { recaptchaRequired: true }
        },

        messages: {
            first_name: {
                required:   'First Name is required.',
                minlength:  'Minimum 2 characters.',
                maxlength:  'Maximum 100 characters.',
                lettersOnly: 'Only letters, spaces, hyphens and apostrophes are allowed.'
            },
            last_name: {
                required:   'Last Name is required.',
                minlength:  'Minimum 2 characters.',
                maxlength:  'Maximum 100 characters.',
                lettersOnly: 'Only letters, spaces, hyphens and apostrophes are allowed.'
            },
            phone: { digitsExact: 'Phone number must be exactly 10 digits.' },
            email: {
                required:   'Email is required.',
                strictEmail:'Please enter a valid email address.',
                maxlength:  'Maximum 255 characters.',
                remote:     'This email is already registered.'
            },
            password: { required: 'Password is required.' },
            password_confirmation: {
                required: 'Please confirm your password.',
                equalTo:  'Passwords do not match.'
            },
            'g-recaptcha-response': { recaptchaRequired: 'Please verify that you are not a robot.' }
        },

        errorElement: 'span',
        errorClass: 'invalid-feedback',

        highlight: function (element) {
            $(element).addClass('is-invalid');
        },
        unhighlight: function (element) {
            $(element).removeClass('is-invalid');
            $(element).siblings('span.invalid-feedback.backend-error').remove();
        },
        errorPlacement: function (error, element) {
            if (element.attr('name') === 'g-recaptcha-response') {
                $('#recaptcha-error').empty().append(error);
            } else {
                const $wrap = element.closest('.form-input-icon').length
                    ? element.closest('.form-input-icon')
                    : element.parent();
                $wrap.find('span.invalid-feedback:not(.backend-error)').remove();
                error.appendTo($wrap);
            }
        },

        submitHandler: function (form, event) {
            event.preventDefault();
            clearBackendErrors();

            const $btn = $('#submit');
            $btn.text('Registering…').prop('disabled', true);

            $.ajax({
                url: "{{ route('register.store') }}",
                method: 'POST',
                data: new FormData(form),
                processData: false,
                contentType: false,
                success: function (res) {
                    if (res.success) {
                        window.location.href = "{{ route('login') }}" +
                            '?message=' + encodeURIComponent('Your account is ready! Check your email to complete verification.');
                    }
                },
                error: function (xhr) {
                    $btn.text('Register').prop('disabled', false);

                    if (xhr.status === 422) {
                        const errors = xhr.responseJSON?.errors || {};
                        showBackendErrors(errors);
                    } else if (xhr.status === 429) {
                        showFormAlert(xhr.responseJSON?.message || 'Too many attempts. Please wait and try again.');
                    } else {
                        showFormAlert('Something went wrong. Please try again.');
                    }

                    if (typeof grecaptcha !== 'undefined') grecaptcha.reset();
                },
                complete: function () {
                    $btn.prop('disabled', false);
                }
            });
        }
    });

    function showBackendErrors(errors) {
        $.each(errors, function (field, messages) {
            const name    = field.replace(/\./g, '_');
            const $input  = $('#Registerform [name="' + name + '"], #Registerform [name="' + field + '"]').first();
            const message = messages[0];

            if ($input.length) {
                $input.addClass('is-invalid');
                const $wrap = $input.closest('.form-input-icon').length
                    ? $input.closest('.form-input-icon')
                    : $input.parent();
                $wrap.find('span.invalid-feedback.backend-error').remove();
                $('<span class="invalid-feedback backend-error" role="alert">' + message + '</span>').appendTo($wrap);
            } else if (field === 'g-recaptcha-response') {
                $('#recaptcha-error').html('<span class="invalid-feedback backend-error d-block">' + message + '</span>');
            }
        });
    }

    function clearBackendErrors() {
        $('#Registerform .backend-error').remove();
        $('#Registerform .is-invalid').removeClass('is-invalid');
        $('#recaptcha-error').empty();
    }

    function showFormAlert(message) {
        $('#register-form-alert').remove();
        $('<div id="register-form-alert" class="alert alert-danger mt-2" role="alert">' + message + '</div>')
            .prependTo('#Registerform');
    }
});
</script>
@include('auth.hub.partials.hourly-modal-scripts')
@endsection
