@extends('layouts.main')
@section('content')
@section('title')
    {{ $page_title }}
@endsection

<div class="setting-wrapper">
    <div class="setting-box-widht">
        <div class="setting-tabs">
            <ul>
                <li><a href="{{ route('settings.index') }}" class="active">General Settings</a></li>
                <li><a href="{{ route('settings.learner_notification') }}">Learner Notifications</a></li>
                <li><a href="{{ route('settings.portal_notification') }}">Portal Notifications</a></li>
                <li><a href="{{ route('settings.edit.email_cred') }}">Email Settings</a></li>
                <li><a href="{{ route('settings.support_settings') }}">Support Settings</a></li>
                <li><a href="{{ route('settings.request_training_setting') }}">Request Training Settings</a></li>
                <li><a href="{{ route('settings.notice') }}">Notice Settings</a></li>
                {{-- <li><a href="{{ route('settings.msha_form_settings') }}">MSHA Form Settings</a></li> --}}
                <li><a href="{{ route('settings.manager_splash_page') }}">Manage Splash Page</a></li>
            </ul>
        </div>
        <div class="setting-middle-sec setting-account-sec mb-0">
            Timezone : {{ Config::get('app.timezone') }}
            <br> {{ date('M d, Y h:i A') }}
            <form id="settingform">
                @csrf
                <input type="hidden" name="setting_id" value="1">
                <div class="form-setting">
                    <label>Company logo</label>
                    <div class="companylogo-browser companylogo">
                        <!-- <label class="error" for="PFUploadPhoto">Please upload Profile photo in JPG, PNG, JPEG or SVG format only.</label> -->
                        <div class="companylogoname">
                            <!-- <div class="photo-text-cover">gujjucoders.com</div> -->
                            <div class="logouploadtext">
                                <div class="file-img-prev fileuploadimg" id="uploadzip-conv-browser"><img
                                        src="{{ getCompanylogo($generalsetting->company_logo) }}" alt=""></div>
                            </div>
                        </div>
                        <div class="uploadOuter">
                            <div class="browserbtn-upload">
                                <div class="bro-upload-size">Recommended minimum size: 120px * 60px</div>
                                <div class="bor-up-photo-r">
                                    <span class="dragBox">
                                        <!-- <div class="uploadlogobtn"><a class="bntsize table-sm-btn big-btn whitebg" href="javascript:void(0);">Upload Logo</a></div> -->
                                        <div class="uploadfileicon"><i class="ti ti-upload"></i></div>
                                        <input type="file" accept="image/*" name="company_logo"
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
                <!-- Favicon -->
                <div class="form-setting">
                    <label>Favicon</label>
                    <div class="companylogo-browser favicon-browser">
                        <!-- <label class="error" for="PFUploadPhoto">Please upload Profile photo in JPG, PNG, JPEG or SVG format only.</label> -->
                        <div class="companylogoname">
                            <!-- <div class="photo-text-cover">gujjucoders.com</div> -->
                            <div class="logouploadtext">
                                <div class="file-img-prev fileuploadimg1" id="uploadzip-conv-browser1"><img
                                        src="{{ getFavicon($generalsetting->favicon) }}" alt=""></div>
                            </div>
                        </div>
                        <div class="uploadOuter">
                            <div class="browserbtn-upload">
                                <div class="bro-upload-size">Recommended minimum size: 50px * 50px</div>
                                <div class="bor-up-photo-r">
                                    <span class="dragBox">
                                        <!-- <div class="uploadlogobtn"><a class="bntsize table-sm-btn big-btn whitebg" href="javascript:void(0);">Upload Logo</a></div> -->
                                        <div class="uploadfileicon"><i class="ti ti-upload"></i></div>
                                        <input type="file" accept="image/*" name="favicon"
                                            onChange="upzip_conv1(event)" ondragover="support_drag_fav()"
                                            ondrop="support_drop_fav()" class="CompanylogofileZip_fav" id="favicon" />
                                    </span>
                                </div>
                                <div class="upload-det-icon">
                                    <div class="cer-uploadicon det-trash-icon-favicon"><a href="javasctipt:void(0);"><i
                                                class="ti ti-trash"></i></a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-setting">
                    <label>Company Name: <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="company_name" placeholder="Enter Company Name"
                        value="{{ $generalsetting->company_name }}" />
                </div>
                <div class="form-setting">
                    <label>Company Name (Certificate): <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="certificate_company_name"
                        placeholder="Enter Certificate Company Name"
                        value="{{ $generalsetting->certificate_company_name }}" />
                </div>
                <div class="form-setting">
                    <label>Tagline: <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="tagline" placeholder="Enter Tagline"
                        value="{{ $generalsetting->tagline }}">
                </div>
                <div class="form-setting">
                    <label>Custom certificates</label>
                    <div class="cust-certificates">
                        <div class="cust-certi-cont">Create and manage custom certificates to be displayed at course
                            completion.</div>
                        <div class="cust-certibtn">
                            <a href="{{ route('certificate.edit', $certificate->id) }}?redirect={{ urlencode(request()->fullUrl()) }}"
                                type="button" class="bntsize table-sm-btn big-btn common-btn">Manage Certificates</a>
                        </div>
                    </div>
                </div>

                <div class="form-setting">
                    <label>Course(s) For External Contractors</label>
                    <div id="course_for_contractors" class="course_for_contractor">
                        <select class="form-control select2" name="course_id[]" id="course_id"
                            data-placeholder="Select Course" multiple>
                            <option value="">Select Course</option>
                            @foreach ($courses as $course)
                                <option value="{{ $course->id }}"
                                    {{ in_array($course->id, $course_for_contractors) ? 'selected' : '' }}>
                                    {{ $course->title }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <!-- @php
                    $all_colors = [
                        'primary' => $generalsetting->primary_code,
                        'secondary' => $generalsetting->secondary_code,
                        'sidebar_code' => $generalsetting->sidebar_code,
                        'heading_code' => $generalsetting->heading_code,
                        'default_tag_code' => $generalsetting->default_tag_code,
                    ];
                    $combi_1 = ['#690B22', '#E07A5F77', '#E07A5F', '#E07A5F', '#E07A5F'];
                    $combination_1 = array_values($all_colors) === $combi_1;
                @endphp -->
                <div class="form-check form-switch toggle-switch btn-blackbg common-switch">
                    <label class="form-check-label" for="flexSwitchCheckDefault">Set Default Theme</label>
                    <input class="form-check-input" type="checkbox" role="switch" id="flexSwitchCheckDefault"
                        {{ empty($generalsetting->primary_code) && empty($generalsetting->secondary_code) && empty($generalsetting->sidebar_code) && empty($generalsetting->heading_code) && empty($generalsetting->default_tag_code) ? 'checked' : '' }}>
                </div>
                <!-- General -->
                <div id="show-custom-setting" class="theme-setting"
                    style="{{ empty($generalsetting->primary_code) && empty($generalsetting->secondary_code) && empty($generalsetting->sidebar_code) && empty($generalsetting->heading_code) && empty($generalsetting->default_tag_code) ? 'display: none;' : '' }}">
                    <div class="theme-setting-title">
                        <div class="comb-title"></div>
                        <div class="comb-title">
                            <label for="theme-comb1">Combination 1</label>
                            <input class="comb-check-input form-check-input" name="combination_1" type="radio"
                                id="theme-comb1">
                        </div>
                        <div class="comb-title">
                            <label for="theme-comb2">Combination 2</label>
                            <input class="comb-check-input form-check-input" name="combination_1" type="radio"
                                id="theme-comb2">
                        </div>
                        <div class="comb-title">
                            <label for="theme-comb3">Combination 3</label>
                            <input class="comb-check-input form-check-input" name="combination_1" type="radio"
                                id="theme-comb3">
                        </div>
                        <div class="comb-title">
                            <label for="theme-comb4">Combination 4</label>
                            <input class="comb-check-input form-check-input" name="combination_1" type="radio"
                                id="theme-comb4">
                        </div>
                        <div class="comb-title">Custom Combination</div>
                    </div>
                    <!-- Responsive -->
                    <div class="theme-setting-title theme-setting-title-mob">
                        <div class="comb-title">
                            <label for="theme-comb12">Comb 1</<label>
                                <div class="comb-check">
                                    <input class="comb-check-input form-check-input" type="radio"
                                        name="combination_2" id="theme-comb12">
                                    <img src="{{ asset('images/arrow-down.svg') }}" alt="">
                                </div>
                        </div>
                        <div class="comb-title">
                            <label for="theme-comb22">Comb 2</<label>
                                <div class="comb-check">
                                    <input class="comb-check-input form-check-input" type="radio"
                                        name="combination_2" id="theme-comb22">
                                    <img src="{{ asset('images/arrow-down.svg') }}" alt="">
                                </div>
                        </div>
                        <div class="comb-title">
                            <label for="theme-comb32">Comb 3</<label>
                                <div class="comb-check">
                                    <input class="comb-check-input form-check-input" type="radio"
                                        name="combination_2" id="theme-comb32">
                                    <img src="{{ asset('images/arrow-down.svg') }}" alt="">
                                </div>
                        </div>
                        <div class="comb-title">
                            <label for="theme-comb42">Comb 4</label>
                                <div class="comb-check">
                                    <input class="comb-check-input form-check-input" type="radio"
                                        name="combination_2" id="theme-comb42">
                                    <img src="{{ asset('images/arrow-down.svg') }}" alt="">
                                </div>
                        </div>
                        <div class="comb-title">Customize<img src="{{ asset('images/arrow-down.svg') }}"
                                alt=""></div>
                    </div>
                    <!-- Primary Color -->
                    <div class="form-setting">
                        <div class="theme-title">
                            <!--data-popover="#popover1" title="Preview" -->
                            <a href="javasctipt:void(0);" class="hoverLink" id="primary-color-tab"><img
                                    src="{{ asset('images/preview.svg') }}" alt=""></a>
                            <label>Primary color</label>

                        </div>
                        <!-- Pop-up modal -->
                        <div class="modal fade modal-color-theme" id="primary-color-preview" tabindex="-1">
                            <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="modalTitle">Primary Color Preview</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div id="popover1" class="popover image-preview-pop-over"> <img
                                                src="{{ asset('images/primary-color-img.jpg') }}" /></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="brand-color-picker">
                            <div class="multy-color-radio">
                                <div class="form-check">
                                    <input class="form-check-input" style="background: #545859;" type="radio"
                                        name="color_code" id="brandcolor-1" value="#545859"
                                        {{ $generalsetting->primary_code == '#545859' ? 'checked' : '' }}>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" style="background: #538353;" type="radio"
                                        name="color_code" id="brandcolor-2" value="#538353"
                                        {{ $generalsetting->primary_code == '#538353' ? 'checked' : '' }}>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" style="background: #4B164C;" type="radio"
                                        name="color_code" id="brandcolor-3" value="#4B164C"
                                        {{ $generalsetting->primary_code == '#4B164C' ? 'checked' : '' }}>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" style="background: #24333E;" type="radio"
                                        name="color_code" id="brandcolor-53" value="#24333E"
                                        {{ $generalsetting->primary_code == '#24333E' ? 'checked' : '' }}>
                                </div>
                            </div>
                            <div class="custom-color-radio">
                                <div class="form-check d-flex align-items-center gap-2">
                                    <input class="form-check-input" type="radio" name="color_code"
                                        id="brandcolor-7" value="#ffffff"
                                        {{ !is_null($generalsetting->primary_code) && !in_array($generalsetting->primary_code, ['#545859', '#538353', '#4B164C', '#24333E']) ? 'checked' : '' }}>

                                    <!-- Color Picker -->
                                    <input type="color" id="colorPicker-7"
                                        value="{{ is_null($generalsetting->primary_code) ? '#ffffff' : (!in_array($generalsetting->primary_code, ['#545859', '#538353', '#4B164C', '#24333E']) ? $generalsetting->primary_code : '#ffffff') }}"
                                        style="width: 40px; height: 30px; border: none; padding: 0; background: none;">

                                    <!-- <label class="form-check-label" for="brandcolor-7">Custom Color</label> -->
                                </div>
                            </div>

                        </div>
                    </div>
                    <!-- Secondary Color -->
                    <div class="form-setting">
                        <div class="theme-title">
                            <a href="javasctipt:void(0);" class="hoverLink" id="secondary-color-tab"><img
                                    src="{{ asset('images/preview.svg') }}" alt=""></a>
                            <label>Secondary color</label>
                        </div>
                        <div class="modal fade modal-color-theme" id="side-menu-hover-preview" tabindex="-1">
                            <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="modalTitle">Sidebar Menu Hover Preview</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div id="popover3" class="popover image-preview-pop-over"><img
                                                src="{{ asset('images/sidebar-menu-hover.jpg') }}" /></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="brand-color-picker">
                            <div class="multy-color-radio">
                                <div class="form-check">
                                    <input class="form-check-input" style="background: #d22730;" type="radio"
                                        name="sidebar_code" id="brandcolor-4" value="#d22730"
                                        {{ $generalsetting->sidebar_code == '#d22730' ? 'checked' : '' }}>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" style="background: #C88300;" type="radio"
                                        name="sidebar_code" id="brandcolor-5" value="#c88300"
                                        {{ $generalsetting->sidebar_code == '#c88300' ? 'checked' : '' }}>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" style="background: #DD88CF;" type="radio"
                                        name="sidebar_code" id="brandcolor-6" value="#DD88CF"
                                        {{ $generalsetting->sidebar_code == '#DD88CF' ? 'checked' : '' }}>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" style="background: #E51D32;" type="radio"
                                        name="sidebar_code" id="brandcolor-54" value="#E51D32"
                                        {{ $generalsetting->sidebar_code == '#E51D32' ? 'checked' : '' }}>
                                </div>
                            </div>
                            <div class="custom-color-radio">
                                <div class="form-check d-flex align-items-center gap-2">
                                    <input class="form-check-input" type="radio" name="sidebar_code"
                                        id="brandcolor-9" value="#ffffff"
                                        {{ !is_null($generalsetting->sidebar_code) && !in_array($generalsetting->sidebar_code, ['#d22730', '#c88300', '#DD88CF', '#E51D32']) ? 'checked' : '' }}>

                                    <input type="color" id="colorPicker-9"
                                        value="{{ is_null($generalsetting->sidebar_code) ? '#ffffff' : (!in_array($generalsetting->sidebar_code, ['#d22730', '#c88300', '#DD88CF', '#E51D32']) ? $generalsetting->sidebar_code : '#ffffff') }}"
                                        style="width: 40px; height: 30px; border: none; padding: 0; background: none;">

                                    <!-- <label class="form-check-label" for="brandcolor-9">Custom Color</label> -->
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- Sidebar Menu Hover -->
                    <div class="form-setting">
                        <div class="theme-title">
                            <a href="javasctipt:void(0);" class="hoverLink" id="side-menu-hover-tab"><img
                                    src="{{ asset('images/preview.svg') }}" alt=""></a>
                            <label>Sidebar Menu Hover</label>
                        </div>
                        <!-- Pop-up modal -->
                        <div class="modal fade modal-color-theme" id="secondary-color-preview" tabindex="-1">
                            <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="modalTitle">Secondary Color Preview</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div id="popover2" class="popover image-preview-pop-over"><img
                                                src="{{ asset('images/secondary-color.jpg') }}" /></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="brand-color-picker">
                            <div class="multy-color-radio">
                                <div class="form-check">
                                    <input class="form-check-input" style="background: #d22730;" type="radio"
                                        name="secondary_code" id="brandcolor-12" value="#d22730"
                                        {{ $generalsetting->secondary_code == '#d22730' ? 'checked' : '' }}>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" style="background: #325232;" type="radio"
                                        name="secondary_code" id="brandcolor-13" value="#325232"
                                        {{ $generalsetting->secondary_code == '#325232' ? 'checked' : '' }}>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" style="background: #DD88CF;" type="radio"
                                        name="secondary_code" id="brandcolor-14" value="#DD88CF80"
                                        {{ $generalsetting->secondary_code == '#DD88CF80' ? 'checked' : '' }}>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" style="background: #ED1F32;" type="radio"
                                        name="secondary_code" id="brandcolor-55" value="#ED1F32"
                                        {{ $generalsetting->secondary_code == '#ED1F32' ? 'checked' : '' }}>
                                </div>
                            </div>
                            <div class="custom-color-radio">
                                <div class="form-check d-flex align-items-center gap-2">
                                    <input class="form-check-input" type="radio" name="secondary_code"
                                        id="brandcolor-8" value="#ffffff"
                                        {{ !is_null($generalsetting->secondary_code) && !in_array($generalsetting->secondary_code, ['#d22730', '#325232', '#DD88CF80', '#ED1F32']) ? 'checked' : '' }}>

                                    <input type="color" id="colorPicker-8"
                                        value="{{ is_null($generalsetting->secondary_code) ? '#ffffff' : (!in_array($generalsetting->secondary_code, ['#d22730', '#325232', '#DD88CF80', '#ED1F32']) ? $generalsetting->secondary_code : '#ffffff') }}"
                                        style="width: 40px; height: 30px; border: none; padding: 0; background: none;">

                                    <!-- <label class="form-check-label" for="brandcolor-8">Custom Color</label> -->
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- Heading background -->
                    <div class="form-setting">
                        <div class="theme-title">
                            <a href="javasctipt:void(0);" class="hoverLink" id="heading-background-tab"><img
                                    src="{{ asset('images/preview.svg') }}" alt=""></a>
                            <label>Heading background</label>
                        </div>
                        <div class="modal fade modal-color-theme" id="heading-background-preview" tabindex="-1">
                            <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="modalTitle">Heading Background Preview</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div id="popover4" class="popover image-preview-pop-over"><img
                                                src="{{ asset('images/heading-background-color.jpg') }}" /></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="brand-color-picker">
                            <div class="multy-color-radio">
                                <div class="form-check">
                                    <input class="form-check-input" style="background: #545859;" type="radio"
                                        name="heading_code" id="brandcolor-15" value="#545859"
                                        {{ $generalsetting->heading_code == '#545859' ? 'checked' : '' }}>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" style="background: #538353;" type="radio"
                                        name="heading_code" id="brandcolor-16" value="#538353"
                                        {{ $generalsetting->heading_code == '#538353' ? 'checked' : '' }}>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" style="background: #DD88CF;" type="radio"
                                        name="heading_code" id="brandcolor-17" value="#DD88CF"
                                        {{ $generalsetting->heading_code == '#DD88CF' ? 'checked' : '' }}>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" style="background: #F2F4F7;" type="radio"
                                        name="heading_code" id="brandcolor-56" value="#F2F4F7"
                                        {{ $generalsetting->heading_code == '#F2F4F7' ? 'checked' : '' }}>
                                </div>
                            </div>
                            <div class="custom-color-radio">
                                <div class="form-check d-flex align-items-center gap-2">
                                    <input class="form-check-input" type="radio" name="heading_code"
                                        id="brandcolor-10" value="#ffffff"
                                        {{ !is_null($generalsetting->heading_code) && !in_array($generalsetting->heading_code, ['#545859', '#538353', '#DD88CF', '#F2F4F7']) ? 'checked' : '' }}>

                                    <input type="color" id="colorPicker-10"
                                        value="{{ is_null($generalsetting->heading_code) ? '#ffffff' : (!in_array($generalsetting->heading_code, ['#545859', '#538353', '#DD88CF', '#F2F4F7']) ? $generalsetting->heading_code : '#ffffff') }}"
                                        style="width: 40px; height: 30px; border: none; padding: 0; background: none;">

                                    <!-- <label class="form-check-label" for="brandcolor-10">Custom Color</label> -->
                                </div>
                            </div>

                        </div>
                    </div>
                    <!-- Default a tag color -->
                    <div class="form-setting">
                        <div class="theme-title">
                            <a href="javasctipt:void(0);" class="hoverLink" id="default-tag-tab"><img
                                    src="{{ asset('images/preview.svg') }}" alt=""></a>
                            <label>Default a tag color</label>
                        </div>
                        <div class="modal fade modal-color-theme" id="default-tag-preview" tabindex="-1">
                            <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="modalTitle">Default a Tag Preview</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div id="popover5" class="popover image-preview-pop-over"><img
                                                src="{{ asset('images/default-tag-color.jpg') }}" /></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="brand-color-picker">
                            <div class="multy-color-radio">
                                <div class="form-check">
                                    <input class="form-check-input" style="background: #d22730;" type="radio"
                                        name="default_tag_code" id="brandcolor-18" value="#d22730"
                                        {{ $generalsetting->default_tag_code == '#d22730' ? 'checked' : '' }}>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" style="background: #C88300;" type="radio"
                                        name="default_tag_code" id="brandcolor-19" value="#c88300"
                                        {{ $generalsetting->default_tag_code == '#c88300' ? 'checked' : '' }}>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" style="background: #DD88CF;" type="radio"
                                        name="default_tag_code" id="brandcolor-20" value="#DD88CF"
                                        {{ $generalsetting->default_tag_code == '#DD88CF' ? 'checked' : '' }}>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" style="background: #E51D32;" type="radio"
                                        name="default_tag_code" id="brandcolor-57" value="#E51D32"
                                        {{ $generalsetting->default_tag_code == '#E51D32' ? 'checked' : '' }}>
                                </div>
                            </div>
                            <div class="custom-color-radio">
                                <div class="form-check d-flex align-items-center gap-2">
                                    <input class="form-check-input" type="radio" name="default_tag_code"
                                        id="brandcolor-11" value="#ffffff"
                                        {{ !is_null($generalsetting->default_tag_code) && !in_array($generalsetting->default_tag_code, ['#d22730', '#c88300', '#DD88CF', '#E51D32']) ? 'checked' : '' }}>

                                    <input type="color" id="colorPicker-11"
                                        value="{{ is_null($generalsetting->default_tag_code) ? '#ffffff' : (!in_array($generalsetting->default_tag_code, ['#d22730', '#c88300', '#DD88CF', '#E51D32']) ? $generalsetting->default_tag_code : '#ffffff') }}"
                                        style="width: 40px; height: 30px; border: none; padding: 0; background: none;">


                                    <!-- <label class="form-check-label" for="brandcolor-11">Custom Color</label> -->
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- Sidebar Menu Text Color -->
                    <div class="form-setting">
                        <div class="theme-title">
                            <a href="javasctipt:void(0);" class="hoverLink" id="sidebar-menu-tab"><img
                                    src="{{ asset('images/preview.svg') }}" alt=""></a>
                            <label>Sidebar Menu Text Color</label>
                        </div>
                        <div class="modal fade modal-color-theme" id="sidebar-menu-tab-preview" tabindex="-1">
                            <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="modalTitle">SideBar Menu Text Preview</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div id="popover5" class="popover image-preview-pop-over"><img
                                                src="{{ asset('images/sidebar-menu-text-color.jpg') }}" /></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="brand-color-picker">
                            <div class="multy-color-radio">
                                <div class="form-check">
                                    <input class="form-check-input" style="background: #fcfcfc;" type="radio"
                                        name="sidebar_text_code" id="brandcolor-21" value="#fcfcfc"
                                        {{ $generalsetting->sidebar_text_code == '#fcfcfc' ? 'checked' : '' }}>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" style="background: #FFF;" type="radio"
                                        name="sidebar_text_code" id="brandcolor-22" value="#ffffff"
                                        {{ $generalsetting->sidebar_text_code == '#ffffff' ? 'checked' : '' }}>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" style="background: #DD88CF;" type="radio"
                                        name="sidebar_text_code" id="brandcolor-23" value="#DD88CF"
                                        {{ $generalsetting->sidebar_text_code == '#DD88CF' ? 'checked' : '' }}>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" style="background: #EAF0F3;" type="radio"
                                        name="sidebar_text_code" id="brandcolor-58" value="#EAF0F3"
                                        {{ $generalsetting->sidebar_text_code == '#EAF0F3' ? 'checked' : '' }}>
                                </div>
                            </div>
                            <div class="custom-color-radio">
                                <div class="form-check d-flex align-items-center gap-2">
                                    <input class="form-check-input" type="radio" name="sidebar_text_code"
                                        id="brandcolor-24" value="#ffffff"
                                        {{ !is_null($generalsetting->sidebar_text_code) && !in_array($generalsetting->sidebar_text_code, ['#fcfcfc', '#ffffff', '#DD88CF', '#EAF0F3']) ? 'checked' : '' }}>

                                    <input type="color" id="colorPicker-24"
                                        value="{{ is_null($generalsetting->sidebar_text_code) ? '#ffffff' : (!in_array($generalsetting->sidebar_text_code, ['#fcfcfc', '#ffffff', '#DD88CF', '#EAF0F3']) ? $generalsetting->sidebar_text_code : '#ffffff') }}"
                                        style="width: 40px; height: 30px; border: none; padding: 0; background: none;">

                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- Course box -->
                    <div class="form-setting">
                        <div class="theme-title">
                            <a href="javasctipt:void(0);" class="hoverLink" id="courses-tab"><img
                                    src="{{ asset('images/preview.svg') }}" alt=""></a>
                            <label>Course Box Color</label>
                        </div>
                        <div class="modal fade modal-color-theme" id="courses-tab-preview" tabindex="-1">
                            <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="modalTitle">Course Preview</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div id="popover5" class="popover image-preview-pop-over"><img
                                                src="{{ asset('images/course-box-color.jpg') }}" /></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="brand-color-picker">
                            <div class="multy-color-radio">
                                <div class="form-check">
                                    <input class="form-check-input" style="background: #333;" type="radio"
                                        name="course_code" id="brandcolor-25" value="#333333"
                                        {{ $generalsetting->course_code == '#333333' ? 'checked' : '' }}>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" style="background: #2D6A50;" type="radio"
                                        name="course_code" id="brandcolor-26" value="#2d6a50"
                                        {{ $generalsetting->course_code == '#2d6a50' ? 'checked' : '' }}>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" style="background: #DD88CF;" type="radio"
                                        name="course_code" id="brandcolor-27" value="#DD88CF"
                                        {{ $generalsetting->course_code == '#DD88CF' ? 'checked' : '' }}>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" style="background: #EE263A;" type="radio"
                                        name="course_code" id="brandcolor-59" value="#EE263A"
                                        {{ $generalsetting->course_code == '#EE263A' ? 'checked' : '' }}>
                                </div>
                            </div>
                            <div class="custom-color-radio">
                                <div class="form-check d-flex align-items-center gap-2">
                                    <input class="form-check-input" type="radio" name="course_code"
                                        id="brandcolor-28" value="#ffffff"
                                        {{ !is_null($generalsetting->course_code) && !in_array($generalsetting->course_code, ['#333333', '#2d6a50', '#DD88CF', '#EE263A']) ? 'checked' : '' }}>

                                    <input type="color" id="colorPicker-28"
                                        value="{{ is_null($generalsetting->course_code) ? '#ffffff' : (!in_array($generalsetting->course_code, ['#333333', '#2d6a50', '#DD88CF', '#EE263A']) ? $generalsetting->course_code : '#ffffff') }}"
                                        style="width: 40px; height: 30px; border: none; padding: 0; background: none;">

                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- Learner box -->
                    <div class="form-setting">
                        <div class="theme-title">
                            <a href="javasctipt:void(0);" class="hoverLink" id="learner-tab"><img
                                    src="{{ asset('images/preview.svg') }}" alt=""></a>
                            <label>Learner Box Color</label>
                        </div>
                        <div class="modal fade modal-color-theme" id="learner-tab-preview" tabindex="-1">
                            <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="modalTitle">Learner Preview</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div id="popover5" class="popover image-preview-pop-over"><img
                                                src="{{ asset('images/learner-box-color.jpg') }}" /></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="brand-color-picker">
                            <div class="multy-color-radio">
                                <div class="form-check">
                                    <input class="form-check-input" style="background: #FFC700;" type="radio"
                                        name="learner_code" id="brandcolor-29" value="#ffc700"
                                        {{ $generalsetting->learner_code == '#ffc700' ? 'checked' : '' }}>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" style="background: #7D3250;" type="radio"
                                        name="learner_code" id="brandcolor-30" value="#7d3250"
                                        {{ $generalsetting->learner_code == '#7d3250' ? 'checked' : '' }}>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" style="background: #DD88CF;" type="radio"
                                        name="learner_code" id="brandcolor-31" value="#DD88CF"
                                        {{ $generalsetting->learner_code == '#DD88CF' ? 'checked' : '' }}>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" style="background: #16865A;" type="radio"
                                        name="learner_code" id="brandcolor-60" value="#16865A"
                                        {{ $generalsetting->learner_code == '#16865A' ? 'checked' : '' }}>
                                </div>
                            </div>
                            <div class="custom-color-radio">
                                <div class="form-check d-flex align-items-center gap-2">
                                    <input class="form-check-input" type="radio" name="learner_code"
                                        id="brandcolor-32" value="#ffffff"
                                        {{ !is_null($generalsetting->learner_code) && !in_array($generalsetting->learner_code, ['#ffc700', '#7d3250', '#DD88CF', '#16865A']) ? 'checked' : '' }}>

                                    <input type="color" id="colorPicker-32"
                                        value="{{ is_null($generalsetting->learner_code) ? '#ffffff' : (!in_array($generalsetting->learner_code, ['#ffc700', '#7d3250', '#DD88CF', '#16865A']) ? $generalsetting->learner_code : '#ffffff') }}"
                                        style="width: 40px; height: 30px; border: none; padding: 0; background: none;">

                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- Learning path box -->
                    <div class="form-setting">
                        <div class="theme-title">
                            <a href="javasctipt:void(0);" class="hoverLink" id="learning-path-tab"><img
                                    src="{{ asset('images/preview.svg') }}" alt=""></a>
                            <label>Learning Path Box</label>
                        </div>
                        <div class="modal fade modal-color-theme" id="learning-path-preview" tabindex="-1">
                            <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="modalTitle">Learner Path Preview</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div id="popover5" class="popover image-preview-pop-over"><img
                                                src="{{ asset('images/learning-path-box.jpg') }}" /></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="brand-color-picker">
                            <div class="multy-color-radio">
                                <div class="form-check">
                                    <input class="form-check-input" style="background: #FF953A;" type="radio"
                                        name="learning_path_code" id="brandcolor-33" value="#ff953a"
                                        {{ $generalsetting->learning_path_code == '#ff953a' ? 'checked' : '' }}>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" style="background: #4B2D6E;" type="radio"
                                        name="learning_path_code" id="brandcolor-34" value="#4b2d6e"
                                        {{ $generalsetting->learning_path_code == '#4b2d6e' ? 'checked' : '' }}>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" style="background: #DD88CF;" type="radio"
                                        name="learning_path_code" id="brandcolor-35" value="#DD88CF"
                                        {{ $generalsetting->learning_path_code == '#DD88CF' ? 'checked' : '' }}>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" style="background: #9954DC;" type="radio"
                                        name="learning_path_code" id="brandcolor-61" value="#9954DC"
                                        {{ $generalsetting->learning_path_code == '#9954DC' ? 'checked' : '' }}>
                                </div>
                            </div>
                            <div class="custom-color-radio">
                                <div class="form-check d-flex align-items-center gap-2">
                                    <input class="form-check-input" type="radio" name="learning_path_code"
                                        id="brandcolor-36" value="#ffffff"
                                        {{ !is_null($generalsetting->learning_path_code) && !in_array($generalsetting->learning_path_code, ['#ff953a', '#4b2d6e', '#DD88CF', '#9954DC']) ? 'checked' : '' }}>

                                    <input type="color" id="colorPicker-36"
                                        value="{{ is_null($generalsetting->learning_path_code) ? '#ffffff' : (!in_array($generalsetting->learning_path_code, ['#ff953a', '#4b2d6e', '#DD88CF', '#9954DC']) ? $generalsetting->learning_path_code : '#ffffff') }}"
                                        style="width: 40px; height: 30px; border: none; padding: 0; background: none;">

                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- Total group box  -->
                    <div class="form-setting">
                        <div class="theme-title">
                            <a href="javasctipt:void(0);" class="hoverLink" id="total-group-tab"><img
                                    src="{{ asset('images/preview.svg') }}" alt=""></a>
                            <label>Total Group Box</label>
                        </div>
                        <div class="modal fade modal-color-theme" id="total-group-preview" tabindex="-1">
                            <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="modalTitle">Total Group Preview</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div id="popover5" class="popover image-preview-pop-over"><img
                                                src="{{ asset('images/total-group-box.jpg') }}" /></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="brand-color-picker">
                            <div class="multy-color-radio">
                                <div class="form-check">
                                    <input class="form-check-input" style="background: #FF3A21;" type="radio"
                                        name="total_group_code" id="brandcolor-37" value="#ff3a21"
                                        {{ $generalsetting->total_group_code == '#ff3a21' ? 'checked' : '' }}>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" style="background: #A03C23;" type="radio"
                                        name="total_group_code" id="brandcolor-38" value="#a03c23"
                                        {{ $generalsetting->total_group_code == '#a03c23' ? 'checked' : '' }}>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" style="background: #DD88CF;" type="radio"
                                        name="total_group_code" id="brandcolor-39" value="#DD88CF"
                                        {{ $generalsetting->total_group_code == '#DD88CF' ? 'checked' : '' }}>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" style="background: #EF8A17;" type="radio"
                                        name="total_group_code" id="brandcolor-62" value="#EF8A17"
                                        {{ $generalsetting->total_group_code == '#EF8A17' ? 'checked' : '' }}>
                                </div>
                            </div>
                            <div class="custom-color-radio">
                                <div class="form-check d-flex align-items-center gap-2">
                                    <input class="form-check-input" type="radio" name="total_group_code"
                                        id="brandcolor-40" value="#ffffff"
                                        {{ !is_null($generalsetting->total_group_code) && !in_array($generalsetting->total_group_code, ['#ff3a21', '#a03c23', '#DD88CF', '#EF8A17']) ? 'checked' : '' }}>

                                    <input type="color" id="colorPicker-40"
                                        value="{{ is_null($generalsetting->total_group_code) ? '#ffffff' : (!in_array($generalsetting->total_group_code, ['#ff3a21', '#a03c23', '#DD88CF', '#EF8A17']) ? $generalsetting->total_group_code : '#ffffff') }}"
                                        style="width: 40px; height: 30px; border: none; padding: 0; background: none;">

                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- Courses In progress box -->
                    <div class="form-setting">
                        <div class="theme-title">
                            <a href="javasctipt:void(0);" class="hoverLink" id="course-in-progress-tab"><img
                                    src="{{ asset('images/preview.svg') }}" alt=""></a>
                            <label>Courses In Progress Box</label>
                        </div>
                        <div class="modal fade modal-color-theme" id="course-in-progress-preview" tabindex="-1">
                            <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="modalTitle">Courses In Progress Preview</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div id="popover5" class="popover image-preview-pop-over"><img
                                                src="{{ asset('images/courses-in-progress-box.jpg') }}" /></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="brand-color-picker">
                            <div class="multy-color-radio">
                                <div class="form-check">
                                    <input class="form-check-input" style="background: #333;" type="radio"
                                        name="course_inprogress_code" id="brandcolor-41" value="#333333"
                                        {{ $generalsetting->course_inprogress_code == '#333333' ? 'checked' : '' }}>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" style="background: #C38200;" type="radio"
                                        name="course_inprogress_code" id="brandcolor-42" value="#c38200"
                                        {{ $generalsetting->course_inprogress_code == '#c38200' ? 'checked' : '' }}>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" style="background: #DD88CF;" type="radio"
                                        name="course_inprogress_code" id="brandcolor-43" value="#DD88CF"
                                        {{ $generalsetting->course_inprogress_code == '#DD88CF' ? 'checked' : '' }}>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" style="background: #D83F60;" type="radio"
                                        name="course_inprogress_code" id="brandcolor-63" value="#D83F60"
                                        {{ $generalsetting->course_inprogress_code == '#D83F60' ? 'checked' : '' }}>
                                </div>
                            </div>
                            <div class="custom-color-radio">
                                <div class="form-check d-flex align-items-center gap-2">
                                    <input class="form-check-input" type="radio" name="course_inprogress_code"
                                        id="brandcolor-44" value="#ffffff"
                                        {{ !is_null($generalsetting->course_inprogress_code) && !in_array($generalsetting->course_inprogress_code, ['#333333', '#c38200', '#DD88CF', '#D83F60']) ? 'checked' : '' }}>

                                    <input type="color" id="colorPicker-44"
                                        value="{{ is_null($generalsetting->course_inprogress_code) ? '#ffffff' : (!in_array($generalsetting->course_inprogress_code, ['#333333', '#c38200', '#DD88CF', '#D83F60']) ? $generalsetting->course_inprogress_code : '#ffffff') }}"
                                        style="width: 40px; height: 30px; border: none; padding: 0; background: none;">

                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- Courses completed box -->
                    <div class="form-setting">
                        <div class="theme-title">
                            <a href="javasctipt:void(0);" class="hoverLink" id="course-completed-tab"><img
                                    src="{{ asset('images/preview.svg') }}" alt=""></a>
                            <label>Courses Completed Box</label>
                        </div>
                        <div class="modal fade modal-color-theme" id="course-completed-preview" tabindex="-1">
                            <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="modalTitle">Courses Completed Preview</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div id="popover5" class="popover image-preview-pop-over"><img
                                                src="{{ asset('images/courses-completed-box.jpg') }}" /></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="brand-color-picker">
                            <div class="multy-color-radio">
                                <div class="form-check">
                                    <input class="form-check-input" style="background: #FF953A;" type="radio"
                                        name="course_completed_code" id="brandcolor-45" value="#ff953a"
                                        {{ $generalsetting->course_completed_code == '#ff953a' ? 'checked' : '' }}>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" style="background: #008C73;" type="radio"
                                        name="course_completed_code" id="brandcolor-46" value="#008c73"
                                        {{ $generalsetting->course_completed_code == '#008c73' ? 'checked' : '' }}>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" style="background: #DD88CF;" type="radio"
                                        name="course_completed_code" id="brandcolor-47" value="#DD88CF"
                                        {{ $generalsetting->course_completed_code == '#DD88CF' ? 'checked' : '' }}>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" style="background: #2473E8;" type="radio"
                                        name="course_completed_code" id="brandcolor-64" value="#2473E8"
                                        {{ $generalsetting->course_completed_code == '#2473E8' ? 'checked' : '' }}>
                                </div>
                            </div>
                            <div class="custom-color-radio">
                                <div class="form-check d-flex align-items-center gap-2">
                                    <input class="form-check-input" type="radio" name="course_completed_code"
                                        id="brandcolor-48" value="#ffffff"
                                        {{ !is_null($generalsetting->course_completed_code) && !in_array($generalsetting->course_completed_code, ['#ff953a', '#008c73', '#DD88CF', '#2473E8']) ? 'checked' : '' }}>

                                    <input type="color" id="colorPicker-48"
                                        value="{{ is_null($generalsetting->course_completed_code) ? '#ffffff' : (!in_array($generalsetting->course_completed_code, ['#ff953a', '#008c73', '#DD88CF', '#2473E8']) ? $generalsetting->course_completed_code : '#ffffff') }}"
                                        style="width: 40px; height: 30px; border: none; padding: 0; background: none;">

                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- Certificates Box -->
                    <div class="form-setting">
                        <div class="theme-title">
                            <a href="javasctipt:void(0);" class="hoverLink" id="certificate-tab"><img
                                    src="{{ asset('images/preview.svg') }}" alt=""></a>
                            <label>Certificates Box</label>
                        </div>
                        <div class="modal fade modal-color-theme" id="certificate-preview" tabindex="-1">
                            <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="modalTitle">Certificates Preview</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div id="popover5" class="popover image-preview-pop-over"><img
                                                src="{{ asset('images/certificates-box.jpg') }}" /></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="brand-color-picker">
                            <div class="multy-color-radio">
                                <div class="form-check">
                                    <input class="form-check-input" style="background: #FF3A21;" type="radio"
                                        name="certificate_code" id="brandcolor-49" value="#ff3a21"
                                        {{ $generalsetting->certificate_code == '#ff3a21' ? 'checked' : '' }}>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" style="background: #8C4628;" type="radio"
                                        name="certificate_code" id="brandcolor-50" value="#8c4628"
                                        {{ $generalsetting->certificate_code == '#8c4628' ? 'checked' : '' }}>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" style="background: #DD88CF;" type="radio"
                                        name="certificate_code" id="brandcolor-51" value="#DD88CF"
                                        {{ $generalsetting->certificate_code == '#DD88CF' ? 'checked' : '' }}>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" style="background: #16865A;" type="radio"
                                        name="certificate_code" id="brandcolor-65" value="#16865A"
                                        {{ $generalsetting->certificate_code == '#16865A' ? 'checked' : '' }}>
                                </div>
                            </div>
                            <div class="custom-color-radio">
                                <div class="form-check d-flex align-items-center gap-2">
                                    <input class="form-check-input" type="radio" name="certificate_code"
                                        id="brandcolor-52" value="#ffffff"
                                        {{ !is_null($generalsetting->certificate_code) && !in_array($generalsetting->certificate_code, ['#ff3a21', '#8c4628', '#DD88CF', '#16865A']) ? 'checked' : '' }}>

                                    <input type="color" id="colorPicker-52"
                                        value="{{ is_null($generalsetting->certificate_code) ? '#ffffff' : (!in_array($generalsetting->certificate_code, ['#ff3a21', '#8c4628', '#DD88CF', '#16865A']) ? $generalsetting->certificate_code : '#ffffff') }}"
                                        style="width: 40px; height: 30px; border: none; padding: 0; background: none;">

                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- Responsive -->
                    <div class="theme-setting-title theme-setting-title-mob">
                        <div class="comb-title">
                            <div class="comb-check">
                                <input class="comb-check-input form-check-input" type="radio" name="combination_3"
                                    id="theme-comb13">
                                <img src="{{ asset('images/arrow-up.svg') }}" alt="">
                            </div>
                            <label for="theme-comb13">Comb 1</label>
                        </div>
                        <div class="comb-title">
                            <div class="comb-check">
                                <input class="comb-check-input form-check-input" type="radio" name="combination_3"
                                    id="theme-comb23">
                                <img src="{{ asset('images/arrow-up.svg') }}" alt="">
                            </div>
                            <label for="theme-comb23">Comb 2</label>
                        </div>
                        <div class="comb-title">
                            <div class="comb-check">
                                <input class="comb-check-input form-check-input" type="radio" name="combination_3"
                                    id="theme-comb33">
                                <img src="{{ asset('images/arrow-up.svg') }}" alt="">
                            </div>
                            <label for="theme-comb33">Comb 3</label>
                        </div>
                        <div class="comb-title">
                            <div class="comb-check">
                                <input class="comb-check-input form-check-input" type="radio" name="combination_3"
                                    id="theme-comb43">
                                <img src="{{ asset('images/arrow-up.svg') }}" alt="">
                            </div>
                            <label for="theme-comb43">Comb 4</label>
                        </div>
                        <div class="comb-title"><img src="{{ asset('images/arrow-up.svg') }}"
                                alt="">Customize</div>
                    </div>
                </div>

                <div id="custom_theme_errors" class="text-danger mb-3"></div>
                <input type="hidden" name="theme_type" value="">
                <div class="d-flex align-items-center justify-content-end gap-3 pt-4">
                    <div class="reload-btn-set">
                        <a href="javascript:void(0);" onclick="reload()" class="common-btn"><i class="ti ti-refresh m-0"></i>Refresh</a>
                    </div>
                    <div class="form-setting m-0">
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
        $('#theme-comb1, #theme-comb12, #theme-comb13').change(function() {
            if ($(this).prop('checked')) {
                $('#brandcolor-1').prop('checked', true);
                $('#brandcolor-4').prop('checked', true);
                $('#brandcolor-12').prop('checked', true);
                $('#brandcolor-15').prop('checked', true);
                $('#brandcolor-18').prop('checked', true);
                $('#brandcolor-21').prop('checked', true);
                $('#brandcolor-25').prop('checked', true);
                $('#brandcolor-29').prop('checked', true);
                $('#brandcolor-33').prop('checked', true);
                $('#brandcolor-37').prop('checked', true);
                $('#brandcolor-41').prop('checked', true);
                $('#brandcolor-45').prop('checked', true);
                $('#brandcolor-49').prop('checked', true);
                $('#theme-comb1').prop('checked', true);
                $('#theme-comb12').prop('checked', true);
                $('#theme-comb13').prop('checked', true);
            }
        });

        $('#theme-comb2, #theme-comb22, #theme-comb23').change(function() {
            if ($(this).prop('checked')) {
                $('#brandcolor-2').prop('checked', true);
                $('#brandcolor-5').prop('checked', true);
                $('#brandcolor-13').prop('checked', true);
                $('#brandcolor-16').prop('checked', true);
                $('#brandcolor-19').prop('checked', true);
                $('#brandcolor-22').prop('checked', true);
                $('#brandcolor-26').prop('checked', true);
                $('#brandcolor-30').prop('checked', true);
                $('#brandcolor-34').prop('checked', true);
                $('#brandcolor-38').prop('checked', true);
                $('#brandcolor-42').prop('checked', true);
                $('#brandcolor-46').prop('checked', true);
                $('#brandcolor-50').prop('checked', true);
                $('#theme-comb2').prop('checked', true);
                $('#theme-comb22').prop('checked', true);
                $('#theme-comb23').prop('checked', true);
            }
        });

        $('#theme-comb3, #theme-comb32, #theme-comb33').change(function() {
            if ($(this).prop('checked')) {
                $('#brandcolor-3').prop('checked', true);
                $('#brandcolor-6').prop('checked', true);
                $('#brandcolor-14').prop('checked', true);
                $('#brandcolor-17').prop('checked', true);
                $('#brandcolor-20').prop('checked', true);
                $('#brandcolor-23').prop('checked', true);
                $('#brandcolor-27').prop('checked', true);
                $('#brandcolor-31').prop('checked', true);
                $('#brandcolor-35').prop('checked', true);
                $('#brandcolor-39').prop('checked', true);
                $('#brandcolor-43').prop('checked', true);
                $('#brandcolor-47').prop('checked', true);
                $('#brandcolor-51').prop('checked', true);
                $('#theme-comb3').prop('checked', true);
                $('#theme-comb32').prop('checked', true);
                $('#theme-comb33').prop('checked', true);
            }
        });

        $('#theme-comb4, #theme-comb42, #theme-comb43').change(function() {
            if ($(this).prop('checked')) {
                $('#brandcolor-53').prop('checked', true);
                $('#brandcolor-54').prop('checked', true);
                $('#brandcolor-55').prop('checked', true);
                $('#brandcolor-56').prop('checked', true);
                $('#brandcolor-57').prop('checked', true);
                $('#brandcolor-58').prop('checked', true);
                $('#brandcolor-59').prop('checked', true);
                $('#brandcolor-60').prop('checked', true);
                $('#brandcolor-61').prop('checked', true);
                $('#brandcolor-62').prop('checked', true);
                $('#brandcolor-63').prop('checked', true);
                $('#brandcolor-64').prop('checked', true);
                $('#brandcolor-65').prop('checked', true);
                $('#theme-comb4').prop('checked', true);
                $('#theme-comb42').prop('checked', true);
                $('#theme-comb43').prop('checked', true);
            }
        });

    });
