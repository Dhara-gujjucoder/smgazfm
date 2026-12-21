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
      <style>
         #msha_certificate.disabled-tab { opacity: 0.5; pointer-events: none; cursor: not-allowed; }

         .schedule-cert-info { display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 10px; margin: 0 auto 25px; max-width: 85%; width: 100%; }
         .schedule-cert-info-row { display: flex; flex-wrap: wrap; align-items: baseline; justify-content: center; gap: 6px; font-size: 15px; line-height: 1.6; text-align: center; width: 100%; }
         .schedule-cert-info-label { font-weight: 600; white-space: nowrap; }
         .schedule-cert-info-value { font-weight: 400; word-break: break-word; }
         .certificate-held-on-label { font-weight: 400; }
         .certificate-held-on-label .held-on-dates-bold { font-weight: 700; }
         .certificate-wrapper .certi-fram-border.schedule-cert-frame { height: auto; min-height: 550px; background-size: 100% 100%; align-items: stretch; }
         .certificate-wrapper .schedule-cert-frame .certi-fram-whitebg { display: flex; flex-direction: column; justify-content: flex-start; min-height: 100%; padding: 45px 50px 50px; box-sizing: border-box; position: relative; }
         .certificate-wrapper .schedule-cert-frame .ceti-mid-part { display: flex; flex-direction: column; align-items: center; flex: 1; }
         .certificate-wrapper .schedule-cert-frame .certificate-logo { height: 70px; margin-bottom: 10px; }
         .certificate-wrapper .schedule-cert-frame .certificate-logo img { max-height: 68px; }
         .certificate-wrapper .schedule-cert-frame .certificate-completion { font-size: 14px; margin-bottom: 25px; }
         .certificate-wrapper .schedule-cert-frame .certificate-main-title { font-size: 38px; margin-bottom: 25px; }
         .certificate-wrapper .schedule-cert-frame .certificate-main-title span { padding: 0 35px 20px 35px; }
         .certificate-wrapper .schedule-cert-frame .certificate-name { font-size: 22px; margin-bottom: 12px; }
         .certificate-wrapper .schedule-cert-frame .schedule-cert-info { gap: 5px; margin: 0 auto 12px; max-width: 92%; }
         .certificate-wrapper .schedule-cert-frame .schedule-cert-info-row { font-size: 15px; line-height: 1.4; }
         .certificate-wrapper .schedule-cert-frame .schedule-cert-info.duration-score-sec { margin-bottom: 12px; }
         .certificate-wrapper .schedule-cert-frame .certificate-company-name { font-size: 30px; margin-top: 5px; padding-bottom: 3px; }

         /* 31-07-26 */
         .certificatenew-cls{background: url("{{ asset('images/new-bg.png') }}") no-repeat top left; background-size: 100% 100%;}
         body .certificatenew-cls .certificate-completion{font-size: 20px !important;font-weight: 600;color: #d02a16;margin-bottom: 22px!important;}
         .certificatenew-cls .certificate-name{font-size: 18px !important;margin-bottom: 20px !important;}
         .certificatenew-cls .certificate-main-title{margin-bottom: 18px !important;  font-weight: 600 !important;}
         .certificatenew-cls  .certificate-main-title span{padding: 0 !important; border-bottom: 0 !important}
         .certificatenew-cls  .certificate-titles{font-size: 22px;font-weight: 700;text-transform: uppercase;    margin-bottom: 15px;}
         .certificatenew-cls  .certificate-logo{    position: absolute; bottom: 0;left: 0;right: 0; margin: auto;}
         .certificatenew-cls .ceti-mid-part{    margin-bottom: 38px;}
         .certificatenew-cls .newcertificate-name{    margin-bottom: 8px !important;}
         .certificatenew-cls  .certificate-company-name{font-size: 22px !important;}
         .contentcls{max-width: 500px;}
         .sig-wrap {margin-bottom: 20px; display: flex; justify-content: center; gap: 80px; flex-wrap: wrap; }
         .sig-block { text-align: center; }
         .sig-canvas {width: 260px; height: 68px;background: #fff; display: block;}
         .sig-rule { border: none;     border-top: 1px solid #000000; margin: 10px 12px 8px;    opacity: 1; }
         .sig-name { margin: 0; font-size: 13px; font-weight: 700; color: #333; }
         .sig-clear { margin-top: 8px; font-size: 12px; padding: 4px 12px; cursor: pointer; }
         .certificatenew-cls .certificate-logo img{max-height: 40px !important;}

         .asarco-sidebar-signatories { margin-bottom: 24px; }
         .asarco-sidebar-signatories .asarco-sig-card { background: rgba(255, 255, 255, 0.12); border: 1px solid rgba(255, 255, 255, 0.18); border-radius: 12px; padding: 12px; margin-bottom: 12px; overflow: hidden; }
         .asarco-sidebar-signatories .asarco-sig-card-head { display: flex; align-items: center; justify-content: space-between; gap: 8px; margin-bottom: 10px; }
         .asarco-sidebar-signatories .asarco-sig-card-title { display: flex; align-items: center; gap: 8px; font-size: 13px; font-weight: 600; color: var(--white-font); margin: 0; letter-spacing: 0.2px; }
         .asarco-sidebar-signatories .asarco-sig-card-title i { font-size: 16px; opacity: 0.9; }
         .asarco-sidebar-signatories .asarco-example-btn { background: transparent; color: #fff; border: 1px solid rgba(255, 255, 255, 0.28); border-radius: 7px; font-size: 12px; font-weight: 500; line-height: 1; padding: 6px 10px; white-space: nowrap; cursor: pointer; transform: none; }
         .asarco-sidebar-signatories .asarco-example-btn:hover,
         .asarco-sidebar-signatories .asarco-example-btn:focus {
            background: rgba(255, 255, 255, 0.28) !important; color: var(--white-font) !important; border-color: rgba(255, 255, 255, 0.28) !important;
         }
         /* .asarco-sidebar-signatories .asarco-example-btn:hover,
         .asarco-sidebar-signatories .asarco-example-btn:focus { background: #b82412; color: #fff; } */
         .asarco-sidebar-signatories label { display: block; font-size: 12px; font-weight: 500; color: var(--navebar-font); margin: 0 0 6px; opacity: 0.95; }
         .asarco-sidebar-signatories .form-control { background: rgba(255, 255, 255, 0.96); border: 1px solid rgba(255, 255, 255, 0.2); border-radius: 8px; font-size: 13px; font-weight: 400; height: 36px; color: #333; box-shadow: none; }
         .asarco-sidebar-signatories .form-control:focus { border-color: #fff; box-shadow: 0 0 0 2px rgba(255, 255, 255, 0.25); }
         .asarco-sidebar-signatories .asarco-sig-required { color: #ff6b6b; margin-left: 2px; }
         .asarco-sidebar-signatories .asarco-field-error { color: #ffb4b4; font-size: 12px; font-weight: 500; margin-top: 4px; display: none; }
         .asarco-sidebar-signatories .form-control.is-invalid { border-color: #ff6b6b; }
         .asarco-sidebar-signatories .asarco-signature-wrap { width: 100%; max-width: 100%; box-sizing: border-box; background: #fff; border-radius: 8px; overflow: hidden; border: 1px solid rgba(255, 255, 255, 0.25); }
         .asarco-sidebar-signatories .asarco-signature-pad { display: block; width: 100% !important; max-width: 100%; height: 92px; cursor: crosshair; touch-action: none; }
         .asarco-sidebar-signatories .asarco-existing-signature { width: 100%; max-width: 100%; box-sizing: border-box; background: #fff; border-radius: 8px; overflow: hidden; margin-bottom: 8px; height: 92px; display: flex; align-items: center; justify-content: center; border: 1px solid rgba(255, 255, 255, 0.25); }
         .asarco-sidebar-signatories .asarco-existing-signature img { max-width: 100%; max-height: 68px; object-fit: contain; }
         .asarco-sidebar-signatories .asarco-sig-actions { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 8px; }
         .asarco-sidebar-signatories .asarco-clear-signature,
         .asarco-sidebar-signatories .asarco-upload-signature { margin-top: 0; border-radius: 7px; font-size: 12px; line-height: 1; font-weight: 500; padding: 6px 10px; }
         .asarco-sidebar-signatories .asarco-clear-signature { background: transparent; border: 1px solid rgba(255, 255, 255, 0.28); color: var(--white-font); }
         .asarco-sidebar-signatories .asarco-clear-signature:focus,
         .asarco-sidebar-signatories .asarco-clear-signature:hover { background: rgba(255, 255, 255, 0.28); color: var(--white-font); }
         .asarco-sidebar-signatories .asarco-upload-signature { background: #d02a16; border: none; color: #fff; }
         .asarco-sidebar-signatories .asarco-upload-signature:hover,
         .asarco-sidebar-signatories .asarco-upload-signature:focus { background: #b82412; color: #fff; }
         .asarco-sidebar-signatories .asarco-signature-file { display: none; }
         .asarco-sidebar-signatories .asarco-clear-hint { display: flex; align-items: flex-start; gap: 6px; margin-top: 8px; font-size: 11px; font-weight: 400; line-height: 1.4; color: var(--navebar-font); opacity: 0.9; }
         .asarco-sidebar-signatories .asarco-clear-hint i { font-size: 13px; margin-top: 1px; flex-shrink: 0; }
         .asarco-sidebar-signatories .cert-note { margin-top: 0; }
         .sig-canvas { display: flex; align-items: center; justify-content: center; }
         .sig-canvas img { max-width: 100%; max-height: 66px; object-fit: contain; }
         #asarcoSignatureExampleModal .asarco-example-modal-body { text-align: center; padding: 16px; }
         #asarcoSignatureExampleModal .asarco-example-modal-body img { max-width: 100%; height: auto; border-radius: 8px; }

      </style>
   </head>
   <body>
   @php
      $cancelUrl = request('redirect') ?? route('class_schedule.index');
      $redirect = request()->query('redirect') ?? url()->current();
      $showDateRange = $certificateSettings->start_date == 1 || $certificateSettings->end_date == 1;
      $leftNameTitle = old('left_side_name_title', $certificateSettings->left_side_name_title ?? '');
      $rightNameTitle = old('right_side_name_title', $certificateSettings->right_side_name_title ?? '');
      $leftSignatureSrc = \App\Models\TrainingSchedule::asarcoSignatureDisplaySrc($certificateSettings->left_side_signature ?? null);
      $rightSignatureSrc = \App\Models\TrainingSchedule::asarcoSignatureDisplaySrc($certificateSettings->right_side_signature ?? null);
   @endphp
   <form id="certificateForm" method="POST" action="{{ route('schedule_certificate.update', $certificateSettings->id) }}" enctype="multipart/form-data">
      @csrf
      <div class="dash certificate-wrapper">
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
                        <a class="bntsize table-sm-btn big-btn common-btn" href="{{ $cancelUrl }}">Cancel</a>
                        <button type="submit" class="bntsize table-sm-btn big-btn bluebg">Save</button>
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
                                          <input type="hidden" name="switch1_state" value="{{ $certificateSettings->custom_logo ?? 0 }}">
                                       </div>
                                    </div>
                                 </div>
                              </li>
                              <li>
                                 <div class="browser-file-bor form-input-icon browserbox cert-upload-logo" style="{{ $certificateSettings->custom_logo == 1 ? 'display:block;' : 'display:none;' }}">
                                    <div class="uploadOuter">
                                       <div class="logouploadtext position-relative">
                                          <div class="upload-det-icon">
                                             <div class="cer-uploadicon"><i class="ti ti-upload"></i></div>
                                          </div>
                                          <span class="dragBox">
                                             <input type="file" name="custom_logo" onChange="upzip_conv(event)" ondragover="support_drag()" ondrop="support_drop()" id="UploadlogofileZip" accept="image/*" />
                                          </span>
                                          <div id="logoupload-browser" class="file-img-prev"><img src="{{ $certificateSettings->custom_logo_path ? asset('storage/'.$certificateSettings->custom_logo_path) : asset('images/upload-img-1.jpg') }}" alt=""></div>
                                       </div>
                                       <div class="upload-det-icon mx-auto">
                                          <div class="cer-uploadicon det-trash-icon"><a href="javascript:void(0);" id="delete_image"><i class="ti ti-trash"></i></a></div>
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
                           <h6>Schedule Information</h6>
                           <ul>
                              <li>
                                 <div class="cert-listbox">
                                    <div class="cer-list-flex">
                                       <div class="cer-list-title">Start Date</div>
                                       <div class="btnlist-switch3">
                                          <button type="button" name="switch3" class="btn-SwitchOnOff btn-switch-toggle switch3 {{ $certificateSettings->start_date == 1 ? 'active' : '' }}" data-toggle="button" aria-pressed="true" autocomplete="off">
                                             <div class="handle"></div>
                                          </button>
                                          <input type="hidden" name="switch3_state" value="{{ $certificateSettings->start_date ?? '' }}">
                                       </div>
                                    </div>
                                    <div class="cer-left-sm-cont">The start date of the scheduled class</div>
                                 </div>
                              </li>
                              <li>
                                 <div class="cert-listbox">
                                    <div class="cer-list-flex">
                                       <div class="cer-list-title">End Date</div>
                                       <div class="btnlist-switch4">
                                          <button type="button" name="switch4" class="btn-SwitchOnOff btn-switch-toggle switch4 {{ $certificateSettings->end_date == 1 ? 'active' : '' }}" data-toggle="button" aria-pressed="true" autocomplete="off">
                                             <div class="handle"></div>
                                          </button>
                                          <input type="hidden" name="switch4_state" value="{{ $certificateSettings->end_date ?? '' }}">
                                       </div>
                                    </div>
                                    <div class="cer-left-sm-cont">The end date of the scheduled class</div>
                                 </div>
                              </li>
                              <li>
                                 <div class="cert-listbox">
                                    <div class="cer-list-flex">
                                       <div class="cer-list-title">Time</div>
                                       <div class="btnlist-switch6">
                                          <button type="button" name="switch6" class="btn-SwitchOnOff btn-switch-toggle switch6 {{ $certificateSettings->time == 1 ? 'active' : '' }}" data-toggle="button" aria-pressed="true" autocomplete="off">
                                             <div class="handle"></div>
                                          </button>
                                          <input type="hidden" name="switch6_state" value="{{ $certificateSettings->time ?? '' }}">
                                       </div>
                                    </div>
                                    <div class="cer-left-sm-cont">The start and end time of the scheduled class</div>
                                 </div>
                              </li>
                              <li>
                                 <div class="cert-listbox">
                                    <div class="cer-list-flex">
                                       <div class="cer-list-title">Expire Date</div>
                                       <div class="btnlist-switch5">
                                          <button type="button" name="switch5" class="btn-SwitchOnOff btn-switch-toggle switch5 {{ $certificateSettings->expire_date == 1 ? 'active' : '' }}" data-toggle="button" aria-pressed="true" autocomplete="off">
                                             <div class="handle"></div>
                                          </button>
                                          <input type="hidden" name="switch5_state" value="{{ $certificateSettings->expire_date ?? '' }}">
                                       </div>
                                    </div>
                                    <div class="cer-left-sm-cont">The date the certificate expires</div>
                                 </div>
                              </li>
                              <li>
                                 <div class="cert-listbox">
                                    <div class="cer-list-flex">
                                       <div class="cer-list-title">Location</div>
                                       <div class="btnlist-switch7">
                                          <button type="button" name="switch7" class="btn-SwitchOnOff btn-switch-toggle switch7 {{ $certificateSettings->location == 1 ? 'active' : '' }}" data-toggle="button" aria-pressed="true" autocomplete="off">
                                             <div class="handle"></div>
                                          </button>
                                          <input type="hidden" name="switch7_state" value="{{ $certificateSettings->location ?? '' }}">
                                       </div>
                                    </div>
                                    <div class="cer-left-sm-cont">The location and room of the scheduled class</div>
                                 </div>
                              </li>
                              <li>
                                 <div class="cert-listbox">
                                    <div class="cer-list-flex">
                                       <div class="cer-list-title">Instructors</div>
                                       <div class="btnlist-switch8">
                                          <button type="button" name="switch8" class="btn-SwitchOnOff btn-switch-toggle switch8 {{ $certificateSettings->instructors == 1 ? 'active' : '' }}" data-toggle="button" aria-pressed="true" autocomplete="off">
                                             <div class="handle"></div>
                                          </button>
                                          <input type="hidden" name="switch8_state" value="{{ $certificateSettings->instructors ?? '' }}">
                                       </div>
                                    </div>
                                    <div class="cer-left-sm-cont">The instructors assigned to the scheduled class</div>
                                 </div>
                              </li>
                           </ul>
                        </div>
                        <div class="cert-info-list asarco-sidebar-signatories">
                           <h6>Certificate Signatories</h6>
                           <div class="asarco-sig-card">
                              <div class="asarco-sig-card-head">
                                 <p class="asarco-sig-card-title"><i class="ti ti-pencil"></i> Left side</p>
                                 <button type="button" class="asarco-example-btn asarco-signature-example-btn"
                                    data-example-src="{{ asset('images/screenshot/left_side_Screenshot2.png') }}"
                                    data-example-title="Left side Section example">+ Example</button>
                              </div>
                              <label for="left_side_name_title">Name, Title<span class="asarco-sig-required">*</span></label>
                              <input type="text" class="form-control mb-2" name="left_side_name_title" id="left_side_name_title"
                                 placeholder="Name, Title" value="{{ $leftNameTitle }}" maxlength="255" autocomplete="off">
                              <div class="asarco-field-error" id="left_side_name_title_error">Please enter the left side name and title.</div>
                              <label for="left_side_signature_pad">Left side signature<span class="asarco-sig-required">*</span></label>
                              @if ($leftSignatureSrc)
                                 <div class="asarco-existing-signature" data-side="left">
                                    <img src="{{ $leftSignatureSrc }}" alt="Left signature">
                                 </div>
                              @endif
                              <div class="asarco-signature-wrap" data-has-existing="{{ $leftSignatureSrc ? 1 : 0 }}"
                                 style="{{ $leftSignatureSrc ? 'display:none;' : '' }}">
                                 <canvas class="asarco-signature-pad" id="left_side_signature_pad"></canvas>
                                 <input type="hidden" name="left_side_signature" id="left_side_signature" value="">
                                 <input type="hidden" name="left_side_signature_cleared" id="left_side_signature_cleared" value="0">
                              </div>
                              <div class="asarco-field-error" id="left_side_signature_error">Please add the left side signature.</div>
                              <div class="asarco-sig-actions">
                                 <button type="button" class="btn btn-sm asarco-clear-signature" data-side="left">Clear</button>
                                 <button type="button" class="btn btn-sm asarco-upload-signature" data-side="left">Upload signature</button>
                                 <input type="file" class="asarco-signature-file" id="left_side_signature_file" data-side="left" accept="image/png,image/jpeg,image/gif,image/webp">
                              </div>
                              <div class="asarco-clear-hint"><i class="ti ti-info-circle"></i>Draw a signature, or upload an image (PNG, JPG, GIF, WEBP, max 2MB). Click Clear to remove it.</div>
                           </div>
                           <div class="asarco-sig-card">
                              <div class="asarco-sig-card-head">
                                 <p class="asarco-sig-card-title"><i class="ti ti-pencil"></i> Right side</p>
                                 <button type="button" class="asarco-example-btn asarco-signature-example-btn"
                                    data-example-src="{{ asset('images/screenshot/right_side_Screenshot1.png') }}"
                                    data-example-title="Right side Section example">+ Example</button>
                              </div>
                              <label for="right_side_name_title">Name, Title<span class="asarco-sig-required">*</span></label>
                              <input type="text" class="form-control mb-2" name="right_side_name_title" id="right_side_name_title"
                                 placeholder="Name, Title" value="{{ $rightNameTitle }}" maxlength="255" autocomplete="off">
                              <div class="asarco-field-error" id="right_side_name_title_error">Please enter the right side name and title.</div>
                              <label for="right_side_signature_pad">Right side signature<span class="asarco-sig-required">*</span></label>
                              @if ($rightSignatureSrc)
                                 <div class="asarco-existing-signature" data-side="right">
                                    <img src="{{ $rightSignatureSrc }}" alt="Right signature">
                                 </div>
                              @endif
                              <div class="asarco-signature-wrap" data-has-existing="{{ $rightSignatureSrc ? 1 : 0 }}"
                                 style="{{ $rightSignatureSrc ? 'display:none;' : '' }}">
                                 <canvas class="asarco-signature-pad" id="right_side_signature_pad"></canvas>
                                 <input type="hidden" name="right_side_signature" id="right_side_signature" value="">
                                 <input type="hidden" name="right_side_signature_cleared" id="right_side_signature_cleared" value="0">
                              </div>
                              <div class="asarco-field-error" id="right_side_signature_error">Please add the right side signature.</div>
                              <div class="asarco-sig-actions">
                                 <button type="button" class="btn btn-sm asarco-clear-signature" data-side="right">Clear</button>
                                 <button type="button" class="btn btn-sm asarco-upload-signature" data-side="right">Upload signature</button>
                                 <input type="file" class="asarco-signature-file" id="right_side_signature_file" data-side="right" accept="image/png,image/jpeg,image/gif,image/webp">
                              </div>
                              <div class="asarco-clear-hint"><i class="ti ti-info-circle"></i>Draw a signature, or upload an image (PNG, JPG, GIF, WEBP, max 2MB). Click Clear to remove it.</div>
                           </div>
                           <div class="cert-note">
                              <i class="ti ti-info-circle"></i>
                              These names and signatures appear on generated ASARCO certificates. Per-class values still override these defaults when provided.
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>

         <div class="dash-app">
            <div class="dass-midd-padd p-0">
               <div class="cert-midd-sec">
               <div class="cert-topbar">
                  <div class="cert-topbar-flex cart-leftbar">
                     <div class="cert-back-arrow"><a href="{{ $cancelUrl }}"><i class="ti ti-chevron-left"></i></a></div>
                     <div class="cert-dropdown">
                        <button type="button" class="cert-sel-title">{{ $certificateSettings->certificate_name }} <i class="ti ti-chevron-down"></i></button>
                        <div class="dropdown-cert-title">
                           @foreach($all_certificates as $certificate)
                              <a href="{{ route('schedule_certificate.edit', $certificate->id)}}?redirect={{ $redirect }}"><span>{{ $certificate->certificate_name }}</span>
                                 @if($certificate->id == $certificateSettings->id)
                                    <i class="ti ti-check"></i>
                                 @endif
                              </a>
                           @endforeach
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

            <div class="fram-midd-sec">
               <div class="certi-fram-border schedule-cert-frame  certificatenew-cls">
                  <div class="certi-fram-whitebg">
                     <div class="ceti-mid-part">
                      
                        <div class="certificate-completion">Certificate of ACCOMPLISHMENT</div>

                           <div class="certificate-name">This certificate is proudly presented to</div>
                        <div class="certificate-main-title"><span>Firstname Lastname</span></div>
                         <div class="certificate-name newcertificate-name">for the successful completion of the</div>

                          <div class="certificate-titles">Schedule Title Here</div>
                     
                     
                        <div class="schedule-cert-info duration-score-sec">
                           <div class="schedule-cert-info-row certificate-date-range-row" style="{{ $showDateRange ? 'display:flex;' : 'display:none;' }}">
                              <span class="schedule-cert-info-label certificate-held-on-label">Held on <span class="held-on-dates-bold">Date(s):</span></span>
                              <span class="schedule-cert-info-value certificate-date-range-value">
                                 <span class="certificate-start-date-part" style="{{ $certificateSettings->start_date == 1 ? '' : 'display:none;' }}">July 14, 2026</span><span class="certificate-date-separator" style="{{ $certificateSettings->start_date == 1 && $certificateSettings->end_date == 1 ? '' : 'display:none;' }}"> - </span><span class="certificate-end-date-part" style="{{ $certificateSettings->end_date == 1 ? '' : 'display:none;' }}">July 15, 2026</span>
                              </span>
                           </div>
                           <div class="schedule-cert-info-row certificate-time" style="{{ $certificateSettings->time == 1 ? 'display:flex;' : 'display:none;' }}">
                              <span class="schedule-cert-info-label">Time:</span>
                              <span class="schedule-cert-info-value">08:00 am - 03:30 pm</span>
                           </div>
                           <div class="schedule-cert-info-row certificate-expire-date-row" style="{{ $certificateSettings->expire_date == 1 ? 'display:flex;' : 'display:none;' }}">
                              <span class="schedule-cert-info-label">Expire Date:</span>
                              <span class="schedule-cert-info-value">July 25, 2026</span>
                           </div>
                           <div class="schedule-cert-info-row certificate-location" style="{{ $certificateSettings->location == 1 ? 'display:flex;' : 'display:none;' }}">
                              <span class="schedule-cert-info-label">Location:</span>
                              <span class="schedule-cert-info-value">Asarco Hayden Complex -&gt; Conference Room 128</span>
                           </div>
                           <div class="schedule-cert-info-row certificate-instructors" style="{{ $certificateSettings->instructors == 1 ? 'display:flex;' : 'display:none;' }}">
                              <span class="schedule-cert-info-label">Instructors:</span>
                              <span class="schedule-cert-info-value">Jason Baca (jason.baca@asarco.com)</span>
                           </div>
                        </div>
                           <div class="contentcls">In recognition of their dedication to professional growth, leadership development, and commitment to enhancing supervisory skills.</div>

                           <div class="sig-wrap">
                              <div class="sig-block">
                                 <div class="sig-canvas" id="preview_left_signature">
                                    @if ($leftSignatureSrc)
                                       <img src="{{ $leftSignatureSrc }}" alt="">
                                    @endif
                                 </div>
                                 <hr class="sig-rule" />
                                 <p class="sig-name" id="preview_left_name">{{ $leftNameTitle !== '' ? $leftNameTitle : 'Name, Title' }}</p>
                              </div>
                              <div class="sig-block">
                                 <div class="sig-canvas" id="preview_right_signature">
                                    @if ($rightSignatureSrc)
                                       <img src="{{ $rightSignatureSrc }}" alt="">
                                    @endif
                                 </div>
                                 <hr class="sig-rule" />
                                 <p class="sig-name" id="preview_right_name">{{ $rightNameTitle !== '' ? $rightNameTitle : 'Name, Title' }}</p>
                              </div>
                           </div>




                        <div class="certificate-company-name" style="{{ $certificateSettings->company_name == 1 ? 'display:block;' : 'display:none;' }}">{{ $generalSettings->certificate_company_name }}</div>
                     </div>
                       <div class="certificate-logo" id="anotherpreview"><img src="{{ $certificateSettings->custom_logo_path ? asset('storage/'.$certificateSettings->custom_logo_path) : asset('images/asarco-logo.png') }}" alt=""></div>
                  </div>
               </div>

               <div class="cour-path-sec">
                  <h6>View :</h6>
                  <a href="javascript:void(0);" id="asarco_certificate" class="active"><i class="ti ti-certificate"></i> ASARCO Certificate</a>
                  <a href="javascript:void(0);" id="msha_certificate" class="disabled-tab"><i class="ti ti-certificate"></i> MSHA Certificate</a>
               </div>
            </div>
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
                     <p>New scheduled classes will use this certificate by default if certificate download is enabled.</p>
                  </div>
               </div>
               <div class="modal-footer">
                  <button type="button" class="bntsize table-sm-btn big-btn common-btn" data-bs-dismiss="modal">Cancel</button>
                  <button type="submit" class="bntsize table-sm-btn big-btn redbg" id="set_default_certificate">Confirm</button>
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
                  <button type="button" class="bntsize table-sm-btn big-btn common-btn" data-bs-dismiss="modal">Cancel</button>
                  <button type="submit" class="bntsize table-sm-btn big-btn bluebg" id="save_new_certificate">Save</button>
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
                  <button type="button" class="bntsize table-sm-btn big-btn common-btn" data-bs-dismiss="modal">Cancel</button>
                  <button type="submit" class="bntsize table-sm-btn big-btn bluebg" id="rename_certificate">Save</button>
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
                           <li>Upon deleting, scheduled classes using this template will automatically use the default schedule certificate.</li>
                        </ul>
                     @endif
                  </div>
               </div>
               <div class="modal-footer">
                  <button type="button" class="bntsize table-sm-btn big-btn common-btn" data-bs-dismiss="modal">Cancel</button>
                  @if($certificateSettings->set_as_default != 1)
                  <button type="submit" class="bntsize table-sm-btn big-btn bluebg" id="delete_certficate">Delete</button>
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
      <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>

   <script>
      const primaryColor = getComputedStyle(document.documentElement).getPropertyValue('--primary-color').trim();
   </script>
    @include('layouts.partials.flash-messages')
    <script>
        function updateDateRangePreview() {
            const startOn = $(".btnlist-switch3 button").hasClass("active");
            const endOn = $(".btnlist-switch4 button").hasClass("active");

            if (startOn || endOn) {
                $(".certificate-date-range-row").css('display', 'flex');
            } else {
                $(".certificate-date-range-row").hide();
                return;
            }

            if (startOn) {
                $(".certificate-start-date-part").show();
            } else {
                $(".certificate-start-date-part").hide();
            }

            if (endOn) {
                $(".certificate-end-date-part").show();
            } else {
                $(".certificate-end-date-part").hide();
            }

            if (startOn && endOn) {
                $(".certificate-date-separator").show();
            } else {
                $(".certificate-date-separator").hide();
            }
        }
    </script>

<script>
   for (let i = 1; i <= 8; i++) {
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
         } else {
            $('#UploadlogofileZip').val('');
            $('#logoupload-browser').html('<img src="{{ asset('images/upload-img-1.jpg') }}" alt="">');
            $(".cert-upload-logo").slideUp();
            const imagePath = "{{ asset('images/asarco-logo.png') }}";
            const previewImg = document.createElement("img");
            previewImg.src = imagePath;
            previewImg.alt = "Certificate Image";
            const anotherpreview = document.getElementById("anotherpreview");
            anotherpreview.innerHTML = "";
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
         } else {
           $(".certificate-company-name").hide();
           $('input[name="switch2_state"]').val('0');
         }
      }, 50);
   });

   $(".btnlist-switch3 button").on("click", function () {
      const $btn = $(this);
      setTimeout(() => {
         $('input[name="switch3_state"]').val($btn.hasClass("active") ? '1' : '0');
         updateDateRangePreview();
      }, 50);
   });

   $(".btnlist-switch4 button").on("click", function () {
      const $btn = $(this);
      setTimeout(() => {
         $('input[name="switch4_state"]').val($btn.hasClass("active") ? '1' : '0');
         updateDateRangePreview();
      }, 50);
   });

   $(".btnlist-switch5 button").on("click", function () {
      const $btn = $(this);
      setTimeout(() => {
         if ($btn.hasClass("active")) {
            $(".certificate-expire-date-row").css('display', 'flex');
            $('input[name="switch5_state"]').val('1');
         } else {
           $(".certificate-expire-date-row").hide();
           $('input[name="switch5_state"]').val('0');
         }
      }, 50);
   });

   $(".btnlist-switch6 button").on("click", function () {
      const $btn = $(this);
      setTimeout(() => {
         if ($btn.hasClass("active")) {
            $(".certificate-time").css('display', 'flex');
            $('input[name="switch6_state"]').val('1');
         } else {
           $(".certificate-time").hide();
           $('input[name="switch6_state"]').val('0');
         }
      }, 50);
   });

   $(".btnlist-switch7 button").on("click", function () {
      const $btn = $(this);
      setTimeout(() => {
         if ($btn.hasClass("active")) {
            $(".certificate-location").css('display', 'flex');
            $('input[name="switch7_state"]').val('1');
         } else {
           $(".certificate-location").hide();
           $('input[name="switch7_state"]').val('0');
         }
      }, 50);
   });

   $(".btnlist-switch8 button").on("click", function () {
      const $btn = $(this);
      setTimeout(() => {
         if ($btn.hasClass("active")) {
            $(".certificate-instructors").css('display', 'flex');
            $('input[name="switch8_state"]').val('1');
         } else {
           $(".certificate-instructors").hide();
           $('input[name="switch8_state"]').val('0');
         }
      }, 50);
   });

   $(document).ready(function () {
      updateDateRangePreview();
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
         url: "{{ route('schedule_certificate.store') }}",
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
                  window.location.href = "{{ route('schedule_certificate.edit', ':id') }}".replace(':id', response.id) +'?redirect='+ redirect;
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
         url: "{{ route('schedule_certificate.rename', ':id') }}".replace(':id', {{ $certificateSettings->id }}),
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
                  window.location.href = "{{ route('schedule_certificate.edit', ':id') }}".replace(':id', response.id) +'?redirect='+ redirect;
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
      url: "{{ route('schedule_certificate.delete', ':id') }}".replace(':id', {{ $certificateSettings->id }}),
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
               window.location.href = "{{ route('schedule_certificate.edit', ':id') }}".replace(':id', response.id);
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
      url: "{{ route('schedule_certificate.set_default', ':id') }}".replace(':id', {{ $certificateSettings->id }}),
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
               window.location.href = "{{ route('schedule_certificate.edit', ':id') }}".replace(':id', response.id);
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
   const imagePath = "{{ asset('images/asarco-logo.png') }}";
   const previewImg = document.createElement("img");
   previewImg.src = imagePath;
   previewImg.alt = "Certificate Image";
   const anotherpreview = document.getElementById("anotherpreview");
   anotherpreview.innerHTML = "";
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

@include('training.partials.asarco_certificate_example_modal')

<script>
    let asarcoLeftPad = null;
    let asarcoRightPad = null;
    const leftExistingSrc = @json($leftSignatureSrc);
    const rightExistingSrc = @json($rightSignatureSrc);

    function sizeAsarcoCanvas(canvas) {
        if (!canvas) {
            return;
        }
        const wrap = canvas.parentElement;
        const width = Math.max((wrap && wrap.clientWidth) || canvas.offsetWidth || 220, 160);
        canvas.style.width = '100%';
        canvas.width = width;
        canvas.height = 92;
    }

    function setPreviewSignature(side, src) {
        const $wrap = $('#preview_' + side + '_signature');
        if (src) {
            $wrap.html('<img src="' + src + '" alt="">');
        } else {
            $wrap.empty();
        }
    }

    function syncPadPreview(side) {
        const pad = side === 'left' ? asarcoLeftPad : asarcoRightPad;
        if (pad && !pad.isEmpty()) {
            setPreviewSignature(side, pad.toDataURL('image/png'));
            return;
        }
        const existing = side === 'left' ? leftExistingSrc : rightExistingSrc;
        const cleared = $('#' + side + '_side_signature_cleared').val() === '1';
        setPreviewSignature(side, cleared ? null : existing);
    }

    function initAsarcoSignaturePads() {
        const leftCanvas = document.getElementById('left_side_signature_pad');
        const rightCanvas = document.getElementById('right_side_signature_pad');
        const padOptions = {
            backgroundColor: 'rgb(255, 255, 255)',
            penColor: 'rgb(0, 0, 0)',
            minWidth: 0.5,
            maxWidth: 2.5,
            throttle: 0,
            minDistance: 0
        };
        if (leftCanvas && typeof SignaturePad !== 'undefined') {
            sizeAsarcoCanvas(leftCanvas);
            asarcoLeftPad = new SignaturePad(leftCanvas, padOptions);
            asarcoLeftPad.addEventListener('endStroke', function() {
                $('#left_side_signature_cleared').val('0');
                $('.asarco-existing-signature[data-side="left"]').hide();
                $('#left_side_signature_error').hide();
                syncPadPreview('left');
            });
        }
        if (rightCanvas && typeof SignaturePad !== 'undefined') {
            sizeAsarcoCanvas(rightCanvas);
            asarcoRightPad = new SignaturePad(rightCanvas, padOptions);
            asarcoRightPad.addEventListener('endStroke', function() {
                $('#right_side_signature_cleared').val('0');
                $('.asarco-existing-signature[data-side="right"]').hide();
                $('#right_side_signature_error').hide();
                syncPadPreview('right');
            });
        }
    }

    function captureAsarcoSignatures() {
        if (asarcoLeftPad && !asarcoLeftPad.isEmpty()) {
            $('#left_side_signature').val(asarcoLeftPad.toDataURL('image/png'));
            $('#left_side_signature_cleared').val('0');
        }
        if (asarcoRightPad && !asarcoRightPad.isEmpty()) {
            $('#right_side_signature').val(asarcoRightPad.toDataURL('image/png'));
            $('#right_side_signature_cleared').val('0');
        }
    }

    $(document).on('click', '.asarco-clear-signature', function() {
        const side = $(this).data('side');
        const pad = side === 'left' ? asarcoLeftPad : asarcoRightPad;
        const $wrap = $('#' + side + '_side_signature').closest('.asarco-signature-wrap');
        const canvas = document.getElementById(side + '_side_signature_pad');

        $('#' + side + '_side_signature').val('');
        $('#' + side + '_side_signature_cleared').val('1');
        $('#' + side + '_side_signature_file').val('');
        $('.asarco-existing-signature[data-side="' + side + '"]').hide();
        $wrap.show().attr('data-has-existing', '0');
        if (canvas) {
            sizeAsarcoCanvas(canvas);
        }
        if (pad) {
            pad.clear();
        }
        $('#' + side + '_side_signature_error').hide().text('Please add the ' + side + ' side signature.');
        syncPadPreview(side);
    });

    function applyUploadedSignature(side, dataUrl) {
        const pad = side === 'left' ? asarcoLeftPad : asarcoRightPad;
        if (pad) {
            pad.clear();
        }
        $('#' + side + '_side_signature').val(dataUrl);
        $('#' + side + '_side_signature_cleared').val('0');
        $('#' + side + '_side_signature_error').hide().text('Please add the ' + side + ' side signature.');

        let $preview = $('.asarco-existing-signature[data-side="' + side + '"]');
        if (!$preview.length) {
            $preview = $('<div class="asarco-existing-signature" data-side="' + side + '"><img alt=""></div>');
            $('#' + side + '_side_signature_pad').closest('.asarco-signature-wrap').before($preview);
        }
        $preview.find('img').attr('src', dataUrl).attr('alt', side + ' signature');
        $preview.show();
        $('#' + side + '_side_signature').closest('.asarco-signature-wrap').hide();
        setPreviewSignature(side, dataUrl);
    }

    $(document).on('click', '.asarco-upload-signature', function() {
        $('#' + $(this).data('side') + '_side_signature_file').trigger('click');
    });

    $(document).on('change', '.asarco-signature-file', function() {
        const input = this;
        const side = $(this).data('side');
        const file = input.files && input.files[0];
        if (!file) {
            return;
        }
        const allowed = ['image/png', 'image/jpeg', 'image/jpg', 'image/gif', 'image/webp'];
        const $error = $('#' + side + '_side_signature_error');
        if (allowed.indexOf(file.type) === -1) {
            $error.text('Please upload a PNG, JPG, GIF, or WEBP image.').show();
            input.value = '';
            return;
        }
        if (file.size > 2 * 1024 * 1024) {
            $error.text('The signature image may not be greater than 2MB.').show();
            input.value = '';
            return;
        }
        const reader = new FileReader();
        reader.onload = function(event) {
            const img = new Image();
            img.onload = function() {
                const canvas = document.createElement('canvas');
                const maxW = 640;
                const maxH = 180;
                canvas.width = maxW;
                canvas.height = maxH;
                const scale = Math.min(maxW / img.width, maxH / img.height);
                const drawW = img.width * scale;
                const drawH = img.height * scale;
                const ctx = canvas.getContext('2d');
                ctx.fillStyle = '#ffffff';
                ctx.fillRect(0, 0, maxW, maxH);
                ctx.drawImage(img, (maxW - drawW) / 2, (maxH - drawH) / 2, drawW, drawH);
                applyUploadedSignature(side, canvas.toDataURL('image/png'));
                input.value = '';
            };
            img.onerror = function() {
                $error.text('Could not read that image. Please try another file.').show();
                input.value = '';
            };
            img.src = event.target.result;
        };
        reader.readAsDataURL(file);
    });

    $('#left_side_name_title').on('input', function() {
        const value = $.trim($(this).val());
        $('#preview_left_name').text(value || 'Name, Title');
        if (value) {
            $(this).removeClass('is-invalid');
            $('#left_side_name_title_error').hide();
        }
    });
    $('#right_side_name_title').on('input', function() {
        const value = $.trim($(this).val());
        $('#preview_right_name').text(value || 'Name, Title');
        if (value) {
            $(this).removeClass('is-invalid');
            $('#right_side_name_title_error').hide();
        }
    });

    $(document).on('click', '.asarco-signature-example-btn', function(e) {
        e.preventDefault();
        const $btn = $(this);
        $('#asarcoSignatureExampleImage').attr('src', $btn.attr('data-example-src'));
        $('#asarcoSignatureExampleTitle').text($btn.attr('data-example-title'));
        $('#asarcoSignatureExampleModal').appendTo('body').modal('show');
    });

    function hasAsarcoSideSignature(side) {
        const pad = side === 'left' ? asarcoLeftPad : asarcoRightPad;
        const existing = side === 'left' ? leftExistingSrc : rightExistingSrc;
        const cleared = $('#' + side + '_side_signature_cleared').val() === '1';
        const payload = $('#' + side + '_side_signature').val();
        if (pad && !pad.isEmpty()) {
            return true;
        }
        if (payload && String(payload).indexOf('data:image') === 0) {
            return true;
        }
        return !cleared && !!existing;
    }

    function validateAsarcoSignatories() {
        let valid = true;
        const leftName = $.trim($('#left_side_name_title').val());
        const rightName = $.trim($('#right_side_name_title').val());

        $('#left_side_name_title').toggleClass('is-invalid', !leftName);
        $('#left_side_name_title_error').toggle(!leftName);
        if (!leftName) {
            valid = false;
        }

        $('#right_side_name_title').toggleClass('is-invalid', !rightName);
        $('#right_side_name_title_error').toggle(!rightName);
        if (!rightName) {
            valid = false;
        }

        const leftSig = hasAsarcoSideSignature('left');
        $('#left_side_signature_error').toggle(!leftSig);
        if (!leftSig) {
            valid = false;
        }

        const rightSig = hasAsarcoSideSignature('right');
        $('#right_side_signature_error').toggle(!rightSig);
        if (!rightSig) {
            valid = false;
        }

        return valid;
    }

    $('#certificateForm').on('submit', function(e) {
        captureAsarcoSignatures();
        if (!validateAsarcoSignatories()) {
            e.preventDefault();
            const $firstError = $('.asarco-sidebar-signatories .asarco-field-error:visible').first();
            if ($firstError.length) {
                $firstError[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        }
    });

    $(document).ready(function() {
        initAsarcoSignaturePads();
    });
</script>

   </body>
</html>
