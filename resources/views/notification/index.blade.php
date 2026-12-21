@extends('layouts.main')
@section('content')
@section('title')
    {{ $page_title }}
@endsection

<div class="common-wrap-box">
    <div class="fillter-add-row mb-0">
        <div class="fil-left-col">

        </div>
        <div class="fil-right-col">
            <div class="fil-exp-btns">
                <form action="{{ route('notification.deleteall') }}" method="POST" style="display:inline;" class="delete-form">
                    @csrf
                    <button type="submit" class="table-sm-btn bluebg delete_all_notification">Delete All</button>
                </form>
            </div>
        </div>
    </div>

    <!-- <div class="mb-3"></div> -->

    <section class="page-content">
        <div class="row ">
            <div class="">
                <div class="">
                    <div class="header_add">
                        <div class="form"></div>
                    </div>


                    <div class="messageler groupmessageler" id="noGroupsDiv" style="display: none;">
                        <div class="no-img-mess"><img src="{{ asset(Config::get('custom.no_data_image')) }}" alt="">
                        </div>
                        No notifications found
                    </div>

                    <div
                        class="commontable tablesection notificationTable  table-responsive oddeven-table camp-tab-dark-color  notification-page-table top_space">

                        <table class="table dataTable dtr-inline" id="notificationTable">
                            <thead>
                                <tr>
                                    <th hidden>Id</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Message</th>
                                    <th>Redirect Link</th>
                                    <th>Create Date</th>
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

@endsection
@section('script')
<script>
    $(function() {
        $('#notificationTable').DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            pagingType: 'simple_numbers', // < 1 2 ... 15 >
            numbers_length: 2, // 👈 SHOW ONLY 2 PAGE NUMBERS
            pagingNumbers: true,
            order: [
                [0, 'desc']
            ],
            "pageLength": '{{ Config::get('custom.pagination_limit') }}',
            dom: '<"top"ip>rt<"bottom"ip><"clear">',
            // "dom": 'frtip', // Removed 'l' to hide "Show entries"
            ajax: "{{ route('notification.index') }}",
            columns: [{
                    data: 'id',
                    name: 'id',
                    visible: false,
                    searchable: false,
                    orderable: true
                }, // 👈 hidden

                {
                    data: 'name',
                    name: 'created_by_user.name',
                    orderable: false,
                },
                {
                    data: 'email',
                    name: 'created_by_user.email',
                    orderable: false,
                },
                {
                    data: 'message',
                    name: 'message'
                },
                {
                    data: 'redirect',
                    orderable: false,
                    searchable: false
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
                    $('#noGroupsDiv').show();
                    $('.notificationTable').hide();
                    $('.delete_all_notification').hide();
                } else {
                    $('#noGroupsDiv').hide();
                    $('.notificationTable').show();
                    $('.delete_all_notification').show();
                }
            }
        });
    });
</script>
<!-- To Delete Specific record -->
<script>
    $(document).on('click', '.deletenotification', function(event) {
        event.preventDefault();
        let form = $(this).closest('.delete-form'); // Get the closest form

        Swal.fire({
            title: "Are you sure?",
            text: "You want to remove this Notification? Once removed, it cannot be recovered.",
            icon: 'warning', // Set the icon to warning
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
                form.submit(); // Submit form if confirmed
            }
        })
    });
</script>

<!-- To Delete all records -->
<script>
    $(document).on('click', '.delete_all_notification', function(event) {
        event.preventDefault();
        let form = $(this).closest('.delete-form'); // Get the closest form

        Swal.fire({
            title: "Are you sure?",
            text: "You want to remove all Notifications? Once removed, it cannot be recovered.",
            icon: 'warning', // Set the icon to warning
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
                form.submit(); // Submit form if confirmed
            }
        })
    });
</script>

<script>
    //Mark as read specific 
    $(document).on('click', '.markasreadspecific1', function(event) {
        event.preventDefault();

        let $btn = $(this);
        let id = $(this).data('id');
        console.log(id);
        let $row = $(this).closest('tr');
        let notificationReadUrl = "{{ route('notification.read.specific', ':id') }}";

        $.ajax({
            url: notificationReadUrl.replace(':id', id),
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {

                if ($row.hasClass('unread')) {
                    $row.removeClass('unread').addClass('read');

                    let $count = $('.noti-count');
                    let total = parseInt($count.text(), 10) || 0;
                    let final = total - 1;

                    if (final > 0) {
                        $count.text(final).show();
                    } else {
                        $count.hide();
                        $('.markasread').hide();
                        $('.notification-list').html(
                            '<li>' +
                            '<div class="text-center w-100 p-2">' +
                            '<img src="' + url + placeholder_image + '" />' +
                            '</div>' +
                            '<div class="text-center w-100 p-2">No Notification Found.</div>' +
                            '</li>'
                        );
                    }
                }

                $btn.remove();
                show_success(response.message);
            }
        });
    });
</script>
@endsection
