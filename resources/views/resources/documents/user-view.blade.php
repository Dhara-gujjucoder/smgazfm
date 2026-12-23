@extends('layouts.main')
@section('custom_style')
    <link href="{{ asset('css/resources.css') }}" rel="stylesheet">
    <link href="{{ asset('css/resources-responsive.css') }}" rel="stylesheet">
@endsection
@section('content')
@section('title')
    {{ $page_title }}
@endsection

<div class="main-content">
    <div class="learner-user-profile status-boxbg resources-module">
        <div class="profile_info">
            <div class="pro-box-flex">
                <div class="learner-pro-img"><img src="{{ getProfileImage($learner->profile_path, $learner->name) }}"
                        alt="{{ $learner->name }}"></div>
                <h6>{{ $learner->name }}</h6>
                <p>{{ $learner->email }}</p>
            </div>
        </div>
        <div class="progress-box-contain">
            <div class="progress-cls quiz-cls">
                <div class="cources-cls">
                    <div class="box-widht-50 left-chart">
                        <div class="chart-container">
                            <canvas id="ResponseTime" class="progress-canvas"></canvas>
                            <div class="chart-center-position">
                                <div class="chart-pers">{{ $total_documents }}</div>
                                <div class="chart-cource">Documents</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="status-cls">
                    <h6>Documents status</h6>
                    <ul class="answer-cls">
                        <li>
                            <div class="cou-pro-color greencolorbg"></div>
                            <span><strong>{{ $acknowledge }}</strong> Acknowledged</span>
                        </li>
                        <li>
                            <div class="cou-pro-color yellowcolorbg"></div>
                            <span><strong>{{ $read }}</strong> Read</span>
                        </li>
                        <li>
                            <div class="cou-pro-color dgraybg"></div>
                            <span><strong>{{ $unread }}</strong> Unread</span>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="reporting-box col-pl">
                <div class="cour-rep-flex">
                    <h2>{{ $percentage }}%</h2>
                    <div class="ch-report"><span class="redbg">Total Acknowledgement</span></div>
                    {{-- <div class="ch-report"><span class="redbg">Total Acknowledged Precentage</span></div> --}}
                </div>
            </div>
        </div>
        <div class="badge-grp ms-auto d-flex flex-column gap-2">
            @if ($learner->learner_type !== null)
                <span
                    class="badge d-none {{ strtolower($learner->learner_type_text) }}">{{ $learner->learner_type_text }}</span>
            @endif
        </div>
    </div>

    <div class="material-section resources-section">
        <div class="section-header border-0 mb-0">
            <div class="section-header-title">
                <h2 class="section-title mb-2">Acknowledgement Status</h2>
                <p class="section-subtitle mb-0">Kindly review the user’s acknowledgement status and confirm if all
                    required documents have been received and acknowledged.</p>
            </div>
            <form id="search-form" class="tablesection" method="POST">
                <div class="select-cls">
                    <div class="dt-search w-100"><input type="search" class="dt-input form-control" id="search"
                            name="search" placeholder="Search document" aria-controls="course"
                            onkeyup="searchDocuments()">
                        {{-- onchange="loadDocuments()"> --}}
                    </div>
                    <select id="category_search" name="category_search" class="select2" onchange="loadDocuments()"
                        tabindex="-1" aria-hidden="true" data-placeholder="Select Category">
                        <option value="all">All Categories</option>
                        @if ($categories->isNotEmpty())
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->category }}</option>
                            @endforeach
                        @endif
                    </select>
                </div>
            </form>
        </div>
        <div id="list_view" class="acknowled-status reports-page minHeightBox">
            <div class="wrappers">
                <form action="" method="GET">
                    <div class="legend filter-box mt-0 mb-3 justify-content-end">
                        <label class="legend-item table-sm-btn round-border-btn redbg" for="filterbtncheck1">
                            <input class="btn-check" type="checkbox" name="document_status_search[]"
                                id="filterbtncheck1" value="0">
                            <span>Unread ({{ $unread }})</span>
                        </label>
                        <label class="legend-item table-sm-btn round-border-btn orangebg" for="filterbtncheck2">
                            <input class="btn-check" type="checkbox" name="document_status_search[]"
                                id="filterbtncheck2" value="1">
                            <span>Read ({{ $read }})</span>
                        </label>
                        <label class="legend-item table-sm-btn round-border-btn greenbg" for="filterbtncheck3">
                            <input class="btn-check" type="checkbox" name="document_status_search[]"
                                id="filterbtncheck3" value="2">
                            <span>Acknowledged ({{ $acknowledge }})</span>
                        </label>
                    </div>
                </form>
                <div class="legend justify-content-end">
                    <div class="note-box"><strong>Note: </strong>Use the Status filter with SELECT to allow multiple
                        selections.
                    </div>
                </div>

                <div style="position: relative;" class="mt-4">
                    <div id="loader-overlay"
                        style="display: none; position: absolute; top:0; left:0; width:100%; height:100%; background:rgba(255,255,255,0.7);  z-index:10;\align-items:center; justify-content:center;">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden"><img src="{{ asset('images/li_loader.gif') }}"></span>
                        </div>
                    </div>
                    <div id="document-list">
                        @include('resources.documents.user-view-documents-list', [
                            'documents' => $documents,
                        ])
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Acknowledge -->
    <div class="modal fade signaturemodal" id="adminModal" tabindex="-1" data-bs-backdrop="static"
        data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="mod-hed-flex">
                        <div class="mod-title-logo"><img
                                src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}"
                                alt="">
                        </div>
                        <div class="modal-main-title">
                            <h5 class="modal-title" id="adminModalLabel">Acknowledgement By User</h5>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <!-- profile-form-box  -->
                <div class="modal-body">
                    <div id="show-signature"></div>

                    <div class="text-end mt-2">
                        <button type="button" class="bntsize table-sm-btn big-btn redbg"
                            data-bs-dismiss="modal">Cancel</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
