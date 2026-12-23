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
    <div class="rep-btn"> <button type="button" class="table-sm-btn big-btn whiteborder-btn" id="exportExcel"
            style="display:none;"><i class="ti ti-file-export"></i> Export</button></div>
</div>

<div class="dash-recent-activity">
    <div class="commontable tablesection invoice-table  oddeven-table camp-tab-dark-color">
        <table class="table" id="learners">
            <thead>
                <tr>
                    <th scope="col">{{ __('Name') }}</th>
                    <th scope="col">{{ __('Email') }}</th>
                    <th scope="col" class="d-none">{{ __('Learner Type')}}</th>
                              <th scope="col">{{ __('Company')}}</th>
                    <th scope="col">{{ __('Group') }}</th>
                    <th scope="col">{{ __('Enrollment') }}</th>
                    <th scope="col">{{ __('Last Activity') }}</th>
                    <th scope="col">{{ __('Status') }}</th>
                </tr>
            </thead>
            <tbody>

            </tbody>
            </thead>

        </table>
    </div>
</div>
