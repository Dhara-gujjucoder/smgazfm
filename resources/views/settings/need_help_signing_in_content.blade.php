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
    .help-section {
        background: #f8f9fa;
        border: 1px solid #e9ecef;
        border-radius: 10px;
        padding: 16px;
        margin-bottom: 16px;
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
        <div class="sett-main-title"><h5>Need Help signing in?</h5></div>

        <div class="editcont-title edit-welcome-content mb-0">
            <form id="need_help_signing_in_form" enctype="multipart/form-data">
                @csrf

                <div id="help-sections-wrapper">
                    @forelse($help_items as $i => $item)
                        <div class="help-section welcome-icon-section">
                            <div class="edit-learner-form">
                                <div class="faq-section-header d-flex align-items-center justify-content-between">
                                    <h6 class="mb-0">Help #<span class="help-number">{{ $i + 1 }}</span></h6>
                                    <button type="button" class="table-sm-btn redbg remove-help-btn" {{ $help_items->count() <= 1 ? 'style=display:none;' : '' }}>
                                        <i class="bi bi-trash-fill"></i> Remove
                                    </button>
                                </div>

                                <div class="form-setting">
                                    <label>Icon <span class="text-danger">*</span></label>
                                    <div class="companylogo-browser companylogo">
                                        <div class="companylogoname">
                                            <div class="logouploadtext">
                                                <div class="file-img-prev fileuploadimg {{ $item->icon ? 'companylogoadd' : '' }}">
                                                    <img src="{{ $item->icon ? asset('storage/' . $item->icon) : '' }}" alt="">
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
                                    <input type="hidden" name="existing_icon[]" class="existing-icon-input" value="{{ $item->icon }}">
                                    <label class="error icon-error" style="display:none;"></label>
                                </div>

                                <div class="form-setting subject-textarea">
                                    <label>Title <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control sm-h" name="title[]"
                                        placeholder="Enter Title" value="{{ $item->title }}">
                                    <label class="error" style="display:none;"></label>
                                </div>

                                <div class="form-setting">
                                    <label>Content <span class="text-danger">*</span></label>
                                    <textarea class="form-control sm-h summernote help-editor" name="content[]">{{ $item->content }}</textarea>
                                    <label class="error" style="display:none;"></label>
                                </div>

                                <div class="form-setting subject-textarea">
                                    <label>Link <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control sm-h" name="link[]"
                                        placeholder="Enter Link" value="{{ $item->link }}">
                                    <label class="error" style="display:none;"></label>
                                </div>

                                <div class="form-setting subject-textarea">
                                    <label>Link Label <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control sm-h" name="link_label[]"
                                        placeholder="Enter Link Label" value="{{ $item->link_label }}">
                                    <label class="error" style="display:none;"></label>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="help-section welcome-icon-section">
                            <div class="edit-learner-form">
                                <div class="faq-section-header d-flex align-items-center justify-content-between">
                                    <h6 class="mb-0">Help #<span class="help-number">1</span></h6>
                                    <button type="button" class="table-sm-btn redbg remove-help-btn" style="display:none;">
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
                                    <label>Title <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control sm-h" name="title[]" placeholder="Enter Title">
                                    <label class="error" style="display:none;"></label>
                                </div>

                                <div class="form-setting">
                                    <label>Content <span class="text-danger">*</span></label>
                                    <textarea class="form-control sm-h summernote help-editor" name="content[]"></textarea>
                                    <label class="error" style="display:none;"></label>
                                </div>

                                <div class="form-setting subject-textarea">
                                    <label>Link <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control sm-h" name="link[]" placeholder="Enter Link">
                                    <label class="error" style="display:none;"></label>
                                </div>

                                <div class="form-setting subject-textarea">
                                    <label>Link Label <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control sm-h" name="link_label[]" placeholder="Enter Link Label">
                                    <label class="error" style="display:none;"></label>
                                </div>
                            </div>
                        </div>
                    @endforelse
                </div>

                <div class="edit-lear-btn-form mt-4">
                    <div class="form-setting mb-0">
                        <button type="submit" id="save-need-help-btn" class="table-sm-btn big-btn bluebg">Save Changes</button>
                    </div>
                    <div class="form-setting mb-0">
                        <button type="button" id="add-help-btn" class="table-sm-btn big-btn common-btn">
                            <i class="ti ti-plus"></i> Add New Help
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

        $('#help-sections-wrapper .help-section').each(function() {
            initSummernote($(this));
        });

        var helpCount = $('#help-sections-wrapper .help-section').length;

        function sectionHtml(number, showRemove) {
            return '<div class="help-section welcome-icon-section">' +
                '<div class="edit-learner-form">' +
                    '<div class="faq-section-header d-flex align-items-center justify-content-between">' +
                        '<h6 class="mb-0">Help #<span class="help-number">' + number + '</span></h6>' +
                        '<button type="button" class="table-sm-btn redbg remove-help-btn"' + (showRemove ? '' : ' style="display:none;"') + '>' +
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
                        '<label>Title <span class="text-danger">*</span></label>' +
                        '<input type="text" class="form-control sm-h" name="title[]" placeholder="Enter Title">' +
                        '<label class="error" style="display:none;"></label>' +
                    '</div>' +
                    '<div class="form-setting">' +
                        '<label>Content <span class="text-danger">*</span></label>' +
                        '<textarea class="form-control sm-h summernote help-editor" name="content[]"></textarea>' +
                        '<label class="error" style="display:none;"></label>' +
                    '</div>' +
                    '<div class="form-setting subject-textarea">' +
                        '<label>Link <span class="text-danger">*</span></label>' +
                        '<input type="text" class="form-control sm-h" name="link[]" placeholder="Enter Link">' +
                        '<label class="error" style="display:none;"></label>' +
                    '</div>' +
                    '<div class="form-setting subject-textarea">' +
                        '<label>Link Label <span class="text-danger">*</span></label>' +
                        '<input type="text" class="form-control sm-h" name="link_label[]" placeholder="Enter Link Label">' +
                        '<label class="error" style="display:none;"></label>' +
                    '</div>' +
                '</div>' +
            '</div>';
        }

        $('#add-help-btn').on('click', function() {
            helpCount++;
            var $newSection = $(sectionHtml(helpCount, true));
            $('#help-sections-wrapper').append($newSection);
            initSummernote($newSection);
            updateRemoveButtons();
        });

        $(document).on('click', '.remove-help-btn', function() {
            var $section = $(this).closest('.help-section');
            $section.find('.help-editor').summernote('destroy');
            $section.remove();
            renumberHelpItems();
            updateRemoveButtons();
        });

        $(document).on('change', '.icon-upload-input', function(event) {
            var file = event.target.files[0];
            var $section = $(this).closest('.help-section');
            if (!file) return;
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
            var $section = $(this).closest('.help-section');
            $section.find('.icon-upload-input').val('');
            $section.find('.existing-icon-input').val('');
            $section.find('.fileuploadimg').removeClass('companylogoadd').html('<img src="" alt="">');
        });

        function initSummernote($section) {
            $section.find('.help-editor').summernote({ height: 250 });
        }

        function renumberHelpItems() {
            $('#help-sections-wrapper .help-section').each(function(i) {
                $(this).find('.help-number').text(i + 1);
            });
            helpCount = $('#help-sections-wrapper .help-section').length;
        }

        function updateRemoveButtons() {
            var $sections = $('#help-sections-wrapper .help-section');
            if ($sections.length <= 1) {
                $sections.find('.remove-help-btn').hide();
            } else {
                $sections.find('.remove-help-btn').show();
            }
        }

        function validateForm() {
            var isValid = true;
            $('.error').hide().text('');
            $('.is-invalid').removeClass('is-invalid');
            $('.note-editable').removeClass('is-invalid');

            $('#help-sections-wrapper .help-section').each(function() {
                var $section = $(this);
                var $title = $section.find('input[name="title[]"]');
                var $link = $section.find('input[name="link[]"]');
                var $linkLabel = $section.find('input[name="link_label[]"]');
                var $editor = $section.find('.help-editor');
                var plainText = $('<div>').html($editor.summernote('code')).text().trim();
                var hasFile = $section.find('.icon-upload-input')[0].files.length > 0;
                var hasExisting = $.trim($section.find('.existing-icon-input').val()) !== '';

                if (!hasFile && !hasExisting) {
                    $section.find('.icon-error').text('Please upload an icon.').show();
                    isValid = false;
                }
                if ($.trim($title.val()) === '') {
                    $title.addClass('is-invalid');
                    $title.closest('.form-setting').find('label.error').text('Please enter Title.').show();
                    isValid = false;
                }
                if (plainText === '') {
                    $editor.siblings('.note-editor').find('.note-editable').addClass('is-invalid');
                    $editor.closest('.form-setting').find('label.error').text('Please enter Content.').show();
                    isValid = false;
                }
                var linkValue = $.trim($link.val());
                if (linkValue === '') {
                    $link.addClass('is-invalid');
                    $link.closest('.form-setting').find('label.error').text('Please enter Link.').show();
                    isValid = false;
                } else if (!/^(https?:\/\/)[^\s/$.?#].[^\s]*$/i.test(linkValue)) {
                    $link.addClass('is-invalid');
                    $link.closest('.form-setting').find('label.error').text('Please enter a valid Link URL (e.g. https://example.com).').show();
                    isValid = false;
                }
                if ($.trim($linkLabel.val()) === '') {
                    $linkLabel.addClass('is-invalid');
                    $linkLabel.closest('.form-setting').find('label.error').text('Please enter Link Label.').show();
                    isValid = false;
                }
            });

            return isValid;
        }

        $('#need_help_signing_in_form').on('submit', function(e) {
            e.preventDefault();
            if (!validateForm()) return;

            $('#help-sections-wrapper .help-editor').each(function() {
                $(this).val($(this).summernote('code'));
            });

            var formData = new FormData(this);
            $('#save-need-help-btn').prop('disabled', true).text('Saving...');
            $('.clsloader').show();

            $.ajax({
                url: "{{ route('settings.need_help_signing_in.save') }}",
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    $('.clsloader').hide();
                    $('#save-need-help-btn').prop('disabled', false).text('Save Changes');
                    if (response.success) {
                        show_success(response.message);
                        setTimeout(function() { window.location.reload(); }, 800);
                    } else {
                        show_error(response.message);
                    }
                },
                error: function(xhr) {
                    $('.clsloader').hide();
                    $('#save-need-help-btn').prop('disabled', false).text('Save Changes');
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