@section('script')
    <script src="{{ asset('js/chart.js') }}"></script>

    <script>
        $(document).on('click', '.openModal', function() {
            $('#adminModal').modal('show');
            let signaturePath = $(this).attr('data-signature');
            console.log(signaturePath);
            if (signaturePath !== '') {
                let imgTag = '<img src="' + signaturePath +
                    '" alt="Signature" style="max-width: 100%; border: 2px solid #28a745; border-radius: 4px;"/>';
                $('#show-signature').html(imgTag);
            } else {
                $('#show-signature').html('<p>No signature available.</p>');
            }
        });
        // Signature Pad Setup
        let canvas, ctx, isDrawing = false,
            hasSignature = false;

        window.addEventListener('load', function() {
            initSignaturePad();
        });

        function initSignaturePad() {
            canvas = document.getElementById('signatureCanvas');
            ctx = canvas.getContext('2d');

            // Set canvas size
            canvas.width = canvas.offsetWidth;
            canvas.height = canvas.offsetHeight;

            // Configure drawing
            ctx.strokeStyle = '#000';
            ctx.lineWidth = 2;
            ctx.lineCap = 'round';
            ctx.lineJoin = 'round';

            // Mouse events
            canvas.addEventListener('mousedown', startDrawing);
            canvas.addEventListener('mousemove', draw);
            canvas.addEventListener('mouseup', stopDrawing);
            canvas.addEventListener('mouseout', stopDrawing);

            // Touch events
            canvas.addEventListener('touchstart', handleTouch);
            canvas.addEventListener('touchmove', handleTouch);
            canvas.addEventListener('touchend', stopDrawing);
        }

        function startDrawing(e) {
            isDrawing = true;
            const rect = canvas.getBoundingClientRect();
            ctx.beginPath();
            ctx.moveTo(e.clientX - rect.left, e.clientY - rect.top);
            hasSignature = true;
            validateForm();
        }

        function draw(e) {
            if (!isDrawing) return;
            const rect = canvas.getBoundingClientRect();
            ctx.lineTo(e.clientX - rect.left, e.clientY - rect.top);
            ctx.stroke();
        }

        function stopDrawing() {
            isDrawing = false;
        }

        function handleTouch(e) {
            e.preventDefault();
            const touch = e.touches[0];
            const rect = canvas.getBoundingClientRect();
            const x = touch.clientX - rect.left;
            const y = touch.clientY - rect.top;

            if (e.type === 'touchstart') {
                isDrawing = true;
                ctx.beginPath();
                ctx.moveTo(x, y);
                hasSignature = true;
                validateForm();
            } else if (e.type === 'touchmove' && isDrawing) {
                ctx.lineTo(x, y);
                ctx.stroke();
            }
        }

        function clearSignature() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            hasSignature = false;
            validateForm();
        }

        function checkSignature() {
            const imageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
            return imageData.data.some(channel => channel !== 0);
        }

        const Response = document.getElementById('ResponseTime');
        const ResponseTime = new Chart(Response, {
            type: 'doughnut',
            options: {
                cutout: '87%', // Keeps the ring thin
                plugins: {
                    tooltip: {
                        callbacks: {
                            label: function(tooltipItem) {
                                let labels = ['Acknowledged', 'Read', 'Unread'];
                                let value = tooltipItem.raw;
                                return `${labels[tooltipItem.dataIndex]}: ${value}`;
                            }
                        }
                    },
                    legend: {
                        display: false // Hides the default legend if needed
                    }
                }
            },
            data: {
                datasets: [{
                    data: ["{{ $acknowledge }}", "{{ $read }}", "{{ $unread }}"],
                    backgroundColor: [
                        'rgb(3, 152, 85)',
                        'rgb(236, 147, 13)',
                        'rgb(138, 138, 138)',
                    ],
                    borderWidth: 1, // Slight border for a crisp look
                    // hoverOffset: 20,
                }],
            }
        });
    </script>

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
                url: "{{ route('resources.documents.user_view', ['id' => $learner->id]) }}" + "?page=" + page,
                data: formData,
                success: function(data) {
                    $('#document-list').html(data);
                    $("#loader-overlay").hide();
                }
            });
        }
    </script>
@endsection
