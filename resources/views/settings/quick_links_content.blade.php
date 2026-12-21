@extends('layouts.main')
@section('content')
@section('title')
    {{ $page_title }}
@endsection

@section('custom_style')
<style>
    .setting-box-widht { max-width: 1072px; width: 100%; }
    .quick-link-section { background: #f8f9fa; border: 1px solid #e9ecef; border-radius: 10px; padding: 16px; }
    .quick-links-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(450px, 1fr)); gap: 16px; margin-bottom: 20px; }
    @media (max-width: 767px) {
        .quick-links-grid { grid-template-columns: 1fr; }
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
        <div class="sett-main-title"><h5>Quick Links</h5></div>

        <div class="edit-welcome-content">
            <form id="quick_links_form" enctype="multipart/form-data">
                @csrf

                <div id="quick-link-sections-wrapper" class="quick-links-grid">
                    @forelse($quick_links as $i => $item)
                        <div class="quick-link-section welcome-icon-section">
                            <div class="edit-learner-form">
                                <div class="faq-section-header d-flex align-items-center justify-content-between">
                                    <h6 class="mb-0">Link #<span class="quick-link-number">{{ $i + 1 }}</span></h6>
                                    <button type="button" class="table-sm-btn redbg remove-quick-link-btn" {{ $quick_links->count() <= 1 ? 'style=display:none;' : '' }}>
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

                                <div class="form-setting subject-textarea">
                                    <label>Link <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control sm-h" name="link[]"
                                        placeholder="Enter Link" value="{{ $item->link }}">
                                    <label class="error" style="display:none;"></label>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="quick-link-section welcome-icon-section">
                            <div class="edit-learner-form">
                                <div class="faq-section-header d-flex align-items-center justify-content-between">
                                    <h6 class="mb-0">Link #<span class="quick-link-number">1</span></h6>
                                    <button type="button" class="table-sm-btn redbg remove-quick-link-btn" style="display:none;">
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

                                <div class="form-setting subject-textarea">
                                    <label>Link <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control sm-h" name="link[]" placeholder="Enter Link">
                                    <label class="error" style="display:none;"></label>
                                </div>
                            </div>
                        </div>
                    @endforelse
                </div>

                <div class="edit-lear-btn-form">
                    <div class="form-setting mb-0">
                        <button type="submit" id="save-quick-links-btn" class="table-sm-btn big-btn bluebg">Save Changes</button>
                    </div>
                    <div class="form-setting mb-0">
                        <button type="button" id="add-quick-link-btn" class="table-sm-btn big-btn common-btn">
                            <i class="ti ti-plus"></i> Add New Link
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

        var quickLinkCount = $('#quick-link-sections-wrapper .quick-link-section').length;

        function sectionHtml(number, showRemove) {
            return '<div class="quick-link-section welcome-icon-section">' +
                '<div class="edit-learner-form">' +
                    '<div class="faq-section-header d-flex align-items-center justify-content-between">' +
                        '<h6 class="mb-0">Link #<span class="quick-link-number">' + number + '</span></h6>' +
                        '<button type="button" class="table-sm-btn redbg remove-quick-link-btn"' + (showRemove ? '' : ' style="display:none;"') + '>' +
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
                    '<div class="form-setting subject-textarea">' +
                        '<label>Link <span class="text-danger">*</span></label>' +
                        '<input type="text" class="form-control sm-h" name="link[]" placeholder="Enter Link">' +
                        '<label class="error" style="display:none;"></label>' +
                    '</div>' +
                '</div>' +
            '</div>';
        }

        $('#add-quick-link-btn').on('click', function() {
            quickLinkCount++;
            $('#quick-link-sections-wrapper').append(sectionHtml(quickLinkCount, true));
            updateRemoveButtons();
        });

        $(document).on('click', '.remove-quick-link-btn', function() {
            $(this).closest('.quick-link-section').remove();
            renumberQuickLinks();
            updateRemoveButtons();
        });

        $(document).on('change', '.icon-upload-input', function(event) {
            var file = event.target.files[0];
            var $section = $(this).closest('.quick-link-section');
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
            var $section = $(this).closest('.quick-link-section');
            $section.find('.icon-upload-input').val('');
            $section.find('.existing-icon-input').val('');
            $section.find('.fileuploadimg').removeClass('companylogoadd').html('<img src="" alt="">');
        });

        function renumberQuickLinks() {
            $('#quick-link-sections-wrapper .quick-link-section').each(function(i) {
                $(this).find('.quick-link-number').text(i + 1);
            });
            quickLinkCount = $('#quick-link-sections-wrapper .quick-link-section').length;
        }

        function updateRemoveButtons() {
            var $sections = $('#quick-link-sections-wrapper .quick-link-section');
            if ($sections.length <= 1) {
                $sections.find('.remove-quick-link-btn').hide();
            } else {
                $sections.find('.remove-quick-link-btn').show();
            }
        }

        function validateForm() {
            var isValid = true;
            $('.error').hide().text('');
            $('.is-invalid').removeClass('is-invalid');

            $('#quick-link-sections-wrapper .quick-link-section').each(function() {
                var $section = $(this);
                var $title = $section.find('input[name="title[]"]');
                var $link = $section.find('input[name="link[]"]');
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
            });

            return isValid;
        }

        $('#quick_links_form').on('submit', function(e) {
            e.preventDefault();
            if (!validateForm()) return;

            var formData = new FormData(this);
            $('#save-quick-links-btn').prop('disabled', true).text('Saving...');
            $('.clsloader').show();

            $.ajax({
                url: "{{ route('settings.quick_links.save') }}",
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    $('.clsloader').hide();
                    $('#save-quick-links-btn').prop('disabled', false).text('Save Changes');
                    if (response.success) {
                        show_success(response.message);
                        setTimeout(function() { window.location.reload(); }, 800);
                    } else {
                        show_error(response.message);
                    }
                },
                error: function(xhr) {
                    $('.clsloader').hide();
                    $('#save-quick-links-btn').prop('disabled', false).text('Save Changes');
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
