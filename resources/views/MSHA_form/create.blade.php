@extends('layouts.main')

@section('custom_style')
    <link href="{{ asset('css/msha_form.css') }}" rel="stylesheet">
    <link href="{{ asset('css/msha_form_responsive.css') }}" rel="stylesheet">
    <style>
        .disabled-section {
            opacity: 0.5;
            pointer-events: none;
        }
    </style>
@endsection
@section('title')
    {{ $page_title }}
@endsection

@section('content')
    <div class="contact-container">
        <div class="header">
            <div class="header-left">
                <h1>Certificate of Training</h1>
                <p>Mine Safety &amp; Health Administration</p>
            </div>
            <div class="header-right">
                <img src="{{ asset('images/logo-msha.png') }}" alt="">
                <div class="form-number">MSHA Form 5000-23</div>
                <div class="omb">OMB Control Number 1219-0009</div>
                <div class="omb">Approval Expires 5/31/2027</div>
            </div>
        </div>
        <div class="alert-box">
            <strong>Important:</strong>This certificate is required under the Federal Mine Safety and Health Act of 1977
            (Mine Act), Pub. L. 95-164 (Nov. 9, 1977), as amended. Failure to comply may result in penalties and other
            sanctions as provided by sections 108 and 110 of the Mine Ac
        </div>

        <form action="">
            <div class="addlearner-popup">
                <div class="form-section">
                    <div class="common-cls">
                        <div class="mb-4">
                            <label>Serial Number: </label>
                            <input type="text" name="serial_number" id="serial_number" class="form-control"
                                placeholder="Serial Number">
                            <div class="note-box"><strong>Note: </strong>for operator's use</div>
                        </div>
                    </div>
                    <div class="common-cls">
                        <div class="mb-4">
                            <div class="section-header">
                                <div class="section-number">1</div>
                                <div class="section-title">
                                    <label for="">Print Full Name of Person Trained</label>
                                </div>
                            </div>
                            <select class="form-control select2" name="learner_id" data-placeholder="Select Learner">
                                <option value="">Select Learner</option>
                                @foreach ($learners as $l)
                                    <option value="{{ $l->id }}">{{ $l->name }}</option>
                                @endforeach
                            </select>
                            <div class="note-box"><strong>Note: </strong>Enter name (first, middle, last)</div>
                        </div>
                    </div>
                    <div class="mb-4">
                        <div class="section-header">
                            <div class="section-number">2</div>
                            <div class="section-title">Check Type of Approved Training Received</div>
                        </div>
                        <div class="checkbox-grid">
                            <div class="checkbox-item">
                                <input type="checkbox" id="annualRefresher" name="annual_refresher" value="1"
                                    class="form-check-input">
                                <label for="annualRefresher" class="form-check-label">Annual Refresher</label>
                            </div>
                            <div class="checkbox-item">
                                <input type="checkbox" id="experiencedMiner" name="experienced_miner" value="1"
                                    class="form-check-input">
                                <label for="experiencedMiner" class="form-check-label">Experienced Miner</label>
                            </div>
                            <div class="checkbox-item">
                                <input type="checkbox" id="hazardTraining" name="hazard_training" value="1"
                                    class="form-check-input">
                                <label for="hazardTraining" class="form-check-label">Hazard Training</label>
                            </div>
                            <div class="checkbox-item">
                                <input type="checkbox" id="newTask" name="new_task" value="1"
                                    class="form-check-input">
                                <label for="newTask" class="form-check-label">New Task</label>
                            </div>
                            <div class="checkbox-item">
                                <input type="checkbox" id="newMiner" name="new_miner" value="1"
                                    class="form-check-input">
                                <label for="newMiner" class="form-check-label">New Miner</label>
                            </div>
                            <div class="checkbox-item">
                                <input type="checkbox" id="otherTraining" name="other" value="1"
                                    class="form-check-input">
                                <label for="otherTraining" class="form-check-label">Other<span
                                        class="note-box speci-cls">Specify</span></label>
                            </div>
                        </div>
                        <textarea name="training_type" id="otherTrainingSpecify" placeholder="Specify other training type" class="form-control"
                            rows="2" disabled></textarea>

                        <div class="task-training-section" id="taskTrainingSection">
                            <h4>New Task Training Details</h4>
                            <div class="table-responsive">
                                <table class="task-table">
                                    <thead>
                                        <tr>
                                            <th>Date</th>
                                            <th>Task</th>
                                            <th>Initials</th>
                                            <th></th>
                                            <th>Date</th>
                                            <th>Task</th>
                                            <th>Initials</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody id="taskRows">
                                        <tr class="task-row">
                                            <td data-label="Date">
                                                <input name="date" type="text" class="form-control datepicker"
                                                    placeholder="Select date" readonly disabled>
                                            </td>
                                            <td data-label="Task">
                                                <input name="task" type="text" class="form-control" disabled>
                                            </td>
                                            <td data-label="Initials" class="signature-cell">
                                                <button type="button" class="sign-popup form-control"
                                                    data-bs-toggle="modal" data-bs-target="#adminModal"></button>
                                            </td>
                                            <td data-label="">
                                                <button type="button" class="sign-popup form-control"
                                                    data-bs-toggle="modal" data-bs-target="#adminModal"></button>
                                            </td>
                                            <td data-label="Date">
                                                <input type="text" class="form-control datepicker"
                                                    placeholder="Select date" readonly disabled>
                                            </td>
                                            <td data-label="Task">
                                                <input type="text" class="form-control" disabled>
                                            </td>
                                            <td data-label="Initials" class="signature-cell">
                                                <button type="button" class="sign-popup form-control"
                                                    data-bs-toggle="modal" data-bs-target="#adminModal"></button>
                                            </td>
                                            <td data-label="">
                                                <button type="button" class="sign-popup form-control"
                                                    data-bs-toggle="modal" data-bs-target="#adminModal"></button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                <button class="table-sm-btn big-btn redbg delete-btn" disabled>Delete</button>
                            </div>
                            <button id="addRowBtn" class="table-sm-btn big-btn redbg" disabled>Add New Row</button>
                        </div>
                    </div>
                    <div class="mb-4 construc-sec">
                        <div class="section-header">
                            <div class="section-number">3</div>
                            <div class="section-title">Check Type of Operation and Related Industry</div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <div class="location-cls">Location A:</div>
                                <div class="radio-group">
                                    <div class="radio-item">
                                        <input type="checkbox" id="surface" name="surface" value="1"
                                            class="form-check-input">
                                        <label for="surface" class="form-check-label">Surface</label>
                                    </div>
                                    <div class="checkbox-item">
                                        <input type="checkbox" id="construction" name="contruction" value="1"
                                            class="form-check-input">
                                        <label for="construction" class="form-check-label">Construction</label>
                                    </div>
                                    <div class="radio-item">
                                        <input type="checkbox" id="underground" name="underground" value="1"
                                            class="form-check-input">
                                        <label for="underground" class="form-check-label">Underground</label>
                                    </div>
                                    <div class="checkbox-item">
                                        <input type="checkbox" id="shaftSlope" name="shaft_slope" value="1"
                                            class="form-check-input">
                                        <label for="shaftSlope" class="form-check-label">Shaft & Slope</label>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="location-cls">Industry B:</div>
                                <div class="radio-group">
                                    <div class="radio-item">
                                        <input type="checkbox" id="coal" name="coal" value="1"
                                            class="form-check-input">
                                        <label for="coal" class="form-check-label">Coal</label>
                                    </div>
                                    <div class="radio-item">
                                        <input type="checkbox" id="metal" name="metal" value="1"
                                            class="form-check-input">
                                        <label for="metal" class="form-check-label">Metal</label>
                                    </div>
                                    <div class="radio-item">
                                        <input type="checkbox" id="nonmetal" name="nonmetal" value="1"
                                            class="form-check-input">
                                        <label for="nonmetal" class="form-check-label">Nonmetal</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mb-4">
                        <div class="section-header">
                            <div class="section-number">4</div>
                            <div class="section-title">Date Training Requirements Completed</div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <input type="text" class="form-control d-block datepicker flatpickr-input"
                                    name="training_requirements_completed_date" id="expiry_date"
                                    placeholder="Select Date" value="2025-12-31" readonly="readonly"
                                    aria-invalid="false">
                            </div>
                            <div class="form-group">
                                <div class="checkbox-item trainig-cls">
                                    <input name="training_not_completed" value="1" type="checkbox"
                                        id="partialCompletion" class="form-check-input">
                                    <label for="partialCompletion" class="form-check-label">Training not completed</label>
                                </div>
                                <div class="note-box"><strong>Note: </strong>If completed, go to item 6, below.</div>
                            </div>
                        </div>
                    </div>
                    <div class="mb-4" id="subjectsSection">
                        <div class="form-sections">
                            <div class="section-header">
                                <div class="section-number">5</div>
                                <div class="section-title">
                                    Check Subjects Completed:
                                </div>
                            </div>
                            <div class="subjects-grid">
                                @foreach ($completed_subjects as $c_s)
                                    <div class="checkbox-item">
                                        <input type="checkbox" class="form-check-input" name="completed_subject_id[]"
                                            value="{{ $c_s->id }}" disabled>
                                        <label class="form-check-label">{{ $c_s->title }}</label>
                                    </div>
                                @endforeach

                                <div class="checkbox-item">
                                    <input type="checkbox" id="otherTrainingCheck" name="other_completed" value="other"
                                        class="form-check-input" disabled>
                                    <label for="otherTrainingCheck" class="form-check-label">Other <span
                                            class="note-box speci-cls">Specify</span></label>
                                </div>
                            </div>
                            <textarea id="otherTrainingInput" name="other_completed_training" placeholder="Specify other training type" class="form-control" disabled></textarea>
                        </div>
                    </div>
                    <div class="common-cls">
                        <div class="mb-4 sign-wraps">
                            <div class="section-header">
                                <div class="section-number">6 </div>
                                <div class="section-title">False certification is punishable under section 110(a)
                                    and (f) of the Mine Act</div>
                            </div>
                            <div class="signature-section">
                                <!-- Signature 1 -->
                                <div class="signature-box">
                                    <div class="signature-wrapper">
                                        <label class="signature-label">Digital Signature</label>
                                        <div class="signature-cell">
                                            <input type="hidden" class="signature-input" name="person_responsible_for_training_sign" />
                                            <button type="button" class="sign-popup form-control" data-bs-toggle="modal"
                                                data-bs-target="#adminModal">
                                            </button>
                                            <img class="signature-preview"
                                                style="width:140px;height:auto;border:1px solid #ccc;display:none;margin-top:5px;">
                                        </div>
                                        <!-- <canvas id="signaturePad1" class="signature-pad"></canvas> -->
                                        <div class="note-box"><strong>Note: </strong>signature of person responsible for
                                            training</div>
                                        <div class="signature-actions">
                                            <button type="button" id="clearSignature1"
                                                class="btn btn-secondary">Clear</button>
                                        </div>
                                    </div>
                                    <p class="info-text">I certify that the above training has been completed</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="common-cls">
                        <div class="mb-4">
                            <div class="section-header">
                                <div class="section-number">7</div>
                                <div class="section-title">Mine Name, ID, and Location of Training</div>
                            </div>
                            <div class="form-group full-width">
                                <textarea id="institutionDetails" name="mine_detail" placeholder="If institution, give name and address"
                                    class="form-control" rows="4" required> </textarea>
                            </div>
                            <div class="note-box"><strong>Note: </strong>if institution, give name and address</div>
                        </div>
                    </div>
                    <div class="common-cls">
                        <div class="mb-4 last-cls sign-wraps">
                            <div class="section-header">
                                <div class="section-number">8</div>
                                <div class="section-title">Date & Signature</div>
                            </div>
                            <div class="form-group">
                                <input type="text" class="form-control d-block datepicker" placeholder="Select Date">
                            </div>
                            <div class="signature-section digitl-sign">
                                <!-- Signature 2 -->
                                <div class="signature-box">
                                    <div class="signature-wrapper">
                                        <label class="signature-label">Digital Signature</label>
                                        <div class="signature-cell">
                                            <input type="hidden" class="signature-input" name="signatures[]" />
                                            <button type="button" class="sign-popup form-control" data-bs-toggle="modal"
                                                data-bs-target="#adminModal">

                                            </button>
                                            <img class="signature-preview"
                                                style="width:140px;height:auto;border:1px solid #ccc;display:none;margin-top:5px;">
                                        </div>
                                        <!-- <canvas class="signature-pad"></canvas> -->
                                        <div class="note-box"><strong>Note: </strong>signature of person trained</div>
                                        <div class="signature-actions">
                                            <button type="button" id="clearSignature2"
                                                class="btn btn-secondary">Clear</button>
                                        </div>
                                    </div>
                                    <p class="info-text">I verify that I have completed the above training</p>
                                </div>
                            </div>
                            <div class="img-upload">
                                <input type="file" id="fileInput" style="display:none;">
                                <button type="button" id="chooseFileBtn" class="custom-file-button">Choose File</button>
                                <span id="fileName">No file chosen</span>
                                <div class="preview" id="preview" style="margin-top:10px;">
                                    <img id="previewImg" src="" style="display:none; max-width:100%;">
                                    <div id="previewSVG" style="display:none;"></div>
                                    <p>Preview will appear here</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="header-right  second-sign">
                        <div class="form-number">MSHA Form 5000-23</div>
                        <div class="omb">(Rev.) September 2024</div>
                        <div class="omb">Previous editions are obsolete</div>
                    </div>
                    <div class="form-setting d-flex justify-content-end align-items-center gap-3 mt-4">
                        <button type="button" class="table-sm-btn big-btn redbg">Draf Certificate</button>
                        <button type="submit" class="table-sm-btn big-btn blackbg">Save Certificate</button>
                    </div>
                </div>
            </div>
            <!--  popup  -->
            <div class="modal fade addlearner-popup" id="adminModal" tabindex="-1" aria-labelledby="adminModalLabel"
                aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
                <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <div class="mod-hed-flex">
                                <div class="mod-title-logo"><img
                                        src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}"
                                        alt="">
                                </div>
                                <div class="modal-main-title">
                                    <h5 class="modal-title" id="adminModalLabel">Add Signature</h5>
                                </div>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form id="learnerForm">
                                @csrf
                                <input type="hidden" name="learner_id" id="learner_id">
                                <canvas class="signature-pad"></canvas>
                                <div class="text-end">
                                    <button type="submit" class="bntsize table-sm-btn big-btn blackbg"
                                        id="submitBtn">Save</button>
                                    <button type="button" class="bntsize table-sm-btn big-btn redbg"
                                        data-bs-dismiss="modal">Cancel</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection
