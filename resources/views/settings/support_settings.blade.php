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
                <li><a href="{{ route('settings.support_settings') }}" class="active">Support Settings</a></li>
                <li><a href="{{ route('settings.request_training_setting') }}">Request Training
                        Settings</a></li>
                <li><a href="{{ route('settings.notice') }}">Notice Settings</a></li>
                {{-- <li><a href="{{ route('settings.msha_form_settings') }}">MSHA Form Settings</a></li> --}}
                <li><a href="{{ route('settings.manager_splash_page') }}">Manage Splash Page</a></li>
            </ul>
        </div>
        <div class="setting-middle-sec setting-account-sec mb-0">
            <form id="support_setting">
                @csrf
                <div class="form-setting">
                    <label>Support Page Image: <span class="text-danger">*</span></label>
                    <div class="companylogo-browser companylogo">
                        <!-- <label class="error" for="PFUploadPhoto">Please upload Profile photo in JPG, PNG, JPEG or SVG format only.</label> -->
                        <div class="companylogoname">
                            <!-- <div class="photo-text-cover">gujjucoders.com</div> -->
                            <div class="logouploadtext">
                                <div class="file-img-prev fileuploadimg" id="uploadzip-conv-browser"><img
                                        src="{{ $support_settings->support_image ? asset('storage/' . $support_settings->support_image) : '' }}"
                                        alt=""></div>
                            </div>
                        </div>
                        <div class="uploadOuter">
                            <div class="browserbtn-upload">
                                <div class="bro-upload-size">Recommended minimum size: 120px * 60px</div>
                                <div class="bor-up-photo-r">
                                    <span class="dragBox">
                                        <!-- <div class="uploadlogobtn"><a class="bntsize table-sm-btn big-btn whitebg" href="javascript:void(0);">Upload Logo</a></div> -->
                                        <div class="uploadfileicon"><i class="ti ti-upload"></i></div>
                                        <input type="file" accept="image/*" name="support_image"
                                            onChange="upzip_conv(event)" ondragover="support_drag()"
                                            ondrop="support_drop()" class="CompanylogofileZip" id="PFUploadPhoto" />
                                    </span>
                                </div>
                                <div class="upload-det-icon">
                                    <div class="cer-uploadicon det-trash-icon"><a href="javasctipt:void(0);"><i
                                                class="ti ti-trash"></i></a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-setting">
                    <label>Support Page Title: <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="support_page_title"
                        placeholder="Enter Support Page Title" value="{{ $support_settings->support_page_title }}" />
                </div>

                <div class="form-setting">
                    <label>Description: <span class="text-danger">*</span></label>
                    <textarea class="form-control sm-h summernote" name="support_page_description" id="summernote">{{ $support_settings->support_page_description }}</textarea>
                </div>

                <div class="form-setting">
                    <label>Support Emails: <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="support_emails" placeholder="Enter Support Emails"
                        value="{{ $support_settings->support_emails }}">
                    <p class="tab-form-title note-box">Note: These emails are used to send all the Support emails from the portal. Enter multiple email addresses separated by commas.</p>
                </div>

                <div class="form-setting">
                    <h6>Support</h6>

                    <div class="accordion accordion-flush support-acc-sec" id="support-accordion">
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#support-collapse-1" aria-expanded="false"
                                    aria-controls="support-collapse-1">Adding Variable</button>
                            </h2>
                            <div id="support-collapse-1" class="accordion-collapse collapse"
                                data-bs-parent="#support-accordion">
                                <div class="accordion-body">
                                    <div class="supportmidd-cont">
                                        <p>Using dynamic variable in your description allows you to personalize the
                                            support page. Try the following:</p>
                                        <ul>
                                            <li>[company_name] to add company name</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="edit-lear-btn-form">
                    <div class="form-setting mb-0">
                        <button type="submit" class="table-sm-btn big-btn bluebg">Save Changes</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>