</script>
<script>
    $(document).ready(function() {

        // Function to check/uncheck theme combination based on the selected radio buttons
        function checkCombination() {
            //theme-1 button
            if ($('#brandcolor-1').prop('checked') &&
                $('#brandcolor-4').prop('checked') &&
                $('#brandcolor-12').prop('checked') &&
                $('#brandcolor-15').prop('checked') &&
                $('#brandcolor-18').prop('checked') &&
                $('#brandcolor-21').prop('checked') &&
                $('#brandcolor-25').prop('checked') &&
                $('#brandcolor-29').prop('checked') &&
                $('#brandcolor-33').prop('checked') &&
                $('#brandcolor-37').prop('checked') &&
                $('#brandcolor-41').prop('checked') &&
                $('#brandcolor-45').prop('checked') &&
                $('#brandcolor-49').prop('checked')) {
                $('#theme-comb1').prop('checked', true);
                $('#theme-comb12').prop('checked', true);
                $('#theme-comb13').prop('checked', true);
            } else {
                $('#theme-comb1').prop('checked', false);
                $('#theme-comb12').prop('checked', false);
                $('#theme-comb13').prop('checked', false);
            }

            //theme-2 button
            if ($('#brandcolor-2').prop('checked') &&
                $('#brandcolor-5').prop('checked') &&
                $('#brandcolor-13').prop('checked') &&
                $('#brandcolor-16').prop('checked') &&
                $('#brandcolor-19').prop('checked') &&
                $('#brandcolor-22').prop('checked') &&
                $('#brandcolor-26').prop('checked') &&
                $('#brandcolor-30').prop('checked') &&
                $('#brandcolor-34').prop('checked') &&
                $('#brandcolor-38').prop('checked') &&
                $('#brandcolor-42').prop('checked') &&
                $('#brandcolor-46').prop('checked') &&
                $('#brandcolor-50').prop('checked')) {
                $('#theme-comb2').prop('checked', true);
                $('#theme-comb22').prop('checked', true);
                $('#theme-comb23').prop('checked', true);
            } else {
                $('#theme-comb2').prop('checked', false);
                $('#theme-comb22').prop('checked', false);
                $('#theme-comb23').prop('checked', false);
            }

            //theme-3 button
            if ($('#brandcolor-3').prop('checked') &&
                $('#brandcolor-6').prop('checked') &&
                $('#brandcolor-14').prop('checked') &&
                $('#brandcolor-17').prop('checked') &&
                $('#brandcolor-20').prop('checked') &&
                $('#brandcolor-23').prop('checked') &&
                $('#brandcolor-27').prop('checked') &&
                $('#brandcolor-31').prop('checked') &&
                $('#brandcolor-35').prop('checked') &&
                $('#brandcolor-39').prop('checked') &&
                $('#brandcolor-43').prop('checked') &&
                $('#brandcolor-47').prop('checked') &&
                $('#brandcolor-51').prop('checked')) {
                $('#theme-comb3').prop('checked', true);
                $('#theme-comb32').prop('checked', true);
                $('#theme-comb33').prop('checked', true);
            } else {
                $('#theme-comb3').prop('checked', false);
                $('#theme-comb32').prop('checked', false);
                $('#theme-comb33').prop('checked', false);
            }

            if ($('#brandcolor-53').prop('checked') &&
                $('#brandcolor-54').prop('checked') &&
                $('#brandcolor-55').prop('checked') &&
                $('#brandcolor-56').prop('checked') &&
                $('#brandcolor-57').prop('checked') &&
                $('#brandcolor-58').prop('checked') &&
                $('#brandcolor-59').prop('checked') &&
                $('#brandcolor-60').prop('checked') &&
                $('#brandcolor-61').prop('checked') &&
                $('#brandcolor-62').prop('checked') &&
                $('#brandcolor-63').prop('checked') &&
                $('#brandcolor-64').prop('checked') &&
                $('#brandcolor-65').prop('checked')) {
                $('#theme-comb4').prop('checked', true);
                $('#theme-comb42').prop('checked', true);
                $('#theme-comb43').prop('checked', true);
            } else {
                $('#theme-comb4').prop('checked', false);
                $('#theme-comb42').prop('checked', false);
                $('#theme-comb43').prop('checked', false);
            }
        }


        $('input[type="radio"][name="color_code"], input[type="radio"][name="sidebar_code"], input[type="radio"][name="secondary_code"], input[type="radio"][name="heading_code"], input[type="radio"][name="default_tag_code"], input[type="radio"][name="sidebar_text_code"], input[type="radio"][name="course_code"], input[type="radio"][name="learner_code"], input[type="radio"][name="learning_path_code"], input[type="radio"][name="total_group_code"], input[type="radio"][name="course_inprogress_code"], input[type="radio"][name="course_completed_code"], input[type="radio"][name="certificate_code"]')
            .change(function() {
                checkCombination();
            });

        // Initial check when the page loads
        checkCombination();
    });

    //This is for custom color picker to uncheck the main combination button
    $(document).ready(function() {
        $('#colorPicker-7, #colorPicker-8, #colorPicker-9, #colorPicker-10, #colorPicker-11, #colorPicker-24, #colorPicker-28, #colorPicker-32, #colorPicker-36, #colorPicker-40, #colorPicker-44, #colorPicker-48, #colorPicker-52')
            .change(function() {
                if ($(this).val()) {
                    $('#theme-comb1, #theme-comb12, #theme-comb13, #theme-comb2, #theme-comb22, #theme-comb23, #theme-comb3, #theme-comb32, #theme-comb33, #theme-comb4, #theme-comb42, #theme-comb43')
                        .prop('checked', false);
                }
            });
    });
