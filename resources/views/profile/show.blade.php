@extends('layouts.main')
@section('content')
@section('title')
    {{ ($page_title) }}
@endsection

<div class="user-profile-sec midd-max-widht mb-0">
   <div class="profile-form-box">
      <h4>Personal Information</h4>
      <form id="profileform">
         @csrf
         <input type="hidden" name="user_id" value="{{Auth::user()->id}}">
                
         <div class="mb-3">
            <label>First Name: <span>*</span></label>
            <input type="text" name="first_name" class="form-control" placeholder="Enter First name">
         </div>

         <div class="mb-3">
            <label>Last Name: <span>*</span></label>
            <input type="text" name="last_name" class="form-control" placeholder="Enter last name">
         </div>

         <div class="mb-3">
            <label>Email: <span>*</span></label>
            <input type="email" name="email" class="form-control" placeholder="Enter email">
         </div>

         <div class="mb-3">
            <label>Phone:</label>
            <input type="text" name="phone" class="form-control" placeholder="Enter phone">
         </div>

         <div class="mb-3">
            <label>Password:</label>
            <input type="password" name="password" class="form-control" placeholder="Enter password" autocomplete="off">
         </div>

         <div class="mb-3">
            <label>Confirm Password:</label>
            <input type="password" name="password_confirmation" class="form-control"
                  placeholder="Re-enter password" autocomplete="off">
         </div>
         <input type="hidden" name="status" value="">
         <div class="col-sm-12"> 
            <div class="mb-3 cov-photo">
                  <label>Profile photo:</label>
                  <div class="up-pit-rel">
                     <div class="browser-file-bor form-input-icon browserbox bor-photobg">
                        <div class="uploadpitcicon"><i class="ti ti-photo"></i></div>
                        <div class="uploadOuter">
                              <div class="photo-text-cover">Profile Photo</div>
                              <span class="dragBox">
                                 <input type="file" accept="image/*" name="profile_photo" onChange="upzip_conv(event)" ondragover="support_drag()" ondrop="support_drop()" id="PFUploadPhoto" />
                              </span>
                        </div>
                        
                     </div>
                     <div class="photo-max-widht">
                        <div class="photoposi">
                        <div id="uploadzip-conv-browser" class="file-img-prev"><img src="" alt=""></div>
                        <div class="closephoto"><a href="javascript:void(0);"><i class="ti ti-x"></i></a></div>
                        </div>
                     </div>
                  </div>
            </div>
         </div>
         <div class="pro-submitbtn">
            <button type="submit" class="bntsize table-sm-btn big-btn bluebg">Save Changes</button>
         </div>
      </form>
   </div>
</div>


@endsection
@section('script')

<script>
    function upzip_conv(event) {
        var fileName = URL.createObjectURL(event.target.files[0]);
        var preview = document.getElementById("uploadzip-conv-browser");
        var previewImg = document.createElement("img");
        previewImg.setAttribute("src", fileName);
        preview.innerHTML = "";
        preview.appendChild(previewImg);
    }

    function support_drag() {
        document.getElementById('UploadFileZip').parentNode.className = 'draging dragBox';
    }

    function support_drop() {
        document.getElementById('UploadFileZip').parentNode.className = 'dragBox';
    }
</script>


