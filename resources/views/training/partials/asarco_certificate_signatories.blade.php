@php
    $training = $training ?? null;
    $signatories = $signatories ?? null;
    $visible = $visible ?? false;
    $optionalSections = $optionalSections ?? false;
    $mode = $mode ?? 'form'; // form = create/edit, complete = completeTraining popup
    $isCompleteMode = $mode === 'complete';
    if (!isset($errors)) {
        $errors = new \Illuminate\Support\ViewErrorBag();
    }

    $resolvedLeftName = trim((string) ($signatories['left_side_name_title'] ?? $training?->left_side_name_title ?? ''));
    $resolvedRightName = trim((string) ($signatories['right_side_name_title'] ?? $training?->right_side_name_title ?? ''));
    $resolvedLeftSig = $signatories['left_side_signature'] ?? $training?->left_side_signature ?? null;
    $resolvedRightSig = $signatories['right_side_signature'] ?? $training?->right_side_signature ?? null;

    $hasExistingSignatories = $resolvedLeftName !== ''
        || $resolvedRightName !== ''
        || !empty($resolvedLeftSig)
        || !empty($resolvedRightSig);

    // Complete mode: edit fields start empty (existing shown in view). Form mode: pre-fill from schedule.
    if ($isCompleteMode) {
        $leftNameTitle = old('left_side_name_title', '');
        $rightNameTitle = old('right_side_name_title', '');
        $leftSignaturePath = null;
        $rightSignaturePath = null;
    } else {
        $leftNameTitle = old('left_side_name_title', $resolvedLeftName);
        $rightNameTitle = old('right_side_name_title', $resolvedRightName);
        $leftSignaturePath = $resolvedLeftSig;
        $rightSignaturePath = $resolvedRightSig;
    }

    $leftCleared = (int) old('left_side_signature_cleared', 0) === 1;
    $rightCleared = (int) old('right_side_signature_cleared', 0) === 1;
    $leftOldPayload = (string) old('left_side_signature', '');
    $rightOldPayload = (string) old('right_side_signature', '');
    $leftHasDataImage = str_starts_with($leftOldPayload, 'data:image');
    $rightHasDataImage = str_starts_with($rightOldPayload, 'data:image');

    if (!$isCompleteMode) {
        if ($leftCleared && !$leftHasDataImage) {
            $leftSignaturePath = null;
        }
        if ($rightCleared && !$rightHasDataImage) {
            $rightSignaturePath = null;
        }
    }

    $leftPreviewSrc = $leftHasDataImage
        ? $leftOldPayload
        : \App\Models\TrainingSchedule::asarcoSignatureDisplaySrc($leftSignaturePath);
    $rightPreviewSrc = $rightHasDataImage
        ? $rightOldPayload
        : \App\Models\TrainingSchedule::asarcoSignatureDisplaySrc($rightSignaturePath);

    $leftViewSrc = \App\Models\TrainingSchedule::asarcoSignatureDisplaySrc($resolvedLeftSig);
    $rightViewSrc = \App\Models\TrainingSchedule::asarcoSignatureDisplaySrc($resolvedRightSig);

    $requiredMark = $optionalSections ? '' : '<span>*</span>';
    $colClass = $isCompleteMode ? 'col-md-6' : 'col-lg-5';
    $showExistingView = $isCompleteMode && $hasExistingSignatories;
@endphp

