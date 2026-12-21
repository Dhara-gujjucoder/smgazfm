@extends('layouts.main')
@section('content')
    {{-- <div class="page-title new-boxsec mb-4">
            <div class="status-legend">
                <div class="legend-box legend-expired sub-title-sec">
                    <h3><strong>View All Data</strong>1504 </h3>
                    <div class="legend-bg">
                        <div class="legend-item">
                            <div class="legend-color-info green-gred-bg"></div> <!-- legend-red -->
                            <span>Expired</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-color-info black-gred-bg"></div> <!-- legend-orange -->
                            <span> This Months</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-color-info blue-gred-bg"></div> <!-- legend-yellow -->
                            <span> Next Month</span>
                        </div>
                        <button type="button" class="close-hide-section"><i class="ti ti-x"></i></button>
                    </div>
                </div>
            </div>
            <div class="hide-section">
                <div class="table-new">
                    <div class="section-header">
                        <div class="section-number">1</div>
                        <div class="section-title">
                            <label for="">Meaning Schedule</label>
                        </div>
                    </div>
                    <div class="sub-title-sec">
                        <h4 class="mb-2">Test 0701 <span class="count-no">(250)</span></h4>

                    </div>
                    <div class="dash-recent-activity">
                        <div class="camp-tab-dark-color cer-table-sec commontable invoice-table tablesection">
                            <div id="TaskTrainingCertificate_wrapper" class="dt-container dt-empty-footer">
                                <div id="" class="row dt-row">
                                    <div id="" class="col-sm-12">
                                        <table class="table dataTable" id="TaskTrainingCertificate" style="width: 100%;">
                                            <colgroup>
                                                <col data-dt-column="0" style="width: 368.812px;">
                                                <col data-dt-column="1" style="width: 168.195px;">
                                                <col data-dt-column="2" style="width: 196.759px;">
                                                <col data-dt-column="3" style="width: 197.397px;">
                                                <col data-dt-column="4" style="width: 292.142px;">
                                                <col data-dt-column="5" style="width: 216.984px;">
                                            </colgroup>
                                            <thead>
                                                <tr>
                                                    <th data-dt-column="0" rowspan="1" colspan="1"
                                                        class="dt-orderable-asc dt-orderable-desc dt-ordering-asc"
                                                        aria-sort="ascending"><span class="dt-column-title">Title</span><span
                                                            class="dt-column-order" role="button"
                                                            aria-label="Title: Activate to invert sorting" tabindex="0"></span>
                                                    </th>
                                                    <th data-dt-column="1" rowspan="1" colspan="1"
                                                        class="dt-orderable-asc dt-orderable-desc"><span
                                                            class="dt-column-title">Type</span><span class="dt-column-order"
                                                            role="button" aria-label="Type: Activate to sort"
                                                            tabindex="0"></span>
                                                    </th>
                                                    <th data-dt-column="2" rowspan="1" colspan="1"
                                                        class="dt-orderable-asc dt-orderable-desc"><span
                                                            class="dt-column-title">Issue
                                                            Date</span><span class="dt-column-order" role="button"
                                                            aria-label="Issue Date: Activate to sort" tabindex="0"></span></th>
                                                    <th data-dt-column="3" rowspan="1" colspan="1" class="dt-orderable-none">
                                                        <span class="dt-column-title">Expiry Date</span><span
                                                            class="dt-column-order"></span>
                                                    </th>
                                                    <th data-dt-column="4" rowspan="1" colspan="1"
                                                        class="dt-orderable-asc dt-orderable-desc"><span
                                                            class="dt-column-title">Status</span><span class="dt-column-order"
                                                            role="button" aria-label="Status: Activate to sort"
                                                            tabindex="0"></span>
                                                    </th>
                                                    <th data-dt-column="5" rowspan="1" colspan="1"
                                                        class="dt-orderable-asc dt-orderable-desc"><span
                                                            class="dt-column-title">Action</span><span class="dt-column-order"
                                                            role="button" aria-label="Action: Activate to sort"
                                                            tabindex="0"></span>
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr class="table-orangebg">
                                                    <td class="sorting_1">AI Integration</td>
                                                    <td><span class="typebtn badge-type">Training</span></td>
                                                    <td>01 Jan 2026</td>
                                                    <td>01 Feb 2026</td>
                                                    <td>Expire in this month</td>
                                                    <td><a class="btn btn-success table-sm-btn greenbg dwnld-crtfcat" href="#"
                                                            download="">Download<i class="ti ti-download"></i></a></td>
                                                </tr>
                                                <tr class="table-greenbg">
                                                    <td class="sorting_1">Certificate for test dp test</td>
                                                    <td><span class="typebtn badge-type">Training</span></td>
                                                    <td>07 Jan 2026</td>
                                                    <td>31 Jan 2027</td>
                                                    <td>valid</td>
                                                    <td><a class="btn btn-success table-sm-btn greenbg dwnld-crtfcat" href="#"
                                                            download="">Download<i class="ti ti-download"></i></a></td>
                                                </tr>
                                                <tr class="table-yellowbg">
                                                    <td class="sorting_1">Digital Literacy</td>
                                                    <td><span class="typebtn badge-type">MSHA</span></td>
                                                    <td>02 Jan 2026</td>
                                                    <td>20 Feb 2026</td>
                                                    <td>Expire in next month</td>
                                                    <td><a class="btn btn-success table-sm-btn greenbg dwnld-crtfcat" href="#"
                                                            download="">Download<i class="ti ti-download"></i></a></td>
                                                </tr>
                                                <tr class="table-greenbg">
                                                    <td class="sorting_1">SkillSync</td>
                                                    <td><span class="typebtn badge-type">Training</span></td>
                                                    <td>02 Jan 2026</td>
                                                    <td>01 May 2026</td>
                                                    <td>valid</td>
                                                    <td><a class="btn btn-success table-sm-btn greenbg dwnld-crtfcat" href="#"
                                                            download="">Download<i class="ti ti-download"></i></a></td>
                                                </tr>
                                                <tr class="table-redbg">
                                                    <td class="sorting_1">Sustainability</td>
                                                    <td><span class="typebtn badge-type">Training</span></td>
                                                    <td>02 Jan 2026</td>
                                                    <td>01 Apr 2026</td>
                                                    <td>expired</td>
                                                    <td><a class="btn btn-success table-sm-btn greenbg dwnld-crtfcat" href="#"
                                                            download="">Download<i class="ti ti-download"></i></a></td>
                                                </tr>
                                            </tbody>



                                            <tfoot></tfoot>
                                        </table>
                                    </div>
                                </div>

                                <div class="dt-autosize" style="width: 100%; height: 0px;"></div>
                            </div>
                            <button type="button" class="table-sm-btn big-btn redbg mt-3">Read More</button>
                        </div>
                    </div>
                </div>
                <div class="table-new">
                    <div class="section-header">
                        <div class="section-number">2</div>
                        <div class="section-title">
                            <label for="">Meaning Schedule</label>
                        </div>
                    </div>
                    <div class="sub-title-sec">
                        <h4 class="mb-2">Test 0701 <span class="count-no">(250)</span></h4>

                    </div>
                    <div class="dash-recent-activity">
                        <div class="camp-tab-dark-color cer-table-sec commontable invoice-table tablesection">
                            <div id="TaskTrainingCertificate_wrapper" class="dt-container dt-empty-footer">
                                <div id="" class="row dt-row">
                                    <div id="" class="col-sm-12">
                                        <table class="table dataTable" id="TaskTrainingCertificate" style="width: 100%;">
                                            <colgroup>
                                                <col data-dt-column="0" style="width: 368.812px;">
                                                <col data-dt-column="1" style="width: 168.195px;">
                                                <col data-dt-column="2" style="width: 196.759px;">
                                                <col data-dt-column="3" style="width: 197.397px;">
                                                <col data-dt-column="4" style="width: 292.142px;">
                                                <col data-dt-column="5" style="width: 216.984px;">
                                            </colgroup>
                                            <thead>
                                                <tr>
                                                    <th data-dt-column="0" rowspan="1" colspan="1"
                                                        class="dt-orderable-asc dt-orderable-desc dt-ordering-asc"
                                                        aria-sort="ascending"><span class="dt-column-title">Title</span><span
                                                            class="dt-column-order" role="button"
                                                            aria-label="Title: Activate to invert sorting" tabindex="0"></span>
                                                    </th>
                                                    <th data-dt-column="1" rowspan="1" colspan="1"
                                                        class="dt-orderable-asc dt-orderable-desc"><span
                                                            class="dt-column-title">Type</span><span class="dt-column-order"
                                                            role="button" aria-label="Type: Activate to sort"
                                                            tabindex="0"></span>
                                                    </th>
                                                    <th data-dt-column="2" rowspan="1" colspan="1"
                                                        class="dt-orderable-asc dt-orderable-desc"><span
                                                            class="dt-column-title">Issue
                                                            Date</span><span class="dt-column-order" role="button"
                                                            aria-label="Issue Date: Activate to sort" tabindex="0"></span></th>
                                                    <th data-dt-column="3" rowspan="1" colspan="1" class="dt-orderable-none">
                                                        <span class="dt-column-title">Expiry Date</span><span
                                                            class="dt-column-order"></span>
                                                    </th>
                                                    <th data-dt-column="4" rowspan="1" colspan="1"
                                                        class="dt-orderable-asc dt-orderable-desc"><span
                                                            class="dt-column-title">Status</span><span class="dt-column-order"
                                                            role="button" aria-label="Status: Activate to sort"
                                                            tabindex="0"></span>
                                                    </th>
                                                    <th data-dt-column="5" rowspan="1" colspan="1"
                                                        class="dt-orderable-asc dt-orderable-desc"><span
                                                            class="dt-column-title">Action</span><span class="dt-column-order"
                                                            role="button" aria-label="Action: Activate to sort"
                                                            tabindex="0"></span>
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr class="table-orangebg">
                                                    <td class="sorting_1">AI Integration</td>
                                                    <td><span class="typebtn badge-type">Training</span></td>
                                                    <td>01 Jan 2026</td>
                                                    <td>01 Feb 2026</td>
                                                    <td>Expire in this month</td>
                                                    <td><a class="btn btn-success table-sm-btn greenbg dwnld-crtfcat" href="#"
                                                            download="">Download<i class="ti ti-download"></i></a></td>
                                                </tr>
                                                <tr class="table-greenbg">
                                                    <td class="sorting_1">Certificate for test dp test</td>
                                                    <td><span class="typebtn badge-type">Training</span></td>
                                                    <td>07 Jan 2026</td>
                                                    <td>31 Jan 2027</td>
                                                    <td>valid</td>
                                                    <td><a class="btn btn-success table-sm-btn greenbg dwnld-crtfcat" href="#"
                                                            download="">Download<i class="ti ti-download"></i></a></td>
                                                </tr>
                                                <tr class="table-yellowbg">
                                                    <td class="sorting_1">Digital Literacy</td>
                                                    <td><span class="typebtn badge-type">MSHA</span></td>
                                                    <td>02 Jan 2026</td>
                                                    <td>20 Feb 2026</td>
                                                    <td>Expire in next month</td>
                                                    <td><a class="btn btn-success table-sm-btn greenbg dwnld-crtfcat" href="#"
                                                            download="">Download<i class="ti ti-download"></i></a></td>
                                                </tr>
                                                <tr class="table-greenbg">
                                                    <td class="sorting_1">SkillSync</td>
                                                    <td><span class="typebtn badge-type">Training</span></td>
                                                    <td>02 Jan 2026</td>
                                                    <td>01 May 2026</td>
                                                    <td>valid</td>
                                                    <td><a class="btn btn-success table-sm-btn greenbg dwnld-crtfcat" href="#"
                                                            download="">Download<i class="ti ti-download"></i></a></td>
                                                </tr>
                                                <tr class="table-redbg">
                                                    <td class="sorting_1">Sustainability</td>
                                                    <td><span class="typebtn badge-type">Training</span></td>
                                                    <td>02 Jan 2026</td>
                                                    <td>01 Apr 2026</td>
                                                    <td>expired</td>
                                                    <td><a class="btn btn-success table-sm-btn greenbg dwnld-crtfcat" href="#"
                                                            download="">Download<i class="ti ti-download"></i></a></td>
                                                </tr>
                                            </tbody>



                                            <tfoot></tfoot>
                                        </table>
                                    </div>
                                </div>

                                <div class="dt-autosize" style="width: 100%; height: 0px;"></div>
                            </div>
                            <button type="button" class="table-sm-btn big-btn redbg mt-3">Read More</button>
                        </div>
                    </div>
                </div>
            </div>
    </div> --}}
    {{-- ------------------------------------------------------------------- --}}
    {{-- ------------------------------------------------------------------- --}}
    {{-- ------------------------------------------------------------------- --}}
    {{-- ------------------------------------------------------------------- --}}

    <div class="dashboard-middle-wrapper">
        <div class="dashboard-big-box">
            <div class="row">
                <div class="col-md-6 col-lg-3">

                    <div class="dash-top-boxs">
                        <a href="{{ route('course.index') }}" class="main-boxbg orange-gred-bg">
                            <div class="box-r-arrow"><i class="ti ti-chevron-right"></i></div>
                            <div class="boxicon-round-cor"><i class="ti ti-book"></i></div>
                            <div class="coun-title-main">
                                <h3>{{ $courses_count }}</h3>
                                <div class="box-sib-title">Courses</div>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="dash-top-boxs">
                        <a href="{{ route('learners.index') }}" class="main-boxbg blue-gred-bg">
                            <div class="box-r-arrow"><i class="ti ti-chevron-right"></i></div>
                            <div class="boxicon-round-cor"><i class="ti ti-user"></i></div>
                            <div class="coun-title-main">
                                <h3>{{ $learner_count }}</h3>
                                <div class="box-sib-title">Learners</div>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="dash-top-boxs">
                        <a href="{{ route('learning-path.index') }}" class="main-boxbg black-gred-bg">
                            <div class="box-r-arrow"><i class="ti ti-chevron-right"></i></div>
                            <div class="boxicon-round-cor"><i class="ti ti-rosette-discount-check"></i></div>
                            <div class="coun-title-main">
                                <!-- Count needs to be change based on learning path -->
                                <h3>{{ $learning_path_count }}</h3>
                                <div class="box-sib-title">Learning Path</div>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="dash-top-boxs">
                        <a href="{{ route('groups.index') }}" class="main-boxbg green-gred-bg">
                            <div class="box-r-arrow"><i class="ti ti-chevron-right"></i></div>
                            <div class="boxicon-round-cor"><i class="ti ti-users-group"></i></div>
                            <div class="coun-title-main">
                                <h3>{{ $group_count }}</h3>
                                <div class="box-sib-title">Total Group</div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="dash-resent-comp dashboard-resent-sec title-table-head-sec">

            <div class="row">
                <div class="col-lg-6">
                    <div class="common-wrap-box">
                        <h6>Recent Completed Courses</h6>
                        <div class="commontable tablesection invoice-table oddeven-table camp-tab-dark-color">
                            <table class="table" id="recent_completed_courses">
                                <thead>
                                    <tr>
                                        <th></th>
                                        <th>
                                            <div class="updowndirection">Learner</div>
                                        </th>
                                        <th>
                                            <div class="updowndirection">Course</div>
                                        </th>
                                        <th>
                                            <div class="updowndirection">Duration</div>
                                        </th>
                                        <th>
                                            <div class="updowndirection">Quiz
                                            </div>
                                        </th>


                                    </tr>
                                </thead>
                                <tbody>

                                </tbody>

                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="common-wrap-box">
                        <h6>Recent Enrolls</h6>
                        <div class="commontable tablesection invoice-table  oddeven-table camp-tab-dark-color">
                            <table class="table" id="recent_enrolls">
                                <thead>
                                    <tr>
                                        <th></th>
                                        <th>
                                            <div class="updowndirection">Learner</div>
                                        </th>
                                        <th>
                                            <div class="updowndirection">Course</div>
                                        </th>
                                        <th>
                                            <div class="updowndirection">Date</div>
                                        </th>

                                    </tr>
                                <tbody>

                                </tbody>
                                </thead>

                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div class="dash-recent-activity common-wrap-box">
            <h6>Recent Activity</h6>

            <div class="commontable tablesection invoice-table  oddeven-table camp-tab-dark-color">
                <table class="table" id="recent_activity">
                    <thead>
                        <tr>
                            <th>

                            </th>
                            <th>
                                <div class="updowndirection">Learner</div>
                            </th>
                            <th>
                                <div class="updowndirection">Course</div>
                            </th>
                            <th>
                                <div class="updowndirection">Date</div>
                            </th>
                            <th>
                                <div class="updowndirection">Duration</div>
                            </th>
                            <th>
                                <div class="updowndirection">Lessons</div>
                            </th>
                            <th>
                                <div class="updowndirection">Quiz
                                </div>
                            </th>
                            <th>
                                <div class="updowndirection">Status</div>
                            </th>
                        </tr>
                    <tbody>

                    </tbody>
                    </thead>

                </table>
            </div>
        </div>

    </div>
