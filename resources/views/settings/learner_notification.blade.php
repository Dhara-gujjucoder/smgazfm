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
                <li><a href="{{ route('settings.learner_notification') }}" class="active">Learner Notifications</a></li>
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
            <form id="email_send_index">
                @csrf
                <input type="hidden" name="due_date_send_email_type" value="onetime">
                <div class="tabform-box">
                    <div class="tab-form-title">

                        <div class="d-flex align-items-center">
                            <h6 class="mb-0 me-2">Registration invitation</h6>

                            <div class="form-check form-switch toggle-switch p-0 mb-0">
                                <input type="checkbox" name="email_status" value="1" class="form-check-input"
                                    id="email_status" data-id="1" onChange="changeStatus(this)"
                                    {{ get_email_status(1) == 1 ? 'checked' : '' }}> <!-- checked -->
                                <label class="form-check-label" for="email_status"></label>
                            </div>
                        </div>

                        <p>Email is sent to learners and admins when they are added in the portal.</p>
                    </div>
                    <div class="tab-roundbox">
                        <div class="tab-flex-sec">
                            <div class="tablabel">
                                <div class="tab-sub-title">Welcome email</div>
                                <div class="form-info"><i class="ti ti-info-circle" data-bs-toggle="tooltip"
                                        data-bs-placement="top"
                                        title="Email is sent to learners and admins when they are added in the portal"></i>
                                </div>
                            </div>
                            <div class="tab-rightlink">
                                <div class="linksdropdown"><a href="javascript:void(0);" class="email-preview"
                                        data-id="1">Send me a preview</a></div>
                                <div class="linksdropdown"><a href="{{ route('settings.edit.notification', '1') }}">Edit
                                        content <i class="ti ti-chevron-right"></i></a></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Reset Password -->
                <div class="tabform-box">
                    <div class="tab-form-title">
                        <div class="d-flex align-items-center">
                            <h6 class="mb-0 me-2">Reset Password</h6>

                            <div class="form-check form-switch toggle-switch p-0 mb-0">
                                <input type="checkbox" name="email_status" value="1" class="form-check-input"
                                    id="email_status" data-id="10" onChange="changeStatus(this)"
                                    {{ get_email_status(10) == 1 ? 'checked' : '' }}> <!-- checked -->
                                <label class="form-check-label" for="email_status"></label>
                            </div>
                        </div>
                        <p>Email sent to learner when they manually request a password reset.</p>
                    </div>
                    <div class="tab-roundbox">
                        <div class="tab-flex-sec">
                            <div class="tablabel">
                                <div class="tab-sub-title">Reset Password email</div>
                                <div class="form-info"><i class="ti ti-info-circle" data-bs-toggle="tooltip"
                                        data-bs-placement="top"
                                        title="Email sent to learner when they manually request a password reset"></i>
                                </div>
                            </div>
                            <div class="tab-rightlink">
                                <div class="linksdropdown"><a href="javascript:void(0);" class="email-preview"
                                        data-id="10">Send me a preview</a></div>
                                <div class="linksdropdown">
                                    <a href="{{ route('settings.edit.notification', '10') }}">Edit content<i
                                            class="ti ti-chevron-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Email verification Notification -->
                <div class="tabform-box">
                    <div class="tab-form-title">
                        <div class="d-flex align-items-center">
                            <h6 class="mb-0 me-2">Email verification Notification</h6>

                            <div class="form-check form-switch toggle-switch p-0 mb-0">
                                <input type="checkbox" name="email_status" value="1" class="form-check-input"
                                    id="email_status" data-id="19" onChange="changeStatus(this)"
                                    {{ get_email_status(19) == 1 ? 'checked' : '' }}> <!-- checked -->
                                <label class="form-check-label" for="email_status"></label>
                            </div>
                        </div>
                        <p>Added configuration options for email notifications with an on/off setting.</p>
                    </div>
                    <div class="tab-roundbox">
                        <div class="tab-flex-sec">
                            <div class="tablabel">
                                <div class="tab-sub-title">Email verification Notification</div>
                                <div class="form-info"><i class="ti ti-info-circle" data-bs-toggle="tooltip"
                                        data-bs-placement="top"
                                        title="Added configuration options for email notifications with an on/off setting"></i>
                                </div>
                            </div>
                            <div class="tab-rightlink">
                                <div class="linksdropdown"><a href="javascript:void(0);" class="email-preview"
                                        data-id="19">Send me a preview</a></div>
                                <div class="linksdropdown">
                                    <a href="{{ route('settings.edit.notification', '19') }}">Edit content<i
                                            class="ti ti-chevron-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="section-title">
                    <h5>Course/Learning Path Email Section</h5>
                </div>

                <div class="tabform-box">
                    <div class="tab-form-title">
                        {{-- <h6>Complete Reminder</h6> --}}
                        <div class="d-flex align-items-center">
                            <h6 class="mb-0 me-2">Complete Reminder</h6>

                            <div class="form-check form-switch toggle-switch p-0 mb-0">
                                <input type="checkbox" name="email_status" value="1" class="form-check-input"
                                    id="email_status" data-id="8" onChange="changeStatus(this)"
                                    {{ get_email_status(8) == 1 ? 'checked' : '' }}> <!-- checked -->
                                <label class="form-check-label" for="email_status"></label>
                            </div>
                        </div>
                        <p>Email sent to learners when course/learning path is completed.</p>
                    </div>
                    <div class="tab-roundbox">
                        <div class="tab-flex-sec">
                            <div class="tablabel">
                                <div class="tab-sub-title">Complete email</div>
                                <div class="form-info"><i class="ti ti-info-circle" data-bs-toggle="tooltip"
                                        data-bs-placement="top"
                                        title="Email sent to learners when course/learning path is completed"></i>
                                </div>
                            </div>
                            <div class="tab-rightlink">
                                <div class="linksdropdown completeemaildropdown"><a href="javascript:void(0);">Send me
                                        a
                                        preview <i class="ti ti-chevron-down"></i></a></div>
                                <div class="linksdropdown"><a
                                        href="{{ route('settings.edit.notification', '8') }}">Edit
                                        content <i class="ti ti-chevron-right"></i></a></div>
                                <div class="add-photolist completeopendropdown">
                                    <ul>
                                        <li><a href="javascript:void(0);" class="email-preview" data-id="8">For
                                                courses</a></li>
                                        <li><a href="javascript:void(0);" class="email-preview" data-id="9">For
                                                learning paths</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tabform-box">
                    <div class="tab-form-title">
                        {{-- <h6>Email reminders <span class="newtab">New</span></h6> --}}
                        <div class="d-flex align-items-center">
                            <h6 class="mb-0 me-2">Email reminders </h6>
                            <div class="form-check form-switch toggle-switch p-0 mb-0">
                                <input type="checkbox" name="email_status" value="1" class="form-check-input"
                                    id="email_status" data-id="2" onChange="changeStatus(this)"
                                    {{ get_email_status(2) == 1 ? 'checked' : '' }}> <!-- checked -->
                                <label class="form-check-label" for="email_status"></label>
                            </div>
                        </div>
                        {{-- <p>Enrollment and completion notifications sent to learners.</p> --}}
                        <p>Send enrollment notifications to learners.</p>
                    </div>
                    <div class="tab-roundbox">
                        <div class="tab-flex-sec">
                            <div class="tablabel">
                                <div class="tab-sub-title">Training is assigned</div>
                                <div class="form-info"><i class="ti ti-info-circle" data-bs-toggle="tooltip"
                                        data-bs-placement="top"
                                        title="Confirmation email sent to learners or groups upon enrollment"></i>
                                </div>
                            </div>
                            <div class="tab-rightlink">
                                <div class="linksdropdown welcomeemaildropdown">
                                    <a href="javascript:void(0);">Send me a preview <i
                                            class="ti ti-chevron-down"></i></a>
                                </div>
                                <div class="linksdropdown"><a
                                        href="{{ route('settings.edit.notification', '2') }}">Edit content <i
                                            class="ti ti-chevron-right"></i></a></div>
                                <div class="add-photolist welcomeopendropdown">
                                    <ul>
                                        <li><a href="javascript:void(0);" class="email-preview" data-id="2">For
                                                courses</a></li>
                                        <li><a href="javascript:void(0);" class="email-preview" data-id="3">For
                                                learning paths</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="tab-sub-title mt-3">
                            <label>Show a notification in the email if the same enrollment email is sent to the learner
                                again.This is used in the [note] section to inform learners. <span>*</span></label>
                            <textarea name="resend_note_message" class="form-control summernote">{{ old('resend_note_message', $email_cred_setting->resend_note_message) }}</textarea>
                        </div>
                    </div>

                    <div class="tab-form-title">
                        <div class="d-flex align-items-center">
                            <h6 class="mb-0 me-2 ">Before and After Due Date Email notifications</h6>
                            <div class="form-check form-switch toggle-switch p-0 mb-0 ">
                                <input type="checkbox" name="email_status" value="1" class="form-check-input"
                                    id="email_status" data-id="4" onChange="changeStatus(this)"
                                    {{ get_email_status(4) == 1 ? 'checked' : '' }}> <!-- checked -->
                                <label class="form-check-label" for="email_status"></label>
                            </div>
                        </div>
                        <p>Email Reminder Configuration: Before/After Due Date</p>
                    </div>

                    <div class="tab-roundbox">
                        <div class="tab-flex-sec">
                            <div class="tablabel">
                                <div class="tab-sub-title">Due date approaching</div>
                                <div class="form-info"><i class="ti ti-info-circle" data-bs-toggle="tooltip"
                                        data-bs-placement="top"
                                        title="Confirmation email sent to learners or groups upon enrollment"></i>
                                </div>
                            </div>
                            <div class="tab-rightlink">
                                <div class="linksdropdown trainingdropdown"><a href="javascript:void(0);">Send me a
                                        preview <i class="ti ti-chevron-down"></i></a></div>
                                <div class="linksdropdown"><a
                                        href="{{ route('settings.edit.notification', '4') }}">Edit
                                        content <i class="ti ti-chevron-right"></i></a></div>
                                <div class="add-photolist trainingopendropdown">
                                    <ul>
                                        <li><a href="javascript:void(0);" class="email-preview" data-id="4">For
                                                courses</a></li>
                                        <li><a href="javascript:void(0);" class="email-preview" data-id="5">For
                                                learning paths</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="tab-add-sec">
                            <div class="fieldsGroup">
                                @foreach ($due_date_days as $due_date_day)
                                    <div class="tbContainer">
                                        <div class="fildaddlist"><span>Send reminder</span><label> <input
                                                    type="number" name=due_date[] class="form-control"
                                                    value="{{ $due_date_day }}"></label><span>day(s) before the due
                                                date.</span></div>
                                        @if (!$loop->first)
                                            <button class="removelistbtn table-sm-btn redbg">Remove</button>
                                        @endif
                                    </div>
                                @endforeach
                                <div id="duedateinput"></div>
                            </div>
                        </div>
                        <button type="button" class="addInput duedateaddinput bntsize table-sm-btn common-btn"><i class="ti ti-plus"></i>Add reminder</button>
                    </div>

                    <div class="tab-roundbox">
                        <div class="tab-flex-sec">
                            <div class="tablabel">
                                <div class="tab-sub-title">After due date</div>
                                <div class="form-info"><i class="ti ti-info-circle" data-bs-toggle="tooltip"
                                        data-bs-placement="top"
                                        title="Emails for training with due dates, sent at 10:00 a.m. (based on your time zone in Settings)"></i>
                                </div>
                            </div>
                            <div class="tab-rightlink">
                                <div class="linksdropdown afterdatedropdown"><a href="javascript:void(0);">Send me a
                                        preview <i class="ti ti-chevron-down"></i></a></div>
                                <div class="linksdropdown"><a
                                        href="{{ route('settings.edit.notification', '6') }}">Edit content <i
                                            class="ti ti-chevron-right"></i></a></div>
                                <div class="add-photolist afterdateopendropdown">
                                    <ul>
                                        <li><a href="javascript:void(0);" class="email-preview" data-id="6">For
                                                courses</a></li>
                                        <li><a href="javascript:void(0);" class="email-preview" data-id="7">For
                                                learning paths</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <!-- <div class="radio-acco">
                     <div class="accordion accordion-flush" id="afteraccor">
                        <div class="accordion-item">
                           <div class="accordion-header" id="aftertab-1">
                              <button class="accordion-button afrer-checklist form-check" type="button" data-bs-toggle="collapse" data-bs-target="#aftertab-coll-1" aria-expanded="true" aria-controls="aftertab-coll-1">
                              Send reminders on fixed days
                              </button>
                           </div>
                           <div id="aftertab-coll-1" class="accordion-collapse collapse show" aria-labelledby="aftertab-1" data-bs-parent="#afteraccor">
                              <div class="accordion-body">
                                 <div class="fieldsGroup">
                                    <div class="tbContainer">
                                       <div class="fildaddlist"><span>Send reminder</span><label> <input type="number" class="form-control" value="5"></label><span>day(s) before the due date.</span></div>
                                       <button class="removelistbtn table-sm-btn redbg  hidden">Remove</button>
                                    </div>
                                    <button type="button" class="addInput bntsize table-sm-btn blackbg"><i class="ti ti-plus"></i> Add reminder</button>
                                 </div>
                              </div>
                           </div>
                        </div>
                        <div class="accordion-item">
                           <div class="accordion-header" id="aftertab-2">
                              <button class="accordion-button afrer-checklist form-check collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#aftertab-coll-2" aria-expanded="false" aria-controls="aftertab-coll-2">
                              Send recurring reminders
                              </button>
                           </div>
                           <div id="aftertab-coll-2" class="accordion-collapse collapse" aria-labelledby="aftertab-2" data-bs-parent="#afteraccor">
                              <div class="accordion-body">
                                 <div class="fieldsGroup">
                                    <div class="tbContainer">
                                       <div class="fildaddlist"><span>Send reminder</span><label> <input type="number" class="form-control" value="5"></label><span>day(s) before the due date.</span></div>
                                    </div>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                        </div> -->
                        <div class="radio-options mt-2 mb-1">
                            <label>
                                <input type="radio" name="reminder_option" value="onetime"
                                    {{ isset($after_due_date_send_email_type) && $after_due_date_send_email_type->send_email_type === 'onetime' ? 'checked' : '' }}>
                                Send reminders on fixed days
                            </label>
                            <div id="section-fixed" class="reminder-section"
                                style="{{ optional($after_due_date_send_email_type)->send_email_type === 'onetime' ? 'display: block;' : 'display: none;' }}">
                                <div class="fieldsGroup">
                                    @foreach ($after_due_date_days as $after_due_date_day)
                                        <div class="tbContainer">
                                            <div class="fildaddlist">
                                                <span>Send reminder</span>
                                                <label><input type="number" class="form-control"
                                                        name="after_due_date_sr[]"
                                                        value="{{ $after_due_date_day ?? 5 }}"></label>
                                                <span>day(s) after the due date.</span>
                                                @if (!$loop->first)
                                                    <button class="removelistbtn table-sm-btn redbg">Remove</button>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                    <div id="afterduedate"></div>
                                    <button type="button"
                                        class="addInput afterduedate_addinput_sr bntsize table-sm-btn common-btn"><i class="ti ti-plus"></i>Add reminder</button>
                                </div>
                            </div>
                        </div>
                        <div class="radio-options mb-3">
                            <label>
                                <input type="radio" name="reminder_option" value="recurring"
                                    {{ isset($after_due_date_send_email_type) && $after_due_date_send_email_type->send_email_type === 'recurring' ? 'checked' : '' }}>
                                Send recurring reminders
                            </label>
                            <div id="section-recurring" class="reminder-section"
                                style="{{ optional($after_due_date_send_email_type)->send_email_type === 'recurring' ? 'display: block;' : 'display: none;' }}">
                                <div class="fieldsGroup">
                                    @foreach ($after_due_date_days as $after_due_date_day)
                                        @if ($loop->first)
                                            <div class="tbContainer">
                                                <div class="fildaddlist">
                                                    <span>Send reminder</span>
                                                    <label><input type="number" class="form-control"
                                                            name="after_due_date_rr"
                                                            value="{{ $after_due_date_day ?? 5 }}"></label>
                                                    <span>day(s) after the due date.</span>
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- <div class="section-title">
                        <h5>Support Email Section</h5>
                    </div>
                    <div class="tabform-box">
                        <div class="tab-form-title">
                            <h6>Support Email</h6>
                            <p>Email is sent to the learner and support emails when a user submits the support form.</p>
                        </div>
                        <div class="tab-roundbox">
                            <div class="tab-flex-sec">
                                <div class="tablabel">
                                    <div class="tab-sub-title">Support email</div>
                                    <div class="form-info"><i class="ti ti-info-circle" data-bs-toggle="tooltip"
                                            data-bs-placement="top"
                                            title="Email is sent to the learner and support emails when a user submits the support form"></i></div>
                                </div>
                                <div class="tab-rightlink">
                                    <div class="linksdropdown supportemaildropdown"><a href="javascript:void(0);">Send me a
                                            preview <i class="ti ti-chevron-down"></i></a></div>
                                    <div class="linksdropdown"><a href="{{ route('settings.edit.notification', '11') }}">Edit
                                            content <i class="ti ti-chevron-right"></i></a></div>
                                    <div class="add-photolist supportopendropdown">
                                        <ul>
                                            <li><a href="javascript:void(0);" class="email-preview" data-id="11">For
                                                    User</a></li>
                                            <li><a href="javascript:void(0);" class="email-preview" data-id="12">For
                                                    Support Emails</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> --}}

                    {{-- <div class="section-title">
                        <h5>Learner Add Email Section</h5>
                    </div>
                    <div class="tabform-box">
                        <div class="tab-form-title">
                            <h6>Learner Add Email</h6>
                            <p>An email will be sent to the admin, staff, and pub manager whenever any of them creates a Learner.</p>
                        </div>
                        <div class="tab-roundbox">
                            <div class="tab-flex-sec">
                                <div class="tablabel">
                                    <div class="tab-sub-title">Learner Add Email</div>
                                    <div class="form-info"><i class="ti ti-info-circle" data-bs-toggle="tooltip"
                                            data-bs-placement="top"
                                            title="An email will be sent to the admin, staff, and pub manager whenever any of them creates a Learner"></i></div>
                                </div>
                                <div class="tab-rightlink">
                                    <div class="linksdropdown"><a href="javascript:void(0);" class="email-preview"
                                            data-id="14">Send me a preview</a></div>
                                    <div class="linksdropdown"><a href="{{ route('settings.edit.notification', '14') }}">Edit
                                            content <i class="ti ti-chevron-right"></i></a></div>
                                </div>
                            </div>
                        </div>
                    </div> --}}
                    {{-- <div class="section-title">
                        <h5>Category Add Email Section</h5>
                    </div>
                    <div class="tabform-box">
                        <div class="tab-form-title">
                            <h6>Category Add Email</h6>
                            <p>An email will be sent to all admins whenever an admin creates a Category.</p>
                        </div>
                        <div class="tab-roundbox">
                            <div class="tab-flex-sec">
                                <div class="tablabel">
                                    <div class="tab-sub-title">Category Add Email</div>
                                    <div class="form-info"><i class="ti ti-info-circle" data-bs-toggle="tooltip"
                                            data-bs-placement="top"
                                            title="An email will be sent to all admins whenever an admin creates a category."></i></div>
                                </div>
                                <div class="tab-rightlink">
                                    <div class="linksdropdown"><a href="javascript:void(0);" class="email-preview"
                                            data-id="15">Send me a preview</a></div>
                                    <div class="linksdropdown"><a href="{{ route('settings.edit.notification', '15') }}">Edit
                                            content <i class="ti ti-chevron-right"></i></a></div>
                                </div>
                            </div>
                        </div>
                    </div> --}}
                    {{-- <div class="section-title">
                        <h5>Learning Path Add Email Section</h5>
                    </div>
                    <div class="tabform-box">
                        <div class="tab-form-title">
                            <h6>Learning Path Add Email</h6>
                            <p>An email will be sent to all admins whenever an admin creates a Learning Path.</p>
                        </div>
                        <div class="tab-roundbox">
                            <div class="tab-flex-sec">
                                <div class="tablabel">
                                    <div class="tab-sub-title">Learning Path Add Email</div>
                                    <div class="form-info"><i class="ti ti-info-circle" data-bs-toggle="tooltip"
                                            data-bs-placement="top"
                                            title="An email will be sent to all admins whenever an admin creates a Learning Path"></i></div>
                                </div>
                                <div class="tab-rightlink">
                                    <div class="linksdropdown"><a href="javascript:void(0);" class="email-preview"
                                            data-id="16">Send me a preview</a></div>
                                    <div class="linksdropdown"><a href="{{ route('settings.edit.notification', '16') }}">Edit
                                            content <i class="ti ti-chevron-right"></i></a></div>
                                </div>
                            </div>
                        </div>
                    </div> --}}
                    {{-- <div class="section-title">
                        <h5>Course Add Email Section</h5>
                    </div>
                    <div class="tabform-box">
                        <div class="tab-form-title">
                            <h6>Course Add Email</h6>
                            <p>An email will be sent to all admins whenever an admin creates a Course.</p>
                        </div>
                        <div class="tab-roundbox">
                            <div class="tab-flex-sec">
                                <div class="tablabel">
                                    <div class="tab-sub-title">Course Add Email</div>
                                    <div class="form-info"><i class="ti ti-info-circle" data-bs-toggle="tooltip"
                                            data-bs-placement="top"
                                            title="An email will be sent to all admins whenever an admin creates a Course"></i></div>
                                </div>
                                <div class="tab-rightlink">
                                    <div class="linksdropdown"><a href="javascript:void(0);" class="email-preview"
                                            data-id="17">Send me a preview</a></div>
                                    <div class="linksdropdown"><a href="{{ route('settings.edit.notification', '17') }}">Edit
                                            content <i class="ti ti-chevron-right"></i></a></div>
                                </div>
                            </div>
                        </div>
                    </div> --}}

                    <div class="tab-roundbox">
                        <div class="tab-sub-title">
                            <label>Email Footer message <span>*</span></label><br>
                            <label>Note: [company_name] to add the company name</label>
                            <textarea name="footer_message" class="form-control summernote">{{ old('footer_message', $email_cred_setting->footer_message) }}</textarea>
                        </div>
                        <div class="tab-sub-title mt-3">
                            <label>Email Copyright <span>*</span></label>
                            <textarea name="copyright_message" class="form-control summernote">{{ old('copyright_message', $email_cred_setting->copyright_message) }}</textarea>
                        </div>

                    </div>
                </div>
                <div class="form-setting mb-0 d-flex justify-content-end">
                    <button type="submit" class="table-sm-btn big-btn bluebg" onclick="save_changes(event)">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
