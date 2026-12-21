@extends('layouts.module')

@section('custom_style')
    <link href="{{ asset('css/material.css') }}" rel="stylesheet">
    <link href="{{ asset('css/material-responsive.css') }}" rel="stylesheet">
    <script src="{{ asset('js/jquery.min.js') }}"></script>
    <link rel="stylesheet" href="https://unpkg.com/tributejs/dist/tribute.css" />
    <script src="https://unpkg.com/tributejs/dist/tribute.js"></script>
@endsection

@section('title')
    {{ $page_title }}
@endsection

@section('content')
    <!-- Main Content -->
    <div class="main-content">
        <!-- Tabs -->

        <div class="rep-tabs tabs-cls">
            <ul>
                <li><a href="{{ route('document.index') }}" class="{{ $type == null ? 'active' : '' }}"><i
                            class="ti ti-activity-heartbeat"></i> All Documents</a></li>
                <li><a href="{{ route('document.index', ['type' => 'my_uploads']) }}"
                        class="{{ $type == 'my_uploads' ? 'active' : '' }}"><i class="ti ti-upload"></i>My Uploads</a></li>
                <li><a href="{{ route('document.index', ['type' => 'shared']) }}"
                        class="{{ $type == 'shared' ? 'active' : '' }}"><i class="ti ti-message-share"></i>
                        @if (auth()->user()->hasRole('learner'))
                            Admin
                        @else
                            Learner
                        @endif Shared
                    </a></li>

            </ul>
        </div>

        <!-- Upload Section -->
        <div class="material-section">
            <div class="section-header">
                <h2 class="section-title">Upload New Document</h2>
            </div>

            <div class="upload-area text-center" id="uploadArea">
                <form id="uploadForm" enctype="multipart/form-data">
                    @csrf

                    <div class="up-pit-rel">
                        <div class="browser-file-bor form-input-icon browserbox p-3">

                            <div class="user-profile">
                                <div id="uploadzip-conv-browser" class="file-img-prev1">
                                    <img src="{{ asset('images/upload-icon.svg') }}" alt="">
                                </div>
                                <div class="uploadOuter">
                                    <div class="photo-text-cover"> Drag & drop or click to upload</div>
                                    <p style="font-size: 12px; color: #7f8c8d; margin-top: -2px;">
                                        Supported formats: PDF, DOC, DOCX, PPT, PPTX, XLS, XLSX, JPG, JPEG, PNG, MP4
                                    </p>
                                    <p style="font-size: 12px; color: #7f8c8d; margin-top: -2px;">
                                        Maximum file size: 10 MB
                                    </p>


                                </div>
                            </div>
                            <span class="dragBox">

                                <input type="file" id="files" class="form-control" multiple>
                                <div id="files_error" class="invalid-feedback"></div>

                            </span>


                        </div>
                        <div id="previewArea" style="margin-top:20px;"></div>
                        <div id="progressArea" style="margin-top:20px;"></div>

                    </div>

                    <div id="progressContainer" style="margin-top: 15px;"></div>

                    @if (auth()->user()->getRoleNames()->first() == 'admin' || auth()->user()->getRoleNames()->first() == 'super_admin')
                        <div class="note-box mx-auto"><strong>Note: </strong>You can share documents with selected groups or
                            courses.</div>
                        <div class="m-3 text-center">
                            <div class="">
                                <div class="form-check radio-div">
                                    <input type="radio" name="share_type" value="1" id="type-course"
                                        class="form-check-input" checked>
                                    <label for="type-course" class="form-check-label">Course</label>
                                </div>
                                <div class="form-check radio-div">
                                    <input type="radio" name="share_type" value="2" id="type-group"
                                        class="form-check-input">
                                    <label for="type-group" class="form-check-label">Group</label>
                                </div>
                                <span id="share_type_error" class="text-danger error-text"></span>
                            </div>
                        </div>
                        <div id="group_selection" class="submit-btn col-5" style="display: none;    ">
                            <select name="group_id" id="group_id" class="form-control select2"
                                data-placeholder="Select Groups">
                                <option value="">Select Group</option>
                                @foreach ($groups as $group)
                                    <option value="{{ $group->id }}">{{ $group->name }}</option>
                                @endforeach
                            </select>
                            <span id="group_id_error" class="invalid-feedback"></span>
                        </div>
                    @endif
                    <div id="course_selection" class="submit-btn col-5">
                        <select name="course_id" id="course_id" data-placeholder="Select Course"
                            class="form-control select2">
                            <option value="">Select Course</option>
                            @foreach ($courses as $course)
                                <option value="{{ $course->id }}">{{ $course->title }}</option>
                            @endforeach
                            @foreach ($learning_paths as $learningPath)
                                <optgroup label="Learning Path: {{ $learningPath->title }}">
                                    @foreach ($learningPath->courses as $course)
                                        <option value="{{ $course->id }}" data-learning-path="{{ $learningPath->id }}">
                                            {{ $course->title }}
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endforeach

                        </select>

                        <div id="course_id_error" class="invalid-feedback"></div>
                    </div>


                    <input type="hidden" id="learning_path_id" name="learning_path_id">
                    <button type="submit" class="upload-btn bntsize table-sm-btn big-btn redbg" id="uploadBtn">Save
                        File</button>
                </form>
            </div>
        </div>

        <!-- Materials Grid -->
        <div class="material-section shared-materials">

            <div class="section-header">
                <h2 class="section-title">Shared Documents</h2>
                <form id="search-form" action="{{ route('document.index') }}" method="POST">
                    @csrf
                    <div class="select-cls">
                        <input type="hidden" id="type" name="type" value="{{ $type }}">
                        <div class="dt-search w-100"><input type="search" class="dt-input form-control" id="search"
                                name="search" placeholder="Search document" aria-controls="course"
                                onchange="loadDocuments()">
                        </div>
                        <select name="group_id" class="select2"
                            style="padding: 8px; border: 1px solid #bdc3c7; border-radius: 4px;"
                            onchange="loadDocuments()">
                            <option value="0">All Groups</option>
                            @foreach ($groups as $group)
                                <option value="{{ $group->id }}">{{ $group->name }}</option>
                            @endforeach
                        </select>

                        <select id="courseFilter" name="course_id" class="select2"
                            style="padding: 8px; border: 1px solid #bdc3c7; border-radius: 4px; margin-right: 10px;"
                            onchange="loadDocuments()">
                            <option value="0">All Courses</option>
                            @foreach ($courses as $course)
                                <option value="{{ $course->id }}">{{ $course->title }}</option>
                            @endforeach
                            @foreach ($learning_paths as $learningPath)
                                <optgroup label="Learning Path: {{ $learningPath->title }}">
                                    @foreach ($learningPath->courses as $course)
                                        <option value="{{ $course->id }}"
                                            data-learning-path="{{ $learningPath->id }}">
                                            {{ $course->title }}
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                        <select name="document_type" id="document_type" class="select2"
                            style="padding: 8px; border: 1px solid #bdc3c7; border-radius: 4px; margin-right: 10px;"
                            onchange="loadDocuments()">
                            <option value="0">All Types</option>
                            <option value="document">Documents</option>
                            <option value="image">Images</option>
                            <option value="video">Videos</option>
                            {{-- <option value="zip">Zip</option> --}}
                        </select>

                        <select name="sort_by" class="select2"
                            style="padding: 8px; border: 1px solid #bdc3c7; border-radius: 4px;"
                            onchange="loadDocuments()">
                            <option value="0">Sort By</option>
                            <option value="recent">Recent First</option>
                            <option value="oldest">Oldest First</option>
                            <option value="name_asc">Name A-Z</option>
                        </select>
                    </div>
                </form>
            </div>

            <div id="material-wrapper" style="position: relative;">
                <div id="loader-overlay"
                    style="display: none; position: absolute; top:0; left:0; width:100%; height:100%; background:rgba(255,255,255,0.7); z-index:10;\align-items:center; justify-content:center;">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden"><img src="{{ asset('images/li_loader.gif') }}"></span>
                    </div>
                </div>

                <div class="" id="document-list">
                    <!-- File Card 1 -->

                    @include('document.document-list', ['documents' => $documents])


                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        scrollAllCmtDivsToBottom();
        $(document).on('click', '#document-list .pagination a', function(e) {
            e.preventDefault();
            let page = $(this).attr('href').split('page=')[1];
            loadDocuments(page);
        });

        function loadDocuments(page = 1) {
            $('#loader-overlay').show();
            let formData = $('#search-form').serialize();
            let type = $('#type').val();
            $.ajax({
                url: "{{ route('document.index', ':type') }}".replace(':type', type) + "?page=" + page,
                data: formData,
                success: function(data) {
                    $('#document-list').html(data);
                    $("#loader-overlay").hide();
                }
            });
        }

        let selectedFiles = [];
        let progressMap = {}; // Track file key → progress %
        let total_file_size = 0;

        $('#files').on('change', function() {
            const files = Array.from(this.files);
            const allowed = ['pdf', 'doc', 'docx', 'ppt', 'pptx', 'xls', 'xlsx', 'jpg', 'jpeg', 'png', 'mp4',
                'heic',
                'heif'
            ];
            var maxSize = {{ config('custom.document_max_size', 10) }} * 1024 * 1024; // 10 MB
            var total_file_maxSize = {{ config('custom.all_documents_max_size', 100) }} * 1024 * 1024; // 100 MB

            let errors = [];

            files.forEach(file => {
                const ext = file.name.split('.').pop().toLowerCase();
                const key = file.name + '_' + file.size;
                if (!allowed.includes(ext)) return errors.push(` ${file.name} (invalid type)`);
                if (file.size > maxSize) return errors.push(` ${file.name} (too large)`);
                if (progressMap[key]) return errors.push(` ${file.name} (already added)`);
                total_file_size += file.size;
                if (total_file_size > total_file_maxSize) {
                    total_file_size -= file.size; // revert addition
                    return errors.push(` ${file.name} (total size {{ config('custom.all_documents_max_size', 100) }} MB exceeded)`);
                }
                selectedFiles.push(file);
                progressMap[key] = 0;
            });

            if (errors.length) {
                showError('files', " \n" + errors.join(",\n"));

            }
            renderAll(); // Refresh previews and progress
            this.value = ''; // Reset input to allow re-selection
        });

        function renderAll() {
            $('#clearAll').toggle(selectedFiles.length > 0); // Show/hide master clear
            $('#previewArea').empty();
            $('#progressArea').empty();

            selectedFiles.forEach((file, index) => {
                const ext = file.name.split('.').pop().toLowerCase();
                const key = file.name + '_' + file.size;
                const id = 'progress_' + btoa(key).replace(/[^a-z0-9]/gi, '');

                // === Preview with Close Button ===
                const icon = {
                    pdf: '📄',
                    heic: '📄',
                    heif: '📄',
                    xls: '📊',
                    xlsx: '📊',
                    doc: '📝',
                    docx: '📝',
                    ppt: '📽️',
                    pptx: '📽️'

                } [ext] || '📁';

                let previewHtml =
                    `<div class="file-box" id="preview-${key}" style="display:inline-block;position:relative;margin:5px;text-align:center">`;


                let fileRowHtml =
                    `<div class="file-item" id="file-row-${key}" style="display:flex;align-items:center;gap:10px;margin-bottom:10px;">`;

                if (['jpg', 'jpeg', 'png'].includes(ext)) {
                    const reader = new FileReader();
                    reader.onload = e => {
                        fileRowHtml +=
                            `<div><img src="${e.target.result}" style="height:60px;width:60px;border:1px solid #ccc;"></div>`;
                        fileRowHtml += getFileDetailsHTML(file, key, id);
                        $('#previewArea').append(fileRowHtml);
                        animateIfNeeded(id, key);
                    };
                    reader.readAsDataURL(file);
                } else {
                    fileRowHtml += `<div style="font-size:40px;">${icon}</div>`;
                    fileRowHtml += getFileDetailsHTML(file, key, id);
                    $('#previewArea').append(fileRowHtml);
                    animateIfNeeded(id, key);
                }


                // Animate only new
                // if (progressMap[key] === 0) animateProgress(id, key);
            });

        }
        // === Handle remove click ===.
        $(document).on('click', '.remove-btn', function(event) {
            const key = $(this).data('key');
            // Remove from selectedFiles
            selectedFiles = selectedFiles.filter(f => (f.name + '_' + f.size) !== key);
            delete progressMap[key];
            // Re-render everything
            renderAll();
        });

        function getFileDetailsHTML(file, key, id) {
            return `
            <div style="flex:1;">
                <div style="display:flex;justify-content:space-between;align-items:center;">
                    <small style="font-weight:bold;">${file.name}</small>
                    <button type="button" class="remove-btn" data-key="${key}" style="cursor:pointer;color:red;"><i class="ti ti-x"></i></button>
                </div>
                <div class="progress" style="height:8px;margin-top:5px;">
                    <div id="${id}" class="progress-bar bg-info" style="width:${progressMap[key]}%;">${progressMap[key]}%</div>
                </div>
            </div>
            </div>`;
        }

        function animateIfNeeded(id, key) {
            if (progressMap[key] === 0) animateProgress(id, key);
        }


        function animateProgress(id, key) {
            let percent = 1;
            const bar = $('#' + id);
            const interval = setInterval(() => {
                percent += Math.floor(Math.random() * 10) + 1;
                if (percent >= 100) {
                    percent = 100;
                    clearInterval(interval);
                    bar.addClass('bg-success');
                }
                progressMap[key] = percent;
                bar.css('width', percent + '%').text(percent + '%');
            }, 80);
        }

        $('#course_id').on('change', function() {
            var selected = $(this).find('option:selected');
            var pathId = selected.data('learning-path') || '';
            $('#learning_path_id').val(pathId);
        });

        function showError(id, message) {
            $('#' + id).addClass('is-invalid');
            $('#' + id + '_error').text(message);
        }

        $('#uploadBtn').on('click', function(e) {
            e.preventDefault();
            $('.text-danger').text('');
            $('.is-invalid').removeClass('is-invalid');
            let hasError = false;

            if (!selectedFiles.length) {
                showError('files', 'Please select at least one file.');
                hasError = true;
            }
            if ('{{ auth()->user()->getRoleNames()->first() }}' == 'learner') {

                if (!$('#course_id').val()) {
                    showError('course_id', 'Please select course.');
                    hasError = true;
                }

            } else {
                if ($('input[name="share_type"]:checked').val() == "2" && !$('#group_id').val()) {
                    showError('group_id', 'Please select group.');
                    hasError = true;
                }
                if ($('input[name="share_type"]:checked').val() == "1" && !$('#course_id').val()) {
                    showError('course_id', 'Please select course.');
                    hasError = true;
                }
            }

            if (hasError) return;

            let formData = new FormData();

            // Append each selected file
            selectedFiles.forEach((file, i) => {
                formData.append('files[]', file);
            });

            // If needed, add other form fields:
            formData.append('share_type', ($('input[name="share_type"]:checked').val() ?? '1'));
            formData.append('group_id', $('#group_id').val() ?? '');
            formData.append('course_id', $('#course_id').val() ?? '');
            if ($('#learning_path_id').val()) {

                formData.append('learning_path_id', $('#learning_path_id').val());
            }


            $.ajax({
                url: "{{ route('document.store') }}", // Replace with your upload URL
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}' // Laravel CSRF
                },
                beforeSend: function() {
                    $('#uploadBtn').prop('disabled', true).text("Uploading...");
                },
                success: function(response) {
                    show_success(response.message || "Upload successful!");
                    selectedFiles = [];
                    progressMap = {};
                    $("#uploadForm")[0].reset();
                    $('#course_id').val('').trigger('change');
                    loadDocuments();
                    attachTribute();
                    renderAll(); // Clears previews
                },

                error: function(xhr) {
                    let errors = xhr.responseJSON.errors;

                    let errorHtml = '';

                    // Loop through all errors
                    Object.keys(errors).forEach(function(key) {
                        if (key.startsWith("files.")) {
                            errorHtml += `<div>${errors[key][0]}</div>`;
                        } else {
                            showError(key, errors[key][0]);
                        }
                    });
                    if (errorHtml) {
                        $("#files").addClass('is-invalid');
                        $("#files_error").html(errorHtml);
                    }
                },
                complete: function() {
                    $('#uploadBtn').prop('disabled', false).text("Save file");
                }
            });
        });

        $(document).on('click', '.deleteMaterial', function(event) {
            let id = $(this).data('id');
            event.preventDefault();
            let $clickedBtn = $(this);
            let form = $clickedBtn.closest('.delete-material-form'); // Get the closest form

            Swal.fire({
                title: 'Are you sure?',
                text: 'Once deleted, you will not be able to recover this material!',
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

        function cleanComment(rawHtml) {
            return rawHtml
                // remove leading/trailing spaces (&nbsp; or normal spaces)
                .replace(/^(?:\s|&nbsp;)+|(?:\s|&nbsp;)+$/g, '')
                // remove trailing empty <div><br></div> or just <br>
                .replace(/(<div><br><\/div>|<br\s*\/?>)+$/gi, '')
                .trim();
        }

        $(document).on('submit', '.comment-form', function(e) {
            e.preventDefault();
            $('.text-danger').text('');
            $('.is-invalid').removeClass('is-invalid');

            const form = $(this);
            const documentId = form.data('document-id');
            const textarea = $('.comment_' + documentId)[0];
            const mentions = $('#comment_' + documentId + '_mentions').val();
            const comment = cleanComment(textarea.innerHTML);
            const commentsContainer = $('#comments-' + documentId);
            if (!comment) {
                showError('comment_' + documentId, 'Please add comment.');
                return;
            }
            $.ajax({
                url: "{{ route('document.comment.store', ':id') }}".replace(':id', documentId),
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    document_id: documentId,
                    comment: comment,
                    mentions: mentions
                },
                success: function(response) {

                    if (response.success) {
                        commentsContainer.html(response.comment);
                        textarea.innerHTML = '';
                        scrollAllCmtDivsToBottom();
                    }
                },
                error: function(xhr) {
                    alert(xhr.responseJSON.message);

                }
            });
        });

        const tribute = new Tribute({
            trigger: "@",
            lookup: "name",
            fillAttr: "name",
            values: function(text, cb) {
                // get current textarea
                let el = document.activeElement;

                // find closest form and its document id
                const form = $(el).closest("form");
                const documentId = form.data("document-id");

                fetch("{{ route('mention.search') }}", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": "{{ csrf_token() }}" // needed for Laravel
                        },
                        body: JSON.stringify({
                            query: text,
                            document_id: documentId
                        })
                    })
                    .then(res => res.json())
                    .then(users => cb(users));
            },
            selectTemplate: function(item) {
                if (typeof item === "undefined") return null;
                return `<strong class="mention" data-id="${item.original.id}" contenteditable="false">@${item.original.name}</strong>`;
            },
            menuItemTemplate: function(item) {
                return `${item.original.name}`;
            }
        });

        function attachTribute() {
            $(document).find(".comment-input").each(function() {
                if (!$(this).data("tributeAttached")) {
                    tribute.attach(this);
                    $(this).data("tributeAttached", true); // prevent double attach
                }
            });
        }

        attachTribute();
        // tribute.attach(document.getElementsByClassName("comment-input"));


        // Capture selected users
        $('.comment-input').each(function() {
            $(this).on('tribute-replaced', function(e) {
                console.log(e.originalEvent.detail);
                let selected = e.originalEvent.detail.item.original; // {id, name}

                let elementID = $(this).attr('id'); //  correct way
                let hiddenField = $('#' + elementID + '_mentions');
                let currentMentions = hiddenField.val() ? hiddenField.val().split(',') : [];
                if (!currentMentions.includes(String(selected.id))) {
                    currentMentions.push(selected.id);
                }
                hiddenField.val(currentMentions.join(','));

                // console.log("Updated mentions for #" + elementID, currentMentions);
            });
        });



        function scrollAllCmtDivsToBottom() {
            $(document).find('.cmt_div').each(function() {
                $(this).scrollTop(this.scrollHeight);
            });
        }

        $(document).ready(function() {
            function toggleSelection() {
                if ($('input[name="share_type"]:checked').val() == "1") {
                    $('#group_selection').hide();
                    $('#course_selection').show();
                } else {
                    $('#group_selection').show();
                    $('#course_selection').hide();
                }
            }

            // Toggle on radio button change
            $('input[name="share_type"]').on('change', toggleSelection);
        });
    </script>
@endsection
