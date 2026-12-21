@extends('layouts.main')
@section('content')
@section('title')
    {{ $page_title }}
@endsection

@if (auth()->user()->hasRole('learner') && auth()->user()->learner_type == 0)
    <div class="dashboard-middle-wrapper">
        <div class="learn-fav-tabs-sec">
            <div class="tab-content alllistingbox-h" id="learn-fav-Content">
                <div class="tab-pane fade show active loader-show-remove" id="learn-fav-tab-1" role="tabpanel"
                    aria-labelledby="mylearning-tab" tabindex="0">

                    <div class="filterandtabs common-wrap-box">
                    <div class="filter" style="max-width: 320px; margin-bottom: 15px;">
                        <select class="form-select select2" name="category_id" id="category_filter"
                            data-placeholder="Filter by Category">
                            <option value="0">Filter by Category</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">
                                    {{ $category->title }}{{ category_type_suffix($category->type) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="d-flex flex-wrap gap-3" style="margin-bottom: 15px;">
                        <div class="filter" style="max-width: 320px;">
                            <input type="text" class="form-control" name="course_search" id="contractor_course_search"
                                placeholder="Search by Title" autocomplete="off">
                        </div>
                        <div class="filter" style="max-width: 240px;">
                            <select class="form-select" name="enrollment" id="contractor_enrollment_filter">
                                <option value="">Filter by Enrollment</option>
                                <option value="enrolled">Enrolled</option>
                                <option value="not_enrolled">Not Enrolled</option>
                            </select>
                        </div>
                    </div>
                </div>
                    <div class="messageler groupmessageler" id="contractor_no_results" style="display: none;">
                        <div class="message-text">No courses found matching your search.</div>
                    </div>

                    <div class="fev-ler-box">
                        <div class="row">
                            @foreach ($courses as $course)
                                <div class="col-xxl-4 col-xl-6 col-lg-6 col-md-6"
                                    data-category-ids="{{ $course->categories->pluck('id')->implode(',') }}">
                                    <div class="ler-fav-box-border ler-fav-bigbox">
                                        <div class="ler-fav-box-img ler-fav-box-bigimg">
                                            @if ($course->user_course_enrollment)
                                                <a target="_blank" href="{{ route('course.learn', $course->id) }}">
                                                    <img class="ler-fav-main-img" src="{{ $course->cover_image_path }}"
                                                        alt="">
                                                </a>
                                            @else
                                                <img class="ler-fav-main-img" src="{{ $course->cover_image_path }}"
                                                    alt="">
                                            @endif
                                            @if ($course->completedCourse && $course->learner_certificate)
                                                @php
                                                    $encryptedId = encrypt($course->learner_certificate->id);
                                                @endphp
                                                <a class="lea-fav-tag new-lea-tag new-lea-tag-download"
                                                    href="{{ route('certi.download', ['id' => $encryptedId]) }}"
                                                    download>
                                                    Certificate<i class="ti ti-download"></i>
                                                </a>
                                            @endif
                                        </div>
                                        <div class="ler-fav-det">
                                            <div class="ler-new-title">
                                                @if ($course->user_course_enrollment)
                                                    <h6><a target="_blank"
                                                            href="{{ route('course.learn', $course->id) }}">{{ $course->title }}</a>
                                                    </h6>
                                                @else
                                                    <h6>{{ $course->title }}</h6>
                                                @endif
                                                {{-- <div class="fav-icon1"><a href="javascript:void(0);" class="fav-icon addtofav"
                                                    data-id="{{ $course->id }}" data-type="course"><i
                                                        class="ti ti-heart {{ $is_fav ? 'clsfavorites' : '' }}"></i></a></div> --}}
                                            </div>

                                            @if ($course->user_course_enrollment)
                                                <a target="_blank" href="{{ route('course.learn', $course->id) }}">
                                                    <div class="com-down-f">
                                                        @if ($course->due_type)
                                                            <div class="com-down-col">
                                                                @if ($course->due_type)
                                                                    <img src="{{ asset('images/due-date.svg') }}"
                                                                        alt="">
                                                                    @if ($course->due_type == 'date')
                                                                        <div>Due Date:
                                                                            <strong>{{ \Carbon\Carbon::parse($course->due_date)->format('d/m/Y') }}</strong>
                                                                        </div>
                                                                    @elseif ($course->due_type == 'day')
                                                                        <div>Due Days:
                                                                            <strong>{{ $course->due_in_days }}</strong>
                                                                        </div>
                                                                    @endif
                                                                @endif
                                                            </div>
                                                        @endif
                                                        @if ($course->user_course_enrollment?->quiz_score > 0)
                                                            <div class="com-down-col">
                                                                <img src="{{ asset('images/quiz-score.svg') }}"
                                                                    alt="">
                                                                <div>Quiz Score:
                                                                    {!! $course->user_course_enrollment?->quiz_display !!}
                                                                </div>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </a>
                                            @endif
                                        </div>

                                        @if ($course->user_course_enrollment)
                                            <a target="_blank" href="{{ route('course.learn', $course->id) }}"
                                                class="box-progressbar">
                                                <div class="progerss-info">
                                                    @if ($course->completedCourse)
                                                        <div class="com-down-col">
                                                            Completed on
                                                            <strong>{{ $course->completedCourse ? $course->completedCourse->created_at->format('d/m/Y') : '' }}</strong>
                                                        </div>
                                                    @endif
                                                    <p>
                                                        @if ($course->user_course_enrollment->progress && $course->user_course_enrollment->progress < 100)
                                                            {{ $course->user_course_enrollment?->progress }}% Complete
                                                        @endif
                                                    </p>

                                                    @if ($course->show_estimated_duration)
                                                        <div class="learn-down-sec">
                                                            <div class="com-down-f">
                                                                @if ($course->show_estimated_duration && $course->estimated_duration)
                                                                    <div class="com-down-col">
                                                                        @php
                                                                            $estimated_duration_hour =
                                                                                explode(
                                                                                    ':',
                                                                                    $course->estimated_duration,
                                                                                )[0] ?? '';
                                                                            $estimated_duration_min =
                                                                                explode(
                                                                                    ':',
                                                                                    $course->estimated_duration,
                                                                                )[1] ?? '';
                                                                        @endphp
                                                                        <img src="{{ asset('images/course-duration.svg') }}"
                                                                            alt="">
                                                                        <span>{{ $estimated_duration_hour . 'hr ' . $estimated_duration_min . 'min' }}</span>
                                                                    </div>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class="progress theme_progressBar">
                                                    <div class="progress-bar" role="progressbar"
                                                        style="width: {{ $course->user_course_enrollment?->progress }}%"
                                                        aria-valuenow="25" aria-valuemin="0" aria-valuemax="100">
                                                    </div>
                                                </div>
                                            </a>
                                        @else
                                            <div class="enroll-info-here">
                                                <div class="message-text">You have the ability to enroll in this course
                                                    on your own. No additional
                                                    approval is required.</div>
                                                <a href="javascript:void(0)"
                                                    onclick="enrollSelf('{{ route('course.enrollself', ['course' => $course->id, 'self_enroll' => 1]) }}')"
                                                    class="lea-fav-tag new-lea-tag new-lea-tag-download">Self Enroll <i
                                                        class="ti ti-user"></i></a>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="clsloader" style="display: none;">
                        <div class="text-primary" role="status">
                            <img src="{{ asset('images/li_loader.gif') }}">
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    @section('script')
        <script>
            let contractorFilterLoaderTimer;

            function filterContractorCourses() {
                $('#learn-fav-tab-1 .clsloader').show();
                clearTimeout(contractorFilterLoaderTimer);

                const keyword = $('#contractor_course_search').val().toLowerCase().trim();
                const categoryId = $('#category_filter').val();
                const enrollment = $('#contractor_enrollment_filter').val();
                let visibleCount = 0;

                $('#learn-fav-tab-1 .fev-ler-box .row > div').each(function() {
                    const title = $(this).find('.ler-new-title h6').text().toLowerCase();
                    const matchesSearch = keyword === '' || title.indexOf(keyword) !== -1;

                    let matchesCategory = true;
                    if (categoryId && categoryId !== '0') {
                        const categoryIds = ($(this).data('category-ids') || '').toString().split(',').filter(Boolean);
                        matchesCategory = categoryIds.indexOf(categoryId.toString()) !== -1;
                    }

                    // Cards of not-enrolled courses show the self-enroll block instead of the progress bar
                    let matchesEnrollment = true;
                    if (enrollment === 'enrolled') {
                        matchesEnrollment = $(this).find('.enroll-info-here').length === 0;
                    } else if (enrollment === 'not_enrolled') {
                        matchesEnrollment = $(this).find('.enroll-info-here').length > 0;
                    }

                    const matches = matchesSearch && matchesCategory && matchesEnrollment;
                    $(this).toggle(matches);
                    if (matches) {
                        visibleCount++;
                    }
                });

                $('#contractor_no_results').toggle(visibleCount === 0);

                contractorFilterLoaderTimer = setTimeout(function() {
                    $('#learn-fav-tab-1 .clsloader').hide();
                }, 400);
            }

            $('#contractor_course_search').on('keyup input', filterContractorCourses);
            $('#category_filter, #contractor_enrollment_filter').on('change', filterContractorCourses);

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
@endsection
@else
<div class="dashboard-middle-wrapper">
    <div class="learn-fav-tabs-sec">
        <div class="filterandtabs common-wrap-box">
            <ul class="nav nav-pills" id="learn-fav-tab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active " id="mylearning-tab" data-bs-toggle="pill"
                        data-bs-target="#learn-fav-tab-1" type="button" role="tab"
                        aria-controls="learn-fav-tab-1" aria-selected="true"><i class="ti ti-book-2"></i>My
                        Learning</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="favorites-tab" data-bs-toggle="pill"
                        data-bs-target="#learn-fav-tab-2" type="button" role="tab"
                        aria-controls="learn-fav-tab-2" aria-selected="false"><i
                            class="ti ti-star"></i>Favorites</button>
                </li>
            </ul>
            <div class="filter">
                <select class="form-select " name="status" id="status">
                    <option value="">Filter by Status</option>
                    <option value="not_started">Not started</option>
                    <option value="in_progress">In progress</option>
                    <option value="completed">Completed</option>
                </select>
            </div>
            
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
            <div class="tab-pane fade show active loader-show-remove" id="learn-fav-tab-1" role="tabpanel"
                aria-labelledby="mylearning-tab" tabindex="0">

                <div class="fev-ler-box">
                    <div class="row">


                    </div>
                </div>
                <div class="clsloader" style="display: none;">
                    <div class="text-primary" role="status">
                        <img src="{{ asset('images/li_loader.gif') }}">
                    </div>
                </div>
            </div>
            <div class="tab-pane fade loader-show-remove" id="learn-fav-tab-2" role="tabpanel"
                aria-labelledby="favorites-tab" tabindex="0">

                <div class="fev-ler-box">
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
        //based on ready
        var urlParams = new URLSearchParams(window.location.search);
        var status = urlParams.get('status');
        var $statusSelect = $('#status');

        if (status && $statusSelect.length) {
            // Set the dropdown to the status value
            $statusSelect.val(status);
        }
        let currentPage = 1;
        let loadingMore = false;
        let lastPageReached = false;

        mylearning();

        function loadMoreLearning(page) {
            loadingMore = true;
            let status = $('#status').val();
            let category_id = $('#category_filter').val();
            let search = $('#course_search').val();
            $('.smallclsloader').show();
            $.ajax({
                url: "{{ route('mylearningcourses') }}",
                method: 'GET',
                data: {
                    page: page,
                    status: status,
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
                            lastPageReached = true;
                        }
                    }
                    loadingMore = false;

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

            console.log(courseId);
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
                    // loadFavorites();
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

        // $('#favorites-tab').on('click', function() {
        //     loadFavorites();
        // });

        let favCurrentPage = 1;
        let favLoadingMore = false;
        let favLastPageReached = false;


        // Attach scroll event to the favorites tab
        $('#favorites-tab').on('click', function() {
            // Reset state variables
            favCurrentPage = 1;
            favLoadingMore = false;
            favLastPageReached = false;
            page = 1;
            let status = $('#status').val();
            let category_id = $('#category_filter').val();
            let search = $('#course_search').val();
            $('.clsloader').show();
            // Clear previous content
            $('#learn-fav-tab-2 .fev-ler-box .row').html('');
            $.ajax({
                url: "{{ route('type.load.favorites') }}",
                method: 'GET',
                data: {
                    page: page,
                    type: 'course',
                    status: status,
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


        $('#mylearning-tab').on('click', function() {
            mylearning();
        });

        $('#status, #category_filter, #enrollment_filter').on('change', function() {
            favCurrentPage = 1;
            favLoadingMore = false;
            favLastPageReached = false;
            if ($('#mylearning-tab').hasClass('active')) {
                mylearning();
            } else if ($('#favorites-tab').hasClass('active')) {
                $('#favorites-tab').trigger('click');
            }
        });

        // Keyword search by course title (debounced so it reloads once the user stops typing)
        let searchDebounceTimer;
        $('#course_search').on('keyup', function() {
            clearTimeout(searchDebounceTimer);
            searchDebounceTimer = setTimeout(function() {
                $('#status').trigger('change');
            }, 400);
        });

        // Function to load updated favorites tab content
        function loadFavorites(page = 1) {
            let status = $('#status').val();
            let category_id = $('#category_filter').val();
            let search = $('#course_search').val();
            if (favLoadingMore || favLastPageReached) return;

            favLoadingMore = true;
            $('.smallclsloader').show();

            $.ajax({
                url: "{{ route('type.load.favorites') }}",
                method: 'GET',
                data: {
                    page: page,
                    type: 'course',
                    status: status,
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
        // function loadFavorites() {
        //     // Show loader
        //     $('.clsloader').show();
        //     let status = $('#status').val();
        //     $.ajax({
        //         url: "{{ route('type.load.favorites') }}",
        //         method: 'GET',
        //         data: {
        //             _token: '{{ csrf_token() }}',
        //             type: 'course',
        //             status: status 
        //         },
        //         success: function(data) {
        //             $('#learn-fav-tab-2 .fev-ler-box .row').html(data);
        //             setTimeout(() => {
        //                 $('.clsloader').hide();
        //             }, 400);
        //         }
        //     });
        // }


        function mylearning() {
            currentPage = 1;
            loadingMore = false;
            lastPageReached = false;
            let status = $('#status').val();
            let category_id = $('#category_filter').val();
            let search = $('#course_search').val();
            $('.clsloader').show();
            $.ajax({
                url: "{{ route('mylearningcourses') }}",
                method: 'GET',
                data: {
                    page: 1,
                    status: status,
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

        // function mylearning() {
        //     // Show loader
        //     $('.clsloader').show();
        //     let status = $('#status').val();
        //     $.ajax({
        //         url: "{{ route('mylearningcourses') }}",
        //         method: 'GET',
        //         data: {
        //             status: status 
        //         },
        //         success: function(data) {
        //             $('#learn-fav-tab-1 .fev-ler-box .row').html(data);
        //             setTimeout(() => {
        //                 $('.clsloader').hide();
        //             }, 400);
        //         }
        //     });
        // }
    });
</script>
<script>
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    })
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
@endif
