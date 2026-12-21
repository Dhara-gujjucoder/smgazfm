@extends('layouts.main')
@section('content')
@section('title')
    {{ $page_title }}
@endsection

<div class="setting-wrapper">
    <div class="setting-box-widht">
        <div class="backtopagelink">
            <a href="{{ route('settings.manager_splash_page') }}" class="common-btn">
                <i class="ti ti-chevron-left"></i> Back to Manager Splash Page Settings
            </a>
        </div>
        <div class="sett-main-title"><h5>Frequently Asked Questions</h5></div>
        {{-- <h6>Edit content</h6> --}}

        <form id="faq_content_form">
            @csrf

            <div id="faq-sections-wrapper">

                @if($faqs->isNotEmpty())
                    @foreach($faqs as $i => $faq)
                    <div class="faq-section settings-editcontbox">
                        <div class="edit-learner-form">
                            <div class="faq-section-header d-flex align-items-center justify-content-between">
                                <h6 class="mb-0">FAQ #<span class="faq-number">{{ $i + 1 }}</span></h6>
                                <button type="button" class="table-sm-btn redbg remove-faq-btn" {{ $faqs->count() <= 1 ? 'style=display:none;' : '' }}>
                                    <i class="bi bi-trash-fill"></i> Remove
                                </button>
                            </div>
                            <div class="form-setting subject-textarea">
                                <label>Title <span class="text-danger">*</span></label>
                                <input type="text" class="form-control sm-h" name="faq_title[]"
                                    placeholder="Enter FAQ Title" value="{{ $faq->title }}">
                                <label class="error" style="display:none;"></label>
                            </div>
                            <div class="form-setting">
                                <label>Content <span class="text-danger">*</span></label>
                                <textarea class="form-control sm-h summernote faq-editor" name="faq_content[]">{{ $faq->content }}</textarea>
                                <label class="error" style="display:none;"></label>
                            </div>
                        </div>
                    </div>
                    @endforeach
                @else
                    <div class="faq-section">
                        <div class="edit-learner-form">
                            <div class="faq-section-header d-flex align-items-center justify-content-between">
                                <h6 class="mb-0">FAQ #<span class="faq-number">1</span></h6>
                                <button type="button" class="table-sm-btn redbg remove-faq-btn" style="display:none;">
                                    <i class="bi bi-trash-fill"></i> Remove
                                </button>
                            </div>
                            <div class="form-setting subject-textarea">
                                <label>Title <span class="text-danger">*</span></label>
                                <input type="text" class="form-control sm-h" name="faq_title[]" placeholder="Enter FAQ Title">
                                <label class="error" style="display:none;"></label>
                            </div>
                            <div class="form-setting">
                                <label>Content <span class="text-danger">*</span></label>
                                <textarea class="form-control sm-h summernote faq-editor" name="faq_content[]"></textarea>
                                <label class="error" style="display:none;"></label>
                            </div>
                        </div>
                    </div>
                @endif

            </div>

            <div class="edit-lear-btn-form mt-4">
                <div class="form-setting mb-0">
                    <button type="submit" id="save-faq-btn" class="table-sm-btn big-btn bluebg">Save Changes</button>
                </div>
                <div class="form-setting mb-0">
                    <button type="button" id="add-faq-btn" class="table-sm-btn big-btn common-btn">
                        <i class="ti ti-plus"></i> Add New FAQ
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