</script>

<script>
    $('#primary-color-tab').click(function() {
        $('#primary-color-preview').modal('show');
    });

    $('#secondary-color-tab').click(function() {
        $('#secondary-color-preview').modal('show');
    });

    $('#side-menu-hover-tab').click(function() {
        $('#side-menu-hover-preview').modal('show');
    });

    $('#heading-background-tab').click(function() {
        $('#heading-background-preview').modal('show');
    });

    $('#default-tag-tab').click(function() {
        $('#default-tag-preview').modal('show');
    });

    $('#sidebar-menu-tab').click(function() {
        $('#sidebar-menu-tab-preview').modal('show');
    });

    $('#courses-tab').click(function() {
        $('#courses-tab-preview').modal('show');
    });

    $('#learner-tab').click(function() {
        $('#learner-tab-preview').modal('show');
    });

    $('#learning-path-tab').click(function() {
        $('#learning-path-preview').modal('show');
    });

    $('#total-group-tab').click(function() {
        $('#total-group-preview').modal('show');
    });

    $('#course-in-progress-tab').click(function() {
        $('#course-in-progress-preview').modal('show');
    });

    $('#course-completed-tab').click(function() {
        $('#course-completed-preview').modal('show');
    });

    $('#certificate-tab').click(function() {
        $('#certificate-preview').modal('show');
    });
