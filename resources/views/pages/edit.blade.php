@extends('layouts.main')

@section('title')
    {{ $page_title ?? 'Edit Page' }}
@endsection

@section('content')
    <div class="user-profile-sec ">
        <div class="profile-form-box">
            <h4>Edit Page</h4>
            <form action="{{ route('pages.update', $page->id) }}" method="POST" id="pageForm">
                @csrf @method('PUT')
                <input type="hidden" name="page_id" value="{{ $page->id }}">
                <div class="row col-md-12">
                    <div class="col-md-6">
                        <label>Title: <span>*</span></label>
                        <input type="text" name="title" value="{{ old('title', $page->title) }}" class="form-control"
                            placeholder="Enter title" required>
                    </div>
                    <div class="col-md-6">
                        <label>Slug:</label>
                        <input type="text" name="slug" value="{{ old('slug', $page->slug) }}" class="form-control"
                            placeholder="Enter Slug">
                        <div>
                            <small>Note: If left blank, the slug will be automatically generated from the title.</small>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <label>Content: <span>*</span></label>
                        <textarea name="content" id="summernote" class="form-control summernote" required>{{ old('content', $page->content) }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label>Status: <span>*</span></label><br>
                        <label><input type="radio" name="status" value="1"
                                {{ old('status', $page->status) == 1 ? 'checked' : '' }}> Active</label>
                        &nbsp;&nbsp;
                        <label><input type="radio" name="status" value="0"
                                {{ old('status', $page->status) == 0 ? 'checked' : '' }}> Inactive</label>
                    </div>
                    <div class="pro-submitbtn">
                        <button type="submit" class="bntsize table-sm-btn big-btn blackbg">Update</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('script')
    <script>
        $(document).ready(function() {
            $('#summernote').summernote({
                height: 250
            });
        });
        $.validator.addMethod("validSlug", function(value, element) {
            return this.optional(element) || /^[a-zA-Z0-9_-]+$/.test(value);

        }, "Please use only letters, numbers, hyphens (-), and underscores (_).");

        $.validator.addMethod("summernoteRequired", function(value, element) {
            let content = $(element).summernote('isEmpty') ? '' : $(element).summernote('code');
            return $.trim($(content).text()).length > 0; // Ensures there's real text
        }, "The Content field is required.");

        let validator = $("#pageForm").validate({
            ignore: [],
            rules: {
                title: {
                    required: true,
                    maxlength: 255
                },
                slug: {
                    // required: false,
                    validSlug: true,
                    maxlength: 255,
                    remote: {
                        url: "{{ route('check-slug') }}",
                        type: "POST",
                        data: {
                            slug: function() {
                                return $("#pageForm input[name=slug]").val();
                            },
                            page_id: function() {
                                return $("#pageForm input[name=page_id]").val();
                            },
                            _token: "{{ csrf_token() }}"
                        }
                    },
                },
                content: {
                    summernoteRequired: true
                },
            },
            messages: {
                title: {
                    required: "The title field is required",
                    maxlength: "Maximum length is 255 characters"
                },
                slug: {
                    // required: "The slug field is required",
                    maxlength: "Maximum length is 255 characters",
                    remote: "This slug is already in use. Please choose a different one.",
                },
                content: {
                    required: "The Content field is required"
                },
            },
            errorPlacement: function(error, element) {
                if (element.hasClass('summernote')) {
                    error.insertAfter($(element).next('.note-editor')); // Place error after Summernote editor
                } else {
                    error.insertAfter(element);
                }
            },
            highlight: function(element) {
                $(element).addClass("is-invalid");
            },
            unhighlight: function(element) {
                $(element).removeClass("is-invalid");
            }
        });
    </script>
@endsection