@endsection
@section('script')
<script>
    $(document).ready(function() {
        $('.summernote').summernote({
            height: 300,
            callbacks: {
                onChange: function(contents, $editable) {
                    let plainText = $('<div>').html(contents).text().trim();
                    let $textarea = $('textarea[name="support_page_description"]');

                    $textarea.val(plainText === '' ? '' : contents);
                    $textarea.valid(); // This triggers highlight/unhighlight
                }
            }
        });

        $.validator.addMethod("fileSize", function(value, element, param) {
            if (element.files.length === 0) {
                return true;
            }
            let fileSize = element.files[0].size;

            if (fileSize > param) {
                $(element).val('');
                element.value = '';

                setTimeout(function($element) {
                    $('#uploadzip-conv-browser img').attr('src',
                        "{{ $support_settings->support_image ? asset('storage/' . $support_settings->support_image) : '' }}"
                    );
                    $(element).next('label.error').remove();
                    $('.companylogo').removeClass('upload-file-error');
                }, 3000);

                return false;
            }

            return true;
        }, "The image size should not be greater than 2MB.");

        $.validator.addMethod("fileType", function(value, element, allowedTypes) {
            if (!element.files || element.files.length === 0) {
                return true;
            }
            let fileName = element.files[0].name;
            let fileExtension = fileName.split('.').pop().toLowerCase();

            if (!allowedTypes.includes(fileExtension)) {
                $(element).val('');
                element.value = '';

                setTimeout(function($element) {
                    $('#uploadzip-conv-browser img').attr('src',
                        "{{ $support_settings->support_image ? asset('storage/' . $support_settings->support_image) : '' }}"
                    );
                    $(element).next('label.error').remove();
                    $('.companylogo').removeClass('upload-file-error');
                }, 3000);

                return false;
            }

            return true;
        }, "Please upload Support Page Image in JPG, PNG, JPEG or SVG format only.");

        $.validator.addMethod("summernoteRequired", function(value, element) {
            let content = $(element).summernote('code');
            let plainText = $('<div>').html(content).text().trim();
            return plainText.length > 0;
        }, "Please enter Description");

        $.validator.addMethod("multiemail", function(value, element) {
            if (this.optional(element)) return true;

            const emails = value.split(',');
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            return emails.every(function(email) {
                return emailRegex.test(email.trim());
            });
        }, "Please enter valid email addresses separated by commas");


        let validator = $("#support_setting").validate({
            ignore: ':hidden:not(.summernote),.note-editable.card-block',
            rules: {
                support_image: {
                    fileType: ["jpg", "jpeg", "png", 'svg'],
                    fileSize: 2097152 // 2MB in bytes
                },
                support_page_title: {
                    required: true,
                    maxlength: 255,
                },
                support_page_description: {
                    summernoteRequired: true,
                    maxlength: 2000
                },
                support_emails: {
                    required: true,
                    maxlength: 255,
                    multiemail: true
                },
            },
            messages: {
                support_image: {
                    fileSize: "The image size should not be greater than 2MB"
                },
                support_page_title: {
                    required: "Please enter Support Page Title",
                    maxlength: "Maximum length is 255 characters"
                },
                support_page_description: {
                    summernoteRequired: "Please enter Description",
                    maxlength: "Maximum length is 2000 characters"
                },
                support_emails: {
                    required: "Please enter Tagline",
                    maxlength: "Maximum length is 255 characters",
                    multiemail: "Please enter valid email addresses separated by commas"
                },
            },

            errorPlacement: function(error, element) {

                if (element.attr('name') === 'support_image') {
                    $('.companylogo').addClass('upload-file-error');
                    error.insertAfter(element);
                } else if (element.hasClass('summernote')) {
                    error.insertAfter(element.next('.note-editor'));
                } else {

                    error.insertAfter(element);
                }
            },
            highlight: function(element) {
                if ($(element).hasClass('summernote')) {
                    $(element).siblings('.note-editor').find('.note-editable').addClass(
                        'form-control is-invalid');
                } else {
                    $(element).addClass("is-invalid");
                }
            },
            unhighlight: function(element) {
                if ($(element).hasClass('summernote')) {
                    $(element).siblings('.note-editor').find('.note-editable').removeClass(
                        'form-control is-invalid');
                } else {
                    $(element).removeClass("is-invalid");
                }
            },
            submitHandler: function(form, event) {
                event.preventDefault();

                let url = "{{ route('settings.support_settings.update') }}";
                let method = "PUT";

                // Create FormData object
                let formData = new FormData(form);
                formData.append("_method", method);

                // Append the selected image
                let support_image = $("#PFUploadPhoto")[0].files[0];
                if (support_image) {
                    formData.append("support_image", support_image);
                }

                $.ajax({
                    url: url,
                    method: "POST",
                    data: formData,
                    processData: false, // Prevent jQuery from processing data
                    contentType: false, // Prevent jQuery from setting contentType
                    success: function(response) {
                        if (response.success) {
                            show_success(response.message);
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

        //On Image change run the validation
        $("#PFUploadPhoto").on("change", function() {
            $("#support_setting").validate().element(this);
        });
    });


    $(".det-trash-icon").click(function() {
        Swal.fire({
            title: "Are you sure?",
            text: "You want to remove Support Page Image? Once removed, it cannot be recovered.",
            icon: 'warning',
            showCancelButton: true, // Display a cancel button
            confirmButtonText: 'Delete', // Text for the confirm button
            customClass: {
                popup: 'my-custom-popup cust-pop-mess', // Custom class for the popup
                title: 'my-custom-title', // Custom class for the title
                confirmButton: 'btn btn-primary table-sm-btn big-btn redbg', // Custom class for the confirm button
                cancelButton: 'btn btn-secondary table-sm-btn big-btn blackbg', // Custom class for the cancel button
                icon: 'my-custom-icon swal2-warning'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "{{ route('settings.support_settings.delete_image') }}",
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(response) {
                        if (response.success) {
                            show_success(response.message);
                        } else {
                            show_error(response.message);
                        }
                    },
                    error: function(xhr) {
                        show_error(response.message);
                    }
                });
            }
        })
    });


    function upzip_conv(event) {
        var file = event.target.files[0];

        if (file) {
            var fileURL = URL.createObjectURL(file);
            // var preview = document.getElementById("companylogo-browser");
            var preview = document.querySelector(".fileuploadimg"); // Selects the first element with this class

            preview.classList.add("companylogoadd");

            // Clear previous content
            preview.innerHTML = "";

            // Create image element
            var previewImg = document.createElement("img");
            previewImg.setAttribute("src", fileURL);
            previewImg.classList.add("show-upload-images"); // Add class to the image



            preview.appendChild(previewImg);

            // Revoke URL after loading
            previewImg.onload = function() {
                URL.revokeObjectURL(fileURL);
            };
        }
    }

    function support_drag() {
        document.getElementById('CompanylogofileZip').parentNode.classList.add('dragging');
    }

    function support_drop() {
        document.getElementById('CompanylogofileZip').parentNode.classList.remove('dragging');
    }
</script>
@endsection
