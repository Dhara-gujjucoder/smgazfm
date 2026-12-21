@extends('layouts.main')

@section('custom_style')
    <style>
        /* Highlight selected image */
        .gallerypop-photo {
            position: relative;
            transition: all 0.3s ease-in-out;
            border: 2px solid transparent;
            /* Default border */
        }

        .gallerypop-photo.selected {
            border: 4px solid #007bff;
            /* Blue border when selected */
            box-shadow: 0 0 15px rgba(0, 123, 255, 0.6);
            /* Glow effect */
            transform: scale(1.05);
            /* Slightly zoom the selected image */
        }

        .gallerypop-photo img {
            width: 100%;
            height: auto;
            display: block;
            border-radius: 4px;
        }

        input[type="radio"]:checked+.gallerypop-photo {
            border: 4px solid #007bff;
            /* Blue border when radio is checked */
            box-shadow: 0 0 15px rgba(0, 123, 255, 0.6);
            /* Glow effect */
            transform: scale(1.05);
            /* Slight zoom effect */
        }
    </style>
    <link href="{{ asset('roworder.dataTable.css') }}" rel="stylesheet">
@endsection
@section('content')
@section('title')
    {{ $page_title }}
@endsection
@php
    $estimated_duration_hour = explode(':', $learning_path->estimated_duration)[0] ?? '';
    $estimated_duration_min = explode(':', $learning_path->estimated_duration)[1] ?? '';
@endphp


<div class="header-row flex-center-between mob-fix-header mon-flex-wrap course-edit-title-tab">
    <div class="header-col h-title">

    </div>

    <div class="tabbox-widht">
        <div id="topheader" class="hed-nav-list-tab">
            <ul class="navbar-sub-nav">
                {{-- <li><a href="javascript:void(0);" data-target=".upload-cersion-tab"><i class="ti ti-cloud-upload"></i>
                        Upload new version</a></li> --}}
                {{-- <li class="remove-act"><a href="{{ route('learning-path.learn2', $learning_path->id) }}"
                        target="_blank"><i class="ti ti-eye"></i> View Learning Path old</a></li> --}}
                {{-- @if (Auth::user()->hasRole('super_admin')) --}}
                    <li class="remove-act"><a href="{{ route('learning-path.learn', $learning_path->id) }}"
                            target="_blank"><i class="ti ti-eye"></i> View Learning Path</a></li>
                {{-- @endif --}}
                <li><a href="javascript:void(0);" data-target=".share-course-tab"><i class="ti ti-message-share"></i>
                        Share Learning Path</a></li>
                <li class="remove-act"><a href="{{ route('learning-path.show', $learning_path->id) }}"><i
                            class="ti ti-clipboard-data"></i> View Report</a></li>
                @if (Auth::user()->hasRole('super_admin'))
                    <li><a href="javascript:void(0);" data-target=".remove-ler-tab"><i class="ti ti-trash"></i>
                            Remove</a>
                    </li>
                @endif
            </ul>
        </div>
        <div class="header_div">
            <div class="sharecourse-sec upload-cersion-tab">
                <div class="closebox"><a href="javascript:void(0);"><i class="ti ti-x"></i></a></div>
                <div class="sharecourse-left">
                </div>
            </div>

            <div class="sharecourse-sec share-course-tab">
                <div class="closebox"><a href="javascript:void(0);"><i class="ti ti-x"></i></a></div>
                <div class="sharecourse-flex">
                    <div class="sharecourse-left">
                        <h6>Share Learning Path</h6>
                        <div class="share-sm-cont">Allow registered learners to take your learning path with the link or
                            QR
                            code.
                            Download and print your QR code to share with learners.</div>
                        <div class="sharecourse-input">

                            <input type="text" class="form-control" id="copyText"
                                value="{{ route('short.redirect', ['hash' => $learning_path->slug]) }}" readonly>
                            <button class="bntsize table-sm-btn big-btn blackbg copybtn" onclick="copyText()"><i
                                    class="ti ti-copy"></i>
                                <span>Copy</span></button>
                        </div>
                    </div>
                    <div class="sharecourse-right">
                        <div class="qrcode-img">
                            @php $qr_url = route('short.redirect', ['hash' => $learning_path->slug]); @endphp
                            {!! QrCode::size(170)->generate($qr_url) !!}
                            {{-- <img src="{{ asset('images/qr-code-img.png') }}" alt=""> --}}
                        </div>
                        <a href="{{ route('qr.download', ['qr_string' => $learning_path->slug]) }}" class="table-sm-btn big-btn blackbg d-flex w-fit-content mx-auto">Download QR Code</a>
                        {{-- <button class="table-sm-btn big-btn blackbg">Download QR Code</button> --}}
                    </div>
                </div>
            </div>

            <div class="sharecourse-sec remove-ler-tab">
                <div class="closebox"><a href="javascript:void(0);"><i class="ti ti-x"></i></a></div>
                <div class="sharecourse-left">
                    <h6>Remove Learning Path</h6>
                    <div class="share-sm-cont">You are about to remove this course from the library and cancel all enrollments. Are you sure you want to do this?</div>
                    <div class="sharecourse-input btntabflex justify-content-end form-btn">
                        
                        <button class="bntsize table-sm-btn big-btn blackbg" onclick="$('.sharecourse-sec').fadeOut(500);">No, Keep Learning Path</button>
                        
                        <form action="{{ route('learning-path.destroy', $learning_path->id) }}" method="post"
                            class="delete-learning-path-form" data-id="{{ $learning_path->id }}">
                            {{ csrf_field() }}
                            {{ method_field('DELETE') }}
                            <button class="bntsize table-sm-btn big-btn redbg deleteLearningPath" type="button"><i class="ti ti-trash"></i><span>Remove</span></button>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>







</div>