@if ($showExistingView)
<div class="row asarco-existing-view mb-3" id="asarco-existing-certificate-view">
    <div class="col-12">
        <div class="asarco-complete-card">
            <div class="section-header mb-3">
                <h2 class="section-title mb-0">Existing Certificate Details</h2>
            </div>
            <div class="row g-3">
                <div class="{{ $colClass }}">
                    <div class="asarco-signatory-block asarco-view-block">
                        <label class="asarco-side-heading">Left side Section</label>
                        <div class="asarco-view-label">Name, Title</div>
                        <div class="asarco-view-value">{{ $resolvedLeftName !== '' ? $resolvedLeftName : '—' }}</div>
                        <div class="asarco-view-label mt-2">Left side signature</div>
                        @if ($leftViewSrc)
                            <div class="asarco-existing-signature asarco-view-signature mt-1">
                                <img src="{{ $leftViewSrc }}" alt="Left signature">
                            </div>
                        @elseif (!empty($resolvedLeftSig))
                            <div class="asarco-view-missing mt-1">Signature file missing — please re-enter it below.</div>
                        @else
                            <div class="asarco-view-value">—</div>
                        @endif
                    </div>
                </div>
                <div class="{{ $colClass }}">
                    <div class="asarco-signatory-block asarco-view-block">
                        <label class="asarco-side-heading">Right side Section</label>
                        <div class="asarco-view-label">Name, Title</div>
                        <div class="asarco-view-value">{{ $resolvedRightName !== '' ? $resolvedRightName : '—' }}</div>
                        <div class="asarco-view-label mt-2">Right side signature</div>
                        @if ($rightViewSrc)
                            <div class="asarco-existing-signature asarco-view-signature mt-1">
                                <img src="{{ $rightViewSrc }}" alt="Right signature">
                            </div>
                        @elseif (!empty($resolvedRightSig))
                            <div class="asarco-view-missing mt-1">Signature file missing — please re-enter it below.</div>
                        @else
                            <div class="asarco-view-value">—</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<div class="row asarco-certificated" id="asarco-certificate-signatories"
    style="{{ $visible ? '' : 'display: none;' }}"
    data-has-existing="{{ $hasExistingSignatories ? 1 : 0 }}"
    data-mode="{{ $mode }}">
    @if ($isCompleteMode)
        <div class="col-12">
            <div class="note-box w-100 mb-3 text-start"
                style="background: #fde8eb; border: 1px solid #f5c2c7; color: #c8102e; font-size: 15px; line-height: 1.45; padding: 10px 12px;">
                @if ($hasExistingSignatories)
                    <strong>Note: </strong>The fields above will appear on the Asarco Certificate. Make changes here only if
                    updates are needed; otherwise existing values stay as saved.
                @else
                    <strong>Note: </strong>Below are the fields for the Asarco Certificate. Enter the Left and Right
                    Name, Title, and Signature details that should appear on the certificate.
                @endif
            </div>
        </div>
    @endif
    <div class="col-12">
        <div class="form-setting scedule-rescls {{ $isCompleteMode ? 'asarco-complete-card' : '' }}">
            <div class="section-header">
                <h2 class="section-title">For Asarco Certificate</h2>
            </div>
            <div class="row g-3">
                <div class="{{ $colClass }}">
                    <div class="form-setting asarco-signatory-block">
                        <div class="d-flex align-items-center flex-wrap gap-2 mb-2 justify-content-between">
                            <label class="asarco-side-heading mb-0">Left side Section</label>
                            <button type="button" class="btn btn-secondary btn-sm add-class-template-btn asarco-signature-example-btn"
                                data-example-src="{{ asset('images/screenshot/left_side_Screenshot2.png') }}"
                                data-example-title="Left side Section example"><i class="ti ti-plus"></i> Example</button>
                        </div>
                        <label class="form-label" for="left_side_name_title">Name, Title{!! $requiredMark !!}</label>
                        <input type="text" class="form-control" name="left_side_name_title" id="left_side_name_title"
                            data-side="left" placeholder="Name, Title" value="{{ $leftNameTitle }}">
                        @error('left_side_name_title')
                            <label class="error">{{ $message }}</label>
                        @enderror
                        <label class="mt-2 form-label" for="left_side_signature">Left side signature{!! $requiredMark !!}</label>
                        <div class="asarco-signature-wrap" data-has-existing="{{ $leftPreviewSrc ? 1 : 0 }}"@if ($leftPreviewSrc) data-preview-src="{{ $leftPreviewSrc }}"@endif>
                            <canvas class="asarco-signature-pad" id="left_side_signature_pad" width="620" height="150"></canvas>
                            <input type="hidden" name="left_side_signature" id="left_side_signature" data-side="left"
                                value="{{ $leftHasDataImage ? $leftOldPayload : '' }}">
                            <input type="hidden" name="left_side_signature_cleared" id="left_side_signature_cleared"
                                value="{{ $leftCleared ? 1 : 0 }}">
                        </div>
                        @error('left_side_signature')
                            <label class="error">{{ $message }}</label>
                        @enderror
                        <div class="d-flex flex-wrap gap-3 mt-3">
                            <button type="button" class="btn btn-secondary btn-sm asarco-clear-signature" data-side="left">Clear</button>
                            <button type="button" class="btn btn-secondary btn-sm asarco-upload-signature" data-side="left">Upload signature</button>
                            <input type="file" class="asarco-signature-file d-none" data-side="left" accept="image/png,image/jpeg,image/gif,image/webp">
                        </div>
                        <div class="asarco-upload-error text-danger mt-1" data-side="left" style="display:none;"></div>
                        <div class="asarco-clear-hint">Draw a signature, or upload an image (PNG, JPG, GIF, WEBP, max 2MB). Click Clear to remove it.</div>
                    </div>
                </div>
                <div class="{{ $colClass }}">
                    <div class="form-setting asarco-signatory-block">
                        <div class="d-flex align-items-center flex-wrap gap-2 mb-2 justify-content-between">
                            <label class="asarco-side-heading mb-0">Right side Section</label>
                            <button type="button" class="btn btn-secondary btn-sm add-class-template-btn asarco-signature-example-btn"
                                data-example-src="{{ asset('images/screenshot/right_side_Screenshot1.png') }}"
                                data-example-title="Right side Section example"><i class="ti ti-plus"></i> Example</button>
                        </div>
                        <label class="form-label" for="right_side_name_title">Name, Title{!! $requiredMark !!}</label>
                        <input type="text" class="form-control" name="right_side_name_title" id="right_side_name_title"
                            data-side="right" placeholder="Name, Title" value="{{ $rightNameTitle }}">
                        @error('right_side_name_title')
                            <label class="error">{{ $message }}</label>
                        @enderror
                        <label class="mt-2 form-label" for="right_side_signature">Right side signature{!! $requiredMark !!}</label>
                        <div class="asarco-signature-wrap" data-has-existing="{{ $rightPreviewSrc ? 1 : 0 }}"@if ($rightPreviewSrc) data-preview-src="{{ $rightPreviewSrc }}"@endif>
                            <canvas class="asarco-signature-pad" id="right_side_signature_pad" width="620" height="150"></canvas>
                            <input type="hidden" name="right_side_signature" id="right_side_signature" data-side="right"
                                value="{{ $rightHasDataImage ? $rightOldPayload : '' }}">
                            <input type="hidden" name="right_side_signature_cleared" id="right_side_signature_cleared"
                                value="{{ $rightCleared ? 1 : 0 }}">
                        </div>
                        @error('right_side_signature')
                            <label class="error">{{ $message }}</label>
                        @enderror
                        <div class="d-flex flex-wrap gap-3 mt-3">
                            <button type="button" class="btn btn-secondary btn-sm asarco-clear-signature" data-side="right">Clear</button>
                            <button type="button" class="btn btn-secondary btn-sm asarco-upload-signature" data-side="right">Upload signature</button>
                            <input type="file" class="asarco-signature-file d-none" data-side="right" accept="image/png,image/jpeg,image/gif,image/webp">
                        </div>
                        <div class="asarco-upload-error text-danger mt-1" data-side="right" style="display:none;"></div>
                        <div class="asarco-clear-hint">Draw a signature, or upload an image (PNG, JPG, GIF, WEBP, max 2MB). Click Clear to remove it.</div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="note-box m-0">
                        <strong>Note: </strong>The signatures above will be used on the certificate based on the applicable training type: <b>OIS:</b> OIS Supervisor/Head | <b>First Aid:</b> Head of Safety | <b>Mine-Specific Training:</b> Relevant Manager | <b>Truck Shop Training:</b> Truck Shop Manager. The certificate will be automatically generated once the scheduled meeting is completed.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@once