@section('script')
    {{-- <script>
        const chooseFileBtn = document.getElementById('chooseFileBtn');
        const fileInput = document.getElementById('fileInput');
        const previewImg = document.getElementById('previewImg');
        const previewText = document.getElementById('previewText');
        const fileName = document.getElementById('fileName');

        chooseFileBtn.addEventListener('click', () => {
            fileInput.click();
        });

        fileInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                fileName.textContent = file.name;
                const reader = new FileReader();
                reader.onload = function(e) {
                    // If SVG → display as inline SVG
                    if (file.type === "image/svg+xml") {
                        previewImg.style.display = 'none';
                        previewText.style.display = 'none';

                        // Insert SVG directly
                        document.getElementById("preview").innerHTML = e.target.result;
                    } else {
                        // Normal images
                        previewImg.src = e.target.result;
                        previewImg.style.display = 'block';
                        previewText.style.display = 'none';
                    }
                };
                // Read SVG differently
                if (file.type === "image/svg+xml") {
                    reader.readAsText(file);
                } else {
                    reader.readAsDataURL(file);
                }
            }
        });
    </script> --}}

    {{-- set in ios  --}}
    {{-- <script>
        // Detect device type
        function isIOS() {
            return /iPad|iPhone|iPod/.test(navigator.userAgent) && !window.MSStream;
        }

        function isAndroid() {
            return /Android/.test(navigator.userAgent);
        }

        // Set file input attributes based on device
        function setFileInputAttributes() {
            const input = $('#fileInput');

            if (isIOS()) {
                // iOS: photo library + take photo
                input.attr('accept', 'image/*');
                input.removeAttr('capture'); // lets user choose photo library or camera
            } else if (isAndroid()) {
                // Android: camera + files
                input.attr('accept', 'image/*');
                input.attr('capture', 'environment'); // allows camera option in picker
            } else {
                // default fallback
                input.attr('accept', 'image/*');
                input.removeAttr('capture');
            }
        }

        // Initialize
        setFileInputAttributes();

        // Button click
        $('#chooseFileBtn').on('click', function() {
            $('#fileInput').click();
        });

        // File change
        $('#fileInput').on('change', function() {
            const file = this.files[0];

            if (file) {
                $('#fileName').text(file.name);
                const reader = new FileReader();

                reader.onload = function(e) {
                    if (file.type === "image/svg+xml") {
                        $('#previewImg').hide();
                        $('#previewText').hide();
                        $('#preview').html(e.target.result);
                    } else {
                        $('#previewImg').attr('src', e.target.result).show();
                        $('#previewText').hide();
                    }
                };

                if (file.type === "image/svg+xml") {
                    reader.readAsText(file);
                } else {
                    reader.readAsDataURL(file);
                }
            }
        });
    </script> --}}



    <script>
        function isIOS() {
            return /iPad|iPhone|iPod/.test(navigator.userAgent) && !window.MSStream;
        }

        function isAndroid() {
            return /Android/.test(navigator.userAgent);
        }

        $('#chooseFileBtn').on('click', function() {
            const input = $('#fileInput');

            if (isIOS()) {
                // iOS: Photo Library + Take Photo
                input.attr('accept', 'image/*');
                input.removeAttr('capture'); // iOS automatically shows library + camera
            } else if (isAndroid()) {
                // Android: best-effort to show Camera + Gallery
                input.attr('accept', 'image/*');
                input.removeAttr('capture'); // do NOT set capture
                // optional: input.attr('multiple', false); triggers chooser on some devices
            } else {
                input.attr('accept', 'image/*');
                input.removeAttr('capture');
            }

            input.click();
        });

        $('#fileInput').on('change', function() {
            const file = this.files[0];
            if (!file) return;

            $('#fileName').text(file.name);

            const reader = new FileReader();
            reader.onload = function(e) {
                if (file.type === "image/svg+xml") {
                    $('#previewImg').hide();
                    $('#previewText').hide();
                    $('#preview').html(e.target.result);
                } else {
                    $('#previewImg').attr('src', e.target.result).show();
                    $('#previewText').hide();
                }
            };

            if (file.type === "image/svg+xml") {
                reader.readAsText(file);
            } else {
                reader.readAsDataURL(file);
            }
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", () => {

            //-----------------------------------------------------------
            // SIGNATURE PAD INIT
            //-----------------------------------------------------------
            function initSignaturePad(canvas) {
                const ctx = canvas.getContext("2d");

                function resizeCanvas() {
                    const ratio = window.devicePixelRatio || 1;
                    canvas.width = canvas.clientWidth * ratio;
                    canvas.height = canvas.clientHeight * ratio;
                    ctx.scale(ratio, ratio);
                    ctx.lineCap = "round";
                    ctx.lineJoin = "round";
                    ctx.lineWidth = 2;
                    ctx.strokeStyle = "#000";
                }
                resizeCanvas();
                window.addEventListener("resize", resizeCanvas);

                let drawing = false;

                function pos(e) {
                    const rect = canvas.getBoundingClientRect();
                    const x = (e.touches ? e.touches[0].clientX : e.clientX) - rect.left;
                    const y = (e.touches ? e.touches[0].clientY : e.clientY) - rect.top;
                    return {
                        x,
                        y
                    };
                }

                function start(e) {
                    if (canvas.classList.contains('disabled-section')) return;
                    drawing = true;
                    const p = pos(e);
                    ctx.beginPath();
                    ctx.moveTo(p.x, p.y);
                }

                function move(e) {
                    if (!drawing || canvas.classList.contains('disabled-section')) return;
                    const p = pos(e);
                    ctx.lineTo(p.x, p.y);
                    ctx.stroke();
                }

                function end() {
                    drawing = false;
                    ctx.closePath();
                }
                canvas.addEventListener("mousedown", start);
                canvas.addEventListener("mousemove", move);
                canvas.addEventListener("mouseup", end);
                canvas.addEventListener("mouseleave", end);
                canvas.addEventListener("touchstart", start, {
                    passive: false
                });
                canvas.addEventListener("touchmove", move, {
                    passive: false
                });
                canvas.addEventListener("touchend", end);
                return ctx;
            }

            document.querySelectorAll(".signature-pad").forEach(canvas => initSignaturePad(canvas));
            //-----------------------------------------------------------
            // CLEAR BUTTONS
            //-----------------------------------------------------------
            document.getElementById("clearSignature1")?.addEventListener("click", () => {
                const canvas = document.getElementById("signaturePad1");
                if (canvas) canvas.getContext("2d").clearRect(0, 0, canvas.width, canvas.height);
            });
            document.getElementById("clearSignature2")?.addEventListener("click", () => {
                const canvas = document.querySelectorAll(".signature-section .signature-pad")[1];
                if (canvas) canvas.getContext("2d").clearRect(0, 0, canvas.width, canvas.height);
            });
            //-----------------------------------------------------------
            // ENABLE/DISABLE SECTION FUNCTION
            //-----------------------------------------------------------
            function toggleSectionDisable(sectionId, isDisabled) {
                const section = document.getElementById(sectionId);
                if (!section) return;
                const elements = section.querySelectorAll('input, textarea, button, select, canvas');
                elements.forEach(el => {
                    if (el.tagName === 'CANVAS') {
                        el.classList.toggle('disabled-section', isDisabled);
                    } else {
                        el.disabled = isDisabled;
                    }
                });
                section.classList.toggle('disabled-section', isDisabled);
            }
            //-----------------------------------------------------------
            // ADD NEW TASK ROW
            //-----------------------------------------------------------
            document.getElementById("addRowBtn")?.addEventListener("click", function(e) {
                e.preventDefault();
                let tbody = document.getElementById("taskRows");
                let template = tbody.querySelector(".task-row");
                let newRow = template.cloneNode(true);

                // Clear all input values
                newRow.querySelectorAll("input").forEach(inp => inp.value = "");
                newRow.querySelectorAll("textarea").forEach(txt => txt.value = "");

                // Reset signature preview
                newRow.querySelectorAll(".signature-preview").forEach(img => img.remove());
                newRow.querySelectorAll(".signature-input").forEach(input => input.value = "");

                // Reattach sign-popup click event
                newRow.querySelectorAll(".sign-popup").forEach(btn => {
                    btn.addEventListener("click", function() {
                        activeSignatureCell = this.closest("td");
                    });
                });
                tbody.appendChild(newRow);
            });

            //-----------------------------------------------------------
            // OTHER TRAINING TEXTAREA TOGGLE
            //-----------------------------------------------------------
            document.getElementById('otherTraining')?.addEventListener('change', function() {
                const textarea = document.getElementById('otherTrainingSpecify');
                textarea.disabled = !this.checked;
                if (!this.checked) textarea.value = '';
            });
            document.getElementById("otherTrainingCheck")?.addEventListener("change", function() {
                const input = document.getElementById("otherTrainingInput");
                input.disabled = !this.checked;
                if (!this.checked) input.value = '';
            });
            //-----------------------------------------------------------
            // TASK TRAINING & SUBJECTS SECTION TOGGLE
            //-----------------------------------------------------------
            document.getElementById('newTask')?.addEventListener('change', function() {
                toggleSectionDisable('taskTrainingSection', !this.checked);
                document.getElementById("addRowBtn").disabled = !this.checked;
            });
            document.getElementById('partialCompletion')?.addEventListener('change', function() {
                toggleSectionDisable('subjectsSection', !this.checked);
            });
            toggleSectionDisable('taskTrainingSection', true);
            toggleSectionDisable('subjectsSection', true);

            //-----------------------------------------------------------
            // SIGNATURE MODAL → SAVE IMAGE INTO TABLE CELL
            //-----------------------------------------------------------
            let activeSignatureCell = null;
            document.querySelectorAll(".sign-popup").forEach(btn => {
                btn.addEventListener("click", function() {
                    activeSignatureCell = this.closest("td");
                });
            });

            document.getElementById("submitBtn")?.addEventListener("click", function(e) {
                e.preventDefault();
                const canvas = document.querySelector("#adminModal .signature-pad");
                if (!canvas || !activeSignatureCell) return;
                const imgURL = canvas.toDataURL("image/png");
                // Save into hidden input
                const input = activeSignatureCell.querySelector(".signature-input");
                if (input) input.value = imgURL;
                // Show preview
                const preview = activeSignatureCell.querySelector(".signature-preview");
                if (preview) {
                    preview.src = imgURL;
                    preview.style.display = "block";
                }
                // Close modal & clear canvas
                bootstrap.Modal.getInstance(document.getElementById("adminModal")).hide();
                canvas.getContext("2d").clearRect(0, 0, canvas.width, canvas.height);
            });

            document.getElementById("submitBtn")?.addEventListener("click", function(e) {
                e.preventDefault();
                const canvas = document.querySelector("#adminModal .signature-pad");
                if (!canvas) {
                    console.error("Signature canvas not found!");
                    return;
                }
                const imgURL = canvas.toDataURL("image/png");
                if (activeSignatureCell) {
                    activeSignatureCell.innerHTML =
                        `<img src="${imgURL}" style="width:140px;height:auto;border:1px solid #ccc;display:block;margin:auto;">`;
                } else {
                    console.warn("Cannot save signature, target TD is null.");
                }
                const modal = bootstrap.Modal.getInstance(document.getElementById("adminModal"));
                modal.hide();
                canvas.getContext("2d").clearRect(0, 0, canvas.width, canvas.height);
            });
            //-----------------------------------------------------------
            // FLATPICKR DATEPICKER
            //-----------------------------------------------------------
            $(".datepicker").flatpickr({
                enableTime: false,
                disableMobile: "true",
                dateFormat: "Y-m-d"
            });
            //-----------------------------------------------------------
            // FORM SUBMISSION
            //-----------------------------------------------------------
            document.getElementById('mshaForm')?.addEventListener('submit', function(e) {
                e.preventDefault();
                const formData = {
                    fullName: document.getElementById('fullName')?.value,
                    trainingTypes: Array.from(document.querySelectorAll(
                        'input[name="trainingType"]:checked')).map(cb => cb.value),
                    location: document.querySelector('input[name="location"]:checked')?.value,
                    industry: document.querySelector('input[name="industry"]:checked')?.value,
                    operationTypes: Array.from(document.querySelectorAll(
                        'input[name="operationType"]:checked')).map(cb => cb.value),
                    completionDate: document.getElementById('completionDate')?.value,
                    partialCompletion: document.getElementById('partialCompletion')?.checked,
                    subjects: Array.from(document.querySelectorAll('input[name="subjects"]:checked'))
                        .map(cb => cb.value),
                    mineName: document.getElementById('mineName')?.value,
                    mineId: document.getElementById('mineId')?.value,
                    trainingLocation: document.getElementById('trainingLocation')?.value,
                    traineeDate: document.getElementById('traineeDate')?.value,
                    trainerDate: document.getElementById('trainerDate')?.value
                };

                console.log('Form Data:', formData);
                alert('Certificate saved successfully! (In production, this would save to database)');
            });
            //-----------------------------------------------------------
            // FORM RESET
            //-----------------------------------------------------------
            window.resetForm = function() {
                if (confirm('Are you sure you want to reset the form? All data will be lost.')) {
                    document.getElementById('mshaForm')?.reset();
                    document.getElementById('otherTrainingSpecify').disabled = true;
                    toggleSectionDisable('taskTrainingSection', true);
                    toggleSectionDisable('subjectsSection', true);
                }
            }
        });
    </script>
@endsection
