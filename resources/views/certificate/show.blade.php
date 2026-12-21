<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <meta name="description" content="">
      <meta name="author" content="">
      <link rel="shortcut icon" href="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}">
      <title>{{ get_general_settings()->company_name }} - {{ get_general_settings()->tagline }}</title>
      <link href="{{ asset('css/bootstrap.css') }}" rel="stylesheet">
      <link href="{{ asset('css/color-theme.css') }}" rel="stylesheet">
      <link href="{{ asset('css/new-common.css') }}" rel="stylesheet">
      <link href="{{ asset('css/certificate.css') }}" rel="stylesheet" />
      <link href="{{ asset('css/toastify.css') }}" rel="stylesheet">
   </head>
   <body>
   <form id="certificateForm" method="POST" action="{{ route('certificate.update', $certificateSettings->id) }}" enctype="multipart/form-data">
      @csrf
      <div class="dash certificate-wrapper">
         <!-- Side bar Start -->
         <div class="dash-nav">
            <div class="leftsecpos">
               <div class="left-top-sec mb-3">
                  <div class="account-info">
                     <div class="account-holder">
                        <a href="javascript:void(0);"><img src="{{ getCompanylogo(get_general_settings()->company_logo) ?? asset('images/logo.svg') }}" alt=""></a>
                     </div>
                  </div>
                  <div class="left-navbar">
                     <div class="savecancel-btn">
                        <button type="submit" class="bntsize table-sm-btn big-btn greenbg">Save</button>   
                        <a class="bntsize table-sm-btn big-btn redbg" href="{{ request('redirect') ?? route('settings.index') }}">Cancel</a>
                     </div>
                     <div class="general-info-sec">
                        <div class="cert-info-list">
                           <h6>General</h6>
                           <ul>
                              <li>
                                 <div class="cert-listbox">
                                    <div class="cer-list-flex">
                                       <div class="cer-list-title">Custom Logo</div>
                                       <div class="btnlist-switch1">
                                          <button type="button" name="switch1" class="btn-SwitchOnOff btn-switch-toggle switch1 {{ $certificateSettings->custom_logo == 1 ? 'active' : '' }}" data-toggle="button" aria-pressed="true" autocomplete="off">
                                             <div class="handle"></div>
                                          </button>
                                          <input type="hidden" name="switch1_state" value="{{ $certificateSettings->custom_logo ?? asset(Config::get('custom.no_data_image')) }}">
                                       </div>
                                    </div>
                                 </div>
                              </li>
                              <li>
                                 <div class="browser-file-bor form-input-icon browserbox cert-upload-logo" style="{{ $certificateSettings->custom_logo == 1 ? 'display:block;' : 'display:none;' }}">
                                    <div class="uploadOuter">
                                       <div class="logouploadtext position-relative">
                                          <!-- <div class="photo-text-cover">No image currently uploaded</div> -->
                                          <div class="upload-det-icon">
                                             <div class="cer-uploadicon"><i class="ti ti-upload"></i></div>
                                          </div>
                                          <span class="dragBox">
                                             <input type="file" name="custom_logo" onChange="upzip_conv(event)" ondragover="support_drag()" ondrop="support_drop()" id="UploadlogofileZip" accept="image/*" />
                                          </span>
                                          <div id="logoupload-browser" class="file-img-prev"><img src="{{ $certificateSettings->custom_logo_path ? asset('storage/'.$certificateSettings->custom_logo_path) : asset('images/upload-img-1.jpg') }}" alt=""></div>
                                       </div>
                                       <div class="upload-det-icon mx-auto">
                                          <div class="cer-uploadicon det-trash-icon"><a href="javasctipt:void(0);" id="delete_image"><i class="ti ti-trash"></i></a></div>
                                       </div>
                                    </div>
                                 </div>
                                 @error('custom_logo')
                                 <div class="text-danger mt-2">{{ $message }}</div>
                                 @enderror
                              </li>
                              <li>
                                 <div class="cert-listbox">
                                    <div class="cer-list-flex">
                                       <div class="cer-list-title">Company Name</div>
                                       <div class="btnlist-switch2">
                                          <button type="button" name="switch2" class="btn-SwitchOnOff btn-switch-toggle switch2 {{ $certificateSettings->company_name == 1 ? 'active' : '' }}" data-toggle="button" aria-pressed="true" autocomplete="off">
                                             <div class="handle"></div>
                                          </button>
                                          <input type="hidden" name="switch2_state" value="{{ $certificateSettings->company_name ?? '' }}">
                                       </div>
                                    </div>
                                 </div>
                              </li>
                           </ul>
                        </div>
                        <div class="cert-info-list">
                           <h6>Learner Information</h6>
                           <ul>
                              <li>
                                 <div class="cert-listbox">
                                    <div class="cer-list-flex">
                                       <div class="cer-list-title">Duration</div>
                                       <div class="btnlist-switch3">
                                          <button type="button" name="switch3" class="btn-SwitchOnOff btn-switch-toggle switch3 {{ $certificateSettings->duration == 1 ? 'active' : '' }}" data-toggle="button" aria-pressed="true" autocomplete="off">
                                             <div class="handle"></div>
                                          </button>
                                          <input type="hidden" name="switch3_state" value="{{ $certificateSettings->duration ?? '' }}">
                                       </div>
                                    </div>
                                    <div class="cer-left-sm-cont">Time duration the learner took to finish the course</div>
                                 </div>
                              </li>
                              <li>
                                 <div class="cert-listbox">
                                    <div class="cer-list-flex">
                                       <div class="cer-list-title">Quiz Score</div>
                                       <div class="btnlist-switch4">
                                          <button type="button" name="switch4" class="btn-SwitchOnOff btn-switch-toggle switch4 {{ $certificateSettings->quiz_score == 1 ? 'active' : '' }}" data-toggle="button" aria-pressed="true" autocomplete="off">
                                             <div class="handle"></div>
                                          </button>
                                          <input type="hidden" name="switch4_state" value="{{ $certificateSettings->quiz_score ?? '' }}">
                                       </div>
                                    </div>
                                    <div class="cer-left-sm-cont">The quiz score the learner received in the course</div>
                                    <div class="cert-note" id="learning_path_note" style="display:none;"><i class="ti ti-info-circle"></i> This field will not show up on the Learning Path certificates</div>
                                 </div>
                              </li>
                              <li>
                                 <div class="cert-listbox">
                                    <div class="cer-list-flex">
                                       <div class="cer-list-title">Start Date</div>
                                       <div class="btnlist-switch5">
                                          <button type="button" name="switch5" class="btn-SwitchOnOff btn-switch-toggle switch5 {{ $certificateSettings->start_date == 1 ? 'active' : '' }}" data-toggle="button" aria-pressed="true" autocomplete="off">
                                             <div class="handle"></div>
                                          </button>
                                          <input type="hidden" name="switch5_state" value="{{ $certificateSettings->start_date ?? '' }}">
                                       </div>
                                    </div>
                                    <div class="cer-left-sm-cont">The date the learner started the course</div>
                                 </div>
                              </li>
                              <li>
                                 <div class="cert-listbox">
                                    <div class="cer-list-flex">
                                       <div class="cer-list-title">Expire Date</div>
                                       <div class="btnlist-switch6">
                                          <button type="button" name="switch6" class="btn-SwitchOnOff btn-switch-toggle switch6 {{ $certificateSettings->expire_date == 1 ? 'active' : '' }}" data-toggle="button" aria-pressed="true" autocomplete="off">
                                             <div class="handle"></div>
                                          </button>
                                          <input type="hidden" name="switch6_state" value="{{ $certificateSettings->expire_date ?? '' }}">
                                       </div>
                                    </div>
                                    <div class="cer-left-sm-cont">The date the certificate Expires</div>
                                    <div class="cert-note" id="learning_path_expire_date" style="display:none;"><i class="ti ti-info-circle"></i> This field will not show up on the Learning Path certificates</div>
                                 </div>
                              </li>
                           </ul>
                        </div>

                     </div>


                  </div>
               </div>
               
            </div>
            
         </div>
         <!-- Side bar End -->
         @php
            $redirect = request()->query('redirect') ?? url()->current();
         @endphp

         <div class="dash-app">
            <div class="dass-midd-padd p-0">
               <div class="cert-midd-sec">
               <div class="cert-topbar">
                  <div class="cert-topbar-flex cart-leftbar">
                     <div class="cert-back-arrow"><a href="{{ request('redirect') ?? route('settings.index') }}"><i class="ti ti-chevron-left"></i></a></div>
                     <div class="cert-dropdown">
                        <button type="button" class="cert-sel-title">{{ $certificateSettings->certificate_name }} <i class="ti ti-chevron-down"></i></button>
                        <div class="dropdown-cert-title">
                           @foreach($all_certificates as $certificate)
                              <a href="{{ route('certificate.edit', $certificate->id)}}?redirect={{ $redirect }}"><span>{{ $certificate->certificate_name }}</span>
                                 @if($certificate->set_as_default == 1)
                                    <i class="ti ti-check"></i>
                                 @endif
                              </a>
                           @endforeach
                           <!-- <a href="javascript:void(0)"><span>New certificate</span> <i class="ti ti-check"></i></a> -->
                        </div>
                     </div>
                     <div class="cert-edit-icon"><a href="javascript:void(0);"><i class="ti ti-edit"></i></a>
                        <div class="cert-edit-dropdown-list">
                           <ul>
                              <li><a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#RenameCertificatepopup"><i class="ti ti-pencil-plus"></i> Rename Certificate</a></li>
                              <li><a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#DeleteCertificatepopup"><i class="ti ti-trash"></i> Delete Certificate</a></li>
                           </ul>
                        </div>
                     
                     </div>

                  </div>

                  <div class="cert-topbar-flex cart-rightbar">
                     @if($certificateSettings->set_as_default != 1)
                        <div class="cert-default-link"><a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#ChangeCertiModal"><i class="ti ti-check"></i> Set as Default</a></div>
                     @endif
                     <div class="cert-create-btn"><a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#CreateNewModal">Create New</a></div>
                  </div>

               </div>
               </div>
            </div>

            <!-- Main Content -->
            <div class="fram-midd-sec">
               {{-- <div class="certi-fram-border"> --}}
                   <div class="certi-fram-border">
                  <div class="certi-fram-whitebg">
                     <div class="ceti-mid-part">
                        <div class="certificate-logo" id="anotherpreview"><img src="{{ $certificateSettings->custom_logo_path ? asset('storage/'.$certificateSettings->custom_logo_path) : asset('images/certificate-img.png') }}" alt=""></div>
                        <div class="certificate-completion" id="certificate-completion-course">Certificate of Completion</div>
                        <div class="certificate-completion" id="certificate-learning-path" style="display:none;">Certificate of Learning Path Completion</div>
                        <div class="certificate-main-title"><span>Course Title Here</span></div>
                        <div class="certificate-name">Firstname Lastname</div>
                        <div class="certificate-date">
                           <div class="certificate-first-date" style="{{ $certificateSettings->start_date == 1 ? 'display:block;' : 'display:none;' }}">March 17, 2025 -</div>
                           <div class="certificate-last-date">March 24, 2025</div>   
                        </div>
                        <div class="duration-score-sec">
                           <div class="certificate-expire-date" style="{{ $certificateSettings->expire_date == 1 ? 'display:block;' : 'display:none;' }}"><strong>Expire Date:</strong> <span>March 24, 2025</span></div>
                           <div class="certificate-duration" style="{{ $certificateSettings->duration == 1 ? 'display:block;' : 'display:none;' }}"><strong>Duration:</strong> <span>00:42:24</span></div>
                           <div class="certificate-score" style="{{ $certificateSettings->quiz_score == 1 ? 'display:block;' : 'display:none;' }}"><strong>Score:</strong> <span>80%</span></div>   
                        </div>
                        <div class="certificate-company-name" style="{{ $certificateSettings->company_name == 1 ? 'display:block;' : 'display:none;' }}">{{ $generalSettings->certificate_company_name }}</div>
                     </div>
                  </div>
               </div>

               <div class="cour-path-sec">
                  <h6>View :</h6>
                  <a href="javascript:void(0);" id="course" class="active"><i class="ti ti-book"></i> Course</a>
                  <a href="javascript:void(0);" id="learning_path"><i class="ti ti-route"></i> Learning Path</a>
               </div>

            </div>
            <!-- End Main Content -->

            
         </div>
      </div>
   </form>


      <div class="modal fade change-Certificate-popup" id="ChangeCertiModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="ChangeCertiModalLabel" aria-hidden="true">
         <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
               <div class="modal-header">
                  <h5 class="modal-title" id="ChangeCertiModalLabel">Change Default Certificate</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
               </div>
               <div class="modal-body">
                  <div class="pop-cont-midd">
                     <p>Please confirm that you want to use this custom certificate as the default.</p>
                     <p>New courses and learning paths will use this certificate by default if certificate download is enabled.</p>
                  </div>
               </div>
               <div class="modal-footer">
                  <button type="button" class="bntsize table-sm-btn big-btn redbg" data-bs-dismiss="modal">Cancel</button>    
                  <button type="submit" class="bntsize table-sm-btn big-btn blackbg" id="set_default_certificate">Confirm</button>
               </div>
            </div>
         </div>
      </div>

      <div class="modal fade change-Certificate-popup" id="CreateNewModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="CreateNewModalLabel" aria-hidden="true">
         <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
               <div class="modal-header">
                  <h5 class="modal-title" id="CreateNewModalLabel">Certificate Name</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
               </div>
               <div class="modal-body">
                  <div class="pop-cont-midd">
                     <div class="cert-name-input mb-2">
                        <label>Assign a name to this certificate</label>
                        <input type="text" class="form-control" name="certificate_name" placeholder="Certificate Name">
                     </div>
                  </div>
               </div>
               <div class="modal-footer">
                  <button type="button" class="bntsize table-sm-btn big-btn redbg" data-bs-dismiss="modal">Cancel</button>    
                  <button type="submit" class="bntsize table-sm-btn big-btn blackbg" id="save_new_certificate">Save</button>
               </div>
            </div>
         </div>
      </div>

      <div class="modal fade change-Certificate-popup" id="RenameCertificatepopup" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="RenameCertificateModalLabel" aria-hidden="true">
         <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
               <div class="modal-header">
                  <h5 class="modal-title" id="RenameCertificateModalLabel">Certificate Name</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
               </div>
               <div class="modal-body">
                  <div class="pop-cont-midd">
                     <div class="cert-name-input mb-2">
                        <label>Assign a name to this certificate</label>
                        <input type="text" name="certificate_rename" class="form-control" placeholder="Certificate Name" value="{{ $certificateSettings->certificate_name }}">
                     </div>
                  </div>
               </div>
               <div class="modal-footer">
                  <button type="button" class="bntsize table-sm-btn big-btn redbg" data-bs-dismiss="modal">Cancel</button>    
                  <button type="submit" class="bntsize table-sm-btn big-btn blackbg" id="rename_certificate">Save</button>
               </div>
            </div>
         </div>
      </div>

      <div class="modal fade change-Certificate-popup" id="DeleteCertificatepopup" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="DeleteCertificateModalLabel" aria-hidden="true">
         <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
               <div class="modal-header">
                  <h5 class="modal-title" id="DeleteCertificateModalLabel">Delete Certificate</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
               </div>
               <div class="modal-body">
                  <div class="pop-cont-midd">
                     @if($certificateSettings->set_as_default == 1)
                        <p>This certificate is set as default. Please change the default certificate before deleting.</p>
                     @else
                        <p>Are you sure you want to delete "{{ $certificateSettings->certificate_name }}"? You won't be able to undo this.</p>
                        <ul>
                           <li>There is 1 course using this template.</li>
                           <li>Upon deleting, these items will automatically use the Standard Certificate</li>
                        </ul>
                     @endif
                  </div>
               </div>
               <div class="modal-footer">
                  <button type="button" class="bntsize table-sm-btn big-btn redbg" data-bs-dismiss="modal">Cancel</button> 
                  @if($certificateSettings->set_as_default != 1)   
                  <button type="submit" class="bntsize table-sm-btn big-btn blackbg" id="delete_certficate">Delete</button>
                  @endif
               </div>
            </div>
         </div>
      </div>

      <div id="screenLoader"
        style="
        display: none;
        position: fixed;
        z-index: 9999;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(255, 255, 255, 0.8) url({{ asset('images/loader.gif') }}) no-repeat center center;
        background-size: 80px 80px;">
      </div>



      
     
     <script src="{{ asset('js/jquery.min.js') }}"></script>
     <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
      <script src="{{ asset('js/sweetalert2@11.js') }}"></script>
     
   
   <script>
      const primaryColor = getComputedStyle(document.documentElement).getPropertyValue('--primary-color').trim();
   </script>
    @include('layouts.partials.flash-messages')