</script>

<script>
    function reload() {
        location.reload();
    }
</script>

<!-- <script>
    $('.hoverLink').hover(
        function() {
            const $this = $(this);
            const $popover = $($this.data('popover'));
            const offset = $this.offset();
            $popover.css({
                top: offset.top + $this.outerHeight(),
                left: offset.left,
                display: 'block'
            });
        },
        function() {
            const $popover = $($(this).data('popover'));
            $popover.hide();
        }
    );
</script> -->


<script>
    $(document).ready(function() {
        function setThemeTypeBySwitch() {
            if ($('#flexSwitchCheckDefault').is(':checked')) {
                $('#show-custom-setting').slideUp(0);
                $('input[name="theme_type"]').val('default_theme');
            } else {
                $('#show-custom-setting').slideDown(0);
                $('input[name="theme_type"]').val('custom_theme');
            }
        }
        setThemeTypeBySwitch();

        $('#flexSwitchCheckDefault').change(function() {
            setThemeTypeBySwitch();
        });
    });
</script>

<!-- <script>
    const colorPicker = document.getElementById('colorPicker-7');
    const radio = document.getElementById('brandcolor-7');

    colorPicker.addEventListener('input', function() {
        radio.value = this.value;
        radio.checked = true;
    });
</script> -->


<script>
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

    function upzip_conv1(event) {
        var file = event.target.files[0];
        if (file) {
            var fileURL = URL.createObjectURL(file);
            // var preview = document.getElementById("companylogo-browser");
            var preview = document.querySelector(".fileuploadimg1"); // Selects the first element with this class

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

    function support_drag_fav() {
        document.getElementById('CompanylogofileZip_fav').parentNode.classList.add('dragging');
    }

    function support_drop_fav() {
        document.getElementById('CompanylogofileZip_fav').parentNode.classList.remove('dragging');
    }
</script>

<script>
    $(document).ready(function() {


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
                        "{{ getCompanylogo(get_general_settings()->company_logo) }}");
                    $(element).next('label.error').remove();
                    $('.companylogo').removeClass('upload-file-error');
                }, 3000);

                return false;
            }

            return true;
        }, "The image size should not be greater than 2MB.");


        $.validator.addMethod("faviconfileSize", function(value, element, param) {
            if (element.files.length === 0) {
                return true;
            }
            let fileSize = element.files[0].size;

            if (fileSize > param) {
                $(element).val('');
                element.value = '';

                setTimeout(function($element) {
                    $('#uploadzip-conv-browser1 img').attr('src',
                        "{{ getFavicon(get_general_settings()->favicon) }}");
                    $(element).next('label.error').remove();
                    $('.favicon-browser').removeClass('upload-file-error');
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
                        "{{ getCompanylogo(get_general_settings()->company_logo) }}");
                    $(element).next('label.error').remove();
                    $('.companylogo').removeClass('upload-file-error');
                }, 3000);

                return false;
            }

            return true;
        }, "Please upload Company Logo in JPG, PNG, JPEG or SVG format only.");

        $.validator.addMethod("faviconfileType", function(value, element, allowedTypes) {
            if (!element.files || element.files.length === 0) {
                return true;
            }
            let fileName = element.files[0].name;
            let fileExtension = fileName.split('.').pop().toLowerCase();

            if (!allowedTypes.includes(fileExtension)) {
                $(element).val('');
                element.value = '';

                setTimeout(function($element) {
                    $('#uploadzip-conv-browser1 img').attr('src',
                        "{{ getFavicon(get_general_settings()->favicon) }}");
                    $(element).next('label.error').remove();
                    $('.favicon-browser').removeClass('upload-file-error');
                }, 3000);

                return false;
            }

            return true;
        }, "Please upload Favicon in JPG, PNG, JPEG or SVG format only.");


        let validator = $("#settingform").validate({
            rules: {
                company_logo: {
                    fileType: ["jpg", "jpeg", "png", 'svg'],
                    fileSize: 2097152 // 2MB in bytes
                },
                favicon: {
                    faviconfileType: ["jpg", "jpeg", "png", 'svg'],
                    faviconfileSize: 2097152 // 2MB in bytes
                },
                company_name: {
                    required: true,
                    maxlength: 255,
                },
                certificate_company_name: {
                    required: true,
                    maxlength: 255,
                },
                tagline: {
                    required: true,
                    maxlength: 255,
                },
                'course_id[]': {
                    required: true,
                    minlength: 1
                },
                color_code: {
                    required: {
                        depends: function() {
                            return $('input[name="theme_type"]').val() === 'custom_theme';
                        }
                    }
                },
                secondary_code: {
                    required: {
                        depends: function() {
                            return $('input[name="theme_type"]').val() === 'custom_theme';
                        }
                    }
                },
                sidebar_code: {
                    required: {
                        depends: function() {
                            return $('input[name="theme_type"]').val() === 'custom_theme';
                        }
                    }
                },
                heading_code: {
                    required: {
                        depends: function() {
                            return $('input[name="theme_type"]').val() === 'custom_theme';
                        }
                    }
                },
                default_tag_code: {
                    required: {
                        depends: function() {
                            return $('input[name="theme_type"]').val() === 'custom_theme';
                        }
                    }
                },
                sidebar_text_code: {
                    required: {
                        depends: function() {
                            return $('input[name="theme_type"]').val() === 'custom_theme';
                        }
                    }
                },
                course_code: {
                    required: {
                        depends: function() {
                            return $('input[name="theme_type"]').val() === 'custom_theme';
                        }
                    }
                },
                learner_code: {
                    required: {
                        depends: function() {
                            return $('input[name="theme_type"]').val() === 'custom_theme';
                        }
                    }
                },
                learning_path_code: {
                    required: {
                        depends: function() {
                            return $('input[name="theme_type"]').val() === 'custom_theme';
                        }
                    }
                },
                total_group_code: {
                    required: {
                        depends: function() {
                            return $('input[name="theme_type"]').val() === 'custom_theme';
                        }
                    }
                },
                course_inprogress_code: {
                    required: {
                        depends: function() {
                            return $('input[name="theme_type"]').val() === 'custom_theme';
                        }
                    }
                },
                course_completed_code: {
                    required: {
                        depends: function() {
                            return $('input[name="theme_type"]').val() === 'custom_theme';
                        }
                    }
                },
                certificate_code: {
                    required: {
                        depends: function() {
                            return $('input[name="theme_type"]').val() === 'custom_theme';
                        }
                    }
                }
            },
            messages: {
                company_logo: {
                    fileSize: "The image size should not be greater than 2MB"
                },
                company_name: {
                    required: "Please enter Company Name",
                    maxlength: "Maximum length is 255 characters"
                },
                certificate_company_name: {
                    required: "Please enter Certificate Company Name",
                    maxlength: "Maximum length is 255 characters"
                },
                tagline: {
                    required: "Please enter Tagline",
                    maxlength: "Maximum length is 255 characters"
                },
                'course_id[]': {
                    required: "Please select at least one course.",
                    minlength: "Please select at least one course."
                },
                color_code: {
                    required: "Required",
                },
                secondary_code: {
                    required: "Required",
                },
                sidebar_code: {
                    required: "Required",
                },
                heading_code: {
                    required: "Required",
                },
                default_tag_code: {
                    required: "Required",
                },
                sidebar_text_code: {
                    required: "Required",
                },
                course_code: {
                    required: "Required",
                },
                learner_code: {
                    required: "Required",
                },
                learning_path_code: {
                    required: "Required",
                },
                total_group_code: {
                    required: "Required",
                },
                course_inprogress_code: {
                    required: "Required",
                },
                course_completed_code: {
                    required: "Required",
                },
                certificate_code: {
                    required: "Required",
                }
            },

            errorPlacement: function(error, element) {
                error.insertAfter(element);

                if (element.attr('name') === 'course_id[]') {
                    error.insertAfter($("#course_for_contractors"));
                } else {
                    error.insertAfter(element);
                }

                if (element.attr('name') === 'company_logo') {
                    $('.companylogo').addClass('upload-file-error');
                }

                if (element.attr('name') === 'favicon') {
                    $('.favicon-browser').addClass('upload-file-error');
                }

                // if (element.attr('name') === 'company_logo') {
                //    $('.companylogo').addClass('upload-file-error');
                // }

                // if (element.attr('name') === 'favicon') {
                //    $('.favicon-browser').addClass('upload-file-error');
                // }

                // const customFields = [
                //    "color_code",
                //    "secondary_code",
                //    "sidebar_code",
                //    "heading_code",
                //    "default_tag_code",
                // ];

                // if (customFields.includes(element.attr("name"))) {
                //    // element.closest('.brand-color-picker').after('<div class="text-danger">'+error.text()+'</div>'); // Remove any existing error messages
                //    // error.insertBefore(element); // default placement
                // }
            },
            highlight: function(element) {
                if ($(element).attr('name') === 'course_id[]') {
                    $(element).next(".select2-container").find(".select2-selection--multiple")
                        .addClass("form-control is-invalid");
                }
                $(element).addClass("is-invalid");
            },
            unhighlight: function(element) {
                if ($(element).attr('name') === 'course_id[]') {
                    $(element).next(".select2-container").find(".select2-selection--multiple")
                        .removeClass("form-control is-invalid");
                }
                $(element).removeClass("is-invalid");
                // $(element).closest('.brand-color-picker').find('.text-danger').remove(); // Remove the error message
            },
            submitHandler: function(form, event) {
                event.preventDefault();

                let colorSuffixMap = {
                    color_code: 7,
                    secondary_code: 8,
                    sidebar_code: 9,
                    heading_code: 10,
                    default_tag_code: 11,
                    sidebar_text_code: 24,
                    course_code: 28,
                    learner_code: 32,
                    learning_path_code: 36,
                    total_group_code: 40,
                    course_inprogress_code: 44,
                    course_completed_code: 48,
                    certificate_code: 52
                };
                // Get the selected color values from the radio buttons
                Object.entries(colorSuffixMap).forEach(([field, suffix]) => {
                    const colorPicker = document.getElementById('colorPicker-' + suffix);
                    const radio = document.getElementById('brandcolor-' + suffix);

                    if (colorPicker && radio && radio.checked) {
                        radio.value = colorPicker.value;
                    }
                });

                let setting_id = $("#settingform input[name=setting_id]").val();

                let url = "{{ route('settings.update', ['id' => ':id']) }}".replace(':id',
                    setting_id);

                let method = "PUT";

                // Create FormData object
                let formData = new FormData(form);
                formData.append("_method", method);

                // Append the selected image
                let companylogo = $("#PFUploadPhoto")[0].files[0];
                if (companylogo) {
                    formData.append("company_logo", companylogo);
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
                            // settingshow(); 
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
            $("#settingform").validate().element(this);
        });

        $("#favicon").on("change", function() {
            $("#settingform").validate().element(this);
        });

        $("#course_id").on('change', function() {
            console.log('working');
            $("#settingform").validate().element(this);
        });

    });
