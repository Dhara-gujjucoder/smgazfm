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

        <h3>Learners List</h3>
        <table class="table table-bordered" id="learnerTable">
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Learner Name</th>
                    <th>Learner Email</th>
                    <th>Import Status</th>

                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
@endsection
@section('script')
    <script>
        $(document).ready(function() {
        $('#learnerTable').DataTable({
            processing: true,
            serverSide: true,
            pageLength: 100,
            ajax: {
                url: '{{ route('courseapi.ajaxlearner') }}',
                data: function(d) {
                    d.course_id = '{{ $courseId }}';
                }
            },
            rowId: 'DT_RowId', // optional but safe
            columns: [{
                    data: 'id',
                    name: 'id'
                },
                {
                    data: 'learner_name',
                    name: 'learner_name'
                },
                {
                    data: 'learner_email',
                    name: 'learner_email'
                },
                {
                    data: 'status',
                    name: 'status'
                },
                {
                    data: 'created_at',
                    name: 'created_at'
                }
            ]
        });


    });
    </script>
@endsection
