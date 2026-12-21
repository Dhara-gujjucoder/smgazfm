@extends('layouts.main')
@section('content')
@section('title')
    {{ $page_title }}
@endsection

<div class="dashboard-middle-wrapper">
    <div class="learn-fav-tabs-sec">
        <div class="filterandtabs common-wrap-box">
            <ul class="nav nav-pills" id="learn-fav-tab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="mylearning-tab" data-bs-toggle="pill"
                        data-bs-target="#learn-fav-tab-1" type="button" role="tab" aria-controls="learn-fav-tab-1"
                        aria-selected="true"><i class="ti ti-book-2"></i>My Learning</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="favorites-tab" data-bs-toggle="pill" data-bs-target="#learn-fav-tab-2"
                        type="button" role="tab" aria-controls="learn-fav-tab-2" aria-selected="false"><i
                            class="ti ti-star"></i>Favorites</button>
                </li>
            </ul>
            <!-- <div class="filter">
                <select class="form-select " name="status" id="status">
                    <option value="">Filter by Status</option>
                    <option value="not_started">Not started</option>
                    <option value="in_progress">In progress</option>
                    <option value="completed">Completed</option>
                </select>
            </div> -->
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
            $('.smallclsloader').show();
            $.ajax({
                url: "{{ route('learner.learning_path.index') }}",
                method: 'GET',
                data: { page: page, status: status  },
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
                        setTimeout(() => { $('.smallclsloader').hide(); }, 400);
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
                            var noDataImage = "{{ asset(Config::get('custom.no_data_image')) }}";
                            $('#learn-fav-tab-2 .fev-ler-box .row').html(
                                '<div class="col-12">' +
                                '<div class="messageler groupmessageler">' +
                                    '<div class="no-img-mess"><img src="' + noDataImage + '" alt=""></div>' +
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

        // $('#favorites-tab').on('click', function() {
        //     loadFavorites();
        // });

        let favCurrentPage = 1;
        let favLoadingMore = false;
        let favLastPageReached = false;


        // Attach scroll event to the favorites tab
        $('#favorites-tab').on('click', function () {
            // Reset state variables
            favCurrentPage = 1;
            favLoadingMore = false;
            favLastPageReached = false;
            page = 1;
            let status = $('#status').val();
            $('.clsloader').show();
            // Clear previous content
            $('#learn-fav-tab-2 .fev-ler-box .row').html('');
            $.ajax({
                url: "{{ route('type.load.favorites') }}",
                method: 'GET',
                data: {
                    page: page,
                    type: 'learning_path',
                    status: status 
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
                    setTimeout(() => { $('.clsloader').hide(); }, 400);
                    // Unbind previous scroll handler from window/body
                    $(window).off('scroll.favorites');

                    // Attach scroll event to window (body scroll)
                    setTimeout(() => {
                        $(window).on('scroll.favorites', function () {
                            if (favLoadingMore || favLastPageReached) return;
                            if ($(window).scrollTop() + $(window).height() >= $(document).height() - 100) {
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

        $('#status').on('change', function() {
            favCurrentPage = 1;
            favLoadingMore = false;
            favLastPageReached = false;
            if ($('#mylearning-tab').hasClass('active')) {
                mylearning();
            }else if ($('#favorites-tab').hasClass('active')) {
                $('#favorites-tab').trigger('click');
            }
        });

        // Function to load updated favorites tab content
        function loadFavorites(page = 1) {
            let status = $('#status').val();
            if (favLoadingMore || favLastPageReached) return;

            favLoadingMore = true;
            $('.smallclsloader').show();

            $.ajax({
                url: "{{ route('type.load.favorites') }}",
                method: 'GET',
                data: {
                    page: page,
                    type: 'learning_path',
                    status: status 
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
        //             type: 'learning_path',
        //             status: status
        //         },
        //         success: function(data) {
        //             $('#learn-fav-tab-2 .fev-ler-box .row').html(data);
        //             // Hide loader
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
            $('.clsloader').show();
            $.ajax({
                url: "{{ route('learner.learning_path.index') }}",
                method: 'GET',
                data: { page: 1, status: status  },
                success: function(data) {
                    setTimeout(() => { $('.clsloader').hide(); }, 400);
                    if ($.trim(data) === '') {
                        var noDataImage = "{{ asset(Config::get('custom.no_data_image')) }}";
                        $('#learn-fav-tab-1 .fev-ler-box .row').html(
                                '<div class="col-12">' +
                                    '<div class="messageler groupmessageler">' +
                                        '<div class="no-img-mess"><img src="' + noDataImage + '" alt=""></div>' +
                                        '<div class="message-text">Learning path is not assigned to you. Please contact admin.</div>' +
                                    '</div>' +
                                '</div>'
                            );
                            // Hide loader
                            setTimeout(() => {
                                $('.clsloader').hide();
                            }, 400);
                        } else {
                        const itemCount = $('<div>' + data + '</div>').find('.col-xxl-4').length;
                        if (itemCount < 6) {
                            lastPageReached = true;
                        }
                        // Unbind previous scroll to avoid duplicate handlers
                        $(window).off('scroll.mylearning');
                        // Attach scroll event to window
                        $(window).on('scroll.mylearning', function() {
                            if (loadingMore || lastPageReached) return;
                            if ($(window).scrollTop() + $(window).height() >= $(document).height() - 100) {
                                currentPage++;
                                loadMoreLearning(currentPage);
                            }
                        });
                        $('#learn-fav-tab-1 .fev-ler-box .row').html(data);
                    }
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
        //         url: "{{ route('learner.learning_path.index') }}",   
        //         method: 'GET',
        //         data: {
        //             status: status
        //         },
        //         success: function(data) {
        //             if ($.trim(data) === '') {
        //                var noDataImage = "{{ asset(Config::get('custom.no_data_image')) }}";
        //                $('#learn-fav-tab-1 .fev-ler-box .row').html(
        //                     '<div class="messageler groupmessageler">' +
        //                         '<div class="no-img-mess"><img src="' + noDataImage + '" alt=""></div>' +
        //                         '<div class="message-text">Please choose your favorites to see them here.</div>' +
        //                     '</div>'
        //                 );
        //                 // Hide loader
        //                 setTimeout(() => {
        //                     $('.clsloader').hide();
        //                 }, 400);
        //             } else {
        //                 $('#learn-fav-tab-1 .fev-ler-box .row').html(data);
        //                 // Hide loader
        //                 setTimeout(() => {
        //                     $('.clsloader').hide();
        //                 }, 400);
        //             }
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
@endsection
