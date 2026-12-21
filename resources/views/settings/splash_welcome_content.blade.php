@extends('layouts.main')
@section('content')
@section('title')
    {{ $page_title }}
@endsection

@section('custom_style')
<style>
    .setting-box-widht {
        max-width: 1072px;
        width: 100%;
    }

    .icon-section {
        background: #fff;
        border: 1px solid var(--commonborder);
        border-radius: 10px;
        padding: 16px;
    }
    .featue-point-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(450px, 1fr));
        gap: 16px;
        margin-bottom: 20px;
    }
</style>
@endsection

<div class="setting-wrapper">
    <div class="setting-box-widht">
        <div class="backtopagelink">
            <a href="{{ route('settings.manager_splash_page') }}" class="common-btn">
                <i class="ti ti-chevron-left"></i> Back to Manager Splash Page Settings
            </a>
        </div>
        <div class="sett-main-title"><h5>Splash Welcome</h5></div>

        <div class="editcont-title edit-welcome-content mb-0">
            <form id="splash_welcome_form" enctype="multipart/form-data">
                @csrf

                <div class="edit-learner-form">
                    <div class="form-setting subject-textarea">
                        <label>Splash Heading <span class="text-danger">*</span></label>
                        <input type="text" class="form-control sm-h" name="splash_heading"
                            placeholder="Enter Splash Heading" value="{{ old('splash_heading', $settings->splash_heading) }}">
                        <label class="error" style="display:none;"></label>
                    </div>

                    <div class="form-setting subject-textarea">
                        <label>Short Content <span class="text-danger">*</span></label>
                        <input type="text" class="form-control sm-h" name="short_content"
                            placeholder="Enter short content" value="{{ old('short_content', $settings->short_content) }}">
                        <label class="error" style="display:none;"></label>
                    </div>
                </div>

                <div class="form-setting">
                    <h6>Feature Points</h6>
                </div>
                <div id="icon-sections-wrapper" class="featue-point-grid">
                    @forelse($feature_points as $i => $point)
                        <div class="icon-section welcome-icon-section">
                            <div class="edit-learner-form">
                                <div class="faq-section-header d-flex align-items-center justify-content-between">
                                    <h6 class="mb-0">Points #<span class="icon-number">{{ $i + 1 }}</span></h6>
                                    <button type="button" class="table-sm-btn redbg remove-icon-btn" {{ $feature_points->count() <= 1 ? 'style=display:none;' : '' }}>
                                        <i class="bi bi-trash-fill"></i> Remove
                                    </button>
                                </div>

                                <div class="form-setting">
                                    <label>Icon <span class="text-danger">*</span></label>
                                    <div class="companylogo-browser companylogo">
                                        <div class="companylogoname">
                                            <div class="logouploadtext">
                                                <div class="file-img-prev fileuploadimg {{ $point->icon ? 'companylogoadd' : '' }}">
                                                    <img src="{{ $point->icon ? asset('storage/' . $point->icon) : '' }}" alt="">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="uploadOuter">
                                            <div class="browserbtn-upload">
                                                <div class="bro-upload-size">Recommended minimum size: 120px * 60px</div>
                                                <div class="bor-up-photo-r">
                                                    <span class="dragBox">
                                                        <div class="uploadfileicon"><i class="ti ti-upload"></i></div>
                                                        <input type="file" accept=".jpg,.jpeg,.png,.svg,.webp,image/svg+xml" name="icon[]"
                                                            class="CompanylogofileZip icon-upload-input" />
                                                    </span>
                                                </div>
                                                <div class="upload-det-icon">
                                                    <div class="cer-uploadicon det-trash-icon">
                                                        <a href="javascript:void(0);" class="clear-icon-preview"><i class="ti ti-trash"></i></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <input type="hidden" name="existing_icon[]" class="existing-icon-input" value="{{ $point->icon }}">
                                    <label class="error icon-error" style="display:none;"></label>
                                </div>

                                <div class="form-setting subject-textarea">
                                    <label>Icon Title <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control sm-h" name="icon_title[]"
                                        placeholder="Enter Icon Title" value="{{ $point->icon_title }}">
                                    <label class="error" style="display:none;"></label>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="icon-section">
                            <div class="edit-learner-form">
                                <div class="faq-section-header d-flex align-items-center justify-content-between">
                                    <h6 class="mb-0">Points #<span class="icon-number">1</span></h6>
                                    <button type="button" class="table-sm-btn redbg remove-icon-btn" style="display:none;">
                                        <i class="bi bi-trash-fill"></i> Remove
                                    </button>
                                </div>

                                <div class="form-setting">
                                    <label>Icon <span class="text-danger">*</span></label>
                                    <div class="companylogo-browser companylogo">
                                        <div class="companylogoname">
                                            <div class="logouploadtext">
                                                <div class="file-img-prev fileuploadimg"><img src="" alt=""></div>
                                            </div>
                                        </div>
                                        <div class="uploadOuter">
                                            <div class="browserbtn-upload">
                                                <div class="bro-upload-size">Recommended minimum size: 120px * 60px</div>
                                                <div class="bor-up-photo-r">
                                                    <span class="dragBox">
                                                        <div class="uploadfileicon"><i class="ti ti-upload"></i></div>
                                                        <input type="file" accept=".jpg,.jpeg,.png,.svg,.webp,image/svg+xml" name="icon[]"
                                                            class="CompanylogofileZip icon-upload-input" />
                                                    </span>
                                                </div>
                                                <div class="upload-det-icon">
                                                    <div class="cer-uploadicon det-trash-icon">
                                                        <a href="javascript:void(0);" class="clear-icon-preview"><i class="ti ti-trash"></i></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <input type="hidden" name="existing_icon[]" class="existing-icon-input" value="">
                                    <label class="error icon-error" style="display:none;"></label>
                                </div>

                                <div class="form-setting subject-textarea">
                                    <label>Icon Title <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control sm-h" name="icon_title[]"
                                        placeholder="Enter Icon Title">
                                    <label class="error" style="display:none;"></label>
                                </div>
                            </div>
                        </div>
                    @endforelse
                </div>

                <div class="edit-lear-btn-form">
                    <div class="form-setting mb-0">
                        <button type="submit" id="save-splash-welcome-btn" class="table-sm-btn big-btn bluebg">Save Changes</button>
                    </div>
                    <div class="form-setting mb-0">
                        <button type="button" id="add-icon-btn" class="table-sm-btn big-btn common-btn">
                            <i class="ti ti-plus"></i> Add New Point
                        </button>
                    </div>
                    <div class="clsloader" style="display: none;">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>

