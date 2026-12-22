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
                <li><a href="{{ route('settings.request_training_setting') }}">Request Training
                        Settings</a></li>
                <li><a href="{{ route('settings.notice') }}">Notice Settings</a></li>
                {{-- <li><a href="{{ route('settings.msha_form_settings') }}" class="active">MSHA Form Settings</a></li> --}}
                <li><a href="{{ route('settings.manager_splash_page') }}">Manage Splash Page</a></li>
            </ul>
        </div>
        <div class="setting-middle-sec setting-account-sec mb-0">
                <form id="msha_form_settings" method="POST" action="{{ route('settings.msha_form_settings.update') }}" enctype="multipart/form-data">
                @csrf
                 @method('PUT')
                <div class="form-setting">
                    <label>MSHA Form Logo: {{-- <span class="text-danger">*</span>--}}</label>
                    <div class="companylogo-browser companylogo">

                        <div class="companylogoname">
                            <div class="logouploadtext">
                                <div class="file-img-prev fileuploadimg" id="uploadzip-conv-browser"><img
                                        src="{{ $msha_form_setting?->logo ? asset('storage/' . $msha_form_setting?->logo) : '' }}"
                                        alt=""></div>
                            </div>
                        </div>
                        <div class="uploadOuter">
                            <div class="browserbtn-upload">
                                <div class="bro-upload-size">Recommended minimum size: 120px * 60px</div>
                                <div class="bor-up-photo-r">
                                    <span class="dragBox">
                                        <div class="uploadfileicon"><i class="ti ti-upload"></i></div>
                                        <input type="file" accept="image/*" name="logo"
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
                    <label>Header Title: {{--<span class="text-danger">*</span>--}}</label>
                    <input type="text" class="form-control" name="header_title"
                        placeholder="Enter header title"
                        value="{{ $msha_form_setting->header_title ?? '' }}" />
                </div>

                <div class="form-setting">
                    <label>Header Description: {{--<span class="text-danger">*</span>--}}</label>
                    <textarea class="form-control sm-h" name="header_description"  placeholder="Enter header description">{{ $msha_form_setting->header_description ?? '' }}</textarea>
                </div>

                <div class="form-setting">
                    <label>Important Note: {{--<span class="text-danger">*</span>--}}</label>
                    <textarea class="form-control sm-h" name="important_note"  placeholder="Enter important note">{{ $msha_form_setting->important_note ?? '' }}</textarea>
                </div>

                <div class="form-setting">
                    <label>Footer Title: {{--<span class="text-danger">*</span>--}}</label>
                    <input type="text" class="form-control" name="footer_title"
                        placeholder="Enter footer title"
                        value="{{ $msha_form_setting->footer_title ?? '' }}" />
                </div>

                <div class="form-setting">
                    <label>Footer Description: {{--<span class="text-danger">*</span>--}}</label>
                    <textarea class="form-control sm-h" name="footer_description"  placeholder="Enter footer description">{{ $msha_form_setting->footer_description ?? '' }}</textarea>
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
        
        /* ========== TEMPORARY: validation hidden ==========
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
                        "{{ $msha_form_setting?->logo ? asset('storage/' . $msha_form_setting?->logo) : '' }}"
                    );
                    $(element).next('label.error').remove();
                    $('.companylogo').removeClass('upload-file-error');
                }, 3000);

                return false;
            }
            return true;
        }, "The logo size should not be greater than 2MB.");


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
                        "{{ $msha_form_setting?->logo ? asset('storage/' . $msha_form_setting?->logo) : '' }}"
                    );
                    $(element).next('label.error').remove();
                    $('.companylogo').removeClass('upload-file-error');
                }, 3000);

                return false;
            }

            return true;
        }, "Please upload Support Page Image in JPG, PNG, JPEG or SVG format only.");



        let validator = $("#msha_form_settings").validate({
            rules: {
                logo: {
                    fileType: ["jpg", "jpeg", "png", 'svg'],
                    fileSize: 2097152 // 2MB in bytes
                },
                header_title: {
                    required: true,
                    maxlength: 255,
                },
                header_description: {
                    required: true,
                    maxlength: 2000
                },
                important_note: {
                    required: true,
                    maxlength: 2000
                },
                footer_title: {
                    required: true,
                    maxlength: 255,
                },
                footer_description: {
                    required: true,
                    maxlength: 255,
                },
            },
            messages: {
                logo: {
                    fileSize: "The logo size should not be greater than 2MB"
                },
                header_title: {
                    required: "Please enter Header Title",
                    maxlength: "Maximum length is 255 characters"
                },
                header_description: {
                    required: "Please enter Header Description",
                    maxlength: "Maximum length is 2000 characters"
                },
                important_note: {
                    required: "Please enter Important Note",
                    maxlength: "Maximum length is 2000 characters"
                },
                footer_title: {
                    required: "Please enter Footer Title",
                    maxlength: "Maximum length is 255 characters"
                },
                footer_description: {
                    required: "Please enter Footer Description",
                    maxlength: "Maximum length is 255 characters",
                    multiemail: "Please enter valid email addresses separated by commas"
                },
            },

            errorPlacement: function(error, element) {

                if (element.attr('name') === 'logo') {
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

                let url = "{{ route('settings.msha_form_settings.update') }}";
                let method = "PUT";

                // Create FormData object
                let formData = new FormData(form);
                formData.append("_method", method);

                // Append the selected image
                let image = $("#PFUploadPhoto")[0].files[0];
                if (image) {
                    formData.append("logo", image);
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
            $("#msha_form_settings").validate().element(this);
        });
        ========== TEMPORARY: validation hidden ========== */

        // Temporary: submit without validation
        $("#msha_form_settings").on("submit", function(event) {
            event.preventDefault();

            let url = "{{ route('settings.msha_form_settings.update') }}";
            let method = "PUT";
            let formData = new FormData(this);
            formData.append("_method", method);

            let image = $("#PFUploadPhoto")[0].files[0];
            if (image) {
                formData.append("logo", image);
            }

            $.ajax({
                url: url,
                method: "POST",
                data: formData,
                processData: false,
                contentType: false,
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
        });
    });


    $(".det-trash-icon").click(function() {
        Swal.fire({
            title: "Are you sure?",
            text: "You want to remove MSHA Form Logo? Once removed, it cannot be recovered.",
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
                    url: "{{ route('settings.msha_form_settings.delete_image') }}",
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
