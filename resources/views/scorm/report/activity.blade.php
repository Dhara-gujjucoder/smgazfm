<div class="course-filter report_filter">
    <div class="rep-cor-f">
        <div class="report-selectbox">
            @include('filters.date_range_filter')

        </div>
        <div class="report-selectbox">
            @include('filters.group_filter')

        </div>
        <div class="report-selectbox">
            @include('filters.course_filter')

        </div>
        <div class="report-selectbox">
            @include('filters.learner_filter')
        </div>
    </div>
    <div class="rep-btn"> <button type="button" class="table-sm-btn big-btn whiteborder-btn" id="exportExcel" style="display:none;"><i
        class="ti ti-file-export"></i> Export</button></div>
</div>

<div class="dash-recent-activity">
    <div class="commontable tablesection invoice-table  oddeven-table camp-tab-dark-color">
        <table class="table" id="scorm_track">
            <thead>
                <tr>
                    <th></th>
                    <th>Learner</th>
                    <th class="d-none">Learner Type</th>
                    <th>Company</th>
                    <th>Courses</th>
                    <th>Date</th>
                    <th>Duration</th>
                    {{-- <th>Total Lessons</th> --}}
                    <th>Quiz</th>
                    <th>Status</th>
                    <th>Status</th>
                </tr>
            <tbody>

            </tbody>
            </thead>

        </table>
    </div>
</div>