<script>
   for (let i = 1; i <= 6; i++) {
      $(`.btnlist-switch${i} button`).click(function() {
         $(`button.switch${i}`).toggleClass("active");
      });
   }
</script>

<script>
   $(".btnlist-switch1 button").on("click", function () {
      const $btn = $(this);
      setTimeout(() => {
         if ($btn.hasClass("active")) {
            $(".cert-upload-logo").slideDown();
            $('input[name="switch1_state"]').val('1');
         }
         else
         {
            // $("#image-container1").empty();
            // var preview = document.getElementById("logoupload-browser");
            // preview.innerHTML = "";
            $('#UploadlogofileZip').val('');
            $('#logoupload-browser').html('<img src="{{ asset('images/upload-img-1.jpg') }}" alt="">');
            $(".cert-upload-logo").slideUp();
            // var anotherpreview = document.getElementById("anotherpreview");
            // anotherpreview.innerHTML = "";
            const imagePath = "{{ asset('images/certificate-img.png') }}";
            const previewImg = document.createElement("img");
            previewImg.src = imagePath;
            previewImg.alt = "Certificate Image";

            const anotherpreview = document.getElementById("anotherpreview");
            anotherpreview.innerHTML = ""; // Clear existing content
            anotherpreview.appendChild(previewImg);
            $('input[name="switch1_state"]').val('0');
         }
      }, 50); 
   });

   $(".btnlist-switch2 button").on("click", function () {
      const $btn = $(this);
      setTimeout(() => {
         if ($btn.hasClass("active")) {
            $(".certificate-company-name").show();
            $('input[name="switch2_state"]').val('1');
         }
         else
         {
           $(".certificate-company-name").hide();
           $('input[name="switch2_state"]').val('0');
         }
      }, 50); 
   });

   $(".btnlist-switch3 button").on("click", function () {
      const $btn = $(this);
      setTimeout(() => {
         if ($btn.hasClass("active")) {
            $(".certificate-duration").show();
            $('input[name="switch3_state"]').val('1');
         }
         else
         {
           $(".certificate-duration").hide();
           $('input[name="switch3_state"]').val('0');
         }
      }, 50); 
   });

   $(".btnlist-switch4 button").on("click", function () {
      const $btn = $(this);
      setTimeout(() => {
         if ($btn.hasClass("active")) {
            $(".certificate-score").show();
            if ($("#learning_path").hasClass("active")) {
               $(".certificate-score").hide();
            }
            $('input[name="switch4_state"]').val('1');
         }
         else
         {
           $(".certificate-score").hide();
           $('input[name="switch4_state"]').val('0');
         }
      }, 50); 
   });

   $(".btnlist-switch5 button").on("click", function () {
      const $btn = $(this);
      setTimeout(() => {
         if ($btn.hasClass("active")) {
            $(".certificate-first-date").show();
            $('input[name="switch5_state"]').val('1');
         }
         else
         {
           $(".certificate-first-date").hide();
           $('input[name="switch5_state"]').val('0');
         }
      }, 50); 
   });

   $(".btnlist-switch6 button").on("click", function () {
      const $btn = $(this);
      setTimeout(() => {
         if ($btn.hasClass("active")) {
            $(".certificate-expire-date").show();
            if ($("#learning_path").hasClass("active")) {
               $(".certificate-expire-date").hide();
            }
            $('input[name="switch6_state"]').val('1');
         }
         else
         {
           $(".certificate-expire-date").hide();
           $('input[name="switch6_state"]').val('0');
         }
      }, 50); 
   });

   // $(document).ready(function () {
   //    if($(".btnlist-switch1 button").hasClass("active")) {
   //       $(".cert-upload-logo").slideDown();
   //    }
   //    else{
   //       //Code as else section from switch1 
   //       $(".cert-upload-logo").slideUp();
   //    }

   //    if($(".btnlist-switch2 button").hasClass("active")) {
   //       $(".certificate-company-name").show();
   //    }
   //    else{
   //       $(".certificate-company-name").hide();
   //    }

   //    if($(".btnlist-switch3 button").hasClass("active")) {
   //       $(".certificate-duration").show();
   //    }
   //    else{
   //       $(".certificate-duration").hide();
   //    }

   //    if($(".btnlist-switch4 button").hasClass("active")) {
   //       $(".certificate-score").show();
   //    }
   //    else{
   //       $(".certificate-score").hide();
   //    }

   //    if($(".btnlist-switch5 button").hasClass("active")) {
   //       $(".certificate-first-date").show();
   //    }
   //    else{
   //       $(".certificate-first-date").hide();
   //    }
   // });

   $("#learning_path").on("click", function () {
      const $this = $(this);
      $this.addClass('active');
      $("#course").removeClass('active');

      $("#certificate-completion-course").hide();
      $(".certificate-score").hide();
      $("#certificate-learning-path").show();
      $("#learning_path_note").show();
      $(".certificate-expire-date").hide();
      $("#learning_path_expire_date").show();
   });

   $("#course").on("click", function(){
      const $this = $(this);
      $this.addClass('active');
      $("#learning_path").removeClass('active');
      $("#certificate-learning-path").hide();
      $("#certificate-completion-course").show();
      if($(".btnlist-switch4 button").hasClass("active")) {
         $(".certificate-score").show();
      }else{
         $(".certificate-score").hide();
      }
      $("#learning_path_note").hide();
      $("#learning_path_expire_date").hide();
      if($(".btnlist-switch6 button").hasClass("active")) {
         $(".certificate-expire-date").show();
      }else{
         $(".certificate-expire-date").hide();
      }
   });

