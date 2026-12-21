@extends('layouts.module')
@section('content')
    <div class="main-content">
        <div class="material-section shared-materials">
            <div class="section-header section-subheader">
                <p class="section-subtitle mb-0">{{ $category->description }}</p>
                <div class="setting-box-width learner-from">
                    <form id="" action=""
                        method="POST">
                        <div class="form-grp">
                            <select class="form-select form-control-small"
                                onchange="if(this.value) window.location.href=this.value;">
                                <option value="">Select Categories</option>
                                @foreach ($categories as $cat)
                                    <option value="{{ route('learner.janitorial_categories.show', $cat->id) }}"
                                        {{ $cat->id == $category->id ? 'selected' : '' }}>
                                        {{ $cat->title }}</option>
                                @endforeach
                            </select>
                            <div class="search-course-info">
                                <div class="form-setting form-search">
                                    <input type="text" class="form-control form-control-small" name="search"
                                        id="search_course" placeholder="Search Courses">
                                    <button type="submit" class="btn table-sm-btn"><i class="ti ti-search"></i></button>
                                </div>
                                <div class="note-box ms-auto mb-0"><strong>Note: </strong>Press Enter to search for a course.
                                </div>
                            </div>
                            <!-- <p>Note: Press Enter to search for a course.</p> -->
                        </div>
                    </form>
                </div>
            </div>
            <div class="fev-ler-box">
                <div class="row " id="course-list">
                    {{-- @include('learner.categories.course_list', ['courses' => $courses]) --}}
                    <!-- listing of All Courses goes here -->
                </div>
                <input type="hidden" id="next-page-url" value="{{ $courses->nextPageUrl() }}">
                <div class="clsloader text-center" style="display: none;">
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
        let isLoading = false;
        let currentSearch = ''; //  Track current search keyword
        $(document).scrollTop(0);
        applyFilter();
        $(document).ready(function() {
            $('#search_course').on('keypress', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    applyFilter();
                }
            });
            $(document).scrollTop(0);

            // Infinite scroll handler
            $(window).on('scroll', function() {
                if (isLoading) return;
                if ($(window).scrollTop() + $(window).height() >= $(document).height() - 50) {
                    const nextPageUrl = $('#next-page-url').val();
                    if (nextPageUrl) {
                        loadMore(nextPageUrl);
                    }
                }
            });
        });

        function applyFilter() {
            currentSearch = $('#search_course').val();
            const $courseList = $('#course-list').html('');
            $('.clsloader').show();

            $.get(`{{ route('learner.janitorial_categories.show', $category->id) }}?search=${currentSearch}`, function(data) {
                setTimeout(function() {

                    if (!data.count) {

                        $courseList.html(`
                            <div class="col-12">
                                <div class="messageler">
                                    <div class="text-center w-100 p-2">
                                        <img src="{{ asset(Config::get('custom.no_data_image')) }}" />
                                    </div>
                                    <div class="text-center w-100 p-2">No Courses Found.</div>
                                </div>
                            </div>
                            `);
                        $('.clsloader').hide();
                        $('#next-page-url').val(data.nextPageUrl || '');
                    } else {

                        $courseList.html(data.html);
                        $('#next-page-url').val(data.nextPageUrl || '');
                        $('.clsloader').hide();
                    }
                }, 600); // ⏱️ Delay by 600 milliseconds
            });
        }

        function loadMore(url) {
            isLoading = true;
            $('.clsloader').show();
            if (currentSearch) {
                const connector = url.includes('?') ? '&' : '?';
                url += `${connector}search=${encodeURIComponent(currentSearch)}`;
            }
            $.get(url, function(data) {
                setTimeout(function() {
                    $('#course-list').append(data.html);
                    const nextPage = data.nextPageUrl || '';
                    $('#next-page-url').val(nextPage);
                    $('.clsloader').hide();
                    isLoading = false;
                }, 600); // Always hide loader after 600 milliseconds
            }).fail(function() {
                isLoading = false;
                $('.clsloader').hide();
            });
        }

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
                                applyFilter();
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