<script>
function showAsarcoSignatureOnPad(side, src, root, storeValue) {
    if (typeof jQuery === 'undefined') {
        return;
    }
    var $ = jQuery;
    var $scope = root ? $(root) : $(document);
    var canvas = $scope.find('.asarco-signature-pad').filter(function() {
        return this.id === side + '_side_signature_pad';
    }).get(0);
    if (!canvas) {
        canvas = document.getElementById(side + '_side_signature_pad');
    }
    var $input = $scope.find('[name="' + side + '_side_signature"]');
    if (!$input.length) {
        $input = $('#' + side + '_side_signature');
    }
    var $wrap = $input.closest('.asarco-signature-wrap');
    $scope.find('.asarco-existing-signature[data-side="' + side + '"]').not('.asarco-view-signature').remove();
    if (canvas) {
        canvas.asarcoLoadToken = (canvas.asarcoLoadToken || 0) + 1;
    }
    if (!src) {
        if (canvas && canvas.asarcoPad) {
            canvas.asarcoPad.clear();
            canvas.asarcoPad.on();
        }
        $wrap.attr('data-has-existing', '0').attr('data-signature-locked', '0').removeAttr('data-preview-src');
        $input.val('');
        return;
    }
    $wrap.attr('data-has-existing', '1').attr('data-signature-locked', '1').attr('data-preview-src', src);
    if (storeValue && String(src).indexOf('data:image') === 0) {
        $input.val(src);
    }
    $input.closest('.asarco-signatory-block').find('[name="' + side + '_side_signature_cleared"]').val('0');
    if (canvas && canvas.asarcoPad) {
        drawAsarcoSignatureFitted(canvas, src, canvas.asarcoLoadToken);
    }
}

