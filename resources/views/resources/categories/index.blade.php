@extends('layouts.main')
@section('custom_style')
    {{-- <link href="{{ asset('css/material.css') }}" rel="stylesheet"> --}}
    {{-- <link href="{{ asset('css/material-responsive.css') }}" rel="stylesheet"> --}}
    {{-- <link rel="stylesheet" href="https://unpkg.com/tributejs/dist/tribute.css" />
    <script src="https://unpkg.com/tributejs/dist/tribute.js"></script> --}}
@endsection
@section('content')
@section('title')
    {{ $page_title }}
@endsection

<div class="fillter-add-row">
    <div class="fil-left-col">
        <div class="fil-exp-btns">
            @can('add group')
                <a href="javascript:void(0)" class="table-sm-btn big-btn bluebg" id="openModal"><i class="ti ti-plus"></i>
                    {{ __('Add New Category') }}</a>
            @endcan
        </div>
    </div>
    <div class="fil-right-col">
        <div class="fil-exp-btns">
            <button type="button" class="table-sm-btn big-btn whiteborder-btn disable-hover" disabled>Total Count <span
                    id="filtered_group_count"></span></button>
            <button type="button" class="table-sm-btn big-btn whiteborder-btn" id="exportExcel"><i
                    class="ti ti-file-export"></i> Export</button>
        </div>
    </div>
</div>

