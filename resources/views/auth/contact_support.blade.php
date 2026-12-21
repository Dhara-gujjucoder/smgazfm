@extends('layouts.login-hub')

@section('content')
<div class="page">
  <div class="page-shade"></div>

  <div class="page-inner container">

    <div class="top-row">

      @include('auth.hub.partials.welcome')

      <div class="signin-col signin-col--wide">
        <div class="signin-card">
          <h2>Contact Support</h2>
          <p class="signin-sub">Please fill in the form below and we will get back to you.</p>

          <form method="POST" action="{{ route('contact-support.store') }}" id="ContactSupportForm" autocomplete="off">
            @csrf
            <div style="display:none;" aria-hidden="true">
              <input type="text" name="website" tabindex="-1" autocomplete="off" value="">
            </div>

            <div id="contact-form-alert" class="mb-3" style="display:none;" role="alert"></div>

            <div class="row">
              <div class="col-lg-12">
                <label class="field-label" for="name">Name *</label>
                <div class="form-input-icon">
                  <input id="name" type="text" class="form-control @error('name') is-invalid @enderror"
                    name="name" value="{{ old('name') }}" placeholder="Enter Name" autofocus>
                  @error('name')
                  <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                  @enderror
                </div>
              </div>

              <div class="col-xl-6">
                <label class="field-label" for="email">Email Address *</label>
                <div class="form-input-icon">
                  <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                    name="email" value="{{ old('email') }}" placeholder="Enter Email">
                  <strong class="invalid-feedback validation-msg" id="email-msg"></strong>
                </div>
              </div>

              <div class="col-xl-6">
                <label class="field-label" for="phone">Phone Number *</label>
                <div class="form-input-icon">
                  <input id="phone" type="text" class="form-control @error('phone') is-invalid @enderror"
                    name="phone" value="{{ old('phone') }}" placeholder="Enter Phone Number">
                  @error('phone')
                  <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                  @enderror
                </div>
              </div>

              <div class="col-lg-12">
                <label class="field-label" for="company">Company *</label>
                <div class="form-input-icon">
                  <input id="company" type="text" class="form-control @error('company') is-invalid @enderror"
                    name="company" value="{{ old('company') }}" placeholder="Enter Company">
                  @error('company')
                  <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                  @enderror
                </div>
              </div>

              <div class="col-lg-12">
                <label class="field-label" for="description">Description of Issue *</label>
                <div class="form-input-icon">
                  <textarea id="description" class="form-control @error('description') is-invalid @enderror"
                    name="description" rows="4" placeholder="Describe your issue">{{ old('description') }}</textarea>
                  @error('description')
                  <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                  @enderror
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
                <button type="submit" class="btn-red w-100" id="submit">Submit</button>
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
<script src="{{ asset('js/jquery.validate.min.js') }}"></script>
<script>
$(document).ready(function () {

    $.validator.addMethod('strictEmail', function (value, element) {
        return this.optional(element) || /^[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,}$/.test(value);
    }, 'Please enter a valid email address.');

    $.validator.addMethod('digitsExact', function (value, element, length) {
        return this.optional(element) || (value.replace(/\D/g, '').length === length);
    }, $.validator.format('Must be exactly {0} digits.'));

    $.validator.addMethod('recaptchaRequired', function () {
        return typeof grecaptcha !== 'undefined' && grecaptcha.getResponse() !== '';
    }, 'Please verify that you are not a robot.');

    $("#ContactSupportForm").validate({
        ignore: [],

        rules: {
            name:        { required: true, maxlength: 255 },
            email:       { required: true, strictEmail: true, maxlength: 255 },
            phone:       { required: true, digitsExact: 10 },
            company:     { required: true, maxlength: 255 },
            description: { required: true, minlength: 10 },
            'g-recaptcha-response': { recaptchaRequired: true }
        },

        messages: {
            name: {
                required:  'Name is required.',
                maxlength: 'Maximum 255 characters.'
            },
            email: {
                required:    'Email is required.',
                strictEmail: 'Please enter a valid email address.',
                maxlength:   'Maximum 255 characters.'
            },
            phone: {
                required:    'Phone number is required.',
                digitsExact: 'Phone number must be exactly 10 digits.'
            },
            company: {
                required:  'Company is required.',
                maxlength: 'Maximum 255 characters.'
            },
            description: {
                required:  'Description of issue is required.',
                minlength: 'Description must be at least 10 characters.'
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
            $btn.text('Submitting…').prop('disabled', true);

            $.ajax({
                url: "{{ route('contact-support.store') }}",
                method: 'POST',
                data: new FormData(form),
                processData: false,
                contentType: false,
                success: function (res) {
                    if (res.success) {
                        form.reset();
                        $('#ContactSupportForm').validate().resetForm();
                        clearBackendErrors();
                        showFormAlert(res.message || 'Your message has been sent. We will get back to you soon.', 'success');
                        if (typeof grecaptcha !== 'undefined') grecaptcha.reset();
                    }
                },
                error: function (xhr) {
                    $btn.text('Submit').prop('disabled', false);

                    if (xhr.status === 422) {
                        const errors = xhr.responseJSON?.errors || {};
                        if (Object.keys(errors).length) {
                            hideFormAlert();
                            showBackendErrors(errors);
                        } else {
                            showFormAlert(xhr.responseJSON?.message || 'Submission failed. Please try again.', 'danger');
                        }
                    } else if (xhr.status === 429) {
                        showFormAlert(xhr.responseJSON?.message || 'Too many attempts. Please wait and try again.', 'danger');
                    } else {
                        showFormAlert('Something went wrong. Please try again.', 'danger');
                    }

                    if (typeof grecaptcha !== 'undefined') grecaptcha.reset();
                },
                complete: function () {
                    $btn.prop('disabled', false).text('Submit');
                }
            });
        }
    });

    function showBackendErrors(errors) {
        $.each(errors, function (field, messages) {
            const name    = field.replace(/\./g, '_');
            const $input  = $('#ContactSupportForm [name="' + name + '"], #ContactSupportForm [name="' + field + '"]').first();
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
        $('#ContactSupportForm .backend-error').remove();
        $('#ContactSupportForm .is-invalid').removeClass('is-invalid');
        $('#recaptcha-error').empty();
        hideFormAlert();
    }

    function hideFormAlert() {
        $('#contact-form-alert').hide().removeClass('alert alert-success alert-danger').empty();
    }

    function showFormAlert(message, type) {
        $('#contact-form-alert')
            .removeClass('alert-success alert-danger')
            .addClass('alert alert-' + type)
            .text(message)
            .show();
    }
});
</script>
@include('auth.hub.partials.hourly-modal-scripts')
@endsection