@section('script')
<script>
    function changeStatus(element) {
        let route = "{{ route('settings.edit.change_status') }}";
        let email_status = $(element).is(':checked') ? 1 : 0;
        let id = $(element).data('id');

        $.ajax({
            url: route,
            type: 'GET',
            data: {
                _token: "{{ csrf_token() }}",
                email_status: email_status,
                id: id
            },
            success: function(response) {
                // alert('Email notification status updated successfully!');
                if (response.success) {
                    show_success(response.message);
                } else {
                    show_error(response.message);
                }
            },
            error: function(xhr) {
                alert('Something went wrong!');
            }
        });
    }


    $(document).ready(function() {
        $('.summernote').summernote({
            height: 200
        });

    });

    $.validator.addMethod("summernoteRequired", function(value, element) {
        let content = $(element).summernote('isEmpty') ? '' : $(element).summernote('code');
        return $.trim($(content).text()).length > 0;
    }, "This field is required.");

    let validator = $("#email_send_index").validate({
        ignore: [],
        rules: {
            footer_message: {
                summernoteRequired: true
            },
            copyright_message: {
                summernoteRequired: true
            },
            resend_note_message: {
                summernoteRequired: true
            }
        },
        messages: {
            footer_message: {
                summernoteRequired: "The Footer Message field is required."
            },
            copyright_message: {
                summernoteRequired: "The Copyright Message field is required."
            },
            resend_note_message: {
                summernoteRequired: "The Notification Message field is required."
            }
        },
        errorPlacement: function(error, element) {
            if (element.hasClass('summernote')) {
                error.insertAfter($(element).next('.note-editor'));
            } else {
                error.insertAfter(element);
            }
        },
        highlight: function(element) {
            $(element).addClass("is-invalid");
        },
        unhighlight: function(element) {
            $(element).removeClass("is-invalid");
        }
    });






    function save_changes(e) {
        e.preventDefault();

        let selectedOption = $('input[name="reminder_option"]:checked').val();
        let isValid = true;

        // First, run jQuery Validate on the whole form
        if (!$("#email_send_index").valid()) {
            isValid = false;
        }

        $('input[name="due_date[]"]').each(function() {
            if (!$(this).val() || parseInt($(this).val()) <= 0 || $(this).val().includes('.') || isNaN($(this)
                    .val())) {
                isValid = false;
                $(this).addClass('is-invalid');
            } else {
                $(this).removeClass('is-invalid');
            }
        });

        if (selectedOption === 'onetime') {
            $('input[name="after_due_date_sr[]"]').each(function() {
                if (!$(this).val() || parseInt($(this).val()) <= 0 || $(this).val().includes('.') || isNaN($(
                        this).val())) {
                    isValid = false;
                    $(this).addClass('is-invalid');
                } else {
                    $(this).removeClass('is-invalid');
                }
            });
        } else if (selectedOption === 'recurring') {
            let recurringField = $('input[name="after_due_date_rr"]');
            if (!recurringField.val() || parseInt(recurringField.val()) <= 0 || recurringField.val().includes('.') ||
                isNaN(recurringField.val())) {
                isValid = false;
                recurringField.addClass('is-invalid');
            } else {
                recurringField.removeClass('is-invalid');
            }
        }

        if (!isValid) {
            // show_error('Please fill in all required fields correctly.');
            return false;
        }


        $.ajax({
            type: "POST",
            url: "{{ route('settings.learner_notification.update') }}",
            data: $('#email_send_index').serialize(),
            success: function(response) {
                if (response.success) {
                    show_success(response.message);
                } else {
                    show_error(response.message);
                }
            },
            error: function(response) {
                show_error(response.message);
            }
        });
        return false;
    }