@endsection
@section('script')
<script>
    $(document).ready(function() {

        var iconCount = $('#icon-sections-wrapper .icon-section').length;

        function iconSectionHtml(number, showRemove) {
            return '<div class="icon-section welcome-icon-section">' +
                '<div class="edit-learner-form">' +
                    '<div class="faq-section-header d-flex align-items-center justify-content-between">' +
                        '<h6 class="mb-0">Points #<span class="icon-number">' + number + '</span></h6>' +
                        '<button type="button" class="table-sm-btn redbg remove-icon-btn"' + (showRemove ? '' : ' style="display:none;"') + '>' +
                            '<i class="bi bi-trash-fill"></i> Remove' +
                        '</button>' +
                    '</div>' +
                    '<div class="form-setting">' +
                        '<label>Icon <span class="text-danger">*</span></label>' +
                        '<div class="companylogo-browser companylogo">' +
                            '<div class="companylogoname"><div class="logouploadtext">' +
                                '<div class="file-img-prev fileuploadimg"><img src="" alt=""></div>' +
                            '</div></div>' +
                            '<div class="uploadOuter"><div class="browserbtn-upload">' +
                                '<div class="bro-upload-size">Recommended minimum size: 120px * 60px</div>' +
                                '<div class="bor-up-photo-r"><span class="dragBox">' +
                                    '<div class="uploadfileicon"><i class="ti ti-upload"></i></div>' +
                                    '<input type="file" accept=".jpg,.jpeg,.png,.svg,.webp,image/svg+xml" name="icon[]" class="CompanylogofileZip icon-upload-input" />' +
                                '</span></div>' +
                                '<div class="upload-det-icon"><div class="cer-uploadicon det-trash-icon">' +
                                    '<a href="javascript:void(0);" class="clear-icon-preview"><i class="ti ti-trash"></i></a>' +
                                '</div></div>' +
                            '</div></div>' +
                        '</div>' +
                        '<input type="hidden" name="existing_icon[]" class="existing-icon-input" value="">' +
                        '<label class="error icon-error" style="display:none;"></label>' +
                    '</div>' +
                    '<div class="form-setting subject-textarea">' +
                        '<label>Icon Title <span class="text-danger">*</span></label>' +
                        '<input type="text" class="form-control sm-h" name="icon_title[]" placeholder="Enter Icon Title">' +
                        '<label class="error" style="display:none;"></label>' +
                    '</div>' +
                '</div>' +
            '</div>';
        }

        $('#add-icon-btn').on('click', function() {
            iconCount++;
            $('#icon-sections-wrapper').append(iconSectionHtml(iconCount, true));
            updateRemoveButtons();
        });

        $(document).on('click', '.remove-icon-btn', function() {
            $(this).closest('.icon-section').remove();
            renumberIcons();
            updateRemoveButtons();
        });

        $(document).on('change', '.icon-upload-input', function(event) {
            var file = event.target.files[0];
            var $section = $(this).closest('.icon-section');
            if (!file) {
                return;
            }
            var fileURL = URL.createObjectURL(file);
            var $preview = $section.find('.fileuploadimg');
            $preview.addClass('companylogoadd').html('');
            var $previewImg = $('<img>', { src: fileURL, class: 'show-upload-images' });
            $preview.append($previewImg);
            $previewImg.on('load', function() { URL.revokeObjectURL(fileURL); });
            $section.find('.icon-error').hide().text('');
        });

        $(document).on('click', '.clear-icon-preview', function(e) {
            e.preventDefault();
            var $section = $(this).closest('.icon-section');
            $section.find('.icon-upload-input').val('');
            $section.find('.existing-icon-input').val('');
            $section.find('.fileuploadimg').removeClass('companylogoadd').html('<img src="" alt="">');
        });

        function renumberIcons() {
            $('#icon-sections-wrapper .icon-section').each(function(i) {
                $(this).find('.icon-number').text(i + 1);
            });
            iconCount = $('#icon-sections-wrapper .icon-section').length;
        }

        function updateRemoveButtons() {
            var $sections = $('#icon-sections-wrapper .icon-section');
            if ($sections.length <= 1) {
                $sections.find('.remove-icon-btn').hide();
            } else {
                $sections.find('.remove-icon-btn').show();
            }
        }

        function validateForm() {
            var isValid = true;
            var $heading = $('input[name="splash_heading"]');
            var $short = $('input[name="short_content"]');

            $('.error').hide().text('');
            $('.is-invalid').removeClass('is-invalid');

            if ($.trim($heading.val()) === '') {
                $heading.addClass('is-invalid');
                $heading.closest('.form-setting').find('label.error').text('Please enter Splash Heading.').show();
                isValid = false;
            }
            if ($.trim($short.val()) === '') {
                $short.addClass('is-invalid');
                $short.closest('.form-setting').find('label.error').text('Please enter Short Content.').show();
                isValid = false;
            }

            $('#icon-sections-wrapper .icon-section').each(function() {
                var $section = $(this);
                var $title = $section.find('input[name="icon_title[]"]');
                var hasFile = $section.find('.icon-upload-input')[0].files.length > 0;
                var hasExisting = $.trim($section.find('.existing-icon-input').val()) !== '';

                if ($.trim($title.val()) === '') {
                    $title.addClass('is-invalid');
                    $title.closest('.form-setting').find('label.error').text('Please enter Icon Title.').show();
                    isValid = false;
                }
                if (!hasFile && !hasExisting) {
                    $section.find('.icon-error').text('Please upload an icon.').show();
                    isValid = false;
                }
            });

            return isValid;
        }

        $('#splash_welcome_form').on('submit', function(e) {
            e.preventDefault();
            if (!validateForm()) {
                return;
            }

            var formData = new FormData(this);
            $('#save-splash-welcome-btn').prop('disabled', true).text('Saving...');
            $('.clsloader').show();

            $.ajax({
                url: "{{ route('settings.splash_welcome.save') }}",
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    $('.clsloader').hide();
                    $('#save-splash-welcome-btn').prop('disabled', false).text('Save Changes');
                    if (response.success) {
                        show_success(response.message);
                        setTimeout(function() { window.location.reload(); }, 800);
                    } else {
                        show_error(response.message);
                    }
                },
                error: function(xhr) {
                    $('.clsloader').hide();
                    $('#save-splash-welcome-btn').prop('disabled', false).text('Save Changes');
                    if (xhr.status === 422) {
                        show_error(xhr.responseJSON.message || Object.values(xhr.responseJSON.errors)[0][0]);
                    } else {
                        show_error('Something went wrong. Please try again.');
                    }
                }
            });
        });

    });
</script>
@endsection