@endsection
@section('script')
    <script>
        $('#recent_completed_courses').DataTable({
            "searching": false, // Hide search box
            "info": false,
            "paging": false, // Hide pagination
            "responsive": true,
            "pageLength": 15,
            processing: true,
            serverSide: true,
            order: [
                [0, 'desc']
            ], // Column index, 'asc' or 'desc'
            ajax: {
                url: '{{ route('admin.dashboard') }}',
                data: function(d) {
                    d.table_id = 'recent_completed_courses'; // Unique identifier for this table

                },
            },
            columns: [{
                    data: 'created_at',
                    name: 'created_at',
                    visible: false

                }, // index column,
                {
                    data: 'user.name',
                    name: 'user.name',
                    searchable: true
                },
                {
                    data: 'course',
                    name: 'course',
                    searchable: true
                },
                {
                    data: 'duration',
                    name: 'duration',
                    searchable: true,
                    sortable: false
                },
                {
                    data: 'quiz',
                    name: 'quiz',
                    searchable: true,
                    sortable: false
                },
            ],

        });

        $('#recent_enrolls').DataTable({
            "searching": false, // Hide search box
            "info": false,
            "paging": false, // Hide pagination
            "responsive": true,
            "pageLength": 15,
            "order": [
                [0, 'desc']
            ], // Default order by 'created_at' column in descending order
            processing: true,
            serverSide: true,
            ajax: {
                url: '{{ route('admin.dashboard') }}',
                data: function(d) {
                    d.table_id = 'recent_enrolls'; // Unique identifier for this table

                },
            },
            columns: [{
                    data: 'created_at',
                    name: 'created_at',
                    visible: false

                }, {
                    data: 'user.name',
                    name: 'user.name',
                    searchable: true
                },
                {
                    data: 'course_id',
                    name: 'course_id',
                    searchable: true
                },
                {
                    data: 'created_at',
                    name: 'created_at',
                    searchable: true,
                },
            ],

        });

        $('#recent_activity').DataTable({
            "searching": false, // Hide search box
            "info": false,
            "paging": false, // Hide pagination
            "responsive": true,
            "pageLength": 15,
            "order": [
                [0, 'desc']
            ], // Default order by 'created_at' column in descending order
            processing: true,
            serverSide: true,
            ajax: {
                url: '{{ route('admin.dashboard') }}',
                data: function(d) {
                    d.table_id = 'recent_activity'; // Unique identifier for this table

                },
            },
            columns: [{
                    data: 'id',
                    name: 'id',
                    visible: false,
                    exportable: false,
                    searchable: false,
                },
                {
                    data: 'user.name',
                    name: 'user.name'
                },
                {
                    data: 'course.title',
                    name: 'course.title'
                },
                {
                    data: 'date',
                    name: 'date'
                },
                {
                    data: 'session_time',
                    name: 'session_time'
                },
                {
                    data: 'lesson',
                    name: 'lesson'
                },
                {
                    data: 'quiz',
                    name: 'quiz'
                },
                {
                    data: 'completion',
                    name: 'completion'
                }
            ],

        });
    </script>

    <!-- // function loadCertificates(btn) {
            //     let templateId = btn.data('template');
            //     let trainingId = btn.data('training');
            //     let targetTable = btn.data('target');
            //     let offset = parseInt(btn.data('offset'));

            //     // Note: Use return here so the function returns the AJAX promise
            //     return $.ajax({
            //         url: "{{ route('task.training.certificates.load') }}",
            //         type: "GET",
            //         data: {
            //             template_id: templateId,
            //             training_id: trainingId,
            //             offset: offset
            //         },
            //         success: function (res) {
            //             $('#' + targetTable + ' tbody').append(res.html);
            //             // btn.data('offset', res.loaded);

            //             table.data('offset', res.loaded);

            //             // update count
            //             $('#count-' + templateId + '-' + trainingId).text('(' + res.count + ')');

            //             // if (res.loaded < res.count) {
            //             //     btn.show();
            //             // } else {
            //             //     btn.hide();
            //             // }
            //         }
            //     });
            // }
            // /* READ MORE CLICK */
            // $('.read-more').on('click', function () {
            //     loadCertificates($(this));
            // });

            // /* DEFAULT LOAD ON PAGE LOAD */
            // $('.certificate-table').each(function () {
            //     loadCertificates($(this));
            // });    -->
@endsection