</script>
<script>
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    })
</script>

<script>
    $('.email-preview').on('click', function(e) {
        e.preventDefault();

        let link = $(this);
        let id = link.data('id');
        let url = "{{ route('setting.learner_notification.preview', ['id' => ':id']) }}".replace(':id', id);

        // console.log(id);

        let loader = $('<div class="clsloader">' +
            '<div class="spinner-border text-primary" role="status">' +
            '<span class="visually-hidden">Loading...</span>' +
            '</div>' +
            '</div>');
        // link.before(loader);
        let container = link.closest('.tab-rightlink');
        container.append(loader);
        link.addClass('disabled').css('pointer-events', 'none').css('opacity', '0.6');
        if (id == '2' || id == '3') {
            const dropdown = container.find('.welcomeemaildropdown');
            dropdown.addClass('disabled').css({
                'pointer-events': 'none',
                'opacity': '0.6'
            });

            container.find('.welcomeopendropdown').addClass('disabled').css({
                'pointer-events': 'none',
                'opacity': '0.5'
            });
        }

        if (id == '4' || id == '5') {
            const dropdown = container.find('.trainingdropdown');
            dropdown.addClass('disabled').css({
                'pointer-events': 'none',
                'opacity': '0.6'
            });

            container.find('.trainingopendropdown').addClass('disabled').css({
                'pointer-events': 'none',
                'opacity': '0.5'
            });
        }

        if (id == '6' || id == '7') {
            const dropdown = container.find('.afterdatedropdown');
            dropdown.addClass('disabled').css({
                'pointer-events': 'none',
                'opacity': '0.6'
            });

            container.find('.afterdateopendropdown').addClass('disabled').css({
                'pointer-events': 'none',
                'opacity': '0.5'
            });
        }

        if (id == '8' || id == '9') {
            const dropdown = container.find('.completeemaildropdown');
            dropdown.addClass('disabled').css({
                'pointer-events': 'none',
                'opacity': '0.6'
            });

            container.find('.completeopendropdown').addClass('disabled').css({
                'pointer-events': 'none',
                'opacity': '0.5'
            });
        }

        if (id == '11' || id == '12') {
            const dropdown = container.find('.supportemaildropdown');
            dropdown.addClass('disabled').css({
                'pointer-events': 'none',
                'opacity': '0.6'
            });

            container.find('.supportopendropdown').addClass('disabled').css({
                'pointer-events': 'none',
                'opacity': '0.5'
            });
        }

        $.ajax({
            type: "POST",
            url: url,
            data: {
                "_token": "{{ csrf_token() }}",
            },
            success: function(response) {
                loader.remove();
                link.removeClass('disabled').css('pointer-events', '').css('opacity', '');

                reloadthedropdown();

                if (response.success) {
                    show_success(response.message);
                } else {
                    show_error(response.message);
                }
            },
            error: function(response) {
                loader.remove();
                link.removeClass('disabled').css('pointer-events', '').css('opacity', '');

                const container = link.closest('.tab-rightlink');

                reloadthedropdown();

                show_error(response.message);
            }
        });

        function reloadthedropdown() {
            //Re-enable the 1st dropdown
            const dropdown = container.find('.welcomeemaildropdown');
            dropdown.removeClass('disabled').css({
                'pointer-events': '',
                'opacity': ''
            });

            container.find('.welcomeopendropdown').removeClass('disabled').css({
                'pointer-events': '',
                'opacity': ''
            });
            // 

            //Re-enable the 2nd dropdown
            const dropdown2 = container.find('.trainingdropdown');
            dropdown2.removeClass('disabled').css({
                'pointer-events': '',
                'opacity': ''
            });

            container.find('.trainingopendropdown').removeClass('disabled').css({
                'pointer-events': '',
                'opacity': ''
            });
            //

            //Re-enable the 3rd dropdown
            const dropdown3 = container.find('.afterdatedropdown');
            dropdown3.removeClass('disabled').css({
                'pointer-events': '',
                'opacity': ''
            });
            container.find('.afterdateopendropdown').removeClass('disabled').css({
                'pointer-events': '',
                'opacity': ''
            });
            //


            //Re-enable the 4th dropdown
            const dropdown4 = container.find('.completeemaildropdown');
            dropdown4.removeClass('disabled').css({
                'pointer-events': '',
                'opacity': ''
            });
            container.find('.completeopendropdown').removeClass('disabled').css({
                'pointer-events': '',
                'opacity': ''
            });

            const dropdown5 = container.find('.supportemaildropdown');
            dropdown5.removeClass('disabled').css({
                'pointer-events': '',
                'opacity': ''
            });
            container.find('.supportopendropdown').removeClass('disabled').css({
                'pointer-events': '',
                'opacity': ''
            });
        }
    });