</script>

<script>
$("#save_new_certificate").on("click", function() {
   var input = $("[name='certificate_name']");
   var value = input.val().trim();
   $(".certificate-name-error").remove();
   if(value.length === 0)
   {
      event.preventDefault();
      var errorHtml = '<div class="text-danger certificate-name-error">This field is required</div>';
      input.after(errorHtml);
   }
   else
   {
      $("#screenLoader").show();
      $.ajax({
         url: "{{ route('certificate.store') }}",
         method: 'POST',
         data: {
            _token: '{{ csrf_token() }}',
            certificate_name: value,
         },
         success: function(response) {
            if (response.success) {
               show_success(response.message);
               setTimeout(function() {
                  $("#screenLoader").hide();
               }, 3499);
               setTimeout(function() {
                  const redirect = encodeURIComponent("{{ request()->query('redirect') ?? url()->current() }}");
                  window.location.href = "{{ route('certificate.edit', ':id') }}".replace(':id', response.id) +'?redirect='+ redirect;
               }, 3500);
            }
         },
         error: function() {
            $("#screenLoader").hide();
            console.error('Error occurred while storing certificate.');
         }
      });
   }
});
var input = $("[name='certificate_name']");
input.on("keyup", function(){
   $(".certificate-name-error").remove();
});
</script>

