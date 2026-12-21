@extends('layouts.main')
@section('content')
@section('title')
    {{ $page_title }}
@endsection

<div class="common-wrap-box">
    <div class="fillter-add-row">
        <div class="fil-left-col">
            <div class="fil-exp-btns">
                @can('add group')
                    <a href="javascript:void(0)" class="table-sm-btn big-btn bluebg" id="openModal"><i class="ti ti-plus"></i>
                        {{ __('Add New Group') }}</a>
                @endcan
                <div class="all-filter-group">
                    <label><i class="ti ti-adjustments"></i> Filter by Category</label>
                    <select name="filter_category[]" id="filter_category" class="form-control select2"
                        onchange="applyFilters()" data-placeholder="Select Groups">
                        <option value="0">All Categories</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->title }} {{ category_type_suffix($category->type) }}</option>
                        @endforeach
                    </select>

                </div>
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
                                        <th>Name</th>
                                        <th>Categories</th>
                                        <th>Learners</th>
                                        <th>Enrollments</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>


                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
</div>
<!-- Modal -->
<!-- Bootstrap Modal -->
<div class="modal fade" id="groupModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static"
    data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered">
        <div class="modal-content">
            <form id="groupForm">
                <div class="modal-header">
                    <div class="mod-hed-flex">
                        <div class="mod-title-logo"><img
                                src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}"
                                alt="">
                        </div>
                        <div class="modal-main-title">
                            <h5 class="modal-title" id="adminModalLabel">Add New Group</h5>
                            <span>Manage Groups for Learners.</span>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    @csrf
                    <input type="hidden" name="id" id="groupId">
                    <div class="mb-3">
                        <label class="form-label">Name: <span>*</span></label>
                        <input type="text" class="form-control" name="name" id="groupName"
                            placeholder="Enter Group name">
                    </div>
                    <div class="mb-3 category">
                        <label class="form-label">Categories: </label>
                        <select class="form-control select2" name="category_id[]" id="categoryid"
                            data-placeholder="Select Category" multiple>
                            <option value="">Select Category</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->title }} {{ category_type_suffix($category->type) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="status-radio mb-3">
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
                <div class="modal-footer">
                    <button type="button" class="bntsize table-sm-btn big-btn blackbg" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="bntsize table-sm-btn big-btn redbg">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>


@endsection
@section('script')
<script>
    var users_table = $('#users').DataTable({
        "pageLength": '{{ Config::get('custom.pagination_limit') }}',
        responsive: true,
        "dom": 'frtip', // Removed 'l' to hide "Show entries"
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('groups.index') }}",
            data: function(d) {
                d.group_ids = $('select[name="filter_group[]"]')
                    .val(); // Pass selected group IDs as a parameter
                d.category_ids = $('select[name="filter_category[]"]').val();
            }
        },
        columns: [{
                data: 'name',
                name: 'name',
                searchable: true
            },
            {
                data: 'categories',
                name: 'categories',
                searchable: true,
                orderable: false
            },
            {
                data: 'learners_count',
                name: 'learners_count',
                searchable: true
            },
            {
                data: 'enrollments_count',
                name: 'enrollments_count',
                searchable: true
            },
            {
                data: 'status',
                name: 'status',
                searchable: true
            },
            {
                data: 'action',
                name: 'action',
                orderable: false,
                searchable: false
            },
        ],
        "language": {
            "paginate": {
                "previous": '<i class="ti ti-chevron-left"></i>', // Custom Previous Button
                "next": '<i class="ti ti-chevron-right"></i>' // Custom Next Button
            }
        },
        // "buttons": [{
        //     extend: 'excel',
        //     text: 'Excel',
        //     className: "btn btn-datatable d-none",
        //     filename: 'Groups ' + new Date().toISOString().slice(0, 10),
        //     title: 'Groups', // Set Title in Excel File
        //     attr: {
        //         'title': "Excel",
        //         'data-bs-toggle': 'tooltip'
        //     },
        //     exportOptions: {
        //         columns: [0, 1, 2, 3]
        //     }
        // }]
    });

    $('#users').on('xhr.dt', function(e, settings, json, xhr) {
        $('#filtered_group_count').text('(' + json.filteredCount +
        ')'); // Set filtered user count in a div/span
    });

    // Bind Export Button Click
    $('#exportExcel').on('click', function() {
        var rowCount = users_table.rows({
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
                }
            });
            return;
        }
        // users_table.button('.buttons-excel').trigger();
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
                            data: 'name',
                            title: 'Name'
                        },
                        {
                            data: 'learners_count',
                            title: 'Learners'
                        },
                        {
                            data: 'enrollments_count',
                            title: 'Enrollments'
                        },
                        {
                            data: 'status',
                            title: 'Status'
                        }
                    ],
                    dom: 'Bfrtip',
                    buttons: [{
                        extend: 'excelHtml5',
                        title: 'Groups',
                        filename: 'Groups -' + new Date().toISOString().slice(0,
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
    $(document).ready(function() {
        $('#openModal').click(function() {
            $('.invalid-feedback, .is-invalid').removeClass('is-invalid');
            $('#groupForm')[0].reset();
            $('#adminModalLabel').text('Add New Group');
            $('#groupModal').modal('show'); // Bootstrap method to show modal
            $('#groupForm').attr('data-action', 'create');
            $('#groupId').val('');
            $('#groupName').val('');
            $('input[name="status"][value="1"]').attr('checked', true);
        });

        $(document).on('click', '.editModal', function() {
            $('#groupForm')[0].reset();
            $('#adminModalLabel').text('Edit Group');
            $('.invalid-feedback, .is-invalid').removeClass('is-invalid');
            let id = $(this).data('id');
            let name = $(this).data('name');
            let status = $(this).data('status');
            $('#groupModal').modal('show');
            $('#groupForm').attr('data-action', 'edit').attr('data-id', id);
            $('#groupId').val(id);
            $('#groupName').val(name);
            $('input[name="status"]').prop('checked', false);
            $('input[name="status"][value="' + status + '"]').prop('checked', true);
            $.get('{{ route('groups.edit', ':id') }}'.replace(':id', id), function(group) {
                let selectedCategories = group.categories ? group.categories.map(c => c.id) :
            [];
                $('select[name="category_id[]"]').val(selectedCategories);
            });
        });

        $('#closeModal').click(function() {
            $('.invalid-feedback, .is-invalid').removeClass('is-invalid');
            $('#groupForm').html($('#groupForm')[0].innerHTML);
            // Also clear any custom values or attributes you might have added manually
            $('#groupForm').removeAttr('data-action').removeAttr('data-id');
            $('#groupId').val('');
            $('#groupName').val('');
            $('input[name="status"][value="1"]').attr('checked', true);
            $('#groupModal').modal('hide');
        });

        $('#groupForm').submit(function(e) {
            e.preventDefault();

            let action = $(this).attr('data-action');
            let id = $('#groupId').val();
            let url = action === 'edit' ? "{{ route('groups.update', ['group' => ':id']) }}".replace(':id', id) : "{{ route('groups.store') }}";
            let method = action === 'edit' ? 'PUT' :
                'POST'; // Keep it POST, manually set _method for PUT

            let formData = $(this).serialize();
            if (action === 'edit') {
                formData += '&_method=PUT'; // Laravel requires _method field for PUT
            }
            $.ajax({
                url: url,
                type: method,
                data: $(this).serialize(),
                success: function(response) {
                    $('#groupModal').modal('hide');
                    users_table.ajax.reload();
                    show_success(response.msg);
                },
                error: function(xhr, status, error) {
                    // Handle errors from the AJAX requests
                    if (xhr.status === 422) {
                        var errors = xhr.responseJSON.errors; // Get validation errors
                        displayErrors(errors); // Display validation errors
                    } else {
                        console.error('Error submitting form:',
                            xhr); // Log any other errors
                    }
                }
            });
        });

        // Old Delete Code
        // $(document).on('click', '.deleteGroup', function(event) {
        //     let id = $(this).data('id');
        //     let learnersCount = $(this).data('learners_count');
        //     event.preventDefault();
        //     var $clickedElement = $(this);
        //     let message, title, btnName;
        //     if (learnersCount > 0) {
        //         title = 'Alert!';
        //         message =
        //             `There ${learnersCount === 1 ? 'is' : 'are'} ${learnersCount} Learner${learnersCount === 1 ? '' : 's'} present in this group. You cannot delete it, but you can deactivate it to disable access.`;
        //         btnName = 'Inactive';
        //         url = '{{ url('group/deactivate') }}/' + id;
        //         method = 'POST';
        //     } else {
        //         title = 'Are you sure?';
        //         message = 'You want to remove this Group? Once removed, it cannot be recovered.';
        //         btnName = 'Delete';
        //         url = '{{ url('groups') }}/' + id;
        //         method = 'DELETE';
        //     }
        //     Swal.fire({
        //         title: title,
        //         text: message,
        //         icon: 'warning', // Set the icon to warning
        //         showCancelButton: true, // Display a cancel button
        //         confirmButtonText: btnName, // Text for the confirm button
        //         customClass: {
        //             popup: 'my-custom-popup cust-pop-mess', // Custom class for the popup
        //             title: 'my-custom-title', // Custom class for the title
        //             confirmButton: 'btn btn-primary table-sm-btn big-btn redbg', // Custom class for the confirm button
        //             cancelButton: 'btn btn-secondary table-sm-btn big-btn blackbg', // Custom class for the cancel button
        //             icon: 'my-custom-icon swal2-warning'
        //         }

        //     }).then((result) => {
        //         if (result.isConfirmed) {
        //             $.ajax({
        //                 url: url,
        //                 type: 'POST',
        //                 data: {
        //                     _method: method,
        //                     _token: '{{ csrf_token() }}'
        //                 },
        //                 success: function(response) {
        //                     users_table.ajax.reload();

        //                 }
        //             });
        //         }
        //     });
        // });

        // New Delete Code with isDeletable check
        $(document).on('click', '.deleteGroup', function(event) {
            event.preventDefault(); 
            let id = $(this).data('id');
            let $clickedBtn = $(this);
            
            $.ajax({
                url: "{{ route('group.isdeletable', ':id') }}".replace(':id', id), 
                type: "POST", 
                data: {
                    _token: "{{ csrf_token() }}" 
                },
                success: function(response) {
                    let form = $clickedBtn.closest('.delete-form'); 
                    let title, content, btnName, new_url, method;
                    
                    if (response.is_deletable === true) {
                        
                        title = 'Are you sure?';
                        content = response.message;
                        btnName = 'Delete';
                        let deleteUrl = "{{ route('groups.destroy', ['group' => ':id']) }}";
                        new_url = deleteUrl.replace(':id', id);
                        method = 'DELETE';
                        
                    } else {
                       
                        title = 'Alert!';
                        content = response.message;
                        btnName = 'Inactive';
                        
                        new_url = '{{ route('group.deactivate', ':id') }}'.replace(':id', id);
                        method = 'POST'; 
                    }
                   
                    Swal.fire({
                        title: title,
                        html: content, 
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
                                method: method, 
                                data: {
                                    _token: '{{ csrf_token() }}'
                                },
                                success: function(response) {
                                    show_success(response.msg);
                                    users_table.ajax.reload(); 
                                },
                                error: function(xhr) {
                                    if (typeof show_error !== 'undefined') {
                                        show_error(xhr.responseJSON.message);
                                    }
                                }
                            });
                        }
                    })
                },
                error: function(xhr) {
                    let errorMessage = xhr.responseJSON ? xhr.responseJSON.message : 'Could not check group deletability.';
                    if (typeof show_error !== 'undefined') {
                        show_error(errorMessage);
                    } else {
                        Swal.fire('Error', errorMessage, 'error');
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
                    if (field == 'category_id') {
                        $('[name="category_id[]"]').addClass('is-invalid');
                        $('.category').addClass('is-invalid');
                        $('#groupForm').find('.category').append(errorElement);
                    } else {
                        fieldElement.addClass('is-invalid');
                        fieldElement.after(errorElement);
                    }
                }
            }
        }

        $('[name="category_id[]"]').on('change', function() {
            $(this).removeClass('is-invalid');
            $('.category').removeClass('is-invalid');
            $('#groupForm .category .invalid-feedback').remove();
        });

        $('[name="name"]').on('keyup', function() {
            $(this).removeClass('is-invalid');
        });

        $(document).on('click', '.view-all-categories', function() {
            let categories = $(this).data('categories');

            Swal.fire({
                // title: 'Categories',
                title: `<div class="modal-header">
                <div class="mod-hed-flex">
                    <div class="mod-title-logo"><img src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}">
                    </div>
                    <div class="modal-main-title">
                        <h5 class="modal-title">Categories</h5>
                        <span>Selected Categories for Group.</span>
                    </div>
                </div>
            </div>`,
                html: categories
                    .split(', ')
                    .map(cat => `<p>${cat}</p>`)
                    .join(''),
                showCloseButton: true,
                showConfirmButton: false,
                customClass: {
                    popup: 'my-custom-popup cust-pop-mess data-table-view-more',
                    title: 'my-custom-title'
                }
            });
        });
    });

    function applyFilters() {
        users_table.ajax.reload();
    }
</script>
@endsection