</script>

<script>
    $(document).ready(function() {
        $(".welcomeemaildropdown a").click(function() {
            $('.welcomeopendropdown').slideToggle(300);
        });
        $('body').click(function(evt) {
            if ($(evt.target).closest('.welcomeemaildropdown a').length)
                return;
            $('.welcomeopendropdown').slideUp(300);
        });

        $(".trainingdropdown a").click(function() {
            $('.trainingopendropdown').slideToggle(300);
        });
        $('body').click(function(evt) {
            if ($(evt.target).closest('.trainingdropdown a').length)
                return;
            $('.trainingopendropdown').slideUp(300);
        });

        $(".afterdatedropdown a").click(function() {
            $('.afterdateopendropdown').slideToggle(300);
        });
        $('body').click(function(evt) {
            if ($(evt.target).closest('.afterdatedropdown a').length)
                return;
            $('.afterdateopendropdown').slideUp(300);
        });

        $(".completeemaildropdown a").click(function() {
            $('.completeopendropdown').slideToggle(300);
        });
        $('body').click(function(evt) {
            if ($(evt.target).closest('.completeemaildropdown a').length)
                return;
            $('.completeopendropdown').slideUp(300);
        });

        $(".supportemaildropdown a").click(function() {
            $('.supportopendropdown').slideToggle(300);
        });
        $('body').click(function(evt) {
            if ($(evt.target).closest('.supportemaildropdown a').length)
                return;
            $('.supportopendropdown').slideUp(300);
        });
    });