@endsection
@section('script')
<script>
    $(document).ready(function() {

        // Init summernote on all existing sections
        $('#faq-sections-wrapper .faq-section').each(function() {
            initSummernote($(this));
        });

        var faqCount = $('#faq-sections-wrapper .faq-section').length;

        // ---------- Add new FAQ section ----------
        $('#add-faq-btn').on('click', function() {
            faqCount++;

            var $newSection = $(
                '<div class="faq-section settings-editcontbox">' +
                    '<div class="edit-learner-form ">' +
                        '<div class="faq-section-header d-flex align-items-center justify-content-between">' +
                            '<h6 class="mb-0">FAQ #<span class="faq-number">' + faqCount + '</span></h6>' +
                            '<button type="button" class="table-sm-btn redbg remove-faq-btn">' +
                                '<i class="bi bi-trash-fill"></i> Remove' +
                            '</button>' +
                        '</div>' +
                        '<div class="form-setting subject-textarea">' +
                            '<label>Title <span class="text-danger">*</span></label>' +
                            '<input type="text" class="form-control sm-h" name="faq_title[]" placeholder="Enter FAQ Title">' +
                            '<label class="error" style="display:none;"></label>' +
                        '</div>' +
                        '<div class="form-setting">' +
                            '<label>Content <span class="text-danger">*</span></label>' +
                            '<textarea class="form-control sm-h summernote faq-editor" name="faq_content[]"></textarea>' +
                            '<label class="error" style="display:none;"></label>' +
                        '</div>' +
                    '</div>' +
                '</div>'
            );

            $('#faq-sections-wrapper').append($newSection);
            initSummernote($newSection);
            updateRemoveButtons();
        });

        // ---------- Remove FAQ section ----------
        $(document).on('click', '.remove-faq-btn', function() {
            var $section = $(this).closest('.faq-section');
            $section.find('.faq-editor').summernote('destroy');
            $section.remove();
            renumberFaqs();
            updateRemoveButtons();
        });

        // ---------- Live validation: title ----------
        $(document).on('input', 'input[name="faq_title[]"]', function() {
            validateTitle($(this));
        });

        // ---------- Submit ----------
        $('#faq_content_form').on('submit', function(e) {
            e.preventDefault();

            if (!validateAll()) {
                return;
            }

            // Sync summernote HTML to hidden textareas
            $('#faq-sections-wrapper .faq-editor').each(function() {
                $(this).val($(this).summernote('code'));
            });

            var formData = $(this).serialize();

            $('#save-faq-btn').prop('disabled', true).text('Saving...');
            $('.clsloader').show();

            $.ajax({
                url: "{{ route('settings.faq_settings.save') }}",
                type: 'POST',
                data: formData,
                success: function(response) {
                    $('.clsloader').hide();
                    $('#save-faq-btn').prop('disabled', false).text('Save Changes');
                    if (response.success) {
                        show_success(response.message);
                    } else {
                        show_error(response.message);
                    }
                },
                error: function(xhr) {
                    $('.clsloader').hide();
                    $('#save-faq-btn').prop('disabled', false).text('Save Changes');
                    if (xhr.status === 422) {
                        var errors = xhr.responseJSON.errors;
                        show_error(Object.values(errors)[0][0]);
                    } else {
                        show_error('Something went wrong. Please try again.');
                    }
                }
            });
        });

        // ---------- Helpers ----------

        function initSummernote($section) {
            $section.find('.faq-editor').summernote({
                height: 250,
                callbacks: {
                    onChange: function() {
                        // Re-validate content on change
                        validateContent($(this).closest('.form-setting').find('.faq-editor'));
                    }
                }
            });
        }

        function validateTitle($input) {
            var $formSetting = $input.closest('.form-setting');
            var $error = $formSetting.find('label.error');
            if ($.trim($input.val()) === '') {
                $input.addClass('is-invalid');
                $error.text('Please enter the FAQ title.').show();
                return false;
            } else {
                $input.removeClass('is-invalid');
                $error.hide().text('');
                return true;
            }
        }

        function validateContent($textarea) {
            var $formSetting = $textarea.closest('.form-setting');
            var $error = $formSetting.find('label.error');
            var plainText = $('<div>').html($textarea.summernote('code')).text().trim();
            if (plainText === '') {
                $textarea.siblings('.note-editor').find('.note-editable').addClass('is-invalid');
                $error.text('Please enter the FAQ content.').show();
                return false;
            } else {
                $textarea.siblings('.note-editor').find('.note-editable').removeClass('is-invalid');
                $error.hide().text('');
                return true;
            }
        }

        function validateAll() {
            var isValid = true;

            $('#faq-sections-wrapper .faq-section').each(function() {
                var $section = $(this);

                // Validate title
                var $titleInput = $section.find('input[name="faq_title[]"]');
                if (!validateTitle($titleInput)) {
                    isValid = false;
                }

                // Validate content (summernote)
                var $editor = $section.find('.faq-editor');
                if (!validateContent($editor)) {
                    isValid = false;
                }
            });

            // Scroll to first error
            if (!isValid) {
                var $firstError = $('#faq-sections-wrapper .is-invalid').first();
                if ($firstError.length) {
                    $('html, body').animate({ scrollTop: $firstError.closest('.faq-section').offset().top - 80 }, 300);
                }
            }

            return isValid;
        }

        function renumberFaqs() {
            $('#faq-sections-wrapper .faq-section').each(function(i) {
                $(this).find('.faq-number').text(i + 1);
            });
            faqCount = $('#faq-sections-wrapper .faq-section').length;
        }

        function updateRemoveButtons() {
            var $sections = $('#faq-sections-wrapper .faq-section');
            if ($sections.length <= 1) {
                $sections.find('.remove-faq-btn').hide();
            } else {
                $sections.find('.remove-faq-btn').show();
            }
        }

    });
</script>
@endsection