<div class="dashboard-middle-wrapper">
    <div class="course-int-sec courboxPT">
        <div class="row">
            <div class="col-md-6 col-lg-4">
                <div class="common-box box-padd course-box-sec course-bg-1">
                    <span class="course-box-decor" aria-hidden="true"></span>
                    <div class="course-cont">
                        <h6>Status</h6>
                        <div class="curl_status">
                            <p>{{ $learning_path->creator ? $learning_path->creator->name : '' }} published this course
                                on </p>
                            <span>{{ $learning_path->created_at->format('d/m/Y') }} at
                                {{ $learning_path->created_at->format('H:i a') }}</span>
                        </div>
                    </div>
                    @if (Auth::user()->hasRole('super_admin'))
                        <div class="course-r-action">
                            <div class="btn-blackbg form-check form-switch">
                                <label class="form-check-label" for="LiveChecked">Live</label>
                                <input class="form-check-input" type="checkbox" role="switch" id="LiveChecked"
                                    {{ $learning_path->publish_status ? 'checked' : '' }} onChange="changeStatus()">
                            </div>
                        </div>
                    @endif
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="common-box box-padd course-box-sec course-bg-2">
                    <span class="course-box-decor" aria-hidden="true"></span>
                    <div class="course-cont cer-rel-sec">
                        <h6>Certificate
                            @if (Auth::user()->hasRole('super_admin'))
                                <a href="{{ route('certificate.edit', $learning_path->certificate_id ?? $certificate->id) }}?redirect={{ urlencode(url()->current()) }}"
                                    class="text-link-unline certificate-manage-link">Manage</a>
                            @endif
                        </h6>
                        @if (Auth::user()->hasRole('super_admin'))
                            <div class="curl_status certi-man-edit curl-flex-cen">
                                <p class="certificate_name">
                                    @if ($learning_path->certificate_id)
                                        {{ $learning_path->certificate->certificate_name ?? '' }}:
                                    @endif
                                </p>
                                <div class="edit-link"
                                    style="{{ $learning_path->certificate_id ? 'display:block;' : 'display:none;' }}">
                                    <a href="javascript:void(0);" class="text-link-unline">Edit</a>
                                </div>

                            </div>
                            <div class="edit-man-dropdown">
                                <h6>Select a Certificate</h6>
                                <ul>
                                    @foreach ($certificates as $certificate)
                                        <li>
                                            <div class="form-check setcertificate">
                                                <input class="form-check-input" type="radio"
                                                    name="selectcertificate-radio" data-id="{{ $certificate->id }}"
                                                    {{ $learning_path->certificate_id == $certificate->id ? 'checked' : '' }}>
                                                <label class="form-check-label"
                                                    for="NewCertificate">{{ $certificate->certificate_name }}</label>
                                            </div>
                                            @if ($certificate->set_as_default == 1)
                                                <div class="default-check"><i class="ti ti-check"></i></div>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>
                    @if (Auth::user()->hasRole('super_admin'))
                        <div class="course-r-action">
                            <div class="course-select-box">
                                <select class="form-control select2" name="certificate_status"
                                    onchange="changeCertificateStatus()">
                                    <option value="1"
                                        {{ $learning_path->certificate_status == 1 ? 'selected' : '' }}>
                                        On</option>
                                    <option value="0"
                                        {{ $learning_path->certificate_status == 0 ? 'selected' : '' }}>
                                        Off</option>
                                </select>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="common-box box-padd course-box-sec course-bg-3">
                    <span class="course-box-decor" aria-hidden="true"></span>
                    <div class="course-cont">
                        <h6>Duration</h6>
                        <div class="curl_status course_duration_display">
                            <p>{{ $learning_path->show_estimated_duration ? $estimated_duration_hour . 'hr ' . $estimated_duration_min . 'min' : 'Hidden' }}
                            </p>
                        </div>
                    </div>
                    @if (Auth::user()->hasRole('super_admin'))
                        <div class="course-r-action">
                            <div class="course-box-btn">
                                <a href="javascript:void(0);" data-bs-toggle="modal"
                                    data-bs-target="#courseDurationModal">Edit</a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>



        </div>
    </div>

    <div class="course-tabspart-section">
        <div class="tab-btn-sec tab-white-btn-sec">
            <ul class="nav nav-pills mb-3" id="course-tab-sec" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="course-details-tab" data-bs-toggle="pill"
                        data-bs-target="#course-details" type="button" role="tab"
                        aria-controls="course-details" aria-selected="true">Details</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="course-groups-tab" data-bs-toggle="pill"
                        data-bs-target="#course-groups" type="button" role="tab" aria-controls="course-groups"
                        aria-selected="false">Groups <span id="group_count">0</span></button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="course-learners-tab" data-bs-toggle="pill"
                        data-bs-target="#course-learners" type="button" role="tab"
                        aria-controls="course-learners" aria-selected="false">Learners <span
                            id="learner_count">0</span></button>
                </li>
            </ul>

        </div>
        <div class="tab-content cur-tab-list-part" id="course-tab-tabContent">

            <div class="tab-pane fade show active" id="course-details" role="tabpanel"
                aria-labelledby="course-details-tab" tabindex="0">
                <div class="common-box box-padd course-form-box">
                    <form id="courseForm" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="course-form-mb">
                                    <label class="form-label">Title <span class="text-danger">*</span></label>
                                    <input type="text"
                                        class="form-control {{ !Auth::user()->hasRole('super_admin') ? 'disabled-field' : '' }}"
                                        id="title" name="title" placeholder="Title"
                                        value="{{ $learning_path->title }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="course-form-mb">
                                    <label for="Description">Description</label>
                                    <textarea class="form-control {{ !Auth::user()->hasRole('super_admin') ? 'disabled-field' : '' }}" id="description"
                                        name="description" placeholder="Description">{{ $learning_path->description }}</textarea>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="course-form-mb">
                                    <label class="form-label">Categories </label>
                                    <div class="{{ !Auth::user()->hasRole('super_admin') ? 'disabled-field' : '' }}">
                                        <select required class="form-control select2" name="category_id[]"
                                            id="category_id" data-placeholder="Select Category" multiple>
                                            <option value="">Select Category</option>
                                            @foreach ($categories as $category)
                                                <option
                                                    value="{{ $category->id }}"{{ $learning_path->categories->contains($category->id) ? 'selected' : '' }}>{{ $category->title }} {{ category_type_suffix($category->type) }}</option>
                                            @endforeach
                                        </select>
                                        <div id="category_id_error"></div>
                                    </div>

                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="photoapi-flex">
                                    <div class="photo-gal-sec">
                                        <div class="course-form-mb mb-3 position-relative">
                                            <label for="Coverphoto">Cover Image</label>
                                            <div class="addcoverphoto-bor"
                                                style="{{ !$learning_path->cover_image_media?->image_path ? '' : 'display: none' }}">
                                                <a href="javascript:void(0);"><i class="ti ti-photo"></i> Add Cover
                                                    Photo</a>
                                            </div>

                                            <div class="add-photolist">
                                                <ul>
                                                    <li>
                                                        <a href="javascript:void(0);">
                                                            <div class="uploadOuter">
                                                                <div class="photo-text-cover"><i
                                                                        class="ti ti-upload"></i> Upload Image</div>
                                                                <span class="dragBox">
                                                                    <input type="file" ondragover="support_drag()"
                                                                        ondrop="support_drop()"
                                                                        class="SupportUploadFile" accept="image/*"
                                                                        name="cover_image2" />
                                                                </span>
                                                            </div>
                                                        </a>
                                                    </li>
                                                    <li><a href="javascript:void(0);" data-bs-toggle="modal"
                                                            data-bs-target="#imageLibraryModal"><i
                                                                class="ti ti-search"></i> Browse Cover Photos</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="editphotonav edit-profile-cls">
                                            @if ($learning_path->cover_image_media)
                                                <div class="up-photo-r showedit-photo">
                                                    <div class="file-img-prev support-conv-browser show-has-image"><img
                                                            src="{{ asset('storage/' . $learning_path->cover_image_media?->image_path) }}"
                                                            class="show-upload-images"
                                                            alt="{{ $learning_path->cover_image_media?->alt_text }}">
                                                    </div>
                                                    @if (Auth::user()->hasRole('super_admin'))
                                                        <div class="edit-imgphoto">
                                                            <a href="javascript:void(0);"><span>Edit Image</span></a>
                                                        </div>
                                                    @endif
                                                </div>
                                            @else
                                                @if (Auth::user()->hasRole('super_admin'))
                                                    <div class="up-photo-r">
                                                        <div class="file-img-prev support-conv-browser"></div>
                                                        <div class="edit-imgphoto">
                                                            <a href="javascript:void(0);"><span>Edit Image</span></a>
                                                        </div>
                                                    </div>
                                                @endif
                                            @endif


                                            {{-- <div class="up-photo-r">
                                                <div class="file-img-prev support-conv-browser"></div>
                                                <div class="edit-imgphoto">
                                                    <a href="javascript:void(0);"><span>Edit Image</span></a>
                                                </div>
                                            </div> --}}

                                            <div class="edit-photolist-show">
                                                <ul>
                                                    <li>
                                                        <a href="javascript:void(0);">
                                                            <div class="uploadOuter">
                                                                <div class="photo-text-cover"><i
                                                                        class="ti ti-upload"></i> Upload Image</div>
                                                                <span class="dragBox">
                                                                    <input type="file" ondragover="support_drag()"
                                                                        ondrop="support_drop()"
                                                                        class="LearningPathUploadFile"
                                                                        accept="image/*" name="cover_image" />
                                                                </span>
                                                            </div>
                                                        </a>
                                                    </li>
                                                    <li><a href="javascript:void(0);" data-bs-toggle="modal"
                                                            data-bs-target="#imageLibraryModal2"
                                                            id="openImageLibraryModal"><i class="ti ti-search"></i>
                                                            Upload from Content
                                                            Library</a></li>
                                                    @if ($learning_path->cover_image_media)
                                                        <li><a href="javascript:void(0);" data-bs-toggle="modal"
                                                                data-bs-target="#altmodpopup"><i
                                                                    class="ti ti-bookmarks"></i> Edit alt Tag</a></li>
                                                        <li class="removeimg"><a href="javascript:void(0);"
                                                                onclick="removeCoverImage()"><i
                                                                    class="ti ti-trash"></i>
                                                                Remove</a></li>
                                                    @endif
                                                </ul>
                                            </div>
                                        </div>
                                        <div id="cover_image_error"></div>
                                    </div>

                                    {{-- <div class="course-form-mb apicont-sec">
                                        <label for="api">Version</label>
                                        <div class="apicont">
                                            <span>{{ Str::title(str_replace('_', ' ', $learning_path->scorm_version)) }}
                                            </span>
                                        </div>
                                    </div> --}}

                                </div>

                            </div>

                             @if (Auth::user()->hasRole('super_admin'))
                                <div class="col-sm-12">
                                    <div class="form-btn btn-top-border">
                                        {{-- <a href="" class="bntsize table-sm-btn big-btn redbg">Cancel</a> --}}
                                        <button type="button" class="bntsize table-sm-btn big-btn bluebg" onclick="updateLearningPath()">Save</button>
                                    </div>
                                </div>
                            @endif

                        </div>
                    </form>


                </div>

                <div class="common-wrap-box">
                    <div class="d-flex justify-content-end mb-3">
                        @can('add course')
                            <!-- <a href="javascript:void(0);" class="btn btn-primary" data-bs-toggle="modal"
                                data-bs-target="#add_course_model" id="openImageLibraryModal">
                                <i class="ti ti-plus"></i> Add course</a> -->
                            <a href="javascript:void(0);" id="add_course_2" class="btn btn-primary table-sm-btn big-btn bluebg" data-bs-toggle="modal"
                                data-bs-target="#add_course_model_2" id="openImageLibraryModal">
                                <i class="ti ti-plus"></i> Add course</a> 
                        @endcan
                    </div>
                    <div class="commontable tablesection invoice-table table-responsive oddeven-table camp-tab-dark-color">

                        <table class="table" id="course">
                            <thead>
                                <tr>
                                    <th></th>
                                    <th>Courses Title</th>
                                    <th>Status</th> 
                                    <th>Due Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>



            <div class="tab-pane fade" id="course-groups" role="tabpanel" aria-labelledby="course-groups-tab"
                tabindex="0">

                <div class="messageler groupmessageler" id="noGroupsDiv" style="display: none;">
                    <div class="no-img-mess"><img src="{{ asset(Config::get('custom.no_data_image')) }}"
                            alt="">
                    </div>
                    <div class="message-text">Please Select Your Enroll Groups</div>
                    <div class="cur-tabbtn"><a href="javascript:void(0);" class="table-sm-btn big-btn bluebg"
                            data-bs-toggle="modal" data-bs-target="#enrollGModal">Enroll Groups</a></div>
                </div>

                <div class="course-table-group common-wrap-box">
                    <div class="cur-tabbtn"><a href="javascript:void(0);" class="table-sm-btn big-btn bluebg"
                            data-bs-toggle="modal" data-bs-target="#enrollGModal">Enroll Groups</a></div>
                    <div class="commontable tablesection invoice-table  oddeven-table camp-tab-dark-color">
                        <table class="table" id="group_activity_table">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Learners</th>
                                    {{-- <th>Status</th> --}}
                                    <th>Actions</th>

                                </tr>
                            </thead>
                            <tbody>


                            </tbody>


                        </table>
                    </div>
                </div>


            </div>



            <div class="tab-pane fade" id="course-learners" role="tabpanel" aria-labelledby="course-learners-tab"
                tabindex="0">

                <div class="messageler groupmessageler" id="noLearnersDiv" style="display: none;">
                    <div class="no-img-mess"><img src="{{ asset(Config::get('custom.no_data_image')) }}"
                            alt="">
                    </div>
                    <div class="message-text">Please Select Your Enroll Learner</div>
                    <div class="cur-tabbtn"><a href="javascript:void(0);" class="table-sm-btn big-btn bluebg"
                            data-bs-toggle="modal" data-bs-target="#enrollLModal">Enroll Learners</a></div>
                </div>


                <div class="course-table-enroll common-wrap-box">
                    <div class="cur-tabbtn"><a href="javascript:void(0);" class="table-sm-btn big-btn bluebg"
                            data-bs-toggle="modal" data-bs-target="#enrollLModal">Enroll Learners</a></div>
                    <div class="commontable tablesection invoice-table  oddeven-table camp-tab-dark-color">
                        <table class="table" id="learners_activity_table">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    {{-- <th>Status</th> --}}
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>

                            </tbody>
                        </table>
                    </div>
                </div>

            </div>



        </div>

    </div>

</div>




@include('media.media_model')

<div class="modal fade leader-det-popup" id="add_course_model" tabindex="-1" data-bs-backdrop="static"
    data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div class="mod-hed-flex">
                    <div class="mod-title-logo"><img
                            src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}"
                            alt="">
                    </div>
                    <div class="modal-main-title">
                        <h5 class="modal-title" id="modalTitle">Add Courses</h5>
                        <span>Select the courses you'd like to add to this learning path.</span>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    onclick="$('#learner-search').val('').trigger('input');"></button>
            </div>

            <div class="modal-body">
                <input type="hidden" name="user_id">
                <div class="form-padd box-min-height">
                    <div class="mb-0">
                        <div class="mb-3 searchlistpro">
                            <label class="form-label">Select Course:</label>
                            <div class="searchlist">
                                <input type="text" name="course_ids" id="course-search" class="form-control"
                                    placeholder="Enter Course title" autocomplete="off">
                                <input type="text" value="" class="searchicon-input">
                            </div>
                            <div class="boxlist-border li_suggestion">
                                <ul id="course_list">
                                    <li class="loading_learner" id="loading_path_course" style="display: none;">
                                        <img src="{{ asset('images/li_loader.gif') }}">
                                    </li>
                                </ul>
                                <div id="error-add_course" class="text-danger small"></div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <div class="box-btn-padd">
                    <button type="button" class="bntsize table-sm-btn big-btn redbg" data-bs-dismiss="modal"
                        onclick="$('#course-search').val('').trigger('input');">Cancel</button>
                    <button type="submit" class="bntsize table-sm-btn big-btn blackbg" id="submitBtn"
                        onclick="add_course_learning_path()">Add</button>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- New Course Modal -->
