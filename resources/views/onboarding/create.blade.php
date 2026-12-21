@extends('layouts.module')

@section('title')
{{ $page_title }}
@endsection

@section('custom_style')
<link href="{{ asset('css/new-doc.css') }}" rel="stylesheet">
<link href="{{ asset('css/new-doc-responsive.css') }}" rel="stylesheet">
<script src="{{ asset('js/jquery.min.js') }}"></script>
@endsection

@section('content')
<div class="main-content">
    <div class="cdb-wrap">
        <form id="obForm" class="cdb-card" action="javascript:void(0)">

            <div class="cdb-head">
                <h6 class="cdb-sub">Create one pre-onboarding profile, assign the required program and issue limited
                    access before the employee is activated.</h6>
            </div>

            <div class="cdb-tabs">
                <ul>
                    <li>
                        <a href="javascript:void(0)" class="cdb-tab active" data-go="1">
                            <span class="cdb-tabnum">1</span> Employee details
                        </a>
                    </li>
                    <li>
                        <a href="javascript:void(0)" class="cdb-tab" data-go="2">
                            <span class="cdb-tabnum">2</span> Onboarding program
                        </a>
                    </li>
                    <li>
                        <a href="javascript:void(0)" class="cdb-tab" data-go="3">
                            <span class="cdb-tabnum">3</span> Pre-hire access
                        </a>
                    </li>
                    <li>
                        <a href="javascript:void(0)" class="cdb-tab" data-go="4">
                            <span class="cdb-tabnum">4</span> Review &amp; invite
                        </a>
                    </li>
                </ul>
            </div>

            <div class="cdb-body">

                {{-- Step 1 --}}
                <div class="cdb-pane is-active" data-pane="1">
                    <div class="cdb-section-head">
                        <div class="cdb-section-ico"><i class="ti ti-user"></i></div>
                        <div>
                            <h3>Who is joining ASARCO?</h3>
                            <p>Capture the new hire details used for the pre-onboarding profile and invitation.</p>
                        </div>
                    </div>

                    <div class="cdb-grid">
                        <div class="cdb-field">
                            <label class="cdb-label">Employee type</label>
                            <select class="form-control select2" id="obType" name="employee_type">
                                <option selected>Hourly</option>
                                <option>Salaried</option>
                            </select>
                        </div>
                        <div class="cdb-field">
                            <label class="cdb-label">Anticipated start date</label>
                            <input type="date" class="form-control date-pickup" id="obStart" name="start_date" value="2026-08-31">
                        </div>
                        <div class="cdb-field">
                            <label class="cdb-label">First name</label>
                            <input type="text" class="form-control" id="obFirst" name="first_name" value="Marcus">
                        </div>
                        <div class="cdb-field">
                            <label class="cdb-label">Last name</label>
                            <input type="text" class="form-control" id="obLast" name="last_name" value="Reed">
                        </div>
                    </div>
                    <div class="cdb-field full">
                        <label class="cdb-label">Personal email for secure pre-hire access</label>
                        <input type="email" class="form-control" id="obEmail" name="email" value="marcus.reed@example.com">
                    </div>
                    <div class="cdb-grid">
                        <div class="cdb-field">
                            <label class="cdb-label">Primary site</label>
                            <select class="form-control select2" id="obSite" name="site">
                                <option selected>Ray Complex</option>
                                <option>Mission Complex</option>
                                <option>Hayden Operations</option>
                            </select>
                        </div>
                        <div class="cdb-field">
                            <label class="cdb-label">Department</label>
                            <select class="form-control select2" id="obDept" name="department">
                                <option selected>Mine Operations</option>
                                <option>Processing</option>
                                <option>Maintenance</option>
                            </select>
                        </div>
                        <div class="cdb-field">
                            <label class="cdb-label">Job role</label>
                            <select class="form-control select2" id="obRole" name="job_role">
                                <option selected>Haul Truck Operator</option>
                                <option>Process Operator</option>
                                <option>Maintenance Technician</option>
                            </select>
                        </div>
                        <div class="cdb-field">
                            <label class="cdb-label">Hiring manager</label>
                            <select class="form-control select2" id="obMgr" name="manager">
                                <option selected>John Ramirez</option>
                                <option>Sarah Chen</option>
                                <option>David Lopez</option>
                            </select>
                        </div>
                    </div>
                    <div class="cdb-field full">
                        <label class="cdb-label">Payroll number (may be assigned later)</label>
                        <input type="text" class="form-control" name="payroll_number"
                            placeholder="Leave blank until HR/payroll assignment">
                    </div>
                </div>

                {{-- Step 2 --}}
                <div class="cdb-pane" data-pane="2">
                    <div class="cdb-section-head">
                        <div class="cdb-section-ico"><i class="ti ti-git-fork"></i></div>
                        <div>
                            <h3>Assign an onboarding program</h3>
                            <p>Select a reusable program. Requirements, documents and access follow the published
                                template.</p>
                        </div>
                    </div>

                    <div class="cdb-bigcards border-cls">
                        <label class="cdb-bigcard">
                            <input type="radio" name="program" value="ASARCO Salaried Employee" hidden>
                            <span class="cdb-src-ico"><i class="ti ti-briefcase"></i></span>
                            <span>
                                <b>ASARCO Salaried Employee</b>
                                <p>7 requirements · 2 documents · 2 pre-courses · 1 orientation</p>
                            </span>
                            <span class="cdb-radio"><i class="ti ti-check"></i></span>
                        </label>
                        <label class="cdb-bigcard is-selected">
                            <input type="radio" name="program" value="Hourly Mine Operations" hidden checked>
                            <span class="cdb-src-ico"><i class="ti ti-building-factory"></i></span>
                            <span>
                                <b>Hourly Mine Operations</b>
                                <p>8 requirements · 2 documents · 2 pre-courses · 1 orientation</p>
                            </span>
                            <span class="cdb-radio"><i class="ti ti-check"></i></span>
                        </label>
                        <label class="cdb-bigcard">
                            <input type="radio" name="program" value="Hourly Processing" hidden>
                            <span class="cdb-src-ico"><i class="ti ti-settings"></i></span>
                            <span>
                                <b>Hourly Processing</b>
                                <p>6 requirements · 2 documents · 1 pre-course · 1 orientation</p>
                            </span>
                            <span class="cdb-radio"><i class="ti ti-check"></i></span>
                        </label>
                        <label class="cdb-bigcard">
                            <input type="radio" name="program" value="Build a custom program" hidden>
                            <span class="cdb-src-ico"><i class="ti ti-plus"></i></span>
                            <span>
                                <b>Build a custom program</b>
                                <p>Start from a blank sequence and add onboarding blocks as needed.</p>
                            </span>
                            <span class="cdb-radio"><i class="ti ti-check"></i></span>
                        </label>
                    </div>

                    <div class="cdb-preview">
                        <small>Selected program</small>
                        <b id="obSelectedProgram">Hourly Mine Operations</b>
                    </div>

                    <div class="cdb-sources" style="grid-template-columns:repeat(5,1fr);margin-top:18px;">
                        <div class="cdb-source is-selected" style="cursor:default;">
                            <span class="cdb-src-ico"><i class="ti ti-file-text"></i></span>
                            <span>
                                <span>Controlled documents</span>
                                <b>2</b>
                            </span>
                        </div>
                        <div class="cdb-source is-selected" style="cursor:default;">
                            <span class="cdb-src-ico"><i class="ti ti-school"></i></span>
                            <span>
                                <span>Pre-courses</span>
                                <b>2</b>
                            </span>
                        </div>
                        <div class="cdb-source is-selected" style="cursor:default;">
                            <span class="cdb-src-ico"><i class="ti ti-certificate"></i></span>
                            <span>
                                <span>Certificate validation</span>
                                <b>1</b>
                            </span>
                        </div>
                        <div class="cdb-source is-selected" style="cursor:default;">
                            <span class="cdb-src-ico"><i class="ti ti-calendar"></i></span>
                            <span>
                                <span>Scheduled orientation</span>
                                <b>1</b>
                            </span>
                        </div>
                        <div class="cdb-source is-selected" style="cursor:default;">
                            <span class="cdb-src-ico"><i class="ti ti-shield-check"></i></span>
                            <span>
                                <span>Approval gates</span>
                                <b>2</b>
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Step 3 --}}
                <div class="cdb-pane" data-pane="3">
                    <div class="cdb-section-head">
                        <div class="cdb-section-ico"><i class="ti ti-key"></i></div>
                        <div>
                            <h3>Define pre-hire access</h3>
                            <p>Temporary users see only their assigned onboarding work until HR activates full
                                employee access.</p>
                        </div>
                    </div>

                    <div class="cdb-toggle-row" style="border-top:0;padding-top:0;">
                        <div>
                            <b>Issue secure pre-onboarding access</b>
                            <p>Send a limited invitation so the new hire can complete assigned work before start date.</p>
                        </div>
                        <label class="cdb-switch">
                            <input type="checkbox" name="issue_access" checked>
                            <span class="cdb-slider"></span>
                        </label>
                    </div>

                    <div class="cdb-grid">
                        <div class="cdb-field">
                            <label class="cdb-label">Access opens</label>
                            <input type="date" class="form-control" name="access_opens" value="2026-08-18">
                        </div>
                        <div class="cdb-field">
                            <label class="cdb-label">Invitation expires</label>
                            <select class="form-control select2" name="invite_expires">
                                <option selected>14 days after issue</option>
                                <option>7 days after issue</option>
                                <option>On anticipated start date</option>
                            </select>
                        </div>
                        <div class="cdb-field">
                            <label class="cdb-label">Preferred language</label>
                            <select class="form-control select2" name="language">
                                <option selected>English</option>
                                <option>Spanish</option>
                            </select>
                        </div>
                        <div class="cdb-field">
                            <label class="cdb-label">Identity validation</label>
                            <select class="form-control select2" name="identity">
                                <option selected>Email code + date of birth check</option>
                                <option>Email code only</option>
                            </select>
                        </div>
                    </div>

                    <div class="cdb-bigcards">
                        <div class="cdb-bigcard is-selected" style="cursor:default;">
                            <span class="cdb-src-ico"><i class="ti ti-check"></i></span>
                            <span>
                                <b>Available before activation</b>
                                <p>Assigned documents, pre-courses, verification uploads, onboarding Learning Paths,
                                    scheduled orientation and help.</p>
                            </span>
                        </div>
                        <div class="cdb-bigcard" style="cursor:default;">
                            <span class="cdb-src-ico"><i class="ti ti-x"></i></span>
                            <span>
                                <b>Unavailable before activation</b>
                                <p>Employee directory, team data, uncontrolled document library, salary, modules,
                                    reporting, scheduling administration and site operations.</p>
                            </span>
                        </div>
                    </div>

                    <label class="cdb-chk is-on" style="margin-top:8px;">
                        <input type="checkbox" name="reminders" checked>
                        Automatically send reminders 7 days, 3 days and 1 day before required due dates
                    </label>
                </div>

                {{-- Step 4 --}}
                <div class="cdb-pane" data-pane="4">
                    <div class="cdb-section-head">
                        <div class="cdb-section-ico"><i class="ti ti-circle-check"></i></div>
                        <div>
                            <h3>Review the onboarding impact</h3>
                            <p>No active employee permissions are granted until the final HR activation gate.</p>
                        </div>
                    </div>

                    <div class="cdb-source is-selected" style="margin-bottom:18px;cursor:default;">
                        <span class="ob-av" id="obReviewAv">MR</span>
                        <span style="flex:1;">
                            <b id="obReviewName">Marcus Reed</b>
                            <span id="obReviewMeta">Hourly · Ray Complex · Mine Operations · Anticipated start Aug 31, 2026</span>
                        </span>
                        <span class="cdb-pill">Pre-onboarding profile</span>
                    </div>

                    <div class="cdb-grid">
                        <div class="cdb-field">
                            <div class="cdb-preview" style="margin-top:0;">
                                <small>Program</small>
                                <b id="obReviewProgram">Hourly Mine Operations</b>
                            </div>
                        </div>
                        <div class="cdb-field">
                            <div class="cdb-preview" style="margin-top:0;">
                                <small>Requirements</small>
                                <b>8 assigned activities</b>
                            </div>
                        </div>
                        <div class="cdb-field">
                            <div class="cdb-preview" style="margin-top:0;">
                                <small>Temporary access</small>
                                <b>Secure invitation enabled</b>
                            </div>
                        </div>
                        <div class="cdb-field">
                            <div class="cdb-preview" style="margin-top:0;">
                                <small>Activation gate</small>
                                <b>HR review required</b>
                            </div>
                        </div>
                        <div class="cdb-field">
                            <div class="cdb-preview" style="margin-top:0;">
                                <small>Record behavior</small>
                                <b>Convert same profile to Active Employee</b>
                            </div>
                        </div>
                        <div class="cdb-field">
                            <div class="cdb-preview" style="margin-top:0;">
                                <small>Audit history</small>
                                <b>Invite, completions, evidence and approvals retained</b>
                            </div>
                        </div>
                    </div>

                    <div class="cdb-impact">
                        <span class="cdb-imp-ico"><i class="ti ti-shield-check"></i></span>
                        <div>
                            <small>Controlled activation</small>
                            <b>Pre-coursework does not grant active employee access</b>
                            <p>HR must confirm the start date and approve activation before full platform access is
                                issued.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="cdb-foot">
                <button type="button" class="table-sm-btn big-btn blackbg ghost" id="cdbBack" style="display:none;">
                    <i class="ti ti-arrow-left"></i> Back
                </button>
                <a href="{{ route('admin.onboarding.index') }}" class="bntsize table-sm-btn big-btn blackbg" id="cdbCancel">Cancel</a>
                <button type="button" class="table-sm-btn big-btn redbg" id="cdbNext">
                    Continue <i class="ti ti-arrow-right"></i>
                </button>
                <button type="button" class="table-sm-btn big-btn redbg" id="cdbFinish" style="display:none;">
                    <i class="ti ti-check"></i> Create &amp; send invite
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('script')
<script>
    (function() {
        var $steps = $('.cdb-tab');
        var $panes = $('.cdb-pane');
        var total = $panes.length;
        var current = 1;

        function fillReview() {
            var first = $('#obFirst').val() || 'Marcus';
            var last = $('#obLast').val() || 'Reed';
            $('#obReviewName').text(first + ' ' + last);
            $('#obReviewAv').text((first.charAt(0) + last.charAt(0)).toUpperCase());
            var start = $('#obStart').val() || '2026-08-31';
            $('#obReviewMeta').text(
                ($('#obType').val() || 'Hourly') + ' · ' +
                ($('#obSite').val() || 'Ray Complex') + ' · ' +
                ($('#obDept').val() || 'Mine Operations') + ' · Anticipated start ' + start
            );
            $('#obReviewProgram').text($('#obSelectedProgram').text());
        }

        function render() {
            $panes.removeClass('is-active').filter('[data-pane="' + current + '"]').addClass('is-active');
            $steps.each(function() {
                var n = +$(this).data('go');
                $(this).toggleClass('active', n === current);
                $(this).toggleClass('is-done', n < current);
            });
            $('#cdbBack').toggle(current > 1);
            $('#cdbNext').toggle(current < total);
            $('#cdbFinish').toggle(current === total);
            $('#cdbCancel').toggle(current === 1);
            if (current === 4) {
                fillReview();
            }
        }

        $('#cdbNext').on('click', function() {
            if (current < total) {
                current++;
                render();
            }
        });

        $('#cdbBack').on('click', function() {
            if (current > 1) {
                current--;
                render();
            }
        });

        $steps.on('click', function() {
            current = +$(this).data('go');
            render();
        });

        $(document).on('change', '.cdb-bigcard input[type="radio"]', function() {
            var name = $(this).attr('name');
            $('input[name="' + name + '"]').closest('.cdb-bigcard').removeClass('is-selected');
            $(this).closest('.cdb-bigcard').addClass('is-selected');
            if (name === 'program') {
                $('#obSelectedProgram').text($(this).val());
            }
        });

        $('#cdbFinish').on('click', function() {
            window.location.href = "{{ route('admin.onboarding.new-hire') }}";
        });

        render();
    })();
</script>
@endsection