function drawAsarcoSignatureFitted(canvas, src, token) {
    var image = new Image();
    image.onload = function() {
        if (!canvas.asarcoPad || canvas.asarcoLoadToken !== token) {
            return;
        }
        var pad = canvas.asarcoPad;
        pad.clear();
        var boxW = canvas.width;
        var boxH = canvas.height;
        var imgW = image.naturalWidth || image.width;
        var imgH = image.naturalHeight || image.height;
        if (!boxW || !boxH || !imgW || !imgH) {
            pad.off();
            return;
        }
        var scale = Math.min(boxW / imgW, boxH / imgH, 1);
        var drawW = imgW * scale;
        var drawH = imgH * scale;
        canvas.getContext('2d').drawImage(image, (boxW - drawW) / 2, (boxH - drawH) / 2, drawW, drawH);
        pad.off();
    };
    image.onerror = function() {
        if (canvas.asarcoPad && canvas.asarcoLoadToken === token) {
            canvas.asarcoPad.off();
        }
    };
    image.src = src;
}

document.addEventListener('DOMContentLoaded', function() {
    if (typeof jQuery === 'undefined') {
        return;
    }
    var $ = jQuery;

    function showAsarcoUploadError($block, side, message) {
        $block.find('.asarco-upload-error[data-side="' + side + '"]').text(message).show();
    }

    function applyAsarcoUploadedSignature($block, side, dataUrl) {
        showAsarcoSignatureOnPad(side, dataUrl, $block, true);
        $block.find('.asarco-upload-error[data-side="' + side + '"]').hide().text('');
        $block.find('[name="' + side + '_side_signature"]').trigger('change');
    }

    $(document).on('click', '.asarco-upload-signature', function() {
        $(this).closest('.asarco-signatory-block').find('.asarco-signature-file').trigger('click');
    });

    $(document).on('change', '.asarco-signature-file', function() {
        var input = this;
        var $block = $(input).closest('.asarco-signatory-block');
        var side = $(input).data('side');
        var file = input.files && input.files[0];
        if (!file) {
            return;
        }
        var allowed = ['image/png', 'image/jpeg', 'image/jpg', 'image/gif', 'image/webp'];
        if (allowed.indexOf(file.type) === -1) {
            showAsarcoUploadError($block, side, 'Please upload a PNG, JPG, GIF, or WEBP image.');
            input.value = '';
            return;
        }
        if (file.size > 2 * 1024 * 1024) {
            showAsarcoUploadError($block, side, 'The signature image may not be greater than 2MB.');
            input.value = '';
            return;
        }
        var reader = new FileReader();
        reader.onload = function(event) {
            var img = new Image();
            img.onload = function() {
                var canvas = document.createElement('canvas');
                var maxW = 640;
                var maxH = 180;
                canvas.width = maxW;
                canvas.height = maxH;
                var scale = Math.min(maxW / img.width, maxH / img.height);
                var drawW = img.width * scale;
                var drawH = img.height * scale;
                var ctx = canvas.getContext('2d');
                ctx.fillStyle = '#ffffff';
                ctx.fillRect(0, 0, maxW, maxH);
                ctx.drawImage(img, (maxW - drawW) / 2, (maxH - drawH) / 2, drawW, drawH);
                applyAsarcoUploadedSignature($block, side, canvas.toDataURL('image/png'));
                input.value = '';
            };
            img.onerror = function() {
                showAsarcoUploadError($block, side, 'Could not read that image. Please try another file.');
                input.value = '';
            };
            img.src = event.target.result;
        };
        reader.readAsDataURL(file);
    });
});
</script>
@endonce