<div class="modal fade leader-det-popup" id="add_course_model_2" tabindex="-1" data-bs-backdrop="static"
    data-bs-keyboard="false">
    <!-- <div class="modal-dialog modal-dialog-scrollable"> -->
    <div class="modal-dialog modal-dialog-centered learning-path">
        <div class="modal-content">
            <div class="modal-header">
                <div class="mod-hed-flex">
                    <div class="mod-title-logo"><img
                            src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}"
                            alt="">
                    </div>
                    <div class="modal-main-title">
                        <h5 class="modal-title" id="modalTitle">Add Courses</h5>
                        <span>Select the courses you'd like to add to this learning path.</span>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    onclick="$('#learner-search').val('').trigger('input');"></button>
            </div>

            <div class="modal-body">
                <input type="hidden" name="user_id">
                <!-- <div class="form-padd box-min-height"> -->
                    <!-- <div class="mb-0"> -->
                        <div class="searchlistpro">
                            <label class="form-label">Select Course:</label>
                            <!-- <div class="boxlist-border li_suggestion"> -->
                                <!-- New Selection -->
                                <div class="search-panel">
                                    <div id="panel-pub">
                                        <div class="search-result">
                                            <div class="row">
                                                <div class="col-lg-6 position-relative left-list" id="left-list">

                                                    <div class="form-setting form-search">
                                                        <i class="ti ti-search"></i>
                                                        <input type="text" class="form-control form-control-small"
                                                            name="Training Title" id="left_search_pub"
                                                            placeholder="Search Courses">
                                                        <div class="like-tooltip ms-2">
                                                            <i class="ti ti-info-square-rounded"></i>
                                                            <div class="note-box"><strong>Note: </strong>Search the
                                                                courses you'd like to add to this learning path</div>
                                                        </div>
                                                    </div>
                                                    <div class="add_all_btn">
                                                        <button type="button" class="table-sm-btn bluebg"
                                                            id="addAllBtn">ADD ALL
                                                        </button>
                                                    </div>
                                                    <div id="left-list-loader"
                                                        class="loader-overlay add-remove-loader"
                                                        style="display: none;">
                                                        <div class="spinner-border text-primary" role="status"></div>
                                                    </div>
                                                    <div class="card-cls">
                                                        @if($courses->isNotEmpty())
                                                        @foreach ($courses as $course)
                                                            <div class="card" data-id="{{ $course->id }}">
                                                                <div class="card-img">
                                                                    <img class="ler-fav-main-img"
                                                                        src="{{ $course->cover_image_path ? $course->cover_image_path : asset(Config::get('custom.no_data_image')) }}"
                                                                        alt="">
                                                                </div>
                                                                <div class="card-body p-0">
                                                                    <h5 class="card-title">{{ $course->title }}</h5>
                                                                    </p>
                                                                </div>
                                                                <div class="check-box">
                                                                    <input type="checkbox"
                                                                        class="form-check-input add-to-right"
                                                                        name="" id=""
                                                                        data-id="{{ $course->id }}"
                                                                        data-name="{{ $course->title }}"
                                                                        data-img="{{ $course->cover_image_path ? $course->cover_image_path : asset(Config::get('custom.no_data_image')) }}">
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="col-lg-6 position-relative right-list" id="right-list">
                                                    <div class="form-setting form-search">
                                                        <i class="ti ti-search"></i>
                                                        <input type="text" class="form-control form-control-small"
                                                            name="Training Title" id="right_search_pub"
                                                            placeholder="Search Courses">
                                                        <div class="like-tooltip ms-2">
                                                            <i class="ti ti-info-square-rounded"></i>
                                                            <div class="note-box"><strong>Note: </strong>Search the
                                                                courses you'd like to remove from this learning path.</div>
                                                        </div>
                                                    </div>
                                                    <div class="remove_all_btn">
                                                        <button type="button" id="removeAllBtn"
                                                            class="table-sm-btn redbg">REMOVE ALL</button>
                                                    </div>
                                                    <div id="right-list-loader"
                                                        class="loader-overlay add-remove-loader"
                                                        style="display: none;">
                                                        <div class="spinner-border text-primary" role="status"></div>
                                                    </div>

                                                    <div class="card-cls">

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- End New Selection -->
                                <!-- <ul id="course_list">
                                    <li class="loading_learner" id="loading_path_course" style="display: none;">
                                        <img src="{{ asset('images/li_loader.gif') }}">
                                    </li>

                                </ul> -->
                              
                            <!-- </div> -->
                        </div>
                    <!-- </div> -->
                <!-- </div> -->
            </div>
            <div class="modal-footer">
                <div id="error-add-course" class="text-danger small"></div>
                <button type="button" class="bntsize table-sm-btn big-btn blackbg" id="removeAllBtn" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="bntsize table-sm-btn big-btn redbg" id="submitBtn" onclick="add_course_learning_path()">Add</button>
            </div>

        </div>
    </div>
</div>
<!-- End -->

<div class="modal fade alt-popup-modal" id="altmodpopup" data-bs-backdrop="static" data-bs-keyboard="false"
    tabindex="-1" aria-labelledby="altlabeltitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <form id="altTextForm">
            <div class="modal-header">
                <h5 class="modal-title" id="altlabeltitle">Image alt Tag</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alt-form">
                        <div class="mb-4">
                            <label for="altinput">This text will be used to help improve accessibility</label>
                            <input type="text" class="form-control" id="altinput" placeholder="Add some text"
                                aria-describedby="altmessage"
                                value="{{ $learning_path->cover_image_media?->alt_text }}">
                            <div id="altmessage" class="form-text">Use quotation marks to set alt tag to null (i.e.
                                alt="")</div>
                        </div>

                </div>
            </div>
                        <div class="modal-footer">
                            <button type="button" class="bntsize table-sm-btn big-btn redbg"
                                data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="bntsize table-sm-btn big-btn blackbg">Done</button>

                        </div>
                    </form>

        </div>
    </div>
</div>

<div class="modal fade course-duration-popup" id="courseDurationModal" data-bs-backdrop="static"
    data-bs-keyboard="false" tabindex="-1" aria-labelledby="courseDurationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <div class="mod-hed-flex">
                    <div class="mod-title-logo"><img
                            src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}"
                            alt="">
                    </div>
                    <div class="modal-main-title">
                        <h5 class="modal-title" id="adminModalLabel">Learning Path duration</h5>
                        <span>Set Learning Path duration.</span>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="cour-flex">
                    <div class="cour-dur-cont">
                        <h6>Learning Path duration</h6>
                        <p><em>Show estimated course duration to the learner</em></p>
                    </div>
                    <div class="cur-dur-switchbtn">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="flexSwitchCheckChecked"
                                {{ $learning_path->show_estimated_duration ? 'checked' : '' }}
                                onChange="$('.cur-hr-min').toggle(this.checked);">
                        </div>
                    </div>
                </div>
                <div class="cur-hr-min"
                    style="{{ $learning_path->show_estimated_duration ? 'disply:block' : 'display:none' }}">

                    <div class="d-flex flex-column">
                        <div>
                            <input type="text" placeholder="99" id="course_duration_hour"
                                value="{{ $estimated_duration_hour }}" maxlength="3"
                                oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 3);">
                            <span>hr</span>
                        </div>
                        <div id="error-hour" class="text-danger small"></div>
                    </div>
                    <div class="d-flex flex-column">
                        <div>
                            <input type="text" placeholder="59" id="course_duration_min"
                                value="{{ $estimated_duration_min }}" maxlength="2"
                                oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 2);">
                            <span>min</span>
                        </div>
                        <div id="error-min" class="text-danger small"></div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="bntsize table-sm-btn big-btn blackbg" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="bntsize table-sm-btn big-btn bluebg" onclick="saveLearningPathDuration()">Save</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade course-duration-popup popup_due_date" id="courseDueDateModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="courseDueDateModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="courseDueDateModalLabel">Coures For Learning Path</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="cour-flex">
                    <div class="cour-dur-cont">
                        <h6>Course due date</h6>
                        {{-- <p><em>Show estimated course duration to the learner</em></p> --}}
                    </div>
                    <div class=" new-due-action">
                        <div class="course-select-box">
                            <select class="form-control select2 due-date-select" onchange="changeDueType()">
                                <option value="0">None</option>
                                <option value="day">Days</option>
                                <option value="date">Date</option>
                            </select>
                        </div>
                        <div class="new-due-apply">

                            <input type="hidden" id="course_id" value="">
                            <div class="cur-group-lear">
                                <div class="date-day-input due_date_no" style="{{ 'display: none;' }}">
                                    None
                                </div>

                                <div class="date-day-input due_date" style="{{ 'display: none;' }}">
                                    <input class="input-date form-control" type="text" placeholder="DD/MM/YY"
                                        id="datepicker" value="">
                                </div>

                                <div class="date-day-input due_day" style="{{ 'display: none;' }}">
                                    <input class="input-day form-control" type="number" placeholder=""
                                        value="{{ '' }}">
                                </div>
                                <div id="error-due-date" class="text-danger small error-due-date"></div>

                            </div>

                            {{-- <button type="button" id="apply"
                                class="btn btn-outline-warning btn-sm table-sm-btn blackbg"
                                onclick="changeDueDate()">Apply</button> --}}
                        </div>
                    </div>
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="bntsize table-sm-btn big-btn blackbg"
                    data-bs-dismiss="modal">Cancel</button>
                <button type="button" id="apply" class="bntsize table-sm-btn big-btn redbg"
                    onclick="changeDueDate()">Apply</button>
            </div>
        </div>
    </div>
</div>



