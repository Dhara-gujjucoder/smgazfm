@extends('layouts.main')
@section('custom_style')
    <link href="{{ asset('css/material.css') }}" rel="stylesheet">
    <link href="{{ asset('css/material-responsive.css') }}" rel="stylesheet">
    <link href="{{ asset('css/resources.css') }}" rel="stylesheet">
    <link href="{{ asset('css/resources-responsive.css') }}" rel="stylesheet">
@endsection
@section('content')
@section('title')
    {{ $page_title }}
@endsection

<div class="dashboard-big-box">
    <div class="row">
        <div class="col-md-6 col-lg-3">

            <div class="dash-top-boxs">
                <a href="#" class="main-boxbg orange-gred-bg">
                    <div class="boxicon-round-cor"><i class="ti ti-book"></i></div>
                    <div class="coun-title-main">
                        <h3>{{ $allCounts['total_learners'] }}</h3>
                        <div class="box-sib-title">Users</div>
                    </div>
                </a>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="dash-top-boxs">
                <a href="#" class="main-boxbg redbg">
                    <div class="boxicon-round-cor"><i class="ti ti-user"></i></div>
                    <div class="coun-title-main">
                        <h3>{{ $allCounts['unread_users_count'] }}</h3>
                        <div class="box-sib-title">Unread</div>
                    </div>
                </a>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="dash-top-boxs">
                <a href="#" class="main-boxbg orangebg">
                    <div class="boxicon-round-cor"><i class="ti ti-rosette-discount-check"></i></div>
                    <div class="coun-title-main">
                        <!-- Count needs to be change based on learning path -->
                        <h3>{{ $allCounts['read_users_count'] }}</h3>
                        <div class="box-sib-title">Read</div>
                    </div>
                </a>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="dash-top-boxs">
                <a href="#" class="main-boxbg greenbg">
                    <div class="boxicon-round-cor"><i class="ti ti-users-group"></i></div>
                    <div class="coun-title-main">
                        <h3>{{ $allCounts['acknowledged_users_count'] }}</h3>
                        <div class="box-sib-title">Acknowledged</div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>

<div class="main-content">
    <div class="material-section resources-section reports-page minHeightBox">

        <div class="section-header border-0 mb-2">
            <h2 class="section-title">User Acknowledgements</h2>
            <form id="search-form" class="tablesection pb-0">
                {{--  method="POST" --}}
                <div class="select-cls reports-select-cls">
                    <div class="dt-search w-100">
                        <input type="search" class="dt-input form-control" id="search" name="search"
                            placeholder="Search user" aria-controls="course" onkeyup="searchDocuments()">
                    </div>
                    <div class="d-none">
                    <select id="" name="learner_type" class="select2" onchange="loadDocuments()" tabindex="-1"
                        aria-hidden="true">
                        <option value="all">Select Type</option>
                        <option value="1">Salaried Employees</option>
                        <option value="0">External Contractors </option>
                        <option value="3">Internal Contractors</option>
                    </select>
                    </div>
                    {{-- <select id="" name="course_id" class="select2" onchange="loadDocuments()" tabindex="-1"
                        aria-hidden="true">
                        <option value="0">Select User</option>
                        <option value="1">User 1</option>
                        <option value="2">User 2</option>
                        <option value="3">User 3</option>
                        <option value="4">User 4</option>
                    </select>
                    <select id="" name="course_id" class="select2" onchange="loadDocuments()" tabindex="-1"
                        aria-hidden="true">
                        <option value="0">Select Category</option>
                        <option value="1">ASARCO Processes</option>
                        <option value="2">ASARCO Procedures</option>
                        <option value="3">ASARCO Documentation</option>
                    </select> --}}
                </div>
            </form>
        </div>

        <div class="wrappers">
            <form action="" method="GET">
                <div class="legend filter-box mt-0 mb-3 justify-content-end">
                    <label class="legend-item table-sm-btn round-border-btn redbg" for="filterbtncheck1">
                        <input class="btn-check" type="checkbox" name="document_status_search[]" id="filterbtncheck1"
                            value="0">
                        <span>Unread</span>
                    </label>
                    <label class="legend-item table-sm-btn round-border-btn orangebg" for="filterbtncheck2">
                        <input class="btn-check" type="checkbox" name="document_status_search[]" id="filterbtncheck2"
                            value="1">
                        <span>Read</span>
                    </label>
                    <label class="legend-item table-sm-btn round-border-btn greenbg" for="filterbtncheck3">
                        <input class="btn-check" type="checkbox" name="document_status_search[]" id="filterbtncheck3"
                            value="2">
                        <span>Acknowledged</span>
                    </label>
                </div>
            </form>
            <div class="legend justify-content-end">
                <div class="note-box"><strong>Note: </strong>Use the Status filter with SELECT to allow multiple
                    selections.
                </div>
            </div>
        </div>

        <div style="position: relative;" class="mt-4">
            <div id="loader-overlay"
                style="display: none; position: absolute; top:0; left:0; width:100%; height:100%; background:rgba(255,255,255,0.7);  z-index:10;\align-items:center; justify-content:center;">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden"><img src="{{ asset('images/li_loader.gif') }}"></span>
                </div>
            </div>

            <div class="row user-status-view resource-report">
                <div id="document-list">
                    @include('resources.reports.all_user', ['users' => $users])
                </div>
            </div>
        </div>
        {{-- </div> --}}
    </div>
</div>


@endsection
@section('script')
<script>
    /* ----- Start:: Search Document ----- */
    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }
    // Debounced loadDocuments function (waits 500ms after user stops typing)
    const debouncedLoadDocuments = debounce(function() {
        loadDocuments();
    }, 500);

    function searchDocuments() {
        debouncedLoadDocuments();
    }
    /* ----- End:: Search Document ----- */

    $('input[name="document_status_search[]"]').on('click', function() {
        loadDocuments();
    });

    $(document).on('click', '#document-list .pagination a', function(e) {
        e.preventDefault();
        let page = $(this).attr('href').split('page=')[1];
        loadDocuments(page);
    });

    function loadDocuments(page = 1) {
        $('#loader-overlay').show();
        let formData = $('#search-form').serialize();
        let formData1 = $('#status-form').serialize();
        let dataArr = $('input[name="document_status_search[]"]:checked').map(function() {
                return $(this).val();
            })
            .get();
        if (dataArr.length > 0) {
            formData1 = 'document_status_search=' + dataArr;
            formData += '&' + formData1;
        }
        let type = '';
        $.ajax({
            // url: "{{ route('learner.resources.documents.index') }}" + "?page=" + page,
            url: "{{ route('resources.reports.index') }}" + "?page=" + page,
            data: formData,
            success: function(data) {
                $('#document-list').html(data);
                $("#loader-overlay").hide();
            }
        });
    }
</script>
@endsection
