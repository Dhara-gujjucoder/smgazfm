@extends('layouts.module')

@section('title')
    {{ $page_title }}
@endsection

@section('content')
    <div class="contact-container">
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif
        <h3>Course List</h3>
        <button id="refresh_table" class="btn btn-secondary mb-3 ms-2">Refresh</button>
        <button id="import_activities" class="btn btn-primary mb-3">Import All Activites</button>
        <table class="table table-bordered" id="coursesTable">
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Title</th>
                    <th>Articulate Course Id</th>
                    <th>Import Status</th>
                    <th>Import View</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
@endsection
@section('script')
    <script>
           let coursesTable = $('#coursesTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{{ route('courseapi.ajax') }}',
                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'title',
                        name: 'title'
                    },

                    {
                        data: 'articulate_courses_id',
                        name: 'articulate_courses_id'
                    },
                    {
                        data: 'import_status',
                        name: 'import_status',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'import_view',
                        name: 'import_view',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'import',
                        name: 'import',
                        orderable: false,
                        searchable: false
                    }
                ]
            });
        // $(document).on('click', '.import-course', function() {
        //     let $btn = $(this);
        //     let courseId = $btn.data('course-id');
        //     if ($btn.prop('disabled')) return;
        //     let originalText = $btn.html();
        //     $.ajax({
        //         url: '{{ route('courseapi.importleanersfromapi') }}',
        //         type: 'POST',
        //         dataType: 'json',
        //         data: {
        //             _token: '{{ csrf_token() }}',
        //             course_id: courseId // matches controller
        //         },
        //         beforeSend: function() {
        //             $btn.prop('disabled', true).html(
        //                 '<span class="spinner-border spinner-border-sm me-1"></span> Importing...'
        //             );
        //         },
        //         success: function(response) {
        //             if (response.status === 'success') {
        //                 $btn
        //                     .removeClass('btn-primary')
        //                     .addClass('btn-success')
        //                     .html('Imported');
        //                     show_success(response.message || 'Imported');
        //             } else {
        //                 $btn.prop('disabled', false).html(originalText);
        //                 show_error(response.message || 'Import failed');

        //             }
        //         },
        //         error: function(xhr) {
        //             $btn.prop('disabled', false).html(originalText);
        //             let msg = xhr.responseJSON?.message ?? 'Something went wrong';
        //             show_error(msg);
        //         }
        //     });
        // });
        $(document).on('click', '.import-learners', function() {
            let $btn = $(this);
            let courseId = $btn.data('course-id');
            if ($btn.prop('disabled')) return;
            let originalText = $btn.html();
            $.ajax({
                url: '{{ route('course.learners.import') }}',
                type: 'POST',
                dataType: 'json',
                data: {
                    _token: '{{ csrf_token() }}',
                    course_id: courseId // matches controller
                },
                beforeSend: function() {
                    $btn.prop('disabled', true).html(
                        '<span class="spinner-border spinner-border-sm me-1"></span> Importing...'
                    );
                },
                success: function(response) {
                    if (response.status === 'success' && response.message == 'pending') {
                        $btn
                            .removeClass('btn-primary')
                            .addClass('btn-warning')
                            .html(
                                '<span class="spinner-border spinner-border-sm me-1"></span> Importing...'
                                );
                        show_success('Importing started...');
                    } else {
                        $btn.prop('disabled', false).html(originalText);
                        show_error(response.message || 'Import failed');

                    }
                },
                error: function(xhr) {
                    $btn.prop('disabled', false).html(originalText);
                    let msg = xhr.responseJSON?.message ?? 'Something went wrong';
                    show_error(msg);
                }
            });
        });

        $(document).on('click', '#import_activities', function() {
            let $btn = $(this);
            if ($btn.prop('disabled')) return;
            let originalText = $btn.html();
            $.ajax({
                url: '{{ route('activities.import') }}',
                type: 'POST',
                dataType: 'json',
                data: {
                    _token: '{{ csrf_token() }}',
                },
                beforeSend: function() {
                    $btn.prop('disabled', true).html(
                        '<span class="spinner-border spinner-border-sm me-1"></span> Importing...'
                    );
                },
                success: function(response) {
                    if (response.status === 'success') {
                        $btn
                            .removeClass('btn-primary')
                            .addClass('btn-success')
                            .html(response.message);
                        show_success(response.message || 'Importing...');
                    } else {
                        $btn.prop('disabled', false).html(originalText);
                        show_error(response.message || 'Import failed');

                    }
                },
                error: function(xhr) {
                    $btn.prop('disabled', false).html(originalText);
                    let msg = xhr.responseJSON?.message ?? 'Something went wrong';
                    show_error(msg);
                }
            });
        });

        $(document).on('click', '#refresh_table', function() {
            coursesTable.ajax.reload(null, false);
        });
    </script>
@endsection