<!--  Model for search group -->
<div class="modal fade enroll-g-popup" id="enrollGModal" data-bs-backdrop="static" data-bs-keyboard="false"
    tabindex="-1" aria-labelledby="enrollGModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div class="mod-hed-flex">
                    <div class="mod-title-logo"><img
                            src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}"
                            alt="">
                    </div>
                    <div class="modal-main-title">
                        <h5 class="modal-title" id="modalTitle">Enroll Group</h5>
                        <span>Select the groups you'd like to enroll in this learning path.</span>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    onclick="$('#group-search').val('').trigger('input');"></button>
            </div>
            <div class="modal-body">
                <div class="box-min-height">
                    <div class="mb-0">
                        <div class="searchlistpro">
                            <div class="searchlist">
                                <input type="text" name="" id="group-search" class="form-control"
                                    placeholder="Enter Group name" required>
                                <input type="text" value="" class="searchicon-input">
                            </div>
                            <div class="boxlist-border li_suggestion">

                                <ul id="group_list">
                                    <li class="loading_learner" id="loading_group" style="display: none;">
                                        <img src="{{ asset('images/li_loader.gif') }}">
                                    </li>
                                    <div class="searchimg">
                                        <li>
                                            <div class="text-center w-100 p-2"><img
                                                    src="{{ asset(Config::get('custom.no_data_image')) }}"></div>No
                                            group found.
                                        </li>
                                    </div>
                                </ul>
                                <div id="error-enroll_group" class="text-danger small"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="bntsize table-sm-btn big-btn blackbg" data-bs-dismiss="modal" onclick="$('#group-search').val('').trigger('input');">Cancel</button>
                <button type="submit" class="bntsize table-sm-btn big-btn redbg" onclick="enroll_learner(1)">Enroll Groups</button>
            </div>
        </div>
    </div>
</div>

<!--  Model for search learner -->
<div class="modal fade leader-det-popup" id="enrollLModal" tabindex="-1" data-bs-backdrop="static"
    data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div class="mod-hed-flex">
                    <div class="mod-title-logo"><img
                            src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}"
                            alt="">
                    </div>
                    <div class="modal-main-title">
                        <h5 class="modal-title" id="modalTitle">Enroll Learners</h5>
                        <span>Select the learners you'd like to enroll in this learning path.</span>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <input type="hidden" name="user_id">
                <div class="box-min-height">
                    <div class="mb-0">
                        <div class="searchlistpro">
                            <div class="searchlist">
                                <input type="text" name="first_name" id="learner-search" class="form-control"
                                    placeholder="Enter Learner name" required autocomplete="off">
                                <input type="text" value="" class="searchicon-input">
                            </div>
                            <div class="boxlist-border li_suggestion">
                                <div id="enroll_learner_loading_wrap" class="text-center py-3" style="display: none;">
                                    <img src="{{ asset('images/li_loader.gif') }}" alt="" width="24" height="24">
                                </div>
                                <ul id="learner_list">
                                    <div class="searchimg enroll-learner-empty">
                                        <li>
                                            <div class="text-center w-100 p-2">
                                                <img src="{{ asset(Config::get('custom.no_data_image')) }}" alt="">
                                            </div>
                                            <div class="text-center w-100 p-2 message-text">No learner found.</div>
                                        </li>
                                    </div>
                                </ul>
                                <div id="error-enroll_learner" class="text-danger small"></div>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- <div class="form-padd">
                    <h6>Enroll learners in this course</h6>
                    <div class="messageler">
                        <div class="no-img-mess"><img src="{{ asset('images/no-image-logo.png') }}" alt="">
                        </div>
                        <div class="message-text">Please Select Your Learners</div>
                    </div>
                    <div class="listingbox-detail">
                        <div class="listbox-det">
                            <div class="ser-list-flex-block">
                                <div class="ser-list-img"><img src="{{ asset('images/avatar.png') }}"
                                        alt="">
                                </div>
                                <div class="ser-list-info-title">
                                    <h6>Learner +8</h6>
                                    <p>chauhansunilb+8@gmail.com</p>
                                </div>
                            </div>
                            <div class="addlisticon"><a href="javascript:void(0);"><i class="ti ti-trash"></i></a>
                            </div>
                        </div>
                        <div class="listbox-det">
                            <div class="ser-list-flex-block">
                                <div class="ser-list-img"><img src="{{ asset('images/avatar.png') }}"
                                        alt="">
                                </div>
                                <div class="ser-list-info-title">
                                    <h6>Learner +8</h6>
                                    <p>chauhansunilb+8@gmail.com</p>
                                </div>
                            </div>
                            <div class="addlisticon"><a href="javascript:void(0);"><i class="ti ti-trash"></i></a>
                            </div>
                        </div>
                        <div class="listbox-det">
                            <div class="ser-list-flex-block">
                                <div class="ser-list-img"><img src="{{ asset('images/avatar.png') }}"
                                        alt="">
                                </div>
                                <div class="ser-list-info-title">
                                    <h6>Learner +8</h6>
                                    <p>chauhansunilb+8@gmail.com</p>
                                </div>
                            </div>
                            <div class="addlisticon"><a href="javascript:void(0);"><i class="ti ti-trash"></i></a>
                            </div>
                        </div>
                    </div>
                </div> --}}
            </div>
            <div class="modal-footer">
                <button type="button" class="bntsize table-sm-btn big-btn blackbg" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="bntsize table-sm-btn big-btn redbg" id="submitBtn" onclick="enroll_learner()">Enroll Learner</button>
            </div>

        </div>
    </div>
</div>


