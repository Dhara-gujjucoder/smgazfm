@extends('layouts.main')
@section('content')
@section('title')
    {{ $page_title }}
@endsection

<div class="common-wrap-box">
    <div class="fillter-add-row">
        <div class="fil-left-col">
            <div class="fil-exp-btns">
                <a href="javascript:void(0)" class="table-sm-btn big-btn bluebg" id="openCompanyModal">
                    <i class="ti ti-plus"></i> Add Company
                </a>

                <a href="javascript:void(0)" class="table-sm-btn big-btn greenbg" id="openImportModal">
                    <i class="ti ti-file-import"></i> Import
                </a>

                <div class="all-filter-group ">
                    <label><i class="ti ti-adjustments"></i>Filter by Verify Status</label>
                    <select id="verifyStatusFilter" class="form-control select2" data-placeholder="All">
                        <option value="all">All</option>
                        <option value="1">Verified</option>
                        <option value="0">Unverified</option>
                    </select>
                </div>
                <div class="all-filter-group ">
                    <label><i class="ti ti-adjustments"></i>Filter by Import Status</label>
                    <select id="verifyImportedFilter" class="form-control select2" data-placeholder="All">
                        <option value="all">All companies</option>
                        <option value="1">Import from xls</option>
                        <option value="0">Created from system</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="fil-right-col">
            <div class="fil-exp-btns">
                <button type="button" class="table-sm-btn big-btn whiteborder-btn disable-hover" disabled>Total Count <span
                        id="filtered_users_count"></span></button>
                <button type="button" class="table-sm-btn big-btn whiteborder-btn" id="exportExcel"><i
                        class="ti ti-file-export"></i> Export</button>
            </div>
        </div>
    </div>

    <section class="page-content">
        <div class="row">
            <div class="">
                <div class="">
                    <div class="header_add">
                        <div class="form"></div>
                    </div>
                    <div
                        class="commontable tablesection invoice-table table-responsive oddeven-table camp-tab-dark-color">
                        <table class="table" id="companyTable">
                            <thead>
                                <tr>
                                    <th>Company Name</th>
                                    <th>Status</th>
                                    <th>Verify</th>
                                    <th>Connected Users</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Add / Edit Company Modal -->
<div class="modal fade" id="companyModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered">
        <div class="modal-content">
            <form id="companyForm" enctype="multipart/form-data">
                <div class="modal-header">
                    <div class="mod-hed-flex">
                        <div class="mod-title-logo"><img
                                src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}"
                                alt="">
                        </div>
                        <div class="modal-main-title">
                            <h5 class="modal-title" id="companyModalLabel">Add New Company</h5>
                            <span>Manage companies for the system.</span>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    @csrf
                    <input type="hidden" name="company_id" id="companyId">

                    <div class="mb-3">
                        <label class="form-label">Company Name <span>*</span></label>
                        <input type="text" class="form-control" name="name" id="companyName"
                            placeholder="Enter Company Name">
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
                    <button type="button" class="bntsize table-sm-btn big-btn blackbg" data-bs-dismiss="modal">Cancel</button>
                    <button id="submitBtn" type="submit" class="bntsize table-sm-btn big-btn location_add_save redbg">Create</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Import Companies Modal -->
<div class="modal fade" id="importCompanyModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-lg">
        <div class="modal-content">
            <form id="importCompanyForm" enctype="multipart/form-data">
                <div class="modal-header">
                    <div class="mod-hed-flex">
                        <div class="mod-title-logo">
                            <img src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}"
                                alt="">
                        </div>
                        <div class="modal-main-title">
                            <h5 class="modal-title">Import Companies</h5>
                            <span>Upload an Excel file with a "Supplier Name" column.</span>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Choose Excel File (.xlsx / .xls) <span>*</span></label>
                        <input type="file" class="form-control" name="import_file" id="importCompanyFile"
                            accept=".xlsx,.xls,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet">
                        <span class="text-danger small" id="importFileError" style="display:none;"></span>
                    </div>
                    <div id="importResultBox" style="display:none; margin-top:16px;"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="bntsize table-sm-btn big-btn blackbg" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" id="importSubmitBtn" class="bntsize table-sm-btn big-btn redbg">Import</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- View Company Users Modal -->
