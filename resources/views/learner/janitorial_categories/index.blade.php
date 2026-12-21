@extends('layouts.module')
@section('content')
    <div class="main-content">
        <div class="material-section shared-materials">
            <div class="section-header section-subheader">
                @if ($total_category_count)
                    <h2 class="section-title mb-0"> You have total {{ $total_category_count }} Categories</h2>
                @endif
                <div class="setting-box-width learner-from">
                    <form id="cat_form" action="{{ route('learner.janitorial_categories.index') }}" class="form-inline" method="get">
                        <div class="form-setting form-search">
                            <input type="text" class="form-control form-control-small" name="Search Categories"
                                id="search_cat" placeholder="Search Categories">
                            <button type="button" class="btn table-sm-btn" onclick="applyFilter()"><i
                                    class="ti ti-search"></i></button>
                        </div>
                        <div class="note-box ms-auto mb-0"><strong>Note: </strong>Press Enter to search for a category.</div>
                    </form>
                </div>
            </div>
            <div class="fev-ler-box new-fev-ler-box">
                <div class="row" id="category-list">
                    {{-- Loop through each category and display it --}}
                    {{-- @include('learner.categories.category_list', ['categories' => $categories]) --}}
                    @if ($categories->isEmpty())
                        <div class="col-12">
                            <div class="messageler">
                                <div class="text-center w-100 p-2">
                                    <img src="{{ asset(Config::get('custom.no_data_image')) }}" />
                                </div>
                                <div class="text-center w-100 p-2 message-text">No Categories Found.</div>
                            </div>
                        </div>
                    @endif

                </div>
                <input type="hidden" id="next-page-url" value="{{ $categories->nextPageUrl() }}">
                <div class="clsloader" style="display: none;">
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
            $('#search_cat').on('keypress', function(e) {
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
            let currentSearch = $('#search_cat').val();
            const $categoryList = $('#category-list').html('');
            $('.clsloader').show();

            $.get(`{{ route('learner.janitorial_categories.index') }}?search=${currentSearch}`, function(data) {
                setTimeout(function() {

                    if (!data.count) {
                        $categoryList.html(`
                            <div class="col-12">
                                <div class="messageler">
                                    <div class="text-center w-100 p-2">
                                        <img src="{{ asset(Config::get('custom.no_data_image')) }}" />
                                    </div>
                                    <div class="text-center w-100 p-2 message-text">No Categories Found.</div>
                                </div>
                            </div>
                            `);
                        $('#next-page-url').val(data.nextPageUrl || '');
                        $('.clsloader').hide();
                    } else {

                        $categoryList.html(data.html);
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
                    $('#category-list').append(data.html);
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
    </script>
@endsection
