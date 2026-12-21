@extends('layouts.main')
@section('content')
@section('title')
    {{ $page_title }}
@endsection

<div class="fillter-add-row">
    <div class="fil-left-col">
        <div class="fil-exp-btns">
            {{-- Roles are system-defined; manage permissions via Edit --}}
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
    <div class="row ">
        <div class="">
            <div class="">
                <div class="header_add">
                    <div class="form"></div>
                </div>
                <div
                    class="commontable tablesection invoice-table table-responsive oddeven-table camp-tab-dark-color tab-border-none">
                    <table class="table" id="rolesTable">
                        <thead>
                            <tr>
                                <th>Role</th>
                                <th>Slug</th>
                                <th>Permissions</th>
                                <th>Users</th>
                                <th>Guard</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('script')
<script>
    var roles_table = $('#rolesTable').DataTable({
        "pageLength": '{{ Config::get('custom.pagination_limit') }}',
        "dom": 'frtip',
        deferRender: true,
        processing: true,
        serverSide: true,
        responsive: true,
        ajax: {
            url: "{{ route('roles.index') }}",
            type: "GET"
        },
        columns: [{
                data: 'title',
                name: 'title',
                searchable: true
            },
            {
                data: 'name',
                name: 'name',
                searchable: true
            },
            {
                data: 'permissions_count',
                name: 'permissions_count',
                searchable: false,
                orderable: false
            },
            {
                data: 'users_count',
                name: 'users_count',
                searchable: false,
                orderable: false
            },
            {
                data: 'guard_name',
                name: 'guard_name',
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

    $('#rolesTable').on('xhr.dt', function(e, settings, json) {
        if (json && typeof json.filteredCount !== 'undefined') {
            $('#filtered_users_count').text('(' + json.filteredCount + ')');
        }
    });

    $('#exportExcel').on('click', function() {
        var rowCount = roles_table.rows({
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
                    confirmButton: 'btn btn-primary table-sm-btn big-btn redbg'
                }
            });
            return;
        }

        $("#screenLoader").show();
        const params = roles_table.ajax.params();
        params.length = -1;
        params.start = 0;

        $.ajax({
            url: roles_table.ajax.url(),
            data: params,
            type: 'GET',
            success: function(res) {
                const $tempTable = $('<table id="temp-export-table" style="display:none;"></table>')
                    .appendTo('body');

                const tempDT = $tempTable.DataTable({
                    data: res.data,
                    columns: [{
                            data: 'title',
                            title: 'Role'
                        },
                        {
                            data: 'name',
                            title: 'Slug'
                        },
                        {
                            data: 'permissions_count',
                            title: 'Permissions'
                        },
                        {
                            data: 'users_count',
                            title: 'Users'
                        },
                        {
                            data: 'guard_name',
                            title: 'Guard'
                        },
                    ],
                    dom: 'Bfrtip',
                    buttons: [{
                        extend: 'excelHtml5',
                        title: 'Roles Management',
                        filename: 'roles-' + new Date().toISOString().slice(0, 10),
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
            error: function() {
                $("#screenLoader").hide();
            }
        });
    });
</script>
@endsection
