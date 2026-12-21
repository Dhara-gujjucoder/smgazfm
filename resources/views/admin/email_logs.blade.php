@extends('layouts.main')
@section('content')
@section('title')
    {{ $page_title }}
@endsection

<div class="fillter-add-row">
    <div class="fil-left-col">
        <div class="fil-exp-btns">
            <div class="setting-box-width learner-from">
                <div class="search-course-info">
                    <div class="form-setting form-search">
                        <input type="text" class="form-control form-control-small" name="search"
                            id="search_email_logs" placeholder="Search">
                    </div>
                    <div class="note-box ms-auto"><strong>Note: </strong>Press Enter to search for an email log.
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="fil-right-col">
        <div class="fil-exp-btns">
            <form action="{{ route('admin.email-logs.destroy-all') }}" method="POST" style="display:inline;" class="delete-form">
                @csrf
                <button type="submit" class="table-sm-btn big-btn bluebg delete_all_email_logs">Delete All</button>
            </form>
        </div>
    </div>
</div>

<div class="mb-3">
</div>

<section class="page-content">
    <div class="row ">
        <div class="">
            <div class="">
                <div class="header_add">

                    <div class="form"></div>
                </div>

                <div
                    class="commontable tablesection emailLogsTable  table-responsive oddeven-table camp-tab-dark-color tab-border-none notification-page-table top_space">

                    <table class="table dataTable dtr-inline" id="emailLogsTable">
                        <thead>
                            <tr>
                                <th hidden>Id</th>
                                <th>To</th>
                                <th>From</th>
                                <th>Subject</th>
                                <th>Time</th>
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

@endsection
@section('script')
<script>
    $(function() {
        let emailLogsTable = $('#emailLogsTable').DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            pagingType: 'simple_numbers',
            numbers_length: 2,
            pagingNumbers: true,
            order: [
                [0, 'desc']
            ],
            "pageLength": '{{ Config::get('custom.pagination_limit') }}',
            language: {
                emptyTable: 'No matching records found',
                zeroRecords: 'No matching records found'
            },
            dom: '<"top"ip>rt<"bottom"ip><"clear">',
            ajax: "{{ route('admin.email-logs.index') }}",
            columns: [{
                    data: 'id',
                    name: 'id',
                    visible: false,
                    searchable: false,
                    orderable: true
                },
                {
                    data: 'to',
                    name: 'to'
                },
                {
                    data: 'from',
                    name: 'from'
                },
                {
                    data: 'subject',
                    name: 'subject'
                },
                {
                    data: 'created_at',
                    name: 'created_at'
                },
                {
                    data: 'action',
                    orderable: false,
                    searchable: false
                }
            ],
            drawCallback: function(settings) {
                let api = this.api();
                if (api.rows({
                        page: 'current'
                    }).data().length === 0) {
                    $('.delete_all_email_logs').hide();
                } else {
                    $('.delete_all_email_logs').show();
                }
            }
        });

        function searchEmailLogs() {
            emailLogsTable.search($('#search_email_logs').val()).draw();
        }

        $('#search_email_logs').on('keypress', function(e) {
            if (e.which === 13) {
                e.preventDefault();
                searchEmailLogs();
            }
        });
    });
</script>
<script>
    $(document).on('click', '.deleteemaillog', function(event) {
        event.preventDefault();
        let form = $(this).closest('.delete-form');

        Swal.fire({
            title: "Are you sure?",
            text: "You want to remove this email log? Once removed, it cannot be recovered.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Delete',
            customClass: {
                popup: 'my-custom-popup cust-pop-mess',
                title: 'my-custom-title',
                confirmButton: 'btn btn-primary table-sm-btn big-btn redbg',
                cancelButton: 'btn btn-secondary table-sm-btn big-btn blackbg',
                icon: 'my-custom-icon swal2-warning'
            }

        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        })
    });
</script>

<script>
    $(document).on('click', '.delete_all_email_logs', function(event) {
        event.preventDefault();
        let form = $(this).closest('.delete-form');

        Swal.fire({
            title: "Are you sure?",
            text: "You want to remove all email logs? Once removed, it cannot be recovered.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Delete',
            customClass: {
                popup: 'my-custom-popup cust-pop-mess',
                title: 'my-custom-title',
                confirmButton: 'btn btn-primary table-sm-btn big-btn redbg',
                cancelButton: 'btn btn-secondary table-sm-btn big-btn blackbg',
                icon: 'my-custom-icon swal2-warning'
            }

        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        })
    });
</script>
@endsection