<div class="modal fade" id="viewUsersModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-xl" style="max-width: 900px;">
        <div class="modal-content">
            <div class="modal-header">
                <div class="mod-hed-flex">
                    <div class="mod-title-logo">
                        <img src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}"
                            alt="">
                    </div>
                    <div class="modal-main-title">
                        <h5 class="modal-title" id="viewUsersModalTitle">Company Users</h5>
                        <span>Users connected to this company.</span>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-sm">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Employee ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Department</th>
                            </tr>
                        </thead>
                        <tbody id="viewUsersList"></tbody>
                    </table>
                    <p id="viewUsersEmpty" class="text-center text-muted mb-0" style="display:none;">No users are
                        connected to this company.</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="bntsize table-sm-btn big-btn blackbg"
                    data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Delete / Transfer Company Modal -->
<div class="modal fade" id="deleteTransferModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-xl" style="max-width: 900px;">
        {{-- //lg --}}
        <div class="modal-content">
            <div class="modal-header">
                <div class="mod-hed-flex">
                    <div class="mod-title-logo">
                        <img src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}"
                            alt="">
                    </div>
                    <div class="modal-main-title">
                        <h5 class="modal-title">Delete Company</h5>
                        <span>Transfer users before deleting this company.</span>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-warning mb-3" id="deleteTransferMessage"></div>

                <div class="table-responsive mb-3">
                    <table class="table table-bordered table-sm">
                        <thead>
                            <tr>
                                <th>Employee ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Department</th>
                            </tr>
                        </thead>
                        <tbody id="deleteTransferUserList"></tbody>
                    </table>
                </div>

                <div class="mb-3">
                    <label class="form-label">Transfer to Company <span>*</span></label>
                    <select id="transferCompanySelect" class="form-control select2"
                        data-placeholder="Select a verified company">
                        <option value=""></option>
                        @foreach ($verified_companies as $vc)
                            <option value="{{ $vc->id }}">{{ $vc->name }}</option>
                        @endforeach
                    </select>
                    <span class="text-danger small" id="transferCompanyError" style="display:none;">Please select a
                        company to transfer users to.</span>
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="bntsize table-sm-btn big-btn blackbg"
                    data-bs-dismiss="modal">Cancel</button>
                <button type="button" id="confirmDeleteTransferBtn"
                    class="bntsize table-sm-btn big-btn redbg">Delete &amp; Transfer</button>
            </div>
        </div>
    </div>
</div>

@endsection
@section('script')
<script>
    var company_table = $('#companyTable').DataTable({
        "pageLength": '{{ Config::get('custom.pagination_limit') }}',
        "dom": 'frtip',
        deferRender: true,
        processing: true,
        serverSide: true,
        responsive: true,
        ajax: {
            url: "{{ route('company.index') }}",
            type: "GET",
            data: function(d) {
                d.verify_status = $('#verifyStatusFilter').val();
                d.imported = $('#verifyImportedFilter').val();
            }
        },
        columns: [{
                data: 'name',
                name: 'name',
                searchable: true
            },
            {
                data: 'status',
                name: 'status',
                searchable: false
            },
            {
                data: 'verify',
                name: 'verify',
                searchable: false,
                orderable: false
            },
            {
                data: 'connected_users',
                name: 'connected_users',
                searchable: false,
                orderable: false,
                className: 'text-center'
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

    $('.select2').select2({
        dropdownParent: $('body')
    });

    // Master list of verified companies (server-rendered, available on page load)
    var _verifiedCompanies = @json($verified_companies);

    $('#verifyStatusFilter').on('change', function() {
        company_table.ajax.reload();
    });

    $('#verifyImportedFilter').on('change', function() {
        company_table.ajax.reload();
    });

    // Total count badge
    $('#companyTable').on('xhr.dt', function(e, settings, json) {
        $('#filtered_users_count').text('(' + json.filteredCount + ')');
    });

    // Export to Excel
    $('#exportExcel').on('click', function() {
        var rowCount = company_table.rows({
            filter: 'applied'
        }).data().length;
        if (rowCount === 0) {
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
                }
            });
            return;
        }

        $("#screenLoader").show();
        const params = company_table.ajax.params();
        params.length = -1;
        params.start = 0;

        $.ajax({
            url: company_table.ajax.url(),
            data: params,
            type: 'GET',
            success: function(res) {
                const $tempTable = $('<table id="temp-export-table" style="display:none;"></table>')
                    .appendTo('body');
                const tempDT = $tempTable.DataTable({
                    data: res.data,
                    columns: [{
                            data: 'name',
                            title: 'Company Name'
                        },
                        {
                            data: 'status',
                            title: 'Status'
                        },
                        {
                            data: 'verify_label',
                            title: 'Verify'
                        },
                    ],
                    dom: 'Bfrtip',
                    buttons: [{
                        extend: 'excelHtml5',
                        title: 'Companies',
                        filename: 'Companies-' + new Date().toISOString().slice(0,
                            10),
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

    $(document).ready(function() {
        // Open Add modal
        $('#openCompanyModal').on('click', function() {
            $('#companyForm')[0].reset();
            $('#submitBtn').text('Create');
            $('#companyId').val('');
            validator.resetForm();
            $('#companyForm').find('.is-invalid').removeClass('is-invalid');
            $('#companyModalLabel').text('Add New Company');
            $('#companyModal').modal('show');
        });

        // Form validation
        let validator = $('#companyForm').validate({
            rules: {
                name: {
                    required: true,
                    maxlength: 255
                },
            },
            messages: {
                name: {
                    required: 'Company Name is required.',
                    maxlength: 'Company Name cannot exceed 255 characters.'
                },
            },
            errorPlacement: function(error, element) {
                error.insertAfter(element);
            },
            highlight: function(element) {
                $(element).addClass('is-invalid');
            },
            unhighlight: function(element) {
                $(element).removeClass('is-invalid');
            },
            submitHandler: function(form, event) {
                event.preventDefault();

                let company_id = $('#companyId').val();
                let url = company_id ?
                    "{{ route('company.update', ['company' => ':id']) }}".replace(':id',
                        company_id) :
                    "{{ route('company.store') }}";
                let method = company_id ? 'PUT' : 'POST';

                let formData = new FormData(form);
                formData.append('_method', method);

                $.ajax({
                    url: url,
                    method: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.success) {
                            $('#companyModal').modal('hide');
                            company_table.ajax.reload();
                            show_success(response.message);
                        }
                    },
                    error: function(response) {
                        if (response.status == 422) {
                            let errors = response.responseJSON.errors;
                            if (errors.name) {
                                validator.showErrors({
                                    name: errors.name[0]
                                });
                            }
                        } else {
                            show_error(response.message);
                        }
                    }
                });
            }
        });

        // Edit button
        $(document).on('click', '.edit-btn', function() {
            $('#companyForm')[0].reset();
            let company_id = $(this).data('id');
            $.get("{{ route('company.edit', ':id') }}".replace(':id', company_id), function(company) {
                $('#companyModalLabel').text('Edit Company');
                $('#submitBtn').text('Update');
                $('#companyId').val(company.id);
                $('input[name="name"]').val(company.name);
                $('input[name="status"][value="' + company.status + '"]').prop('checked', true);
                validator.resetForm();
                $('#companyForm').find('.is-invalid').removeClass('is-invalid');
                $('#companyModal').modal('show');
            });
        });

        // View button
        $(document).on('click', '.view-btn', function() {
            let id = $(this).data('id');
            let name = $(this).data('name');

            $('#viewUsersModalTitle').text(name + ' — Users');
            $('#viewUsersList').html('');
            $('#viewUsersEmpty').hide();

            $.get("{{ route('company.delete-info', ':id') }}".replace(':id', id), function(res) {
                if (res.linked_users.length === 0) {
                    $('#viewUsersEmpty').show();
                } else {
                    let rows = '';
                    res.linked_users.forEach(function(u, i) {
                        rows += '<tr>' +
                            '<td>' + (i + 1) + '</td>' +
                            '<td>' + (u.payroll_id || '-') + '</td>' +
                            '<td>' + (u.name || '-') + '</td>' +
                            '<td>' + (u.email || '-') + '</td>' +
                            '<td>' + (u.department || '-') + '</td>' +
                            '</tr>';
                    });
                    $('#viewUsersList').html(rows);
                }
                $('#viewUsersModal').modal('show');
            }).fail(function() {
                show_error('An error occurred while loading users.');
            });
        });

        // Delete button
        let _deleteCompanyId = null;

        $(document).on('click', '.delete-btn', function() {
            let id = $(this).data('id');

            $.get("{{ route('company.delete-info', ':id') }}".replace(':id', id), function(res) {
                if (res.linked_users.length === 0) {
                    // No linked users — simple Swal confirm
                    Swal.fire({
                        title: 'Are you sure?',
                        text: 'You want to remove this Company? Once removed, it cannot be recovered.',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Delete',
                        customClass: {
                            popup: 'my-custom-popup cust-pop-mess delete-popup-note',
                            title: 'my-custom-title',
                            confirmButton: 'btn btn-primary table-sm-btn big-btn redbg',
                            cancelButton: 'btn btn-secondary table-sm-btn big-btn blackbg',
                            icon: 'my-custom-icon swal2-warning'
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $.ajax({
                                url: "{{ route('company.destroy', ':id') }}"
                                    .replace(':id', id),
                                type: 'POST',
                                data: {
                                    _method: 'DELETE',
                                    _token: "{{ csrf_token() }}"
                                },
                                success: function(r) {
                                    company_table.ajax.reload();
                                    show_success(r.message);
                                },
                                error: function() {
                                    show_error('An error occurred.');
                                }
                            });
                        }
                    });
                } else {
                    // Has linked users — show transfer modal
                    _deleteCompanyId = id;

                    let count = res.linked_users.length;
                    $('#deleteTransferMessage').text(
                        'This company is currently connected to ' + count + ' user' + (
                            count > 1 ? 's' : '') +
                        '. If you delete this company, all users listed below will be transferred to the selected company.'
                    );

                    let rows = '';
                    res.linked_users.forEach(function(u) {
                        rows += '<tr>' +
                            '<td>' + (u.payroll_id || '-') + '</td>' +
                            '<td>' + (u.name || '-') + '</td>' +
                            '<td>' + (u.email || '-') + '</td>' +
                            '<td>' + (u.department || '-') + '</td>' +
                            '</tr>';
                    });
                    $('#deleteTransferUserList').html(rows);

                    // Rebuild options from the pre-loaded master list, excluding the company being deleted
                    $('#transferCompanySelect').find('option:not([value=""])').remove();
                    _verifiedCompanies.forEach(function(c) {
                        if (c.id != id) {
                            $('#transferCompanySelect').append(new Option(c.name, c.id,
                                false, false));
                        }
                    });
                    $('#transferCompanySelect').val(null).trigger('change');

                    $('#transferCompanyError').hide();
                    $('#deleteTransferModal').modal('show');
                }
            }).fail(function() {
                show_error('An error occurred.');
            });
        });

        // Transfer & Delete confirm
        $('#confirmDeleteTransferBtn').on('click', function() {
            let transferId = $('#transferCompanySelect').val();
            if (!transferId) {
                $('#transferCompanyError').show();
                return;
            }
            $('#transferCompanyError').hide();

            $.ajax({
                url: "{{ route('company.destroy', ':id') }}".replace(':id', _deleteCompanyId),
                type: 'POST',
                data: {
                    _method: 'DELETE',
                    _token: "{{ csrf_token() }}",
                    transfer_company_id: transferId
                },
                success: function(res) {
                    $('#deleteTransferModal').modal('hide');
                    company_table.ajax.reload();
                    show_success(res.message);
                },
                error: function() {
                    show_error('An error occurred.');
                }
            });
        });

        // Verify button
        $(document).on('click', '.verify-btn', function() {
            let id = $(this).data('id');
            Swal.fire({
                title: 'Are you sure?',
                text: 'Are you sure you want to verify this company?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Verify',
                customClass: {
                    popup: 'my-custom-popup cust-pop-mess delete-popup-note',
                    title: 'my-custom-title',
                    confirmButton: 'btn btn-primary table-sm-btn big-btn greenbg',
                    cancelButton: 'btn btn-secondary table-sm-btn big-btn blackbg',
                    icon: 'my-custom-icon swal2-warning'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "{{ route('company.verify', ':id') }}".replace(':id', id),
                        type: 'POST',
                        data: {
                            _token: "{{ csrf_token() }}"
                        },
                        success: function(res) {
                            company_table.ajax.reload();
                            show_success(res.message);
                        },
                        error: function() {
                            show_error('An error occurred.');
                        }
                    });
                }
            });
        });

        // Unverify button
        $(document).on('click', '.unverify-btn', function() {
            let id = $(this).data('id');

            $.get("{{ route('company.linked-users-count', ':id') }}".replace(':id', id), function(
                res) {
                let confirmText = res.count > 0 ?
                    'This company is currently connected to ' + res.count + ' user' + (res
                        .count > 1 ? 's' : '') +
                    '. Are you sure you want to unverify this company?' :
                    'Are you sure you want to unverify this company?';

                Swal.fire({
                    title: 'Are you sure?',
                    text: confirmText,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Unverify',
                    customClass: {
                        popup: 'my-custom-popup cust-pop-mess delete-popup-note',
                        title: 'my-custom-title',
                        confirmButton: 'btn btn-primary table-sm-btn big-btn redbg',
                        cancelButton: 'btn btn-secondary table-sm-btn big-btn blackbg',
                        icon: 'my-custom-icon swal2-warning'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: "{{ route('company.unverify', ':id') }}"
                                .replace(':id', id),
                            type: 'POST',
                            data: {
                                _token: "{{ csrf_token() }}"
                            },
                            success: function(res) {
                                company_table.ajax.reload();
                                show_success(res.message);
                            },
                            error: function() {
                                show_error('An error occurred.');
                            }
                        });
                    }
                });
            });
        });

    });

    // Open import modal
    $('#openImportModal').on('click', function() {
        $('#importCompanyForm')[0].reset();
        $('#importFileError').hide().text('');
        $('#importResultBox').hide().html('');
        $('#importCompanyModal').modal('show');
    });

    // Import form submit
    $('#importCompanyForm').on('submit', function(e) {
        e.preventDefault();

        var file = $('#importCompanyFile')[0].files[0];
        if (!file) {
            $('#importFileError').text('Please choose an Excel file to import.').show();
            return;
        }
        $('#importFileError').hide().text('');

        var formData = new FormData(this);
        $('#importSubmitBtn').prop('disabled', true).text('Importing...');
        $('#importResultBox').hide().html('');

        $.ajax({
            url: "{{ route('company.import') }}",
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(res) {

                $('#importSubmitBtn').prop('disabled', false).text('Import');

                if (!res.success) {
                    $('#importResultBox').html('<div class="alert alert-danger">' + res.message +
                        '</div>').show();
                    return;
                }

                var s = res.summary;
                var dupCount = s.duplicates.length;
                var label = s.successCount === 1 ? 'company' : 'companies';
                var html = '';


                if (dupCount === 0) {
                    html = '<div class="alert alert-success">' +
                        '<strong>Import Successful!</strong><br>' +
                        s.successCount + ' ' + label + ' imported successfully.' +
                        '</div>';
                } else {
                    // alert(s.successCount);
                    html = '<div class="alert alert-warning">' +
                        '<strong>Import Completed</strong><br>' +
                        'Total processed: <strong>' + s.totalCount + '</strong><br>' +
                        'Imported: <strong>' + s.successCount + '</strong><br>' +
                        'Duplicates skipped: <strong>' + dupCount + '</strong>' +
                        '</div>' +
                        '<div class="alert alert-info">' +
                        '<strong>Skipped (already exist):</strong>' +
                        '<ul class="mb-0 mt-1">';
                    s.duplicates.forEach(function(name) {
                        html += '<li>' + $('<div>').text(name).html() + '</li>';
                    });
                    html += '</ul></div>';
                }

                company_table.ajax.reload();
                $('#importResultBox').html(html).show();
            },
            error: function(xhr) {
                $('#importSubmitBtn').prop('disabled', false).text('Import');
                var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON
                    .message : 'An error occurred.';
                $('#importResultBox').html('<div class="alert alert-danger">' + msg + '</div>')
                    .show();
            }
        });
    });
</script>
@endsection