@endsection
@section('script')
<script src="https://cdn.datatables.net/rowreorder/1.5.0/js/dataTables.rowReorder.js"></script>
<script src="https://cdn.datatables.net/rowreorder/1.5.0/js/rowReorder.dataTables.js"></script>
<script>
    $(document).ready(function() {
        $('#courseDueDateModal').on('shown.bs.modal', function() {
            $('#datepicker').datepicker({
                autoclose: true,
                dateFormat: 'dd/mm/yy',
                todayHighlight: false,
                container: '#courseDueDateModal'
            });
        });
    });

    function changeDueDate() {
        let course_id = $('#course_id').val();
        let value = $('.due-date-select').val();
        if (value == 0) {
            due_value = 'none';
            // $('course_due').hide();
        } else if (value === 'date') {
            due_value = $('.input-date').val();
        } else if (value === 'day') {
            due_value = $('.input-day').val();
        }

        // Optional: Capture selected input value (if needed)
        let selectedDate = $('.input-date').val();
        let selectedDay = $('.input-day').val();
        $('#error-due-date').text(''); // Clear previous errors
        // if (due_value) {

        // AJAX Call
        $.ajax({
            url: '{{ route('course.change-dueDate', ':id') }}'.replace(':id',
                course_id), // ? Replace this with your actual route
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                type: value,
                date: selectedDate,
                day: selectedDay,
                is_learning_path: true, // Indicate this is for a learning path
                learning_path_id: '{{ $learning_path->id }}',
            },
            success: function(response) {
                show_success(response.message);
                $('#courseDueDateModal').modal('hide');
                $('#datepicker').datepicker('destroy');
                course_table.ajax.reload(null, false); // Reload without resetting pagination
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    console.log('Validation Errors:', errors);
                    // Display errors (optional)
                    if (errors.type) {
                        $('#error-due-date').text(errors.type[0]);
                        // alert(errors.type[0]); // Example of displaying error for 'type'
                    }
                    if (errors.date) {
                        $('#error-due-date').text(errors.date[0]);
                        // alert(errors.date[0]); // Example of displaying error for 'date'
                    }
                    if (errors.day) {
                        $('#error-due-date').text(errors.day[0]);
                        // alert(errors.day[0]); // Example of displaying error for 'day'
                    }
                } else {
                    console.error('AJAX error:', xhr.responseText);
                }
            }
        });
        // }
    }

    function changeDueType() {
        let value = $('.due-date-select').val();

        // Hide all first
        $('.due_date_no').hide();
        $('.due_date').hide();
        $('.due_day').hide();
        $('#apply').hide();
        $('#error-due-date').text('');
        // Show based on value
        var due_value = '';
        if (value == 0) {
            $('.course_due').html('');
            // $('.due_date_no').show().focus();
            $('#apply').show();
            // changeDueDate();
        } else if (value === 'date') {
            $('.due_date').show();
            $('#apply').show();
            due_value = $('.input-date').val();
            setTimeout(() => {
                $('.input-date').focus();
                // $('#datepicker').datepicker({
                //     dateFormat: 'dd/mm/yy',
                //     minDate: 0
                // });

            }, 100);
        } else if (value === 'day') {
            $('.due_day').show();
            $('#apply').show();
            due_value = $('.input-day').val();
            setTimeout(() => {

                $('.input-day').focus();
            }, 100);
        }


    }

    function setDueDateModalData(course_id, due_type, due_date, due_in_days, title) {
        $('#course_id').val(course_id);
        $('.due-date-select').val(due_type || 0);
        $('.input-date').val(due_date);
        $('.input-day').val(due_in_days);
        $('#courseDueDateModalLabel').html(title);
        $('#error-due-date').text('');

        // Store date parts if available
        let defaultDate = null;
        if (due_date) {
            const parts = due_date.split('-');
            defaultDate = new Date(parts[0], parts[1] - 1, parts[2]); // JS months are 0-based
        }

        // Show the modal first
        $('#courseDueDateModal').modal('show');

        // Initialize the datepicker *after* modal is fully visible
        $('#courseDueDateModal').off('shown.bs.modal').on('shown.bs.modal', function() {
            $('#datepicker').datepicker('destroy'); // Prevent duplicates

            $('#datepicker').datepicker({
                autoclose: true,
                dateFormat: 'dd/mm/yy',
                todayHighlight: false,
                minDate: 0,
                container: '#courseDueDateModal'
            });

            if (defaultDate) {
                $('#datepicker').datepicker('setDate', defaultDate);
            }

            changeDueType(); // Call after datepicker is ready if needed
        });
    }

    function copyText() {
        const text = document.getElementById("copyText").value;

        const temp = document.createElement("input");
        temp.value = text;
        document.body.appendChild(temp);
        temp.select();
        document.execCommand("copy");
        document.body.removeChild(temp);

        show_success("Copied to clipboard!");
    }



    let group_detail = $('#group_activity_table').DataTable({
        responsive: true,
        processing: true,
        "pageLength": '{{ Config::get('custom.pagination_limit') }}',
        "dom": 'frtip', // Removed 'l' to hide "Show entries"
        "language": {
            "paginate": {
                "previous": '<i class="ti ti-chevron-left"></i>', // Custom Previous Button
                "next": '<i class="ti ti-chevron-right"></i>' // Custom Next Button
            }
        },
        ajax: {
            url: "{{ route('course.getEnrolledGroup', ['id' => $learning_path->id, 'type' => 'learning_path']) }}",
            data: function(d) {
                d.group_ids = $('select[name="filter_group[]"]')
                    .val(); // Pass selected group IDs as a parameter
            }
        },
        columns: [{
                data: 'group.name',
                name: 'group.name',
                searchable: true
            },
            {
                data: 'learners_count',
                name: 'learners_count',
                searchable: true
            },

            // {
            // data: 'status',
            // name: 'status',
            // searchable: true
            // },
            {
                data: 'action',
                name: 'action',
                orderable: false,
                searchable: false
            },

        ],
        drawCallback: function(settings) {
            let api = this.api();
            if (api.rows({
                    page: 'current'
                }).data().length === 0) {
                $('#noGroupsDiv').show();
                $('.course-table-group').hide();
            } else {
                $('#noGroupsDiv').hide();
                $('.course-table-group').show();
            }
        }
    });

    let learner_detail = $('#learners_activity_table').DataTable({
        responsive: true,
        processing: true,
        serverSide: true,
        "pageLength": '{{ Config::get('custom.pagination_limit') }}',
        "dom": 'frtip', // Removed 'l' to hide "Show entries"
        "language": {
            "paginate": {
                "previous": '<i class="ti ti-chevron-left"></i>', // Custom Previous Button
                "next": '<i class="ti ti-chevron-right"></i>' // Custom Next Button
            }
        },
        ajax: {
            url: "{{ route('course.getEnrolledLearner', ['id' => $learning_path->id, 'type' => 'learning_path']) }}",
            data: function(d) {
                d.group_ids = $('select[name="filter_group[]"]')
                    .val(); // Pass selected group IDs as a parameter
            }
        },
        columns: [{
                data: 'user.name',
                name: 'user.name',
                searchable: true,
                orderable: true
            },
            {
                data: 'user.email',
                name: 'user.email',
                searchable: true,
                orderable: true
            },
            {
                data: 'action',
                name: 'action',
                searchable: false,
                orderable: false
            },


        ],
        drawCallback: function(settings) {
            let api = this.api();
            if (api.rows({
                    page: 'current'
                }).data().length === 0) {
                $('#noLearnersDiv').show();
                $('.course-table-enroll').hide();
            } else {
                $('#noLearnersDiv').hide();
                $('.course-table-enroll').show();
            }
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        }
    });

    var course_table = $('#course').DataTable({
        "pageLength": '{{ Config::get('custom.pagination_limit') }}',
        //"searching": false, // Hide search box
        responsive: true,
        "dom": 'frtip', // Removed 'l' to hide "Show entries"
        processing: true,
        serverSide: true,
        rowReorder: {
            dataSrc: 'sequence', // Use 'sequence' for reordering
            // editor: editor
            enable: {{ auth()->user()->hasrole('super_admin') ? 'true' : 'false' }}
        },
        ajax: {
            url: "{{ route('learning-path.courses', ['learning_path' => $learning_path->id]) }}",
            data: function(d) {
                d.exclude_deleted = true; // Add your parameter here
            }
        },
        columns: [{
                data: 'icon',
                name: 'icon',
                searchable: false,
                orderable: false,
                visible: {{ auth()->user()->hasrole('super_admin') ? 'true' : 'false' }}
            }, {
                data: 'title',
                name: 'title',
                searchable: true
            },
            {
                data: 'status',
                name: 'status',
                orderable: false,
                searchable: false
            },
            {
                data: 'due_on',
                name: 'due_on',
                searchable: false
            },
            {
                data: 'action',
                name: 'action',
                orderable: false,
                searchable: false
            },
        ],

    });

    course_table.on('row-reorder', function(e, diff, edit) {
        if (diff.length) {
            let updateData = [];

            diff.forEach(function(change) {
                let rowData = course_table.row(change.node).data();
                console.log(rowData);
                updateData.push({
                    course_id: rowData.course_id,
                    sequence: rowData.sequence,
                    new_sequence: change.newData
                });
            });

            //Send to server via AJAX
            $.ajax({
                url: '{{ route('learning-path.course.reorder') }}',
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    order: updateData
                },
                success: function(response) {
                    console.log('Reordering saved!');
                    course_table.ajax.reload(null, false); // Reload without resetting pagination
                },
                error: function(xhr) {
                    alert('Reordering failed. Please try again.');
                }
            });
        }
    });


    function changeStatus() {
        var learning_path_id = '{{ $learning_path->id }}';
        var $button = $(this);

        $.post('{{ route('learning-path.change-status', $learning_path->id) }}', {
            _token: '{{ csrf_token() }}'
        }, function(response) {
            show_success(response.message);
        });

        // Update button text or style
        // const statusHtml = response.status
        // ? '<div class="table-sm-btn round-border-btn greenbg"> Active </div>'
        // : '<div class="table-sm-btn round-border-btn redbg"> Deactive </div>';

        // $button.html(statusHtml);
        // });
    }

    function saveLearningPathDuration() {
        const showDuration = $('#flexSwitchCheckChecked').is(':checked');
        const hour = $('#course_duration_hour').val().trim();
        const min = $('#course_duration_min').val().trim();
        isValid = true;
        $('#error-hour, #error-min').text(''); // Clear previous errors

        if (!hour) {
            $('#error-hour').text('Hour is required');
            isValid = false;
        } else if (isNaN(hour)) {
            $('#error-hour').text('Hour must be valid');
            isValid = false;
        }

        if (!min) {
            $('#error-min').text('Minute is required');
            isValid = false;
        } else if (isNaN(min)) {
            $('#error-min').text('Minute must be valid');
            isValid = false;
        }

        if (!isValid) return false; // Stop if invalid
        $.post('{{ route('learning-path.change-duration', $learning_path->id) }}', {
            _token: '{{ csrf_token() }}',
            hour: hour,
            min: min,
            show_estimated_duration: (showDuration ? 1 : 0)
        }, function(response) {
            show_success(response.message);
            $('#courseDurationModal').modal('hide');
            $('.course_duration_display').text(showDuration ? (hour + 'hr ' + min + 'min') : 'Hidden');
        });
    }


    $('#group-search').on('input', function() {
        const searchVal = $(this).val();
        $('#error-enroll_group').text('');
        $('#loading_group').show();
        $.ajax({
            url: '{{ route('groups.search') }}',
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                search: searchVal,
                type: 'learning_path',
                learning_path_id: '{{ $learning_path->id }}'
            },
            success: function(groups) {
                let html = ``;

                if (groups.length > 0) {
                    groups.forEach(group => {
                        html += `
                            <li class="searchitemlist">
                                <label class="ser-list-flex-block" for="group-check-${group.id}">

                                    <div class="ser-list-info-title">
                                        <h6>${group.name}</h6>
                                        <p>Learners : ${group.learners_count}</p>
                                    </div>
                                </label>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="${group.id}" id="group-check-${group.id}"
                                        name="enroll_group_id[]">
                                </div>
                            </li>`;
                    });
                } else {
                    html +=
                        `<div class="searchimg"><li><div class="text-center w-100 p-2"><img src="` +
                        url + placeholder_image + `"></div>No groups found.</li></div>`;
                }
                setTimeout(() => {
                    $('#loading_group').hide();
                    $('#group_list').html(html);
                }, 200);
            },
            error: function(err) {
                console.error('Error fetching groups:', err);
            }
        });
    });



    $("#course-search").on("input", function() {
        var searchVal = $(this).val().toLowerCase();
        $('#loading_path_course').show();
        $.ajax({
            url: '{{ route('courses.search') }}',
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                search: searchVal,
                learning_path_id: '{{ $learning_path->id }}'
            },
            success: function(courses) {
                let html = ``;

                if (courses.length > 0) {
                    courses.forEach(course => {
                        html += `<li class="searchitemlist">
                                            <label class="ser-list-flex-block"  for="group-check-${course.id}">
                                                <div class="ser-list-img"><img src="${course.cover_image_path}"
                                                        alt=""></div>
                                                <div class="ser-list-info-title">
                                                    <h6>${course.title}</h6>
                                                </div>
                                            </label>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" value="${course.id}" id="group-check-${course.id}" name="course_ids[]">
                                            </div>
                                        </li>`;
                    });
                } else {
                    html +=
                        `<div class="searchimg"><li><div class="text-center w-100 p-2"><img src="` +
                        url + placeholder_image + `"></div>No course found.</li></div>`;
                }

                setTimeout(() => {
                    $('#loading_path_course').hide();
                    $('#course_list').html(html);
                }, 300);
            },
            error: function(err) {
                console.error('Error fetching course:', err);
            }
        });
        // $(".boxlist-border ul li").filter(function() {
        //     $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
        // });
    });

    function removeCoverImage() {

        Swal.fire({
            title: "Are you sure?",
            text: "You want to remove this Cover Image? Once removed, it cannot be recovered.",
            icon: 'warning', // Set the icon to warning
            showCancelButton: true, // Display a cancel button
            confirmButtonText: 'Delete', // Text for the confirm button
            customClass: {
                popup: 'my-custom-popup cust-pop-mess', // Custom class for the popup
                title: 'my-custom-title', // Custom class for the title
                confirmButton: 'btn btn-primary table-sm-btn big-btn redbg', // Custom class for the confirm button
                cancelButton: 'btn btn-secondary table-sm-btn big-btn blackbg', // Custom class for the cancel button
                icon: 'my-custom-icon swal2-warning'
            }

        }).then((result) => {
            if (result.isConfirmed) {

                $.ajax({
                    url: '{{ route('learning-path.removeCoverImage', $learning_path->id) }}', // URL for delete route
                    type: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}', // CSRF Token
                    },
                    success: function(response) {
                        show_success(response.message);
                        // Optionally, update the UI (like removing the image element from the page)
                        $('.show-upload-images')
                            .remove(); // Replace with the actual element that holds the image
                        $('.addcoverphoto-bor').show();
                        $('.edit-photolist-show').slideToggle(300);

                    },
                    error: function(xhr) {
                        // console.error('Error deleting cover image:', xhr.responseJSON.message);
                        show_error('Error deleting cover image.');
                    }
                });
            }

        });
    }

    function enroll_group() {

        let selectedIds = [];
        $('input[name="enroll_group_id[]"]:checked').each(function() {
            selectedIds.push($(this).val());
        });
        $('#error-enroll_group').text('');
        $.ajax({
            url: '{{ route('learner.store_via_group') }}', // Your route
            method: 'POST',
            data: {
                enroll_group_id: selectedIds,
                course_id: '{{ $learning_path->id }}',
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    show_success(response.message); // Show success message
                } else {
                    show_error(response.message); // Show error message
                }
                $('#enrollGModal').modal('hide');
                group_detail.ajax.reload();
            },
            error: function(xhr) {
                let errors = xhr.responseJSON.errors;
                if (errors.enroll_group_id) {
                    $('#error-enroll_group').text(errors.enroll_group_id[0]);
                    // alert(errors.type[0]); // Example of displaying error for 'type'
                }
            }
        });
    }


    function enroll_learner(is_group = false) {

        let selectedIds = [];
        if (is_group) {

            $('input[name="enroll_group_id[]"]:checked').each(function() {
                selectedIds.push($(this).val());
            });
        } else {
            selectedIds = window.getEnrollSelectedLearnerIds ? window.getEnrollSelectedLearnerIds() : [];
        }

        $('#error-enroll_learner').text('');
        $.ajax({
            url: "{{ route('learning-path.enroll.learner') }}", // Replace with your store route
            type: "POST",
            data: {
                is_group: is_group,
                enroll_group_id: selectedIds,
                learner_id: selectedIds,
                learning_path_id: '{{ $learning_path->id }}',
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                show_success(response.message);
                if (!is_group && window.resetEnrollLearnerModal) {
                    window.resetEnrollLearnerModal();
                }
                $('#enrollLModal').modal('hide');
                $('#enrollGModal').modal('hide');
                group_detail.ajax.reload();
                learner_detail.ajax.reload();
            },
            error: function(xhr) {
                let errors = xhr.responseJSON.errors;
                if (errors.enroll_group_id) {
                    $('#error-enroll_group').text(errors.enroll_group_id[0]);
                    // alert(errors.type[0]); // Example of displaying error for 'type'
                }
                if (errors.learner_id) {
                    $('#error-enroll_learner').text(errors.learner_id[0]);
                    // alert(errors.type[0]); // Example of displaying error for 'type'
                }
            }
        });


    }

    let selectedcourses = [];
    let learning_path_courses = [];
    function add_course_learning_path() {

        let selectedIds = [];
        // $('input[name="course_ids[]"]:checked').each(function() {
        //     selectedIds.push($(this).val());
        // });
        selectedIds = selectedcourses.map(item => item.id);
        if(selectedIds.length == 0){
            $('#error-add-course').text('Please select at least one course.');
            return;
        }
        $('#error-add-course').text('');
        $.ajax({
            url: "{{ route('learning-path.course.add') }}", // Replace with your store route
            type: "POST",
            data: {
                course_ids: selectedIds,
                learning_path_id: '{{ $learning_path->id }}',
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                show_success(response.message); // Show success message
                $('#add_course_model').modal('hide'); // Close Modal
                $('#add_course_model_2').modal('hide'); //New Modal
                $('#left_search_pub').val('');
                $('#right_search_pub').val('');
                $('#course-search').val('').trigger('input');
                course_table.ajax.reload();
                learning_path_courses = response.learning_path_courses;
                $('#removeAllBtn').trigger('click');
            },
            error: function(xhr) {
                let errors = xhr.responseJSON.errors;
                if (errors.enroll_group_id) {
                    $('#error-add-course').text(errors.enroll_group_id[0]);
                    // alert(errors.type[0]); // Example of displaying error for 'type'
                }
            }
        });


    }

    function updateLearningPath() {
        let form = $('#courseForm')[0]; // jQuery -> DOM element
        if (!form) {
            console.error('Form element not found!');
            return;
        }

        let formData = new FormData(form);
        var certificate_status = $('select[name="certificate_status"]').val();

        console.log(form); // Debugging - log form data

        // Add _method to simulate PUT request
        formData.append('_method', 'PUT');


        // Add the selected image from the library or file input (if any)
        var selectedImage = $(".support-conv-browser img").attr("src"); // Get the preview image source
        var selectedImageId = $(".support-conv-browser img").attr("media_id");
        if (selectedImageId) {
            formData.append('cover_image_media', selectedImage);
            formData.append('media_id', selectedImageId); // Add the image URL to the form data
        }

        $.ajax({
            url: `{{ route('learning-path.update', $learning_path->id) }}`, // your update route
            method: 'POST', // Use POST method to send the form
            data: formData,
            processData: false, // Don't process data
            contentType: false, // Don't set content-type (important for FormData)
            success: function(response) {
                show_success(response.message);
                location.reload();
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    displayErrors(errors);
                    // show validation errors if needed
                } else {
                    show_error('Error', 'Something went wrong!', 'error');
                }
            }
        });
    }

    function changeCertificateStatus() {
        var certificate_status = $('select[name="certificate_status"]').val();
        $.ajax({
            url: '{{ route('learning-path.certificate-status', $learning_path->id) }}',
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                'certificate_status': certificate_status
            },
            success: function(response) {
                show_success(response.message);
                if (certificate_status == 0) {
                    $('.certificate_name').hide();
                    $('.edit-link').hide();
                    $('.setcertificate').find('input[type="radio"]').prop('checked', false);
                    var redirectUrl = encodeURIComponent(window.location.href);
                    var certificateEditUrl = '{{ url('certificate') }}/' + response.certificate_id +
                        '?redirect=' + redirectUrl;
                    $('.certificate-manage-link').attr('href', certificateEditUrl);
                } else {
                    $('.certificate_name').show();
                    $('.certificate_name').show();
                    $('.certificate_name').text(response.certificate_name + ':');
                    $('.setcertificate input[type="radio"][data-id="' + response.certificate_id + '"]')
                        .prop('checked', true);
                    $('.edit-link').show();
                }
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    displayErrors(errors);
                } else {
                    show_error('Error', 'Something went wrong!', 'error');
                }
            }
        })
    }


    function displayErrors(errors) {
        $('.invalid-feedback').remove();
        $('.is-invalid').removeClass('is-invalid');
        for (var field in errors) {
            var fieldElement = $('[name="' + field + '"]');
            var errorElement = '';
            if (Array.isArray(errors[field])) {

                errorElement = '<div class="invalid-feedback"><strong>' + errors[field].join(', ') +
                    '</strong></div>';
            } else {
                errorElement = '<div class="invalid-feedback"><strong>' + errors[field] +
                    '</strong></div>';
            }
            if (field == 'cover_image') {
                fieldElement = $('#cover_image_error');
                // $('#cover_image_error').parent().addClass('is-invalid');
                // $('#cover_image_error').html(errorElement);
            }

            fieldElement.addClass('is-invalid');
            fieldElement.after(errorElement);
        }
    }

    // Function to handle image selection either via file input or from the library
    function showImagePreview(fileName, media_id) {
        var preview = $(".support-conv-browser"); // Get the preview container

        // Add a class to the parent div
        preview.addClass("show-has-image");

        var previewImg = $("<img>"); // Create an <img> element dynamically
        previewImg.attr("src", fileName); // Set the image source
        previewImg.addClass("show-upload-images"); // Add class for styling
        previewImg.attr("media_id", media_id);
        preview.empty(); // Clear any existing content in the preview container
        preview.append(previewImg); // Append the new image

        // Add a class to the parent div for additional styling
        preview.parent().addClass("showedit-photo");
        $('.addcoverphoto-bor').hide();
    }

    // When an image is selected from the file input
    $(".LearningPathUploadFile").on("change", function(event) {
        var file = event.target.files[0]; // Get the selected file
        if (file) {
            var fileName = URL.createObjectURL(file); // Create an object URL for the image
            showImagePreview(fileName); // Show the preview
            $('.invalid-feedback').remove();
            $('.is-invalid').removeClass('is-invalid');
        }
    });

    // When an image is selected from the image library
    $("#save-cover-photo").on("click", function() {
        var selectedRadio = $(".cover-photo-radio:checked");

        console.log(selectedRadio);
        if (selectedRadio.length > 0) {
            var fileName = selectedRadio.data("src"); // Get the 'data-src' of the selected radio button
            var media_id = selectedRadio.val();
            showImagePreview(fileName, media_id); // Show the preview

            // Close the modal
            $("#imageLibraryModal").modal(
                'hide'); // Hide the modal (or use modal('hide') if you're using Bootstrap)
            $('.invalid-feedback').remove();
            $('.is-invalid').removeClass('is-invalid');
        } else {
            alert("Please select an image first.");
        }

    });

    function upzip_conv(event) {
        var fname = event.target.files[0].name;
        var fileName = URL.createObjectURL(event.target.files[0]);
        var preview = document.getElementById("uploadzip-conv-browser");
        // var previewImg = document.createElement("img");
        // previewImg.setAttribute("src", fileName);
        preview.innerHTML = fname;
        preview.appendChild(previewImg);
    }

    function support_drag() {
        document.getElementById('UploadFileZip').parentNode.className = 'draging dragBox';
    }

    function support_drop() {
        document.getElementById('UploadFileZip').parentNode.className = 'dragBox';
    }


    // Handle alt text form submit
    $('#altTextForm').on('submit', function(e) {
        e.preventDefault();

        var formData = {
            media_id: '{{ $learning_path->cover_image_media_id }}',
            alt_text: $('#altinput').val(),
            _token: '{{ csrf_token() }}',
            _method: 'PUT'
        };

        $.ajax({
            url: '{{ route('media.update', ':medium') }}'.replace(':medium', formData
                .media_id), // You will create this route
            method: 'POST',
            data: formData,
            success: function(response) {
                $('#altmodpopup').modal('hide'); // Close modal
                show_success(response.message); // Show success
                $('#altinput').val('');
            },
            error: function(xhr) {
                show_error('Something went wrong.');
            }
        });
    });


    $(document).ready(function() {
        $(".searchlist .form-control").click(function() {
            $(".boxlist-border").fadeIn(500); // Smoothly show in 500ms
        });

        $(".closesearch-box a").click(function() {
            $(".boxlist-border").fadeOut(500); // Smoothly hide in 500ms
        });

        $(".closebox a").click(function() {
            $(".sharecourse-sec").fadeOut(500); // Smoothly hide in 500ms
        });
        $(".edit-imgphoto a, .addcoverphoto-bor").click(function(e) {
            e.stopPropagation(); // Prevent the click event from bubbling up to body
            $('.edit-photolist-show').slideToggle(300);
        });

        $('body').click(function(evt) {
            // If the target is not inside the edit-photolist-show or edit-imgphoto, close it
            if (!$(evt.target).closest('.edit-imgphoto a').length && !$(evt.target).closest(
                    '.edit-photolist-show').length) {
                $('.edit-photolist-show').slideUp(300);
            }
        });
        // Close the edit-photolist-show when an image is selected
        $(".edit-photolist-show input[type='file']").change(function() {
            // Assuming your images are inside .edit-photolist-show
            $('.edit-photolist-show').slideUp(300);
        });

        $(".certi-man-edit a").click(function() {
            $('.edit-man-dropdown').slideToggle(300);
        });
        $('body').click(function(evt) {
            if ($(evt.target).closest('.certi-man-edit a').length)
                return;
            $('.edit-man-dropdown').slideUp(300);
        });

    });

    $('#topheader .navbar-sub-nav a').on('click', function() {
        $('#topheader .navbar-sub-nav').find('li.active').removeClass('active');
        $(this).parent('li').addClass('active');

        var target = $(this).data("target"); // Get the target section class
        console.log(target);
        $(".sharecourse-sec").hide(); // Hide all sections
        // $(target).show(); // Show only the selected section
        $(target).fadeIn(500);

        // Active class toggle
        // $(".nav-link").removeClass("active");
        $(this).addClass("active");

        // Show first section by default
        // $(".sharecourse-sec").hide();
        // $(".upload-cersion-tab").show();

    });



    //Bind Delete Button Click for delete user
    $(document).on('click', '.deleteGroup', function(event) {
        event.preventDefault();
        let form = $(this).closest('.delete-form'); // Get the closest form

        Swal.fire({
            title: "Are you sure?",
            text: "You want to remove this Group? Once removed, it cannot be recovered.",
            icon: 'warning', // Set the icon to warning
            showCancelButton: true, // Display a cancel button
            confirmButtonText: 'Delete', // Text for the confirm button
            customClass: {
                popup: 'my-custom-popup cust-pop-mess', // Custom class for the popup
                title: 'my-custom-title', // Custom class for the title
                confirmButton: 'btn btn-primary table-sm-btn big-btn redbg', // Custom class for the confirm button
                cancelButton: 'btn btn-secondary table-sm-btn big-btn blackbg', // Custom class for the cancel button
                icon: 'my-custom-icon swal2-warning'
            }

        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: form.attr('action'),
                    method: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        show_success(response.message);
                        group_detail.ajax.reload(); // If using DataTables
                    },
                    error: function(xhr) {
                        show_error('Error!', 'Something went wrong.', 'error');
                    }
                });
            }
        })
    });

    // Bind Delete Button Click for delete user
    $(document).on('click', '.deleteLearner', function(event) {
        event.preventDefault();
        let form = $(this).closest('.delete-form'); // Get the closest form

        Swal.fire({
            title: "Are you sure?",
            text: "You want to remove this Learner? Once removed, it cannot be recovered.",
            icon: 'warning', // Set the icon to warning
            showCancelButton: true, // Display a cancel button
            confirmButtonText: 'Delete', // Text for the confirm button
            customClass: {
                popup: 'my-custom-popup cust-pop-mess', // Custom class for the popup
                title: 'my-custom-title', // Custom class for the title
                confirmButton: 'btn btn-primary table-sm-btn big-btn redbg', // Custom class for the confirm button
                cancelButton: 'btn btn-secondary table-sm-btn big-btn blackbg', // Custom class for the cancel button
                icon: 'my-custom-icon swal2-warning'
            }

        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: form.attr('action'),
                    method: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        show_success(response.message);
                        learner_detail.ajax.reload(); // If using DataTables
                    },
                    error: function(xhr) {
                        show_error('Error!', 'Something went wrong.', 'error');
                    }
                });
            }
        });


    });

    //Bind Delete Button Click for delete course
    $(document).on('click', '.deleteLearningCourse', function(event) {
        event.preventDefault();
        let form_action = $(this).data('action'); // Get the closest form

        Swal.fire({
            title: "Are you sure?",
            text: "You want to remove this Course? Once removed, it cannot be recovered.",
            icon: 'warning', // Set the icon to warning
            showCancelButton: true, // Display a cancel button
            confirmButtonText: 'Delete', // Text for the confirm button
            customClass: {
                popup: 'my-custom-popup cust-pop-mess', // Custom class for the popup
                title: 'my-custom-title', // Custom class for the title
                confirmButton: 'btn btn-primary table-sm-btn big-btn redbg', // Custom class for the confirm button
                cancelButton: 'btn btn-secondary table-sm-btn big-btn blackbg', // Custom class for the cancel button
                icon: 'my-custom-icon swal2-warning'
            }

        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: form_action,
                    method: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        show_success(response.message);
                        course_table.ajax.reload(); // If using DataTables
                    },
                    error: function(xhr) {
                        show_error('Error!', 'Something went wrong.', 'error');
                    }
                });
            }
        })
    });


    $(document).on('click', '.deleteLearningPath', function(event) {
        event.preventDefault();
        let id = $(this).data('id');
        let $clickedBtn = $(this);
        let form = $clickedBtn.closest('.delete-learning-path-form'); // Get the closest form

        Swal.fire({
            title: 'Are you sure?',
            text: 'Once deleted, you will not be able to recover this Learning path!',
            icon: 'warning', // Set the icon to warning
            showCancelButton: true, // Display a cancel button
            confirmButtonText: 'Delete', // Text for the confirm button
            customClass: {
                popup: 'my-custom-popup cust-pop-mess', // Custom class for the popup
                title: 'my-custom-title', // Custom class for the title
                confirmButton: 'btn btn-primary table-sm-btn big-btn redbg', // Custom class for the confirm button
                cancelButton: 'btn btn-secondary table-sm-btn big-btn blackbg', // Custom class for the cancel button
                icon: 'my-custom-icon swal2-warning'
            }

        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });


    $('#group_activity_table').on('xhr.dt', function(e, settings, json, xhr) {
        $('#group_count').text(json.filteredCount); // Set filtered user count in a div/span
    });
    $('#learners_activity_table').on('xhr.dt', function(e, settings, json, xhr) {
        $('#learner_count').text(json.filteredCount); // Set filtered user count in a div/span
    });

    let maxSizes = {
        file: {{ config('custom.max_scorm_file_size') * 1024 * 1024 }},
        cover_image: {{ config('custom.max_image_size') * 1024 * 1024 }},
        image_type: @json(config('custom.image_types'))
    };

    $.validator.addMethod("filesize", function(value, el, max) {
        return !el.files.length || el.files[0].size <= max;
    }, function(params, el) {
        let fieldLabel = toCamelCase(el.name);
        $(".invalid-feedback").remove();
        return "Upload  " + fieldLabel.trim() + " with a maximum size of " + Math.round(
            params / (1024 * 1024)) + " MB.";
    });
    $.validator.addMethod("fileType", function(value, el, types) {
        if (!el.files.length)
            return true; // No file selected let ext=el.files[0].name.split('.').pop().toLowerCase(); return
        types.includes(ext);
    }, function(types, el) {
        let fieldLabel = toCamelCase(el.name);
        $(".invalid-feedback").remove();
        return "Please upload " + fieldLabel.trim() + " in " + types.join(", ")
            .toUpperCase() + " format only.";
    });
    $("#upgradeLearningPath").validate({
        rules: {
            SCORM_file: {
                required: true,
                fileType: ["zip"],
                filesize: maxSizes.file
            },
        },
        messages: {
            SCORM_file: {
                required: "The SCORM File Field is required",
            }
        },
        errorClass: "invalid-feedback",
        highlight: el =>
            $(el).addClass("is-invalid"),
        unhighlight: el => $(el).removeClass("is-invalid"),
        submitHandler: form => ajaxSubmit(form)
    });

    function ajaxSubmit(form) {
        let formData = new FormData(form);
        // Show loader
        $("#screenLoader").show();
        $.ajax({
            url: '{{ route('course.upgrade', $learning_path->id) }}',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            beforeSend: () => $(".scrom_add_save").prop("disabled", true),
            success: res => {
                $('#courseModal').modal('hide');
                $("#screenLoader").hide();
                show_success(res.message);
                $("#courseForm")[0].reset();
                if (res.redirection_url) {
                    window.location.href = res.redirection_url;
                }

            },
            error: xhr => {
                $(".scrom_add_save").prop("disabled", false);
                xhr.status === 422 ? displayErrors(xhr.responseJSON.errors) :
                    show_error(xhr.responseJSON.message || "An error occurred.");
            },
            complete: () => {
                // Always hide loader and re-enable button
                $("#screenLoader").hide();
                $(".scrom_add_save").prop("disabled", false);
            }
        });
    }
    $('.setcertificate').on('click', function() {
        $("#screenLoader").show();
        $(this).find('input[type="radio"]').prop('checked', true);
        var dataId = $(this).find('input[type="radio"]').data('id');
        url = '{{ route('learning-path.setCertificate', $learning_path->id) }}';
        var redirectUrl = encodeURIComponent(window.location.href);
        $.ajax({
            url: url,
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                certificate_id: dataId,
            },
            success: function(response) {
                show_success(response.message);
                $("#screenLoader").hide();
                // $('.certificate_name').show();
                $('.certificate_name').text(response.certificate_name + ':');
                var certificateEditUrl = '{{ url('certificate') }}/' + response.certificate_id +
                    '?redirect=' + redirectUrl;
                $('.certificate-manage-link').attr('href', certificateEditUrl);
            },
            error: function(xhr) {
                $("#screenLoader").hide();
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    displayErrors(errors);
                } else {
                    show_error('Error', 'Something went wrong!', 'error');
                }
            }
        });
    });

    //****************************script for search panel for multiple selectbox*************************//

    $(document).on("click", "#add_course_2", function() {
        $('#removeAllBtn').trigger('click');
        $('#left_search_pub').val('');
        $('#right_search_pub').val('');
        learning_path_courses.forEach(function(course) {
            $("#left-list .card[data-id='" + course + "']").remove();
        });
    });
    // Left list search & sort
    $(document).on("keyup", "#left_search_pub", function() {
        let keyword = $(this).val().toLowerCase();

        // Show loader immediately
        $("#left-list-loader").show();


        // Small delay (simulate processing time)
        setTimeout(() => {
            $("#left-list .card-cls .card").sort(function(a, b) {
                let nameA = $(a).find(".card-title").text().toLowerCase();
                let nameB = $(b).find(".card-title").text().toLowerCase();

                // Check if names match keyword
                let matchA = keyword !== "" && nameA.includes(keyword);
                let matchB = keyword !== "" && nameB.includes(keyword);

                // Prioritize matches
                if (matchA && !matchB) return -1;
                if (!matchA && matchB) return 1;

                // If both match (or both don't), keep alphabetical
                return nameA.localeCompare(nameB);
            }).appendTo("#left-list .card-cls");
            // Hide loader after sorting
            $("#left-list-loader").hide();
        }, 400); // adjust delay (ms) as needed
    });

    // Right list search & sort
    $(document).on("keyup", "#right_search_pub", function() {
        let keyword = $(this).val().toLowerCase();

        // Show loader immediately
        $("#right-list-loader").show();

        // Small delay (simulate processing time)
        setTimeout(() => {
            $("#right-list .card-cls .card").sort(function(a, b) {
                let nameA = $(a).find(".card-title").text().toLowerCase();
                let nameB = $(b).find(".card-title").text().toLowerCase();

                let matchA = keyword !== "" && nameA.includes(keyword);
                let matchB = keyword !== "" && nameB.includes(keyword);

                if (matchA && !matchB) return -1;
                if (!matchA && matchB) return 1;

                return nameA.localeCompare(nameB);
            }).appendTo("#right-list .card-cls");
            // Hide loader after sorting
            $("#right-list-loader").hide();
        }, 400); // adjust delay (ms) as needed
    });

    $(document).on("click", ".add-to-right", function() {

        let id = $(this).data("id");
        let name = $(this).data("name");
        let img = $(this).data("img");
        let card = $(this).parent();
        // prevent duplicate
        if ($("#right-list .card-cls .card[data-id='" + id + "']").length > 0) {
            alert("Already added!");
            return;
        }

        let cardHtml = `
        <div class="card" data-id="${id}">
            <div class="card-img">
                <img src="${img}" class="img-fluid" alt="">
            </div>
            <div class="card-body p-0">
                <h5 class="card-title">${name}</h5>
            </div>
            <div class="check-box">
                <input type="checkbox" class="form-check-input remove-from-right border-0" checked>
                
            </div>
        </div>`;
        //  $("#left-list").hide(card);
        $(this).closest(".card").hide();
        $("#right-list .card-cls").append(cardHtml);
        updateSelectedPubs();

    });

    function updateSelectedPubs() {
        selectedcourses = [];
        $("#right-list .card-cls").find(".card").each(function() {
            selectedcourses.push({
                id: $(this).data('id'),
                name: $(this).data('name'),
                img: $(this).data('img')
            });
        })
    }

    $(document).on("click", ".remove-from-right", function() {
        let id = $(this).closest(".card").data("id");
        $("#left-list .card[data-id='" + id + "']").show();
        $(this).closest(".card").remove();
        $("#left-list .add-to-right[data-id='" + id + "']").prop("checked", false);
        selectedcourses = selectedcourses.filter(function(course) {
            return course.id != id;
        });
    });

    // Add All button
    $(document).on("click", "#addAllBtn", function() {
        $("#left-list .card:visible").each(function() {
            $(this).find(".add-to-right").trigger('click');
        });
    });

    // Remove All button
    $(document).on("click", "#removeAllBtn", function() {
        // Clear right list
        $("#right-list .card-cls").empty();

        // Show all left cards again and uncheck
        $("#left-list .card").show();
        $("#left-list .add-to-right").prop("checked", false);

        // Reset selected array
        selectedcourses = [];
    });
    //****************************script for search panel for multiple selectbox*************************//

    (function() {
        const enrollSearchConfig = {
            searchUrl: @json(route('learner.search')),
            csrfToken: @json(csrf_token()),
            searchType: 'learning_path',
            contextId: {{ $learning_path->id }},
            contextInput: null,
            placeholderImage: @json('/' . Config::get('custom.no_data_image')),
        };

        let enrollSelectedLearners = [];
        let learnerSearchPage = 1;
        let learnerSearchTerm = '';
        let learnerHasMore = false;
        let learnerLoading = false;
        let learnerSearchTimer = null;
        let learnerSearchXhr = null;
        let scrollDebounceTimer = null;

        function getContextId() {
            if (enrollSearchConfig.contextInput) {
                return $(enrollSearchConfig.contextInput).val();
            }
            return enrollSearchConfig.contextId;
        }

        function getDefaultEmptyHtml() {
            return $('#enrollLModal .enroll-learner-empty').first().prop('outerHTML') || '';
        }

        function isSelected(id) {
            return enrollSelectedLearners.some(function(l) {
                return String(l.id) === String(id);
            });
        }

        function buildLearnerRowHtml(learner) {
            const checked = isSelected(learner.id) ? 'checked' : '';
            return '<li class="searchitemlist">' +
                '<label class="ser-list-flex-block" for="learner-check-' + learner.id + '">' +
                '<div class="ser-list-img"><img src="' + learner.profile_image + '" alt=""></div>' +
                '<div class="ser-list-info-title">' +
                '<h6>' + $('<span>').text(learner.name).html() + '</h6>' +
                '<p>' + $('<span>').text(learner.email).html() + '</p>' +
                '</div></label>' +
                '<div class="form-check">' +
                '<input class="form-check-input" type="checkbox" value="' + learner.id + '" ' +
                'id="learner-check-' + learner.id + '" name="enroll_learner_id[]" ' + checked + '>' +
                '</div></li>';
        }

        function buildNoResultsHtml() {
            return '<div class="searchimg"><li><div class="text-center w-100 p-2"><img src="' +
                enrollSearchConfig.placeholderImage +
                '"></div><div class="text-center w-100 p-2">No learners found</div></li></div>';
        }

        function getLoadMoreHtml() {
            return '<li id="enroll_learner_load_more" class="searchitemlist" style="justify-content:center;">' +
                '<img src="{{ asset('images/li_loader.gif') }}" alt="" width="24" height="24">' +
                '<span class="small text-muted ms-2">Loading more...</span></li>';
        }

        function resetLearnerListToEmpty() {
            $('#enrollLModal #enroll_learner_loading_wrap').hide();
            $('#enrollLModal #learner_list').html(getDefaultEmptyHtml());
        }

        function hideEnrollLoaders() {
            $('#enrollLModal #enroll_learner_loading_wrap').hide();
            $('#enrollLModal #enroll_learner_load_more').remove();
        }

        function checkEnrollLearnerScrollPagination() {
            if (!learnerHasMore || learnerLoading || learnerSearchTerm.length < 2) {
                return;
            }
            const el = document.querySelector('#enrollLModal #learner_list');
            if (!el || el.scrollHeight > el.clientHeight + 5) {
                return;
            }
            fetchEnrollLearners(learnerSearchPage + 1);
        }

        function handleEnrollLearnerListScroll() {
            clearTimeout(scrollDebounceTimer);
            scrollDebounceTimer = setTimeout(function() {
                const el = document.querySelector('#enrollLModal #learner_list');
                if (!el) {
                    return;
                }
                const nearBottom = el.scrollTop + el.clientHeight >= el.scrollHeight - 40;
                if (nearBottom && learnerHasMore && !learnerLoading && learnerSearchTerm.length >= 2) {
                    fetchEnrollLearners(learnerSearchPage + 1);
                }
            }, 100);
        }

        window.resetEnrollLearnerModal = function() {
            enrollSelectedLearners = [];
            learnerSearchPage = 1;
            learnerSearchTerm = '';
            learnerHasMore = false;
            learnerLoading = false;
            clearTimeout(learnerSearchTimer);
            clearTimeout(scrollDebounceTimer);
            if (learnerSearchXhr) {
                learnerSearchXhr.abort();
                learnerSearchXhr = null;
            }
            $('#enrollLModal #learner-search').val('');
            $('#enrollLModal #error-enroll_learner').text('');
            resetLearnerListToEmpty();
        };

        window.getEnrollSelectedLearnerIds = function() {
            return enrollSelectedLearners.map(function(l) {
                return l.id;
            });
        };

        function fetchEnrollLearners(page) {
            const search = $('#enrollLModal #learner-search').val().trim();
            if (search.length < 2) {
                resetLearnerListToEmpty();
                return;
            }
            if (learnerLoading) {
                return;
            }

            learnerLoading = true;
            learnerSearchTerm = search;

            if (page === 1) {
                $('#enrollLModal #enroll_learner_loading_wrap').show();
                $('#enrollLModal #learner_list').html('');
            } else {
                $('#enrollLModal #enroll_learner_load_more').remove();
                $('#enrollLModal #learner_list').append(getLoadMoreHtml());
            }

            const payload = {
                _token: enrollSearchConfig.csrfToken,
                search: search,
                type: enrollSearchConfig.searchType,
                page: page,
            };
            if (enrollSearchConfig.searchType === 'course') {
                payload.course_id = getContextId();
            } else {
                payload.learning_path_id = getContextId();
            }

            if (learnerSearchXhr) {
                learnerSearchXhr.abort();
            }

            const activeXhr = $.ajax({
                url: enrollSearchConfig.searchUrl,
                method: 'POST',
                data: payload,
                success: function(response) {
                    const learners = response.learners || [];
                    learnerHasMore = !!response.has_more;
                    learnerSearchPage = response.page || page;
                    let html = '';
                    if (learners.length > 0) {
                        learners.forEach(function(learner) {
                            html += buildLearnerRowHtml(learner);
                        });
                    } else if (page === 1) {
                        html = buildNoResultsHtml();
                    }

                    hideEnrollLoaders();

                    if (page === 1) {
                        $('#enrollLModal #learner_list').html(html);
                    } else {
                        $('#enrollLModal #learner_list').append(html);
                    }

                    setTimeout(checkEnrollLearnerScrollPagination, 0);
                },
                error: function(xhr, statusText) {
                    if (statusText !== 'abort') {
                        console.error('Error fetching learners:', xhr);
                        if (page === 1) {
                            resetLearnerListToEmpty();
                        }
                    }
                },
                complete: function(xhr, statusText) {
                    if (learnerSearchXhr !== activeXhr) {
                        return;
                    }
                    hideEnrollLoaders();
                    learnerLoading = false;
                    learnerSearchXhr = null;
                }
            });
            learnerSearchXhr = activeXhr;
        }

        $(document).on('input', '#enrollLModal #learner-search', function() {
            clearTimeout(learnerSearchTimer);
            const searchVal = $(this).val().trim();
            if (searchVal.length < 2) {
                learnerSearchPage = 1;
                learnerHasMore = false;
                if (learnerSearchXhr) {
                    learnerSearchXhr.abort();
                }
                resetLearnerListToEmpty();
                return;
            }
            learnerSearchTimer = setTimeout(function() {
                learnerSearchPage = 1;
                learnerHasMore = false;
                fetchEnrollLearners(1);
            }, 400);
        });

        $(document).on('change', '#enrollLModal input[name="enroll_learner_id[]"]', function() {
            const id = $(this).val();
            const $row = $(this).closest('li.searchitemlist');
            if (this.checked) {
                if (!isSelected(id)) {
                    enrollSelectedLearners.push({
                        id: id,
                        name: $row.find('h6').text(),
                        email: $row.find('p').text(),
                        profile_image: $row.find('img').attr('src'),
                    });
                }
            } else {
                enrollSelectedLearners = enrollSelectedLearners.filter(function(l) {
                    return String(l.id) !== String(id);
                });
            }
        });

        $('#enrollLModal #learner_list').on('scroll.enrollPaginate', handleEnrollLearnerListScroll);

        $('#enrollLModal').on('shown.bs.modal', function() {
            window.resetEnrollLearnerModal();
        });

        $('#enrollLModal').on('hidden.bs.modal', function() {
            clearTimeout(learnerSearchTimer);
            clearTimeout(scrollDebounceTimer);
            if (learnerSearchXhr) {
                learnerSearchXhr.abort();
                learnerSearchXhr = null;
            }
            learnerLoading = false;
        });

        $(document).on('click', '#enrollLModal .btn-close, #enrollLModal [data-bs-dismiss="modal"]', function() {
            clearTimeout(learnerSearchTimer);
            if (learnerSearchXhr) {
                learnerSearchXhr.abort();
            }
        });
    })();
</script>
@endsection