<script>
    $(document).ready(function() {
        $(".bor-photobg").click(function() {
            if ($("#uploadzip-conv-browser img").length === 0) {
                $("#UploadFileZip").click(); // Trigger file input if no image is present
            } else {
                $(".photoposi").fadeIn(500); // Show div if image exists
            }
        });

        $(".closephoto a").click(function() {
            let user_id = $('input[name="user_id"]').val();
            if(user_id == ""){
                $(".photoposi").fadeOut(500, function() {
                    $('#uploadzip-conv-browser img').attr('src', "");
                    $("#UploadFileZip").click();
                    $(".photoposi").fadeIn(500);
                });
            }
            else{
                $.get('{{ route('profile.edit', ':id') }}'.replace(':id', user_id), function(profile) {
                    if(profile.profile_path){
                        Swal.fire({ 
                            title: "Are you sure?",
                            text: "You want to remove this Profile Photo? Once removed, it cannot be recovered.",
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
                                    url: "{{ route('profile.deleteimage') }}", 
                                    type: "POST",
                                    data: {
                                        user_id: profile.id, 
                                        _token: "{{ csrf_token() }}" 
                                    },
                                    success: function(response) {
                                        if (response.success) {
                                            $(".photoposi").fadeOut(500, function() {
                                                $('#uploadzip-conv-browser img').attr('src', "");
                                                $("#UploadFileZip").click();
                                                $(".photoposi").fadeIn(500);
                                            });
                                            show_success(response.message);
                                            location.reload();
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
                    }else{
                        $(".photoposi").fadeOut(500, function() {
                            $('#uploadzip-conv-browser img').attr('src', "");
                            $("#UploadFileZip").click();
                            $(".photoposi").fadeIn(500);
                            location.reload();
                        });
                    }
                });
            }
        });

        $("#UploadFileZip").change(function(event) {
            var file = event.target.files[0];
            if (file) {
                var fileName = URL.createObjectURL(file);
                var preview = $("#uploadzip-conv-browser");
                preview.html(`<img src="${fileName}" style="max-width:100%; max-height:200px; object-fit: cover;" />`);
                $(".photoposi").fadeIn(500);
            }
        });
    });
</script>

<script>
 $(document).ready(function() {
      profileshow();
      let maxSizes = {
         file: {{ config('custom.max_scorm_file_size') * 1024 * 1024 }},
         profile_photo: {{ config('custom.max_image_size') * 1024 * 1024 }},
         profile_type : @json(config('custom.image_types')),
      };
   
         $.validator.addMethod("strictEmail", function(value, element) {
            return this.optional(element) || /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/.test(value);
        }, "Please enter a valid Email");

        $.validator.addMethod("passwordStrength", function(value, element) {
            if (value === "") {
                return true; 
            }

            if (value.length < 8 || value.length > 16 || !/[A-Z]/.test(value) || !/\d/.test(value) || !/[^A-Za-z\d@]/.test(value) || /@/.test(value)) {
                return false; 
            }

            return true;
        }, "Password must be 8-16 characters long, have at least one uppercase letter, one number, one special character, and must not contain '@'.");

        $.validator.addMethod("filesize", function(value, el, max) {
            return !el.files.length || el.files[0].size <= max;
        }, function(params, el) {

            let fieldLabel = toCamelCase(el.name);
            return "Upload  " + fieldLabel.trim() + " with a maximum size of " + Math.round(
                params / (1024 * 1024)) + " MB.";
        });

        $.validator.addMethod("fileType", function(value, el, types) {
            if (!el.files.length) return true; // No file selected
            let ext = el.files[0].name.split('.').pop().toLowerCase();
            return types.includes(ext);
        }, function(types, el) {
            let fieldLabel = toCamelCase(el.name);
            return "Please upload " + fieldLabel.trim() + " in " + types.join(", ")
                .toUpperCase() + " format only.";
        });

         let validator = $("#profileform").validate({
            rules: {
                  first_name: {
                     required: true,
                     maxlength: 255
                  },
                  last_name: {
                     required: true,
                     maxlength: 255
                  },
                  email: {
                     required: true,
                     strictEmail: true, 
                     remote: {
                        url: "{{ route('check-email') }}",
                        type: "POST",
                        data: {
                              email: function() {
                                 return $("#profileform input[name=email]").val();
                              },
                              user_id: function() {
                                 return $("#profileform input[name=user_id]").val();
                              },
                              _token: "{{ csrf_token() }}"
                        }
                     },
                     maxlength: 255
                  },
                  phone: {
                     maxlength: 255
                  },
                  password: {
                     required: function() {
                        return $("#profileform input[name=user_id]").val() === "";
                     },
                     passwordStrength: true,
                     // remote: {
                     //     url: "{{ route('check-old-password') }}",  
                     //     type: "POST",
                     //     data: {
                     //         password: function() {
                     //             return $("#profileform input[name=password]").val();
                     //         },
                     //         user_id: function() {
                     //             return $("#profileform input[name=user_id]").val();
                     //         },
                     //         _token: "{{ csrf_token() }}"
                     //     }
                     // }
                  },
                  password_confirmation: {
                     equalTo: "#profileform input[name=password]"
                  },
                  profile_photo: {
                     fileType: maxSizes.profile_type, 
                     filesize: maxSizes.profile_photo
                  }
            },
            messages: {
                  first_name: {
                     required: "The First Name field is required",
                     maxlength: "Maximum length is 255 characters"
                  },
                  last_name: {
                     required: "The Last Name field is required",
                     maxlength: "Maximum length is 255 characters"
                  },
                  email: {
                     required: "The Email field is required",
                     strictEmail: "Please enter a valid Email",
                     remote: "Email is already taken",
                     maxlength: "Maximum length is 255 characters"
                  },
                  phone: {
                     maxlength: "Maximum length is 255 characters"
                  },
                  password: {
                     required: "The Password field is required",
                  },
                  password_confirmation: {
                     equalTo: "Passwords do not match"
                  },
                  profile_photo: {
                     fileSize: "The image size should not be greater than 2MB"
                  }
            },
               
            errorPlacement: function(error, element) {
               error.insertAfter(element);
            },
            highlight: function(element) {
               $(element).addClass("is-invalid");
            },
            unhighlight: function(element) {
               $(element).removeClass("is-invalid");
            },
            submitHandler: function(form, event) {
               event.preventDefault();

               let user_id = $("#profileform input[name=user_id]").val();
               let url = user_id ? "{{ route('profile.update', ['profile' => ':id']) }}".replace(':id', user_id) : "{{ route('profile.store') }}";
               let method = user_id ? "PUT" : "POST";

               // Create FormData object
               let formData = new FormData(form);
               formData.append("_method", method);

               // Append the selected image
               let profilePhoto = $("#PFUploadPhoto")[0].files[0];
               if (profilePhoto) {
                  formData.append("profile_photo", profilePhoto);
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
                           profileshow();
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
         // $("#PFUploadPhoto").on("change", function () {
         //    $("#profileform").validate().element(this);
         //    $('.closephoto').show();
         // });

         $("#PFUploadPhoto").change(function() {
            if ($("#profileform").validate().element(this)) showPreview(this);
            else resetPreview();
         });

        function showPreview(input) {
            let reader = new FileReader();
            reader.onload = e => $("#uploadzip-conv-browser img").attr("src", e.target.result).show();
            reader.readAsDataURL(input.files[0]);
            $(".closephoto").show();
         }

        function resetPreview() {
            $("#uploadzip-conv-browser img").attr("src", "").hide();
            // $("#cover_image").val("");
            $(".closephoto").hide();
         } 
        
         function profileshow() {
            let user_id = $('input[name="user_id"]').val();
            $.get('{{ route('profile.edit', ':id')}}'.replace(':id', user_id), function(profile) {
               // console.log(profile.first_name);
               $('input[name="first_name"]').val(profile.first_name);
               $('input[name="last_name"]').val(profile.last_name);
               $('input[name="email"]').val(profile.email);
               $('input[name="phone"]').val(profile.phone);
               $('input[name="status"]').val(profile.status);
               $('#PFUploadPhoto').val(''); 
               if (profile.profile_path) {
                  profileImagePath = "{{ asset('storage') }}/" + profile.profile_path;
                  $('.closephoto').show();
               } else {
                  profileImagePath = "https://ui-avatars.com/api/?background=random&rounded=true&name=" + profile.name;
                  $('.closephoto').hide();
               }
               $('#uploadzip-conv-browser img').attr('src', profileImagePath); 
                     
         });
      }
   });
</script>

@endsection