<script>
$("#rename_certificate").on("click", function() {
   var input = $("[name='certificate_rename']");
    var value = input.val().trim();
   $(".certificate-rename-error").remove();
   if(value.length === 0)
   {
      event.preventDefault();
      var errorHtml = '<div class="text-danger certificate-rename-error">This field is required</div>';
      input.after(errorHtml);
   }
   else
   {
      $("#screenLoader").show();
      $.ajax({
         url: "{{ route('certificate.rename', ':id') }}".replace(':id', {{ $certificateSettings->id }}),
         method: 'POST',
         data: {
            _token: '{{ csrf_token() }}',
            certificate_rename: value,
         },
         success: function(response) {
            if (response.success) {
               show_success(response.message);
               setTimeout(function() {
                  $("#screenLoader").hide();
               }, 3499);
               setTimeout(function() {
                  const redirect = encodeURIComponent("{{ request()->query('redirect') ?? url()->current() }}");
                  window.location.href = "{{ route('certificate.edit', ':id') }}".replace(':id', response.id) +'?redirect='+ redirect;
               }, 3500);
            }
         },
         error: function() {
            $("#screenLoader").hide();
            console.error('Error occurred while renaming certificate.');
         }
      });
   }
});
</script>

<script>
$("#delete_certficate").on("click", function() {
   $("#screenLoader").show();
   $.ajax({
      url: "{{ route('certificate.delete', ':id') }}".replace(':id', {{ $certificateSettings->id }}),
      method: 'POST',
      data: {
         _token: '{{ csrf_token() }}',
      },
      success: function(response) {
         if (response.success) {
            show_success(response.message);
            setTimeout(function() {
               $("#screenLoader").hide();
            }, 3499);
            setTimeout(function() {
               window.location.href = "{{ route('certificate.edit', ':id') }}".replace(':id', response.id);
            }, 3500);
         }
      },
      error: function() {
         $("#screenLoader").hide();
         console.error('Error occurred while deleting.');
      }
   });
});
</script>