</script>

<script>
    $(document).ready(function() {
        var $addInput = $('button.duedateaddinput');
        $addInput.on("click", function(e) {
            e.preventDefault();

            var html = `
         <div class="tbContainer duedate">
            <div class="fildaddlist">
            <span>Send reminder</span>
            <label><input type="number" name="due_date[]" class="form-control" value="0"></label>
            <span>day(s) before the due date.</span>
            </div>
            <button class="removelistbtn table-sm-btn redbg">Remove</button>
         </div>
      `;

            $('#duedateinput').append(html);
        });



        var $addInput_sr = $('button.afterduedate_addinput_sr');
        $addInput_sr.on("click", function(e) {
            e.preventDefault();

            var html = `
         <div class="tbContainer after_due_date_sr">
            <div class="fildaddlist">
            <span>Send reminder</span>
            <label><input type="number" name="after_due_date_sr[]" class="form-control" value="0"></label>
            <span>day(s) before the due date.</span>
            </div>
            <button class="removelistbtn table-sm-btn redbg">Remove</button>
         </div>
      `;

            $('#afterduedate').append(html);
        });

        $(document).on('input',
            'input[name="due_date[]"], input[name="after_due_date_sr[]"], input[name="after_due_date_rr"]',
            function() {
                if ($(this).val() && parseInt($(this).val()) > 0) {
                    $(this).removeClass('is-invalid');
                }
            });

        $(document).on('keydown',
            'input[name="due_date[]"], input[name="after_due_date_sr[]"], input[name="after_due_date_rr"]',
            function(e) {
                const key = e.key;
                const val = this.value;


                if (key === "Backspace" || key === "Delete" || key === "ArrowLeft" || key ===
                    "ArrowRight") {
                    return;
                }

                if (key === '.' || (this.value.length === 0 && key === '0')) {
                    e.preventDefault();
                    return;
                }

                if (val.length >= 2) {
                    e.preventDefault();
                    return;
                }
            });

    });

    $('.fieldsGroup').on('click', 'button.removelistbtn', function() {
        $(this).closest('.tbContainer').remove();
    });
</script>

<script>
    // Show/hide After due date section based on selected radio button
    $(document).ready(function() {
        $('input[name="reminder_option"]').on('change', function() {
            var selected = $(this).val();
            $('.reminder-section').slideUp();

            if (selected === 'onetime') {
                $('#section-fixed').slideDown();
                $('input[name="after_due_date_sr[]"]').val('0');

            } else if (selected === 'recurring') {
                $('#section-recurring').slideDown();
                $('input[name="after_due_date_rr"]').val('0');

                //Remove all extra divs from fixed section
                $('.tbContainer.after_due_date_sr').filter(function() {
                    return $(this).css('display') !== 'none';
                }).remove();
            }
        });
    });
</script>
@endsection
