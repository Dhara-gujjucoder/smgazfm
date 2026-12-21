@extends('layouts.contractor')
@section('content')
    <div class="dashboard-middle-wrapper">
        @if (request()->is('learner'))
            <div class="dashboard-big-box">
                <div class="row">
                    <div class="col-md-6 col-lg-4">
                        <div class="dash-top-boxs">
                            <a href="{{ route('learner.course.index', ['status' => 'in_progress']) }}" class="main-boxbg courses-in-progress">
                                <div class="box-r-arrow"><i class="ti ti-chevron-right"></i></div>
                                <div class="boxicon-round-cor"><i class="ti ti-book"></i></div>
                                <div class="coun-title-main">
                                    <h3>{{ $learner->coursenrollment()->where('status', 2)->count() }}</h3>
                                    <div class="box-sib-title">Course In Progress</div>
                                </div>
                            </a>
                        </div>
                    </div>
                    <!-- <div class="col-md-6 col-lg-4">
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
                    </div> -->
                    <div class="col-md-6 col-lg-4">
                        <div class="dash-top-boxs">
                            <a href="{{ route('learner.course.index', ['status' => 'completed']) }}" class="main-boxbg certificates-box">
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
           
            <div class="tab-content alllistingbox-h" id="learn-fav-Content">
                <!-- My Learning -->
                <div class="tab-pane fade show active loader-show-remove" id="learn-fav-tab-1" role="tabpanel" aria-labelledby="mylearning-tab" tabindex="0">

                    <div class="filterandtabs common-wrap-box">
                        <div class="filter" style="max-width: 320px;">
                            <select class="form-select select2" name="category_id" id="category_filter"
                                data-placeholder="Filter by Category">
                                <option value="0">Filter by Category</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">
                                        {{ $category->title }}{{ category_type_suffix($category->type) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="filter" style="max-width: 320px;">
                            <input type="text" class="form-control" name="course_search" id="contractor_course_search"
                                placeholder="Search by Title" autocomplete="off">
                        </div>
                        <div class="filter" style="max-width: 320px;">
                            <select class="form-select" name="enrollment" id="contractor_enrollment_filter">
                                <option value="">Filter by Enrollment</option>
                                <option value="enrolled">Enrolled</option>
                                <option value="not_enrolled">Not Enrolled</option>
                            </select>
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
                                                    <img class="ler-fav-main-img" src="{{ $course->cover_image_path }}" alt="">
                                                </a>
                                            @else
                                                <img class="ler-fav-main-img" src="{{ $course->cover_image_path }}" alt="">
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
                                                    <h6><a target="_blank" href="{{ route('course.learn', $course->id) }}">{{ $course->title }}</a>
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
                                                                    <img src="{{ asset('images/due-date.svg') }}" alt="">
                                                                    @if ($course->due_type == 'date')
                                                                        <div>Due Date:
                                                                            <strong>{{ \Carbon\Carbon::parse($course->due_date)->format('d/m/Y') }}</strong>
                                                                        </div>
                                                                    @elseif ($course->due_type == 'day')
                                                                        <div>Due Days: <strong>{{ $course->due_in_days }}</strong></div>
                                                                    @endif
                                                                @endif
                                                            </div>
                                                        @endif
                                                        @if ($course->user_course_enrollment?->quiz_score > 0)
                                                            <div class="com-down-col">
                                                                <img src="{{ asset('images/quiz-score.svg') }}" alt="">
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
                                            <a target="_blank" href="{{ route('course.learn', $course->id) }}" class="box-progressbar">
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
                                                                                explode(':', $course->estimated_duration)[0] ?? '';
                                                                            $estimated_duration_min =
                                                                                explode(':', $course->estimated_duration)[1] ?? '';
                                                                        @endphp
                                                                        <img src="{{ asset('images/course-duration.svg') }}" alt="">
                                                                        <span>{{ $estimated_duration_hour . 'hr ' . $estimated_duration_min . 'min' }}</span>
                                                                    </div>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class="progress theme_progressBar">
                                                    <div class="progress-bar" role="progressbar"
                                                        style="width: {{ $course->user_course_enrollment?->progress }}%" aria-valuenow="25"
                                                        aria-valuemin="0" aria-valuemax="100">
                                                    </div>
                                                </div>
                                            </a>
                                        @else
                                            <div class="enroll-info-here">
                                                <div class="message-text">You have the ability to enroll in this course on your own. No additional
                                                    approval is required.</div>
                                                <a href="javascript:void(0)"
                                                    onclick="enrollSelf('{{ route('course.enrollself', ['course' => $course->id, 'self_enroll' => 1]) }}')"
                                                    class="lea-fav-tag new-lea-tag new-lea-tag-download"> Self Enroll<i class="ti ti-user"></i></a>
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
@endsection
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