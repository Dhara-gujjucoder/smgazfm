@extends('layouts.main')
@section('content')
@section('title')
    {{ $page_title }}
@endsection
<div class="row justify-content-end text-end">
    <div class="fillter-add-row">
        <div class="fil-left-col">
            <div class="fil-exp-btns">
                {{-- @can('create-user') --}}
                <a href="{{ route('pages.create') }}" class="table-sm-btn big-btn redbg">
                    <i class="ti ti-plus"></i> {{ __('Add New Page') }}</a>
                {{-- @endcan --}}
            </div>
        </div>
        <div class="fil-right-col">
            <div class="fil-exp-btns">
                <button type="button" class="table-sm-btn big-btn whiteborder-btn disable-hover" disabled>Total Count
                    ({{ $page_count }})
                    {{-- <button type="button" class="table-sm-btn big-btn whiteborder-btn" id="exportExcel"><i
                        class="ti ti-file-export"></i> Export</button> --}}
            </div>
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
                    <table class="table" id="pages">
                        <thead>
                            <tr>
                                <th scope="col" hidden>{{ __('ID') }}</th>
                                <th scope="col">{{ __('Title') }}</th>
                                <th scope="col">{{ __('Slug') }}</th>
                                <th scope="col">{{ __('Page URL') }}</th>
                                <th scope="col">{{ __('Status') }}</th>
                                <th scope="col">{{ __('Action') }}</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
@section('script')
<script>
    let pages_table = $('#pages').DataTable({
        "pageLength": '{{ Config::get('custom.pagination_limit') }}',
        responsive: true,
        "dom": 'frtip', // Removed 'l' to hide "Show entries"
        "language": {
            "paginate": {
                "previous": '<i class="ti ti-chevron-left"></i>', // Custom Previous Button
                "next": '<i class="ti ti-chevron-right"></i>' // Custom Next Button
            }
        },
        processing: true,
        serverSide: true,

        order: [
            [0, 'DESC']
        ],
        ajax: {
            url: "{{ route('pages.index') }}",

        },
        columns: [{
                data: 'id',
                name: 'id',
                searchable: false,
                orderable: true,
                visible: false // Hide ID column
            }, {
                data: 'title',
                name: 'title',
                searchable: true
            },
            {
                data: 'slug',
                name: 'slug',
                searchable: true
            },
            {
                data: 'page_url',
                name: 'page_url',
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
        "buttons": [{
            extend: 'excel',
            text: 'Excel',
            className: "btn btn-datatable",
            filename: 'Learners ' + new Date().toISOString().slice(0, 10),
            title: 'Learners', // Set Title in Excel File
            attr: {
                'title': "Excel",
                'data-bs-toggle': 'tooltip'
            },
            exportOptions: {
                columns: [0, 1, 2, 3, 4, 5]
            }
        }]
    });

    $(document).on('click', '.deletePage', function(event) {
        let id = $(this).data('id');
        event.preventDefault();
        let $clickedBtn = $(this);
        let form = $clickedBtn.closest('.delete-form'); // Get the closest form

        Swal.fire({
            title: 'Are you sure?',
            text: 'Once deleted, you will not be able to recover this page!',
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
                form.submit();
            }
        });
    });
</script>
@endsection
