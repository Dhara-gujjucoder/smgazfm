<div class="course-filter report_filter">
    {{-- <div class="rep-cor-f">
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
    </div> --}}
    <div class="rep-btn"> <button type="button" class="table-sm-btn big-btn whiteborder-btn" id="exportExcel" style="display:none;"><i
        class="ti ti-file-export"></i> Export</button></div>
</div>

<div class="dash-recent-activity">
    <div class="commontable tablesection invoice-table  oddeven-table camp-tab-dark-color">
        <table class="table" id="courses">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Status</th>
                    <th>Learners</th>
                    <th>Last Updated</th>
                    <th>Created By</th>
                    <th>Create Date</th>
                </tr>
            </thead>
            <tbody>

            </tbody>

        </table>
    </div>
</div>