<!-- Categories Add/Edit Modal -->
<div class="modal fade" id="categoryModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static"
    data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered">
        <div class="modal-content">
            <form id="categoryForm">
            <div class="modal-header">
                <div class="mod-hed-flex">
                    <div class="mod-title-logo"><img
                            src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}"
                            alt="">
                    </div>
                    <div class="modal-main-title">
                        <h5 class="modal-title" id="adminModalLabel">Add New Category</h5>
                        <span>Manage Category for Learners.</span>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                    @csrf
                    <input type="hidden" name="id" id="categoryId">
                    <div class="mb-3">
                        <div class="status-radio">
                            <div class="form-check radio-div">
                                <input type="radio" name="is_parent" value="1" id="is_parent_category"
                                    class="form-check-input" checked>
                                <label for="is_parent_category" class="form-check-label">Parent Category</label>
                            </div>
                            <div class="form-check radio-div">
                                <input type="radio" name="is_parent" value="0" id="is_child_category"
                                    class="form-check-input">
                                <label for="is_child_category" class="form-check-label">Child Category</label>
                            </div>
                        </div>
                    </div>

                    <div id="parentCategoryWrap" style="display: none;">
                        <div class="mb-3 errormessageshow">
                            <label class="form-label">Select Parent <span>*</span></label>
                            <select class="form-control select2" name="parent_category_id" id="parent_category_id"
                                data-placeholder="Select Parent">
                                <option value="">Select Parent</option>
                                @foreach ($parents as $parent)
                                    <option value="{{ $parent->id }}">{{ $parent->category }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Category: <span>*</span></label>
                        <input type="text" class="form-control" name="category" id="category"
                            placeholder="Enter Category name">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description:</label>
                        <textarea class="form-control" name="description" id="description" placeholder="Enter Description"></textarea>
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
                        <button type="submit" class="bntsize table-sm-btn big-btn blackbg">Save</button>
                        <button type="button" class="bntsize table-sm-btn big-btn redbg"
                            data-bs-dismiss="modal">Cancel</button>
                    </div>
                </form>
        </div>
    </div>
</div>

<!-- Categories List -->
<section class="page-content">
    <div class="row ">
        <div class="">
            <div class="tab-border-none hide_entries">
                <div class="col-sm-12">
                    <div
                        class="commontable tablesection table-responsive invoice-table  oddeven-table camp-tab-dark-color ">
                        <table class="table" id="users">
                            <thead>
                                <tr>
                                    <th>Categories</th>
                                    <th>Parent</th>
                                    <th>Description</th>
                                    <th>Documents</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@section('script')
<script>
    $(document).ready(function() {
        if ($.fn.select2) {
            $('#parent_category_id').select2({
                dropdownParent: $('#categoryModal'),
                width: '100%',
                placeholder: 'Select Parent',
                allowClear: true
            });
        }

        $('input[name="is_parent"]').change(function() {
            if ($('input[name="is_parent"]:checked').val() == 1) {
                $('#parentCategoryWrap').hide();
                $('select[name="parent_category_id"]').val(null).trigger('change');
            } else {
                $('#parentCategoryWrap').show();
            }
        });

        $('#openModal').click(function() {
            $('.invalid-feedback, .is-invalid').removeClass('is-invalid');
            $('.invalid-feedback').remove();
            $('#categoryForm')[0].reset();
            $('#adminModalLabel').text('Add New Category');
            $('#categoryModal').modal('show');
            $('#categoryForm').attr('data-action', 'create');
            $('#categoryId').val('');
            $('#category').val('');
            $('#description').val('');
            $('input[name="is_parent"]').prop('disabled', false);
            $('input[name="is_parent"][value="1"]').prop('checked', true).trigger('change');
            $('#parent_category_id option').prop('disabled', false);
            $('select[name="parent_category_id"]').val(null).trigger('change');
            $('button[type="submit"]').text('Save');
        });
    });

    // Store/Update Category
    $('#categoryForm').submit(function(e) {
        e.preventDefault();

        let action = $(this).attr('data-action');
        let id = $('#categoryId').val();
        let url = action === 'edit' ? '{{ route('resources.categories.update', ['id' => ':id']) }}'.replace(
                ':id', id) :
            '{{ route('resources.categories.store') }}';
        let method = action === 'edit' ? 'PUT' :
            'POST';

        // Disabled radios are omitted from serialize; re-enable so is_parent is posted
        $('input[name="is_parent"]').prop('disabled', false);

        let formData = $(this).serialize();
        if (action === 'edit') {
            formData += '&_method=PUT';
            // Re-lock type after collecting form data
            $('input[name="is_parent"]').prop('disabled', true);
        }

        $('button[type="submit"]').append(
            '<span class="spinner-border spinner-border-sm ms-2" role="status" aria-hidden="true"></span>');
        $.ajax({
            url: url,
            type: 'POST',
            data: formData,
            success: function(response) {
                $('button[type="submit"]').find('.spinner-border').remove();
                $('#categoryModal').modal('hide');
                users_table.ajax.reload();
                show_success(response.msg);
            },
            error: function(xhr, status, error) {
                $('button[type="submit"]').find('.spinner-border').remove();
                if (action === 'edit') {
                    $('input[name="is_parent"]').prop('disabled', true);
                }
                if (xhr.status === 422) {
                    var errors = xhr.responseJSON.errors;
                    displayErrors(errors);
                } else {
                    console.error('Error submitting form:', xhr);
                }
            }
        });
    });

    function displayErrors(errors) {
        $('.invalid-feedback').remove();
        for (var field in errors) {
            if (errors.hasOwnProperty(field)) {
                var errorMessages = errors[field];
                var fieldElement = $('[name="' + field + '"]');
                var errorElement = $('<div class="invalid-feedback" role="alert"><strong>' + errorMessages
                    .join(', ') + '</strong></div>');
                fieldElement.addClass('is-invalid');
                if (field === 'parent_category_id') {
                    fieldElement.next('.select2').after(errorElement);
                } else {
                    fieldElement.after(errorElement);
                }
            }
        }
    }

    // Edit Category
    $(document).on('click', '.editModal', function() {
        $('#categoryForm')[0].reset();
        $('#adminModalLabel').text('Edit Category');
        $('.invalid-feedback, .is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').remove();
        let id = $(this).data('id');
        let category = $(this).data('category');
        let description = $(this).data('description');
        let status = $(this).data('status');
        let parentCategoryId = $(this).data('parent_category_id');
        let isParent = !parentCategoryId ? 1 : 0;

        $('#categoryModal').modal('show');
        $('#categoryForm').attr('data-action', 'edit').attr('data-id', id);
        $('#categoryId').val(id);
        $('#category').val(category);
        $('#description').val(description);
        $('input[name="status"][value="' + status + '"]').prop('checked', true);

        // Exclude self from parent options
        $('#parent_category_id option').prop('disabled', false);
        $('#parent_category_id option[value="' + id + '"]').prop('disabled', true);

        $('input[name="is_parent"]').prop('disabled', false);
        $('input[name="is_parent"][value="' + isParent + '"]').prop('checked', true).trigger('change');
        if (parentCategoryId) {
            $('select[name="parent_category_id"]').val(String(parentCategoryId)).trigger('change');
        } else {
            $('select[name="parent_category_id"]').val(null).trigger('change');
        }
        $('input[name="is_parent"]').prop('disabled', true);

        $('button[type="submit"]').text('Update');
    });

    // Category Listing Show
    var users_table = $('#users').DataTable({
        "pageLength": '{{ Config::get('custom.pagination_limit') }}',
        responsive: true,
        "dom": 'frtip',
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('resources.categories.index') }}",
            data: function(d) {

            }
        },
        columns: [{
                data: 'category',
                name: 'category',
                searchable: true
            },
            {
                data: 'parent',
                name: 'parent',
                searchable: true
            },
            {
                data: 'description',
                name: 'description',
                searchable: true
            },
            {
                data: 'documents_count',
                name: 'documents_count'
            },
            {
                data: 'status',
                name: 'status'
            },
            {
                data: 'action',
                name: 'action'
            },
        ],
        "language": {
            "paginate": {
                "previous": '<i class="ti ti-chevron-left"></i>',
                "next": '<i class="ti ti-chevron-right"></i>'
            }
        },
    });

    // Old Delete Code
    $(document).on('click', '.deleteGroup', function(event) {
        let id = $(this).data('id');
        let learnersCount = $(this).data('learners_count');
        event.preventDefault();
        var $clickedElement = $(this);
        let message, title, btnName;

        let url = "{{ route('resources.categories.destroy', ['id' => ':id']) }}/";
        url = url.replace(':id', id);

        title = 'Are you sure?';
        message = 'You want to remove this Category? Once removed, it cannot be recovered.';
        btnName = 'Delete';
        method = 'DELETE';
        Swal.fire({
            title: title,
            text: message,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: btnName,
            customClass: {
                popup: 'my-custom-popup cust-pop-mess',
                title: 'my-custom-title',
                confirmButton: 'btn btn-primary table-sm-btn big-btn redbg',
                cancelButton: 'btn btn-secondary table-sm-btn big-btn blackbg',
                icon: 'my-custom-icon swal2-warning'
            }

        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: url,
                    type: 'DELETE',
                    data: {
                        _method: method,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        users_table.ajax.reload();

                    }
                });
            }
        });
    });

    $('#users').on('xhr.dt', function(e, settings, json, xhr) {
        $('#filtered_group_count').text('(' + json.filteredCount +
            ')');
    });

    // Bind Export Button Click
    $('#exportExcel').on('click', function() {
        var rowCount = users_table.rows({
            filter: 'applied'
        }).data().length;

        if (rowCount === 0) {
            Swal.fire({
                title: 'Alert!',
                text: 'You cannot download the XLS file because no data is currently unavailable.',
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
        const params = users_table.ajax.params();
        params.length = -1;
        params.start = 0;

        $.ajax({
            url: users_table.ajax.url(),
            data: params,
            type: 'GET',
            success: function(res) {
                const $tempTable = $('<table id="temp-export-table" style="display:none;"></table>')
                    .appendTo('body');

                const tempDT = $tempTable.DataTable({
                    data: res.data,
                    columns: [{
                            data: 'category',
                            title: 'Category'
                        },
                        {
                            data: 'parent',
                            title: 'Parent'
                        },
                        {
                            data: 'description',
                            title: 'Description'
                        },
                        {
                            data: 'documents_count',
                            title: 'Documents Count'
                        },
                        {
                            data: 'status',
                            title: 'Status'
                        },
                    ],
                    dom: 'Bfrtip',
                    buttons: [{
                        extend: 'excelHtml5',
                        title: 'Resource Categories',
                        filename: 'Resource Categories -' + new Date().toISOString()
                            .slice(0,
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



    /****** isDeleted functionality ******/

    $(document).on('click', '.deletecategory', function(event) {
        let id = $(this).data('id');
        let $clickedBtn = $(this);

        let title, text, btnName, new_url, method;
        $.ajax({
            url: "{{ route('resources.categories.isdeletable', ':id') }}".replace(':id', id),
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}"
            },
            success: function(response) {
                let form = $clickedBtn.closest('.delete-form');
                if (response.is_deletable == true) {
                    title = 'Are you sure?';
                    text = response.message;
                    new_url = '{{ route('resources.categories.destroy', ':id') }}'.replace(':id',
                        id);
                    btnName = 'Delete';
                } else {
                    title = 'Alert!';
                    text = response.message;
                    btnName = 'Inactive';
                    new_url = '{{ route('resources.categories.deactive', ':id') }}'.replace(':id',
                        id);
                    method = 'POST';
                }
                Swal.fire({
                    title: title,
                    html: text,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: btnName,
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
                                url: new_url,
                                type: 'POST',
                                data: {
                                    _method: method,
                                    _token: '{{ csrf_token() }}'
                                },
                                success: function(response) {
                                    users_table.ajax.reload();
                                    show_success(response.msg);
                                    applyFilter();
                                }
                            });
                    }
                })
            },
            error: function(xhr) {
                show_error(response.message);
            }
        });
    });
</script>
@endsection
