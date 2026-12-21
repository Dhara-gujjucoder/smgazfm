@extends('layouts.main')
@section('content')
    <link rel="stylesheet" href="{{ asset('css/flatpickr.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/monthselect_flatpickr.css') }}">
@section('title')
    {{ $page_title }}
@endsection

<div class="common-wrap-box">
    <div class="fillter-add-row">
        <div class="fil-left-col">
            <div class="fil-exp-btns">
                <a href="javascript:void(0)" class="table-sm-btn big-btn bluebg" id="openlocationModal">
                    <i class="ti ti-plus"></i> Create a Template
                </a>

                <div class="all-filter-group width-filter">
                    <label><i class="ti ti-adjustments"></i>Filter by Training Type</label>
                    <select name="training_type_id" id="TrainingTypeId" class="form-control select2"
                        data-placeholder="Select Training Type">
                        <option value="all">All Training Type </option>
                        @foreach ($training_types as $t)
                            <option value="{{ $t->id }}">{{ $t->title }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
        <div class="fil-right-col">
            <div class="fil-exp-btns">
                <button type="button" class="table-sm-btn big-btn whiteborder-btn disable-hover" disabled>Total Count <span
                        id="filtered_users_count"></span></button>
                <button type="button" class="table-sm-btn big-btn whiteborder-btn" id="exportExcel"><i
                        class="ti ti-file-export"></i> Export </button>
            </div>
        </div>
    </div>

    <section class="page-content">
        <div class="header_add note-sec-cls d-flex flex-column align-items-end mb-3">
            <div class="public-url-note m-0">
                <strong><i class="ti ti-link"></i> Public url :</strong> <a
                    href="{{ route('general-calendar.view', 'allSchedule') }}"
                    target="_blank">{{ url('allSchedule') }} </a>

            </div>
            <div class="note-box">
                <strong>Note:</strong> Use the general URL above to share all schedules. For specific templates,
                use the "Copy Link" button in the action column below.
            </div>
            <div class="form"></div>
        </div>
        <div
            class="commontable tablesection invoice-table table-responsive oddeven-table camp-tab-dark-color ">
            <table class="table" id="schedule_template">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Training Type</th>
                        <th>Color</th>
                        <th>Expire Months</th>
                        <th>ASARCO Certificate</th>
                        <th>Manual Certificate</th>
                        <th>5000-23 Certificate</th>
                        <th>Status</th>
                        <th>Created By</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </section>
</div>

<!-- Add Loaction Modal -->
<div class="modal fade manage-schedule-popup" id="locationModal" tabindex="-1" data-bs-backdrop="static"
    data-bs-keyboard="false" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered">
        <div class="modal-content">
            <form id="scheduleTempleteForm" enctype="multipart/form-data">
                <div class="modal-header">
                    <div class="mod-hed-flex">
                        <div class="mod-title-logo"><img
                                src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}"
                                alt="">
                        </div>
                        <div class="modal-main-title">
                            <h5 class="modal-title" id="modalTitle">Add New Template</h5>
                            <span>Manage schedule template.</span>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    @csrf
                    <input type="hidden" name="schedule_templete_id" id="locationId">
                    <div class="mb-3">
                        <label class="form-label">Class Title: <span>*</span></label>
                        <input type="text" class="form-control" name="title" id="locationTitle"
                            placeholder="Enter Title">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">URL: <span>*</span></label>
                        <input type="text" class="form-control" name="slug" id="slug" readonly>
                    </div>
                    <div class="note-box">
                        <strong><small>
                                Note: You can access this template with: {{ url('/') }}/<span
                                    class="replace_url text-break" id="url-display"></span>
                            </small></strong>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description: <span>*</span></label>
                        <textarea class="form-control" name="description" id="locationAddress" placeholder="Enter Description"></textarea>
                    </div>
                    <div class="mb-3 errormessageshow">
                        <label class="form-label">Select Training Type: <span>*</span></label>
                        <select class="form-control select2" name="training_type_id" id="training_type_id">
                            <option value="">Select Training Type</option>
                            @foreach ($training_types as $training_type)
                                <option value="{{ $training_type->id }}" data-color="{{ $training_type->color }}"
                                    data-icon="{{ $training_type->icon }}">
                                    {{ $training_type->title }}</option>
                            @endforeach
                        </select>
                        {{-- <textarea class="form-control" name="description" id="locationAddress" placeholder="Enter Description"></textarea> --}}
                    </div>
                    <!-- Color -->
                    {{-- <div class="mb-3">
                        <label class="form-label">Color:</label>
                        <input type="color" class="form-control form-control-color" name="color" id="colorPicker"
                            value="#ffc107">
                    </div> --}}
                    <input type="hidden" class="form-control form-control-color" name="color" id="colorPicker"
                        value="#ffc107">
                    <!-- Preview -->
                    <div class="mb-3">
                        <label class="form-label">Preview:</label>
                        <div id="colorPreview" class="common-multi-color-bg black-cont-ft box-border-common"
                        style="background: linear-gradient(120deg, color-mix(in srgb, #ffc107 18%, #ffffff) 0%, #ffffff 60%);">
                            <div class="session-content">
                                <h3 class="session-title"><img id="IconImg"
                                        src="{{ config('custom.no_data_image') }}" alt="">Test Template</h3>
                                <div class="session-meta">
                                    <span class="date"><i class="ti ti-calendar-time"></i>
                                        Dec 00, 0000
                                    </span>
                                    <span class="time"><i class="ti ti-clock-hour-3"></i>
                                        00:00 AM-00:00 PM
                                    </span>
                                    <span class="time"><i class="ti ti-user"></i>Super Admin</span>
                                    <span class="make"><i class="ti ti-map-pin"></i> PPE Training Corner</span>
                                </div>
                                <div class="learner-detail">
                                    <span>Capacity: <strong>0</strong></span>
                                    <span class="acc-colr">Accept:
                                        <strong>0</strong></span>
                                    <span class="ped-colr">Pending:
                                        <strong>0</strong></span>
                                    <span class="dec-colr">Decline:
                                        <strong>0</strong></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Icon -->
                    {{-- <div class="col-sm-12">
                        <div class="mb-3 cov-photo">
                            <label>Icon: </label>
                            <div class="up-pit-rel">
                                <div class="browser-file-bor form-input-icon browserbox bor-photobg">
                                    <div class="uploadpitcicon"><i class="ti ti-photo"></i></div>
                                    <div class="uploadOuter">
                                        <div class="photo-text-cover">
                                            Icon
                                        </div>
                                        <span class="dragBox">
                                            <input type="file" accept="image/*" name="icon"
                                                id="PFUploadPhoto" />
                                        </span>
                                        <input type="hidden" id="remove_icon" name="remove_icon" value="0">
                                    </div>
                                </div>
                                <div class="photo-max-widht">
                                    <div class="photoposi">
                                        <div id="uploadzip-conv-browser" class="file-img-prev"><img src=""
                                                alt=""></div>
                                        <div class="closephoto"><a href="javascript:void(0);"><i
                                                    class="ti ti-x"></i></a></div>
                                    </div>
                                </div>
                            </div>
                            <div class="note-box mt-2">
                                <strong>Note: </strong>Icon must be exactly 35 × 35 px.
                            </div>
                        </div>
                    </div> --}}

                    <!-- Expire Month & Year -->
                    <div class="mb-3">
                        <label class="form-label"> Expire months of certificate: </label>
                        <input type="number" step="1" class="form-control" name="expire_month"
                            id="expireMonthYear" placeholder="Enter No. of Months">
                        <div class="note-box mt-2"><small>
                                <strong>Note: </strong>Please do not add “Expire months of certificate.” A value of NULL
                                means the certificate never expires.</small>
                        </div>
                    </div>

                    <!-- <div class="demo-wrap">
                    <div class="mb-3" id="asarco_div ">
                        <div class="checkboxcls" for="asarco_certificate">
                            <input type="checkbox" class="pre-required-check" id="asarco_certificate"
                                name="asarco_certificate" value="1"> <label for="asarco_certificate">ASARCO
                                Certificate will be generated after training</label>
                        </div>
                        <div class="note-box mt-2"><small>
                                <strong>Note: </strong>If checked, an ASARCO certificate will be automatically generated at the end of the training.
                            </small>
                        </div>
                    </div>

                    <div class="mb-3" id="schedule_certificate_div" style="display:none;">
                        <label class="form-label" for="schedule_certificate_id">Select Certificate:</label>
                        <select class="form-control" name="schedule_certificate_id" id="schedule_certificate_id">
                            <option value="">Select Certificate</option>
                            @foreach ($scheduleCertificates as $certificate)
                            <option value="{{ $certificate->id }}">{{ $certificate->certificate_name }}</option>
                        @endforeach
                            </select>
                        </div>

                        <div class="mb-3 mt-2 ">
                            <label>Certificate will be provided at the end of this training ?</label>
                            <br>
                            <div class="checkboxcls" for="is_certificate">
                                <input type="checkbox" class="pre-required-check" id="is_certificate"
                                    name="is_certificate" value="1"> <label for="is_certificate">Certificate will be
                                    manually uploaded after the training</label>
                            </div>
                            <div class="note-box mt-2"><small>
                                    <strong>Note: </strong>If checked, the certificate must be manually uploaded after the training is completed.
                                </small>
                            </div>
                        </div>
                        <div class="mb-3" id="msha_div">
                            <label>Is MSHA 5000-23 form certificate included ?</label>
                            <br>
                            <div class="checkboxcls" for="msha_certificate">
                                <input type="checkbox" class="pre-required-check" id="msha_certificate"
                                    name="msha_certificate" value="1"> <label for="msha_certificate">A 5000-23
                                    Certificate will be generated after this training</label>
                            </div>
                            <div class="note-box mt-2"><small>
                                    <strong>Note: </strong>If checked, an MSHA 5000-23 form certificate will be automatically generated at the end of the training.
                                </small>
                            </div>
                        </div>
                        <div class="mb-3" id="msha_training_type_div" style="display:none;">
                            <label class="form-label">Select MSHA Training Types:</label>
                            <select class="form-control select2" name="msha_training_type_id[]" id="msha_training_type_id" multiple>
                                @foreach ($mshaTrainingTypes as $type)
                            <option value="{{ $type->id }}">{{ $type->title }}</option>
                        @endforeach
                        </select>
                    </div>
                    </div> -->

                    <div class="demo-wrap">
                        <div class="section-titles">Certificate settings</div>
                        <div class="section-subs">Choose how certificates are issued for this training.</div>

                        {{-- ASARCO --}}
                        <div class="mb-3 cert-card is-checked" id="asarco_div">
                            <div class="checkboxcls" for="asarco_certificate">
                                <input type="checkbox" class="pre-required-check" id="asarco_certificate"
                                    name="asarco_certificate" value="1">
                                <label for="asarco_certificate">ASARCO Certificate will be generated after
                                    training</label>
                                {{-- <span class="cert-badge">Auto</span> --}}
                            </div>
                            <div class="note-box mt-2"><small>
                                    <strong>Note: </strong>If this option is checked, an ASARCO certificate will be automatically generated using the selected template when the training is completed.
                                </small>
                            </div>
                        </div>

                        <div class="mb-3 cert-panel" id="schedule_certificate_div" style="display:none;">
                            <label class="form-label" for="schedule_certificate_id">Select Certificate:</label>
                            <select class="form-control" name="schedule_certificate_id" id="schedule_certificate_id">
                                <option value="">Select Certificate</option>
                                @foreach ($scheduleCertificates as $certificate)
                                    <option value="{{ $certificate->id }}">{{ $certificate->certificate_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Manual upload --}}
                        <div class="mb-3 mt-2">
                            <label class="cert-question">Certificate will be provided at the end of this training
                                ?</label>
                            <div class="cert-card is-checked">
                                <div class="checkboxcls" for="is_certificate">
                                    <input type="checkbox" class="pre-required-check" id="is_certificate"
                                        name="is_certificate" value="1">
                                    <label for="is_certificate">Certificate will be manually uploaded after the
                                        training</label>
                                    {{-- <span class="cert-badge">Manual</span> --}}
                                </div>
                                <div class="note-box mt-2"><small>
                                        <strong>Note: </strong>If this option is checked, a certificate must be manually uploaded for each learner before the training can be marked as completed.
                                    </small>
                                </div>
                            </div>
                        </div>

                        {{-- MSHA 5000-23 --}}
                        <div class="mb-3" id="msha_div">
                            <label class="cert-question">Is MSHA 5000-23 form certificate included ?</label>
                            <div class="mb-3 cert-card is-checked">
                                <div class="checkboxcls" for="msha_certificate">
                                    <input type="checkbox" class="pre-required-check" id="msha_certificate"
                                        name="msha_certificate" value="1">
                                    <label for="msha_certificate">A 5000-23 Certificate will be generated after this
                                        training</label>
                                    {{-- <span class="cert-badge">Auto</span> --}}
                                </div>
                                <div class="note-box mt-2"><small>
                                        <strong>Note: </strong>If this option is checked, an MSHA 5000-23 Form will be automatically generated with the checklist fields corresponding to the selected MSHA training type(s).
                                    </small>
                                </div>
                            </div>
                            <span id="certificate-options-error" class="d-block"></span>
                            <input type="hidden" name="certificate_option_required" id="certificate_option_required" value="1">
                        </div>

                        <div class="mb-3 cert-panel" id="msha_training_type_div" style="display:none;">
                            <label class="form-label">Select MSHA Training Types:</label>
                            <select class="form-control select2" name="msha_training_type_id[]"
                                id="msha_training_type_id" multiple>
                                @foreach ($mshaTrainingTypes as $type)
                                    <option value="{{ $type->id }}">{{ $type->title }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status:</label>
                        <div class="status-radio">
                            <div class="form-check radio-div">
                                <input type="radio" name="status" value="1" id="status-active"
                                    class="form-check-input" checked>
                                <label for="status-active" class="form-check-label">Active</label>
                            </div>
                            <div class="form-check radio-div">
                                <input type="radio" name="status" value="0" id="status-inactive"
                                    class="form-check-input">
                                <label for="status-inactive" class="form-check-label">Inactive</label>
                            </div>
                            <span class="text-danger error-text status_error"></span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="bntsize table-sm-btn big-btn common-btn" data-bs-dismiss="modal">Cancel</button>
                    <button id="submitBtn" type="submit" class="bntsize table-sm-btn big-btn  location_add_save bluebg">Create</button>
                </div>
            </form>
        </div>
    </div>
</div>


@endsection
@section('script')
<script src="{{ asset('js/flatpickr.min.js') }}"></script>
<script src="{{ asset('js/monthpicker_flatpickr.min.js') }}"></script>
<script>
    $(document).on('change', '#training_type_id', function() {
        let selectedOption = $(this).find(':selected');
        let color = selectedOption.data('color');
        let icon = selectedOption.data('icon');

        console.log("{{ asset('storage') }}/" + icon);

        let fill = color ? color : '#ffc107';
        $('#colorPreview').css(
            'background',
            'linear-gradient(120deg, color-mix(in srgb, ' + fill + ' 18%, #ffffff) 0%, #ffffff 60%)'
        );

        // $('#colorPreview').css('background-color', color ? color : '#ffc107');
        $('#colorPicker').val(color ? color : '#ffc107');

        if (icon) {
            let profileImagePath = "{{ asset('storage') }}/" + icon;
            console.log('FINAL IMAGE PATH:', profileImagePath);

            $('#IconImg').attr('src', profileImagePath);
        } else {
            $('#IconImg').attr('src', "{{ config('custom.no_data_image') }}");
        }
    });

    var schedule_template_table = $('#schedule_template').DataTable({
        "pageLength": '{{ Config::get('custom.pagination_limit') }}',
        "dom": 'frtip', // Removed 'l' to hide "Show entries"
        deferRender: true, // Prevents unnecessary DOM rendering
        processing: true,
        serverSide: true,
        responsive: true,
        // ajax: "{{ route('class_template.index') }}",
        ajax: {
            url: "{{ route('class_template.index') }}",
            type: "GET",
            data: function(d) {
                d.training_type_id = $('#TrainingTypeId').val();
            }
        },
        columns: [{
                data: 'title',
                name: 'title',
                searchable: true
            },
            {
                data: 'description',
                name: 'description',
                searchable: true
            },
            {
                data: 'training_type_id',
                name: 'training_type_id',
                searchable: true
            },
            {
                data: 'color',
                name: 'color',
                searchable: true
            },
            {
                data: 'expiry_text',
                name: 'expiry_text',
                searchable: true
            },
            {
                data: 'asarco_certificate',
                name: 'asarco_certificate',
                searchable: true
            },
            {
                data: 'is_certificate',
                name: 'is_certificate',
                searchable: true
            },
            {
                data: 'msha_certificate',
                name: 'msha_certificate',
                searchable: true
            },
            {
                data: 'status',
                name: 'status',
                searchable: false
            },
            {
                data: 'creator.name',
                name: 'creator.name',
                searchable: true
            },
            {
                data: 'action',
                name: 'action',
                orderable: false,
                searchable: false
            },
        ],
        "order": [],
    });

    $('#TrainingTypeId').on('change', function() {
        schedule_template_table.ajax.reload();
    });

    $('#exportExcel').on('click', function() {
        var rowCount = schedule_template_table.rows({
            filter: 'applied'
        }).data().length;

        if (rowCount === 0) {
            // alert('No data to export.');
            Swal.fire({
                title: 'Alert!',
                text: 'You cannot download the XLS file because no data is currently available.',
                icon: 'warning',
                showCancelButton: false,
                confirmButtonText: 'OK',
                customClass: {
                    popup: 'my-custom-popup cust-pop-mess',
                    title: 'my-custom-title',
                    confirmButton: 'btn btn-primary table-sm-btn big-btn redbg',
                    // icon: 'my-custom-icon swal2-warning' // Optional, for custom styling
                }
            });
            return;
        }

        $("#screenLoader").show();
        const params = schedule_template_table.ajax.params();
        params.length = -1;
        params.start = 0;

        $.ajax({
            url: schedule_template_table.ajax.url(),
            data: params,
            type: 'GET',
            success: function(res) {
                const $tempTable = $('<table id="temp-export-table" style="display:none;"></table>')
                    .appendTo('body');

                const tempDT = $tempTable.DataTable({
                    data: res.data,
                    columns: [{
                            data: 'title',
                            title: 'Title'
                        },
                        {
                            data: 'description',
                            title: 'Description'
                        },
                        {
                            data: 'status',
                            title: 'Status'
                        },
                        {
                            data: 'creator.name',
                            title: 'Created By'
                        },
                    ],
                    dom: 'Bfrtip',
                    buttons: [{
                        extend: 'excelHtml5',
                        title: 'List of Classes',
                        filename: 'schedule_template -' + new Date().toISOString()
                            .slice(0, 10),
                        exportOptions: {
                            columns: ':visible'
                        }
                    }],
                    paging: false,
                    searching: false,
                    ordering: false,
                    info: false,
                    destroy: true
                });

                setTimeout(() => {
                    $("#screenLoader").hide();
                    tempDT.button('.buttons-excel').trigger();

                    // Cleanup after short delay
                    setTimeout(() => {
                        tempDT.destroy();
                        $tempTable.remove();
                    }, 2000);
                }, 500);
            },
            error: function(xhr, status, error) {
                console.error('Failed to fetch data for export.', status, error);
            }
        });
    });

    // Set total records count for listing
    $('#schedule_template').on('xhr.dt', function(e, settings, json, xhr) {
        $('#filtered_users_count').text('(' + json.filteredCount +
            ')'); // Set filtered user count in a div/span
    });


    // Open Modal
    $(document).ready(function() {
        $('#openlocationModal').click(function() {
            $('#modalTitle').text('Create a Template');
            $('#scheduleTempleteForm')[0].reset(); // Reset form fields
            $('#submitBtn').text('Submit');
            $('input[name="schedule_templete_id"]').val("");
            validator.resetForm();
            $('#scheduleTempleteForm').find('.is-invalid').removeClass('is-invalid');
            clearCertificateValidationErrors();
            $('#certificate_option_required').val('1');
            $('#msha_training_type_id').val(null).trigger('change');
            $('#locationModal').modal('show');
            resetPreview();
            $('#asarco_certificate').trigger('change');
            $('#msha_certificate').trigger('change');
            if (typeof window.syncCertCards === 'function') window.syncCertCards();
        });

        let maxSizes = {
            file: {{ config('custom.max_scorm_file_size') * 1024 * 1024 }},
            profile_photo: {{ config('custom.max_image_size') * 1024 * 1024 }},
            profile_type: @json(config('custom.image_types'))
        };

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

        $.validator.addMethod("requireAtLeastOneCertificateOption", function(value, element) {
            return $('#asarco_certificate').is(':checked')
                || $('#is_certificate').is(':checked')
                || $('#msha_certificate').is(':checked');
        }, "Please select at least one certificate option.");


        function isCertificateValidationField(element) {
            let id = $(element).attr('id') || '';
            let name = $(element).attr('name') || '';
            return id === 'certificate_option_required'
                || id === 'asarco_certificate'
                || id === 'is_certificate'
                || id === 'msha_certificate'
                || id === 'schedule_certificate_id'
                || id === 'msha_training_type_id'
                || name === 'msha_training_type_id[]'
                || name === 'certificate_option_required';
        }

        function clearCertificateValidationErrors() {
            $('#certificate-options-error').empty();
            $('#schedule_certificate_id, #msha_training_type_id, #certificate_option_required')
                .removeClass('is-invalid');
            $('#schedule_certificate_id-error, #msha_training_type_id-error, #certificate_option_required-error')
                .remove();
            $('#scheduleTempleteForm').data('certificateValidated', false);
        }

        let validator = $("#scheduleTempleteForm").validate({
            // Certificate rules must not fire on click/focus — only on Submit
            onkeyup: false,
            onfocusout: function(element) {
                if (isCertificateValidationField(element)) {
                    return;
                }
                if (!this.checkable(element) && (element.name in this.submitted || !this.optional(element))) {
                    this.element(element);
                }
            },
            onclick: function(element) {
                if (isCertificateValidationField(element)) {
                    return;
                }
                if (element.name in this.submitted) {
                    this.element(element);
                } else if (element.parentNode.name in this.submitted) {
                    this.element(element.parentNode);
                }
            },
            rules: {
                title: {
                    required: true,
                    maxlength: 255
                },
                slug: {
                    required: true,
                    remote: {
                        url: "{{ route('scheduletemplate.check_slug') }}",
                        type: "POST",
                        data: {
                            _token: "{{ csrf_token() }}",
                            // Send the ID so it doesn't fail "unique" check when editing the same record
                            id: function() {
                                return $("#scheduleTempleteForm input[name=schedule_templete_id]")
                                    .val();
                            }
                        }
                    }
                },
                description: {
                    required: true,
                    maxlength: 500
                },
                training_type_id: {
                    required: true
                },

                // icon: {
                //     required: $("#scheduleTempleteForm input[name=schedule_templete_id]").val() ?
                //         false : true, // Only required in ADD mode
                //     fileType: maxSizes.profile_type,
                //     filesize: maxSizes.profile_photo
                // },
                color: {
                    required: true,
                    maxlength: 255
                },
                expire_month: {
                    required: false,
                },
                certificate_option_required: {
                    requireAtLeastOneCertificateOption: true
                },
                schedule_certificate_id: {
                    required: {
                        depends: function() {
                            return $('#asarco_certificate').is(':checked');
                        }
                    }
                },
                'msha_training_type_id[]': {
                    required: {
                        depends: function() {
                            return $('#msha_certificate').is(':checked');
                        }
                    }
                }
            },
            messages: {
                title: {
                    required: "Title is required.",
                    maxlength: "Title cannot exceed 255 characters."
                },
                slug: {
                    required: "Slug is required.",
                    remote: "This slug is already taken."
                },
                description: {
                    required: "Description is required.",
                    maxlength: "Description cannot exceed 500 characters."
                },
                training_type_id: {
                    required: "Training Type is required."
                },
                // icon: {
                //     required: "Icon is required.",
                //     maxlength: "Icon cannot exceed 500 characters."
                // },
                color: {
                    required: "Color is required.",
                    maxlength: "Color cannot exceed 255 characters."
                },
                expire_month: {
                    required: "Expire Month is required.",
                    maxlength: "Expire Month cannot exceed 255 characters."
                },
                certificate_option_required: {
                    requireAtLeastOneCertificateOption: "Please select at least one certificate option."
                },
                schedule_certificate_id: {
                    required: "Please select a certificate."
                },
                'msha_training_type_id[]': {
                    required: "Please select at least one MSHA training type."
                }

            },
            ignore: [],
            errorPlacement: function(error, element) {
                if (element.attr('id') === 'certificate_option_required' || element.attr('name') === 'certificate_option_required') {
                    error.appendTo('#certificate-options-error');
                } else if (element.is(':checkbox')) {
                    error.insertAfter(element.closest('.checkboxcls'));
                } else if (element.hasClass('select2-hidden-accessible')) {
                    error.insertAfter(element.next('.select2'));
                } else {
                    error.insertAfter(element);
                }
            },
            highlight: function(element) {
                $(element).addClass("is-invalid");
            },
            unhighlight: function(element) {
                $(element).removeClass("is-invalid");
            },
            focusInvalid: false,
            invalidHandler: function(event, validator) {
                $('#scheduleTempleteForm').data('certificateValidated', true);

                if (!validator.errorList.length) {
                    return;
                }

                let $target = null;
                for (let i = 0; i < validator.errorList.length; i++) {
                    let $el = $(validator.errorList[i].element);
                    if ($el.attr('type') === 'hidden' && !$el.hasClass('select2-hidden-accessible')) {
                        continue;
                    }
                    if ($el.hasClass('select2-hidden-accessible')) {
                        $target = $el.next('.select2');
                    } else if ($el.is(':visible')) {
                        $target = $el;
                    } else {
                        continue;
                    }
                    break;
                }

                if (!$target || !$target.length) {
                    return;
                }

                let $modalBody = $('#locationModal .modal-body');
                if ($modalBody.length) {
                    let top = $target.offset().top - $modalBody.offset().top + $modalBody.scrollTop() - 24;
                    $modalBody.animate({ scrollTop: top }, 250, function() {
                        if ($target.is('input, select, textarea')) {
                            $target.focus();
                        } else {
                            $target.find('input, select, textarea, .select2-selection').first().focus();
                        }
                    });
                } else {
                    $target.focus();
                }
            },
            submitHandler: function(form, event) {
                event.preventDefault();

                let schedule_templete_id = $(
                    "#scheduleTempleteForm input[name=schedule_templete_id]").val();
                let url = schedule_templete_id ?
                    "{{ route('class_template.update', ['class_template' => ':id']) }}"
                    .replace(':id', schedule_templete_id) :
                    "{{ route('class_template.store') }}";
                let method = schedule_templete_id ? "PUT" : "POST";

                // Create FormData object
                let formData = new FormData(form);
                formData.append("_method", method);

                $.ajax({
                    url: url,
                    method: "POST",
                    data: formData,
                    processData: false, // Prevent jQuery from processing data
                    contentType: false, // Prevent jQuery from setting contentType
                    success: function(response) {
                        if (response.success) {
                            $('#locationModal').modal('hide');
                            schedule_template_table.ajax.reload();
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

        $(document).on('click', '.edit-btn', function() {

            $('#scheduleTempleteForm')[0].reset()
            let schedule_templete_id = $(this).data('id');

            $("#scheduleTempleteForm input[name=schedule_templete_id]").val(schedule_templete_id);
            // $("#PFUploadPhoto").rules("remove", "required");

            $.get('{{ route('class_template.edit', ':id') }}'.replace(':id', schedule_templete_id),
                function(scheduletemplate) {
                    $('#modalTitle').text('Edit a Template');
                    $('#submitBtn').text('Update');
                    $('input[name="schedule_templete_id"]').val(scheduletemplate.id);
                    $('#slug').removeAttr('readonly');
                    $('input[name="slug"]').val(scheduletemplate.slug);
                    $('#url-display').text(scheduletemplate.slug);
                    $('input[name="title"]').val(scheduletemplate.title);
                    $('#titlePreview').text(scheduletemplate.title);
                    $('textarea[name="description"]').val(scheduletemplate.description);
                    $('input[name="expire_month"]').val(scheduletemplate.expire_month);
                    $('.datepicker').flatpickr({
                        disableMobile: true,
                        dateFormat: "Y-m", // backend value (2025-12)
                        plugins: [
                            new monthSelectPlugin({
                                shorthand: true, // Jan, Feb, Mar
                                dateFormat: "Y-m", // saved value (2025-12)
                                altFormat: "F Y", // displayed value (December 2025)
                                theme: "white" // white theme
                            })
                        ]
                    })

                    $('#training_type_id').val(scheduletemplate.training_type_id).trigger('change');
                    $('input[name="color"]').val(scheduletemplate.color);
                    $('#colorPreview').css('background-color', scheduletemplate.color);
                    $('input[name="status"][value="' + scheduletemplate.status + '"]').prop(
                        'checked', true);

                    $('#PFUploadPhoto').val('');
                    if (scheduletemplate.icon) {
                        profileImagePath = "{{ asset('storage') }}/" + scheduletemplate.icon;
                        $('.closephoto').show();
                    } else {
                        profileImagePath = '';
                        //     "https://ui-avatars.com/api/?background=random&rounded=true&name=" +
                        //     scheduletemplate.title;
                        $('.closephoto').show();
                    }
                    $('#uploadzip-conv-browser img').attr('src', profileImagePath);
                    $('.file-img-prev img').css('display', 'block');
                    $('#is_certificate').prop('checked', !!scheduletemplate.is_certificate);
                    $('#asarco_certificate').prop('checked', !!scheduletemplate.asarco_certificate);
                    $('#msha_certificate').prop('checked', !!scheduletemplate.msha_certificate);
                    if (scheduletemplate.asarco_certificate && scheduletemplate.schedule_certificate_id) {
                        $('#schedule_certificate_id').val(scheduletemplate.schedule_certificate_id);
                    }
                    if (scheduletemplate.msha_certificate && scheduletemplate.msha_training_type_id) {
                        let selectedIds = scheduletemplate.msha_training_type_id.toString()
                            .split(',').map(function(v) {
                                return v.trim();
                            });
                        $('#msha_training_type_id').val(selectedIds).trigger('change');
                    }
                    $('#asarco_certificate').trigger('change');
                    $('#msha_certificate').trigger('change');
                    if (typeof window.syncCertCards === 'function') window.syncCertCards();
                    validator.resetForm();
                    $('#scheduleTempleteForm').find(".is-invalid").removeClass("is-invalid");
                    clearCertificateValidationErrors();
                    $('#certificate_option_required').val('1');
                    $('#locationModal').modal('show');
                });
        });
    });

    function revalidateCertificateFields() {
        if (!$('#scheduleTempleteForm').data('certificateValidated')) {
            return;
        }

        $('#certificate_option_required').valid();

        if ($('#asarco_certificate').is(':checked')) {
            $('#schedule_certificate_id').valid();
        } else {
            $('#schedule_certificate_id').removeClass('is-invalid');
            $('#schedule_certificate_id-error').remove();
        }

        if ($('#msha_certificate').is(':checked')) {
            $('#msha_training_type_id').valid();
        } else {
            $('#msha_training_type_id').removeClass('is-invalid');
            $('#msha_training_type_id-error').remove();
        }
    }

    $(document).on('change', '#asarco_certificate', function() {
        let isChecked = $(this).is(':checked');
        if (isChecked) {
            $('#schedule_certificate_div').show();
        } else {
            $('#schedule_certificate_div').hide();
            $('#schedule_certificate_id').val('').removeClass('is-invalid');
            $('#schedule_certificate_id-error').remove();
        }
    });

    $(document).on('change', '#msha_certificate', function() {
        if ($(this).is(':checked')) {
            $('#msha_training_type_div').show();
        } else {
            $('#msha_training_type_div').hide();
            $('#msha_training_type_id').val(null).trigger('change');
            $('#msha_training_type_id').removeClass('is-invalid');
            $('#msha_training_type_id-error').remove();
        }
    });

    // After a failed submit only: clear/update cert errors when user fixes selections
    $(document).on('change', '#asarco_certificate, #is_certificate, #msha_certificate, #schedule_certificate_id, #msha_training_type_id', function(e) {
        if (e.isTrigger) {
            return;
        }
        revalidateCertificateFields();
    });



    $(document).on('click', '.deleteRoom', function(event) {
        let id = $(this).data('id');
        let $clickedBtn = $(this);

        $.ajax({
            url: "{{ route('scheduletemplate.isdeletable', ':id') }}".replace(':id', id),
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}"
            },
            success: function(response) {
                let form = $clickedBtn.closest('.delete-form');
                let title, content, btnName, new_url, method;
                if (response.is_deletable == true) {
                    title = 'Are you sure?';
                    content = response.message;
                    btnName = 'Delete';
                } else {
                    title = 'Alert!';
                    content = response.message;
                    btnName = 'Inactive';
                    new_url = '{{ route('scheduletemplate.deactive', ':id') }}'.replace(':id',
                        id);
                    method = 'POST';
                }
                Swal.fire({
                    title: title,
                    html: content,
                    icon: 'warning', // Set the icon to warning
                    showCancelButton: true, // Display a cancel button
                    confirmButtonText: btnName, // Text for the confirm button
                    customClass: {
                        popup: 'my-custom-popup cust-pop-mess delete-popup-note', // Custom class for the popup
                        title: 'my-custom-title', // Custom class for the title
                        confirmButton: 'btn btn-primary table-sm-btn big-btn redbg', // Custom class for the confirm button
                        cancelButton: 'btn btn-secondary table-sm-btn big-btn blackbg', // Custom class for the cancel button
                        icon: 'my-custom-icon swal2-warning'
                    }

                }).then((result) => {
                    if (result.isConfirmed) {
                        if (method == 'POST') {
                            $.ajax({
                                url: new_url,
                                type: 'POST',
                                data: {
                                    _method: method,
                                    _token: '{{ csrf_token() }}'
                                },
                                success: function(response) {
                                    schedule_template_table.ajax.reload();
                                    show_success(response.msg);
                                }
                            });
                        } else {
                            form.submit(); // Submit form if confirmed
                        }
                    }
                })
            },
            error: function(xhr) {
                show_error(response.message);
            }
        });
    });


    $('#locationAttendeesLimit').on('input', function() {
        // Remove any dots or non-digit characters
        this.value = this.value.replace(/[^0-9]/g, '');
    });

    $('#expireMonthYear').on('input', function() {
        this.value = this.value.replace(/[^0-9]/g, '');
    });




    /* Photo upload & remove */
    $(".bor-photobg").click(function() {
        if ($("#uploadzip-conv-browser img").length === 0) {
            $("#UploadFileZip").click(); // Trigger file input if no image is present
        } else {
            $(".photoposi").fadeIn(500); // Show div if image exists
        }
    });

    $("#PFUploadPhoto").change(function() {
        if ($("#scheduleTempleteForm").validate().element(this)) {
            showPreview(this);
            $("#remove_icon").val(0);
        } else resetPreview();

    });

    function showPreview(input) {
        let reader = new FileReader();
        reader.onload = e => $("#uploadzip-conv-browser img").attr("src", e.target.result).show();
        reader.readAsDataURL(input.files[0]);
        $(".closephoto").show();
    }

    function resetPreview() {
        $("#uploadzip-conv-browser img").attr("src", "").hide();
        $("#PFUploadPhoto").val('');
        $(".closephoto").hide();
        $('#colorPreview').css('background-color', $("#colorPicker").val());
        // $("#PFUploadPhoto").rules("add", "required");
        $("#remove_icon").val(1);
    }


    $(".closephoto a").click(function() {
        let schedule_templete_id = $('input[name="schedule_templete_id"]').val();
        // if (schedule_templete_id == "") {
        resetPreview();


    });

    $(document).ready(function() {
        $('#locationTitle').on('input', function() {
            let title = $(this).val();

            // Transform the title into a slug
            let slug = title.toLowerCase()
                .trim() // Remove whitespace from start/end
                .replace(/[\s- ]+/g, '_') // Replace spaces and hyphens with _
                .replace(/[^\w]/g, '') // Remove all non-alphanumeric chars (except _)
                .replace(/_+/g, '_'); // Replace multiple underscores with a single one

            $('#slug').val(slug);
            $('#url-display').text(slug);
            $("#slug").valid();
        });

        $('#slug').on('input', function() {
            let currentVal = $(this).val();
            let cleanedVal = currentVal.toLowerCase().replace(/[^a-z0-9-_]/g, '');

            if (currentVal !== cleanedVal) {
                $(this).val(cleanedVal);
            }

            $('#url-display').text(cleanedVal);
        });
    });

    $(document).on('click', '.copy-btn', function() {
        const btn = $(this);
        const url = btn.data('url');
        const originalHtml = btn.html();

        //Function to handle the visual change
        const showSuccess = () => {
            btn.html('<i class="bi bi-check-lg"></i> Copied!');
            btn.addClass('btn-success').removeClass('btn-outline-info');
            setTimeout(() => {
                btn.html(originalHtml);
                btn.addClass('btn-outline-info').removeClass('btn-success');
            }, 1500);
        };

        //Execution logic
        if (navigator.clipboard && navigator.clipboard.writeText) {
            // Modern approach (HTTPS)
            navigator.clipboard.writeText(url).then(showSuccess);
        } else {
            // Fallback approach (HTTP / IP Address)
            const textArea = document.createElement("textarea");
            textArea.value = url;
            document.body.appendChild(textArea);
            textArea.select();
            try {
                document.execCommand('copy');
                showSuccess();
            } catch (err) {
                console.error('Fallback copy failed', err);
            }
            document.body.removeChild(textArea);
        }
    });
</script>
<script>
    /* Visual-only: keeps ALL card highlights in sync with their checkboxes.
       Does NOT show/hide the dropdown divs — your existing JS still owns that. */
    (function() {
        var checks = document.querySelectorAll('.cert-card .pre-required-check');

        function syncAll() {
            checks.forEach(function(cb) {
                var card = cb.closest('.cert-card');
                if (card) card.classList.toggle('is-checked', cb.checked);
            });
        }

        checks.forEach(function(cb) {
            cb.addEventListener('change', function() {
                // wait one tick so any OTHER handlers that also
                // check/uncheck boxes run first, then re-sync everything
                setTimeout(syncAll, 0);
            });

            // stop clicks bubbling to legacy .checkboxcls click handlers
            // (prevents double-toggle; 'change' events still fire normally)
            cb.addEventListener('click', function(e) {
                e.stopPropagation();
            });
        });

        document.querySelectorAll('.cert-card .checkboxcls label').forEach(function(lb) {
            lb.addEventListener('click', function(e) {
                e.stopPropagation();
            });
        });

        // call this manually after any programmatic .prop('checked', ...) changes
        window.syncCertCards = syncAll;

        syncAll(); // initial state (edit mode with pre-checked boxes)
    })();
</script>
@endsection
