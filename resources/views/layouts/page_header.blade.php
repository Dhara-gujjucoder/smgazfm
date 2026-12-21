<!-- Header -->
    <header class="header-bg-sec gc-page-header">
        <div class="header-flex">
            <div class="header-left-logo-title">
                <div class="header-logo">
                    <img src="{{ getCompanylogo(get_general_settings()->company_logo) }}" alt="">
                </div>
                <div class="title-dur-due">
                    <div class="quiz-title">
                        <h3>{{ $page->title ?? '' }}</h3>
                    </div>
                </div>
            </div>
            <div class="header-right-user-det">
                <div class="user-prog-flex">
                    <div class="d-flex justify-content-center align-items-center text-white"></div>
                    <div class="header-profile"></div>
                </div>
            </div>
        </div>
    </header>