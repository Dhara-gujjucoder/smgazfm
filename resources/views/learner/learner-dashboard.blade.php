@extends('layouts.main')
@section('custom_style')
    <style>
        .page-title {
            display: none;
        }

        .page-title.has-certificates {
            display: block;
        }

        .hide-section.closed {
            display: none;
        }
    </style>
@endsection
@section('content')
    {{-- dd(auth()->user()->roles) --}}
    {{-- Class scheduling content hidden from learner dashboard --}}
    @if (false && auth()->user()->hasRole('scheduling_clerk'))
        <div class="page-title new-boxsec mb-4 cer-table-sec clerk-certificate-listing ">
            <div class="status-legend">
                <div class="legend-box legend-expired sub-title-sec">
                    <h3><strong>Please check the list of certificates required for the
                            schedule</strong>({{ $grand_total_certificates + $task_training_certificates->count() }})</h3>
                    <div class="legend-bg">
                        <div class="legend-item">
                            <div class="legend-color-info legend-red"></div> <!-- legend-red -->
                            <span>Expired</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-color-info legend-orange"></div> <!-- legend-orange -->
                            <span> This Months</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-color-info legend-yellow"></div> <!-- legend-yellow -->
                            <span> Next Month</span>
                        </div>
                        <button type="button" class="close-hide-section"><i class="ti ti-x"></i></button>
                    </div>
                </div>
            </div>

            <div id="screenLoader-1"
                style="
                display: none;
                position: fixed;
                z-index: 9999;
                top: 0; left: 0; right: 0; bottom: 0;
                background: rgba(255, 255, 255, 0.8) url({{ asset('images/loader.gif') }}) no-repeat center center;
                background-size: 80px 80px;">
            </div>

            <div class="hide-section">
                @php
                    $schedule_count = 0;
                @endphp
                @foreach ($schedule_templates as $template)
                    @if ($template->trainings->isNotEmpty())
                        @php
                            $schedule_count++;
                        @endphp
                        <div class="table-new">

                            {{-- TEMPLATE TITLE --}}
                            <div class="section-header">
                                <div class="section-number">{{ $schedule_count }}</div>
                                <div class="section-title">
                                    <label>{{ $template->title }}</label>
                                    <span class="count-no">({{ $template->total_records_count }})</span>
                                </div>
                            </div>

                            {{-- TRAININGS --}}
                            @foreach ($template->trainings as $training)
                                <div class="sub-title-sec">
                                    <h4 class="mb-2">
                                        {{ $training->title }}
                                        <span class="count-no" id="count-{{ $template->id }}-{{ $training->id }}">
                                            (0)
                                        </span>
                                    </h4>
                                </div>
                                <table class="table certificate-table" id="table-{{ $template->id }}-{{ $training->id }}"
                                    data-template="{{ $template->id }}" data-training="{{ $training->id }}"
                                    data-target="table-{{ $template->id }}-{{ $training->id }}" data-offset="0">
                                    <thead>
                                        <tr>
                                            <th>Learner Name</th>
                                            <th>Type</th>
                                            <th>Issue Date</th>
                                            <th>Expiry Date</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                            @endforeach
                        </div>
                    @endif
                @endforeach


                <!------***** Training Certificates ***** ---->
                <div class="table-new mt-3">
                    <div class="section-header">
                        <div class="section-number">{{ $schedule_count + 1 }}</div>
                        <div class="section-title">
                            <label>Task Training Certificates <span class="count-no">
                                    ({{ $task_training_certificates->count() }})
                                </span></label>
                        </div>
                    </div>
                    <table class="table training_certificates">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Type</th>
                                <th>Issue Date</th>
                                <th>Expiry Date</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($task_training_certificates as $certificate)
                                <tr class="{{ $certificate->getRowClassAttribute() }}">
                                    <td>{{ $certificate->title ?? '-' }}</td>
                                    <td>{!! $certificate->typeBadge() !!}</td>
                                    <td>{{ $certificate->issue_date ?? '-' }}</td>
                                    <td>{{ $certificate->expiry_date ?? '-' }}</td>
                                    <td>
                                        @if ($certificate->status == 2)
                                            Expire in this Month
                                        @elseif($certificate->status == 3)
                                            Expire in Next Month
                                        @elseif($certificate->status == 4)
                                            Expired
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $encryptedId = encrypt($certificate->id);
                                            $url = route('specific-certificate.download', $encryptedId);
                                        @endphp
                                        <a href="{{ $url }}" class="btn btn-success table-sm-btn greenbg"
                                            download>Download<i class="ti ti-download"></i></a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    @endif

    <div class="dashboard-middle-wrapper">
        @if (request()->is('learner'))
            <div class="dashboard-big-box">
                <div class="row">
                    <div class="col-md-6 col-lg-4">
                        <div class="dash-top-boxs">
                            <a href="{{ route('learner.course.index', ['status' => 'in_progress']) }}"
                                class="main-boxbg courses-in-progress">
                                <div class="box-r-arrow"><i class="ti ti-chevron-right"></i></div>
                                <div class="boxicon-round-cor"><i class="ti ti-book"></i></div>
                                <div class="coun-title-main">
                                    <h3>{{ $learner->coursenrollment()->where('status', 2)->count() }}</h3>
                                    <div class="box-sib-title">Course In Progress</div>
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="dash-top-boxs">
                            <a href="{{ route('learner.learning_path.index') }}" class="main-boxbg courses-completed">
                                <div class="box-r-arrow"><i class="ti ti-chevron-right"></i></div>
                                <div class="boxicon-round-cor"><i class="ti ti-rosette-discount-check"></i></div>
                                <div class="coun-title-main">
                                    <h3>{{ $learner->learning_paths()->count() }}</h3>
                                    <div class="box-sib-title">Learning Path</div>
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="dash-top-boxs">
                            <a href="{{ route('learner.course.index', ['status' => 'completed']) }}"
                                class="main-boxbg certificates-box">
                                <div class="box-r-arrow"><i class="ti ti-chevron-right"></i></div>
                                <div class="boxicon-round-cor"><i class="ti ti-certificate-2"></i></div>
                                <div class="coun-title-main">
                                    <h3>{{ $certificate_count }}</h3>
                                    <div class="box-sib-title">Certificates</div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endif
        <div class="learn-fav-tabs-sec">
            <div class="filterandtabs common-wrap-box">
                <ul class="nav nav-pills" id="learn-fav-tab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active " id="mylearning-tab" data-bs-toggle="pill"
                            data-bs-target="#learn-fav-tab-1" type="button" role="tab" aria-controls="learn-fav-tab-1"
                            aria-selected="true"><i class="ti ti-book-2"></i>My Learning</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="favorites-tab" data-bs-toggle="pill" data-bs-target="#learn-fav-tab-2"
                            type="button" role="tab" aria-controls="learn-fav-tab-2" aria-selected="false"><i
                                class="ti ti-star"></i>Favorites</button>
                    </li>
                </ul>
                <div class="filter">
                    <select class="form-select select2" name="category_id" id="category_filter"
                        data-placeholder="Filter by Category">
                        <option value="0">Filter by Category</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">
                                {{ $category->title }}{{ category_type_suffix($category->type) }}</option>
                        @endforeach
                    </select>
                </div>
                
                <div class="filter">
                    <input type="text" class="form-control" name="course_search" id="course_search"
                        placeholder="Search by Title" autocomplete="off">
                </div>
                <div class="filter">
                    <select class="form-select" name="enrollment" id="enrollment_filter">
                        <option value="">Filter by Enrollment</option>
                        <option value="enrolled">Enrolled</option>
                        <option value="not_enrolled">Not Enrolled</option>
                    </select>
                </div>
            </div>
            <div class="tab-content alllistingbox-h" id="learn-fav-Content">
                <!-- My Learning -->
                <div class="tab-pane fade show active loader-show-remove" id="learn-fav-tab-1" role="tabpanel"
                    aria-labelledby="mylearning-tab" tabindex="0">

                    <div class="fev-ler-box new-fev-ler-box">
                        <div class="row">
                        </div>
                    </div>
                    <div class="clsloader" style="display: none;">
                        <div class="text-primary" role="status">
                            <img src="{{ asset('images/li_loader.gif') }}">
                        </div>
                    </div>
                    <!-- <div class="clsloader" style="display: none;">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <div class="spinner-border text-primary" role="status">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <span class="visually-hidden">Loading...</span>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </div>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        </div> -->
                </div>

                <!-- Favorites -->
                <div class="tab-pane fade loader-show-remove" id="learn-fav-tab-2" role="tabpanel"
                    aria-labelledby="favorites-tab" tabindex="0">


                    <div class="fev-ler-box new-fev-ler-box">
                        <div class="row">
                        </div>
                    </div>
                    <div class="clsloader" style="display: none;">
                        <div class="text-primary" role="status">
                            <img src="{{ asset('images/li_loader.gif') }}">
                        </div>
                    </div>
                </div>

                <!-- small loader -->
                <div class="smallclsloader text-center" style="display: none;">
                    <div class="text-primary" role="status">
                        <img src="{{ asset('images/li_loader.gif') }}">
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        $(document).ready(function() {
            let currentPage = 1;
            let loadingMore = false;
            let lastPageReached = false;

            mylearning();

            function loadMoreLearning(page) {
                loadingMore = true;
                let category_id = $('#category_filter').val();
                let search = $('#course_search').val();
                $('.smallclsloader').show();
                $.ajax({
                    url: "{{ route('mylearning', ['with_learning_path' => 1]) }}",
                    method: 'GET',
                    data: {
                        page: page,
                        per_page: 6,
                        category_id: category_id,
                        search: search,
                        enrollment: $('#enrollment_filter').val()
                    },
                    success: function(data) {
                        $('.smallclsloader').hide();
                        // Create a jQuery object from the response
                        var $data = $('<div>' + data + '</div>');

                        // Remove the "no data" message if present
                        $data.find('.messageler.groupmessageler').remove();

                        // Get the HTML to append (only the course/learning path cards)
                        var contentToAppend = $data.html();

                        if ($.trim(contentToAppend) === '') {
                            lastPageReached = true;
                            setTimeout(() => {
                                $('.smallclsloader').hide();
                            }, 400);
                            return;
                        } else {
                            $('#learn-fav-tab-1 .fev-ler-box .row').append(contentToAppend);
                            var itemsCount = $data.find('.col-xxl-4').length;

                            // If less than 6, it means it's likely the last page // and the current count is set based on the data load
                            if (itemsCount < 6) {
                                console.log(itemsCount);
                                lastPageReached = true;
                            }
                        }
                        loadingMore = false;
                        // setTimeout(() => {  }, 400);
                    },
                    error: function() {
                        loadingMore = false;
                        $('.smallclsloader').hide();
                    }
                });
            }

            $(document).on('click', '.addtofav', function(e) {
                e.preventDefault();

                let $this = $(this);
                let type = $this.data('type');

                let learningPathId = null;
                let courseId = null;
                if (type === 'learning_path') {
                    learningPathId = $this.data('id');
                } else {
                    courseId = $this.data('id');
                }

                // Disable after click
                $this.addClass('clsdisable');
                $('.clsloader').show();

                $.ajax({
                    url: "{{ route('toggle.favorite') }}",
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        course_id: courseId,
                        learning_path_id: learningPathId,
                        type: type
                    },
                    success: function(response) {
                        if (response.status === 'added') {
                            // console.log('added');
                            $this.find('i').addClass('clsfavorites');
                        } else if (response.status === 'removed') {
                            // console.log('removed');
                            $this.find('i').removeClass('clsfavorites');
                        }

                        // Re-enable after response
                        $this.removeClass('clsdisable');

                        loadFavorites();
                        setTimeout(() => {
                            $('.clsloader').hide();
                        }, 400);
                    },
                    error: function() {
                        console.error('Error occurred while toggling favorite status.');
                        $this.removeClass('clsdisable');
                        $('.clsloader').hide();
                    }
                });
            });

            $('#mylearning-tab').on('click', function() {
                mylearning();
            });

            $('#category_filter, #enrollment_filter').on('change', function() {
                favCurrentPage = 1;
                favLoadingMore = false;
                favLastPageReached = false;
                if ($('#mylearning-tab').hasClass('active')) {
                    mylearning();
                } else if ($('#favorites-tab').hasClass('active')) {
                    $('#favorites-tab').trigger('click');
                }
            });

            let searchDebounceTimer;
            $('#course_search').on('keyup', function() {
                clearTimeout(searchDebounceTimer);
                searchDebounceTimer = setTimeout(function() {
                    $('#category_filter').trigger('change');
                }, 400);
            });

            let favCurrentPage = 1;
            let favLoadingMore = false;
            let favLastPageReached = false;

            function loadFavorites(page = 1) {
                if (favLoadingMore || favLastPageReached) return;

                favLoadingMore = true;
                let category_id = $('#category_filter').val();
                let search = $('#course_search').val();
                $('.smallclsloader').show();

                $.ajax({
                    url: "{{ route('load.favorites') }}",
                    method: 'GET',
                    data: {
                        page: page,
                        with_learning_path: true,
                        per_page: 6,
                        category_id: category_id,
                        search: search,
                        enrollment: $('#enrollment_filter').val()
                    },
                    success: function(data) {
                        const $data = $('<div>' + data + '</div>');

                        // Check for actual items before removing the message
                        const items = $data.find('.col-xxl-4, .fav-card');

                        if (items.length === 0) {
                            if (page === 1) {
                                // Show the "no data" message if nothing on first page
                                const noDataMsg = $data.find('.messageler.groupmessageler');
                                // $('#learn-fav-tab-2 .fev-ler-box .row').html(noDataMsg);
                                $('#learn-fav-tab-2 .fev-ler-box .row').html($('<div class="col-12"></div>').append(noDataMsg));
                            }

                            favLastPageReached = true;
                            $('.smallclsloader').hide();
                            return;
                        }

                        $('.smallclsloader').hide();
                        // Remove the empty message (if any) before appending
                        $data.find('.messageler.groupmessageler').remove();

                        if (page === 1) {
                            $('#learn-fav-tab-2 .fev-ler-box .row').html(items);
                            $('#learn-fav-tab-2').scrollTop(0);
                        } else {
                            $('#learn-fav-tab-2 .fev-ler-box .row').append(items);
                        }

                        // Check if fewer than 6 items were returned — likely last page
                        if (items.length < 6) {
                            favLastPageReached = true;
                        }

                        favCurrentPage++;
                        favLoadingMore = false;
                        // setTimeout(() => { $('.smallclsloader').hide(); }, 400);
                    },
                    error: function() {
                        favLoadingMore = false;
                        $('.smallclsloader').hide();
                    }
                });
            }

            // Attach scroll event to the favorites tab
            $('#favorites-tab').on('click', function() {
                // Reset state variables
                favCurrentPage = 1;
                favLoadingMore = false;
                favLastPageReached = false;
                page = 1;
                let category_id = $('#category_filter').val();
                let search = $('#course_search').val();
                $('.clsloader').show();
                // Clear previous content
                $('#learn-fav-tab-2 .fev-ler-box .row').html('');
                $.ajax({
                    url: "{{ route('load.favorites') }}",
                    method: 'GET',
                    data: {
                        page: page,
                        with_learning_path: true,
                        per_page: 6,
                        category_id: category_id,
                        search: search,
                        enrollment: $('#enrollment_filter').val()
                    },
                    success: function(data) {
                        const $data = $('<div>' + data + '</div>');

                        // Check for actual items before removing the message
                        const items = $data.find('.col-xxl-4, .fav-card');

                        if (items.length === 0) {
                            if (page === 1) {
                                // Show the "no data" message if nothing on first page
                                const noDataMsg = $data.find('.messageler.groupmessageler');
                                // $('#learn-fav-tab-2 .fev-ler-box .row').html(noDataMsg);
                                $('#learn-fav-tab-2 .fev-ler-box .row').html($('<div class="col-12"></div>').append(noDataMsg));
                            }

                            favLastPageReached = true;
                            $('.clsloader').hide();
                            return;
                        }

                        // Remove the empty message (if any) before appending
                        $data.find('.messageler.groupmessageler').remove();

                        if (page === 1) {
                            $('#learn-fav-tab-2 .fev-ler-box .row').html(items);
                            $('#learn-fav-tab-2').scrollTop(0);
                        } else {
                            $('#learn-fav-tab-2 .fev-ler-box .row').append(items);
                        }

                        // Check if fewer than 6 items were returned — likely last page
                        if (items.length < 6) {
                            favLastPageReached = true;
                        }

                        favCurrentPage++;
                        favLoadingMore = false;
                        setTimeout(() => {
                            $('.clsloader').hide();
                        }, 400);
                        // Unbind previous scroll handler from window/body
                        $(window).off('scroll.favorites');

                        // Attach scroll event to window (body scroll)
                        setTimeout(() => {
                            $(window).on('scroll.favorites', function() {
                                if (favLoadingMore || favLastPageReached)
                                    return;
                                if ($(window).scrollTop() + $(window)
                                    .height() >= $(document).height() - 100) {
                                    loadFavorites(favCurrentPage);
                                }
                            });
                        }, 500);
                    },
                    error: function() {
                        favLoadingMore = false;
                        $('.clsloader').hide();
                    }
                });

            });

            $(document).on('click', '.removefromfav', function(e) {
                e.preventDefault();

                let $this = $(this);
                let type = $this.data('type');

                let learningPathId = null;
                let courseId = null;
                if (type === 'learning_path') {
                    learningPathId = $this.data('id');
                } else {
                    courseId = $this.data('id');
                }

                // Disable after click
                $this.addClass('clsdisable');
                // Show loader
                $('.clsloader').show();

                $.ajax({
                    url: "{{ route('toggle.favorite') }}",
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        course_id: courseId,
                        learning_path_id: learningPathId,
                        type: type
                    },
                    success: function(response) {
                        if (response.status === 'added') {
                            // console.log('added');
                            $this.find('i').addClass('clsfavorites');
                        } else if (response.status === 'removed') {
                            // console.log('removed');
                            $this.find('i').removeClass('clsfavorites');
                            const $item = $this.closest('.col-xxl-4');
                            const $container = $item.closest('.fev-ler-box');
                            $item.remove();

                            if ($container.find('.col-xxl-4').length === 0) {
                                var noDataImage =
                                    "{{ asset(Config::get('custom.no_data_image')) }}";
                                $('#learn-fav-tab-2 .fev-ler-box .row').html(
                                    '<div class="col-12">' +
                                    '<div class="messageler groupmessageler">' +
                                    '<div class="no-img-mess"><img src="' + noDataImage +
                                    '" alt=""></div>' +
                                    '<div class="message-text">Please choose your favorites to see them here.</div>' +
                                    '</div>' +
                                    '</div>'
                                );
                            }
                        }
                        // Re-enable after response
                        $this.removeClass('clsdisable');

                        // Hide loader
                        setTimeout(() => {
                            $('.clsloader').hide();
                        }, 400);

                    },
                    error: function() {
                        console.error('Error occurred while toggling favorite status.');

                        $this.removeClass('clsdisable');
                        $('.clsloader').hide();
                    }
                });
            });

            function mylearning() {
                currentPage = 1;
                loadingMore = false;
                lastPageReached = false;
                let category_id = $('#category_filter').val();
                let search = $('#course_search').val();
                $('.clsloader').show();
                $.ajax({
                    url: "{{ route('mylearning', ['with_learning_path' => 1]) }}",
                    method: 'GET',
                    data: {
                        page: 1,
                        per_page: 6,
                        category_id: category_id,
                        search: search,
                        enrollment: $('#enrollment_filter').val()
                    },
                    success: function(data) {
                        setTimeout(() => {
                            $('.clsloader').hide();
                        }, 400);
                        const itemCount = $('<div>' + data + '</div>').find('.col-xxl-4').length;
                        if (itemCount < 6) {
                            lastPageReached = true;
                        }
                        // Unbind previous scroll to avoid duplicate handlers
                        $(window).off('scroll.mylearning');
                        // Attach scroll event to window
                        $(window).on('scroll.mylearning', function() {
                            if (loadingMore || lastPageReached) return;
                            if ($(window).scrollTop() + $(window).height() >= $(document)
                                .height() - 100) {
                                currentPage++;
                                loadMoreLearning(currentPage);
                            }
                        });
                        $('#learn-fav-tab-1 .fev-ler-box .row').html(data);
                    },
                    error: function() {
                        $('.clsloader').hide();
                    }
                });
            }
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const pageTitle = document.querySelector(".page-title");
            const toggleBtn = document.querySelector(".close-hide-section");
            const hideSection = document.querySelector(".hide-section");
            const icon = toggleBtn?.querySelector("i");

            // Check if section has data
            const hasCertificates = hideSection && hideSection.innerHTML.trim().length > 0;
            if (hasCertificates && pageTitle && toggleBtn) {
                // Show section only if it has data
                pageTitle.classList.add('has-certificates');

                // Restore toggle state from sessionStorage
                const savedState = sessionStorage.getItem('certificateSectionClosed');
                if (savedState === 'true') {
                    hideSection.classList.add("closed");
                    icon.classList.remove("ti-x");
                    icon.classList.add("ti-chevron-down");
                }

                toggleBtn.addEventListener("click", function() {
                    hideSection.classList.toggle("closed");

                    // Save state to sessionStorage
                    const isClosed = hideSection.classList.contains("closed");
                    sessionStorage.setItem('certificateSectionClosed', isClosed);

                    // Change icon
                    if (isClosed) {
                        icon.classList.remove("ti-x");
                        icon.classList.add("ti-chevron-down");
                    } else {
                        icon.classList.remove("ti-chevron-down");
                        icon.classList.add("ti-x");
                    }
                });
            }
        });
    </script>

    <script>
        $(document).ready(function() {
            let $tables = $('.certificate-table');
            let totalTables = $tables.length;
            let completedRequests = 0;

            // If there are no tables, just hide the loader and stop
            if (totalTables === 0) {
                $('#screenLoader-1').hide();
                return;
            }

            // Show global loader
            $('#screenLoader-1').show();

            $tables.each(function() {
                let $table = $(this);
                let templateId = $table.data('template');
                let trainingId = $table.data('training');
                let targetId = $table.data('target');
                let offset = parseInt($table.data('offset')) || 0;

                $.ajax({
                    url: "{{ route('task.training.certificates.load') }}",
                    type: "GET",
                    data: {
                        template_id: templateId,
                        training_id: trainingId,
                        offset: offset
                    },
                    success: function(res) {
                        $('#' + targetId + ' tbody').append(res.html);
                        $('#count-' + templateId + '-' + trainingId).text('(' + res.count +
                            ')');
                    },
                    error: function(xhr) {
                        console.error("Failed to load table ID: " + targetId);
                    },
                    complete: function() {
                        // This runs regardless of success or error
                        completedRequests++;

                        // Check if this was the last request
                        if (completedRequests === totalTables) {
                            $('#screenLoader-1').fadeOut(400);
                        }
                    }
                });
            });
        });
    </script>

    <script>
        function enrollSelf(url) {
            var user = @json(auth()->user());

            // alert('No data to export.');
            Swal.fire({
                title: "Thanks for selecting the course! We hope it helps you learn and grow. Please confirm your enrollment",
                text: "",
                showCancelButton: true, // Display a cancel button
                confirmButtonText: 'Confirm', // Text for the confirm button
                customClass: {
                    container: 'confirm_enroll',
                    popup: 'my-custom-popup cust-pop-mess', // Custom class for the popup
                    title: 'my-custom-title', // Custom class for the title
                    confirmButton: 'btn btn-primary table-sm-btn big-btn redbg', // Custom class for the confirm button
                    cancelButton: 'btn btn-secondary table-sm-btn big-btn blackbg', // Custom class for the cancel button
                }

            }).then((result) => {
                if (result.isConfirmed) {
                    $('#screenLoader').show();
                    $.ajax({
                        url: url,
                        type: "GET",
                        data: {
                            _token: "{{ csrf_token() }}"
                        },
                        success: function(response) {
                            if (response.success) {

                                show_success(response.message);
                                $('#screenLoader').hide();
                                window.location.reload();
                            } else {
                                $('#screenLoader').hide();
                                show_error(response.message);
                            }
                        },
                        error: function(xhr) {
                            $('#screenLoader').hide();
                            show_error(response.message);
                        }
                    });
                }
            })
        }
    </script>
@endsection