<script>
$("#set_default_certificate").on("click", function() {
   $("#screenLoader").show();
   $.ajax({
      url: "{{ route('certificate.set_default', ':id') }}".replace(':id', {{ $certificateSettings->id }}),
      method: 'POST',
      data: {
         _token: '{{ csrf_token() }}',
      }, 
      success: function(response) {
         if (response.success) {
            show_success(response.message);
            setTimeout(function() {
               $("#screenLoader").hide();
            }, 3499);
            setTimeout(function() {
               window.location.href = "{{ route('certificate.edit', ':id') }}".replace(':id', response.id);
            }, 3500);
         }
      },
      error: function() {
         $("#screenLoader").hide();
         console.error('Error occurred while setting default.');
      }  
   });
});

$("#delete_image").on("click", function () {
   $('#UploadlogofileZip').val('');
   $('#logoupload-browser').html('<img src="{{ asset('images/upload-img-1.jpg') }}" alt="">');
   $(".cert-upload-logo").slideUp();
   // var anotherpreview = document.getElementById("anotherpreview");
   // anotherpreview.innerHTML = "";
   const imagePath = "{{ asset('images/certificate-img.png') }}";
   const previewImg = document.createElement("img");
   previewImg.src = imagePath;
   previewImg.alt = "Certificate Image";

   const anotherpreview = document.getElementById("anotherpreview");
   anotherpreview.innerHTML = ""; // Clear existing content
   anotherpreview.appendChild(previewImg);
   $('.switch1').removeClass('active');
   $('input[name="switch1_state"]').val('0');
});
</script>
<script>
    function upzip_conv(event) {
        var fileName = URL.createObjectURL(event.target.files[0]);
        var preview = document.getElementById("logoupload-browser");
        var previewImg = document.createElement("img");
        previewImg.setAttribute("src", fileName);
        preview.innerHTML = "";
        preview.appendChild(previewImg);
        var anotherpreview = document.getElementById("anotherpreview");
        anotherpreview.innerHTML = "";
        anotherpreview.appendChild(previewImg.cloneNode(true));
    }

    function support_drag() {
        document.getElementById('UploadlogofileZip').parentNode.className = 'draging dragBox';
    }

    function support_drop() {
        document.getElementById('UploadlogofileZip').parentNode.className = 'dragBox';
    }
</script>

<script>
   $(document).ready(function() {
    $('.cert-sel-title').click(function() {
        $('.dropdown-cert-title').toggle();
    });

    $(document).click(function(event) {
        if (!$(event.target).closest('.cert-dropdown').length) {
            $('.dropdown-cert-title').hide();
        }
    });

    $('.dropdown-cert-title a').click(function() {
        var selectedLanguage = $(this).html();
        $('.cert-sel-title').html(selectedLanguage + ' <i class="ti ti-chevron-down"></i>');
        $('.dropdown-cert-title').hide();
    });
});

$("button.cert-sel-title").click(function(){
    $(".cert-dropdown").toggleClass("language-arrow");
 });

 $(".dropdown-cert-title").click(function(){
    $(".cert-dropdown").toggleClass("language-arrow");
 });

</script>

<script>
    $(document).ready(function() {
        $(".cert-edit-icon a").click(function() {
            $('.cert-edit-dropdown-list').slideToggle(300);
        });
        $('body').click(function(evt) {
            if ($(evt.target).closest('.cert-edit-icon a').length)
                return;
            $('.cert-edit-dropdown-list').slideUp(300);
        });

    });
</script>

 
     

   </body>

</html>