</script>

<script>
    const colorSuffixMap = {
        color_code: 7,
        secondary_code: 8,
        sidebar_code: 9,
        heading_code: 10,
        default_tag_code: 11,
        sidebar_text_code: 24,
        course_code: 28,
        learner_code: 32,
        learning_path_code: 36,
        total_group_code: 40,
        course_inprogress_code: 44,
        course_completed_code: 48,
        certificate_code: 52
    };

    Object.entries(colorSuffixMap).forEach(([field, suffix]) => {
        const colorPicker = document.getElementById('colorPicker-' + suffix);
        const radio = document.getElementById('brandcolor-' + suffix);

        if (colorPicker && radio) {
            colorPicker.addEventListener('input', function() {
                radio.value = this.value;
                radio.checked = true;
                $('input[name="' + field + '"]').valid();
            });
        }
    });
</script>

<script>
    $(".det-trash-icon").click(function() {
        let setting_id = $('input[name="setting_id"]').val();
        if (setting_id) {
            Swal.fire({
                title: "Are you sure?",
                text: "You want to remove Company Logo? Once removed, it cannot be recovered.",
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
                        url: "{{ route('settings.deleteimage', ['id' => ':id']) }}".replace(
                            ':id', setting_id),
                        type: "POST",
                        data: {
                            setting_id: setting_id,
                            _token: "{{ csrf_token() }}"
                        },
                        success: function(response) {
                            if (response.success) {
                                show_success(response.message);
                                settingshow();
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
        }
    });

    $(".det-trash-icon-favicon").click(function() {
        let setting_id = $('input[name="setting_id"]').val();
        if (setting_id) {
            Swal.fire({
                title: "Are you sure?",
                text: "You want to remove Favicon? Once removed, it cannot be recovered.",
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
                        url: "{{ route('settings.deletefavimage', ['id' => ':id']) }}"
                            .replace(':id', setting_id),
                        type: "POST",
                        data: {
                            setting_id: setting_id,
                            _token: "{{ csrf_token() }}"
                        },
                        success: function(response) {
                            if (response.success) {
                                show_success(response.message);
                                settingshow();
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
        }
    });
</script>
@endsection
