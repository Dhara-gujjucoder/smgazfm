@extends('layouts.main')
@section('custom_style')
    <link href="{{ asset('css/category.css') }}" rel="stylesheet">
@endsection
@section('content')
@section('title')
    {{ $page_title }}
@endsection

<div class="fillter-add-row common-wrap-box">
    @can('add category')
        <div class="fil-left-col">
            <div class="fil-exp-btns">
                <a href="javascript:void(0)" class="table-sm-btn big-btn bluebg" id="opencategoryModal">
                    <i class="ti ti-plus"></i> Add New Category
                </a>
            </div>
        </div>
    @endcan
    <div class="fil-right-col">
        <div class="fil-exp-btns">
            <div class="setting-box-width learner-from">
                <div class="search-course-info">
                    <div class="form-setting form-search">
                        <input type="text" class="form-control form-control-small" name="search"
                            id="search_cat" placeholder="Search Categories">
                        <button type="submit" class="btn table-sm-btn"><i class="ti ti-search"></i></button>
                    </div>
                    <div class="note-box ms-auto mb-0"><strong>Note: </strong>Press Enter to search for a category.
                    </div>
                </div>
            </div>
            <button type="button" class="table-sm-btn big-btn whiteborder-btn disable-hover" disabled>Total Count
                <span id="total_cat">({{ $total_cat }})</span></button>
            <!-- <button type="button" class="table-sm-btn big-btn whiteborder-btn" id="exportExcel"><i
                    class="ti ti-file-export"></i> Export</button> -->
        </div>
    </div>
</div>

<section class="page-content">
    <div class="row ">
        <div class="">
            <div class="">
                <div class="header_add">
                    <div class="form"></div>
                </div>

                <div
                    class="commontable tablesection invoice-table table-responsive oddeven-table camp-tab-dark-color tab-border-none">
                    <table class="table" id="categories" style="display:none">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Description</th>
                                <th>Courses</th>
                                <th>Groups</th>
                                <th>Learners</th>
                                <th>Status</th>
                                <th>Created By</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>

                        </tbody>
                    </table>
                </div>

                <div class="fev-ler-box new-fev-ler-box">
                    <div class="row" id="category-list">

                    </div>
                </div>

                <input type="hidden" id="next-page-url" value="{{ $categories->nextPageUrl() }}">
                <div class="clsloader" style="display: none;">
                    <div class="text-primary" role="status">
                        <img src="{{ asset('images/li_loader.gif') }}">
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<!-- Add Modal -->
<div class="modal fade" id="locationModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered">
        <div class="modal-content">
            <form id="categoryForm" enctype="multipart/form-data">
                <div class="modal-header">
                    <div class="mod-hed-flex">
                        <div class="mod-title-logo"><img
                                src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}"
                                alt="">
                        </div>
                        <div class="modal-main-title">
                            <h5 class="modal-title" id="adminModalLabel">Add New Category</h5>
                            <span>Manage Category.</span>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    @csrf
                    <input type="hidden" name="category_id" id="locationId">

                    <div class="mb-3">
                        <label class="form-label">Title: <span>*</span></label>
                        <input type="text"
                            class="form-control {{ !Auth::user()->hasRole('super_admin') ? 'disabled-field' : '' }}"
                            name="title" id="locationTitle" placeholder="Enter Title">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description: <span>*</span></label>
                        <textarea class="form-control {{ !Auth::user()->hasRole('super_admin') ? 'disabled-field' : '' }}" name="description"
                            id="locationAddress" placeholder="Enter Description"></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Learner: </label>
                        <select class="form-control select2" name="learners[]" id="learner_id" multiple
                            data-placeholder="Select Learners">
                            <option value="">Select Learner</option>
                            @foreach ($learners as $learner)
                                <option value="{{ $learner->id }}">{{ $learner->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Group: </label>
                        <div class="{{ !Auth::user()->hasRole('super_admin') ? 'disabled-field' : '' }}">
                            <select class="form-control select2 " name="groups[]" id="group_id" multiple
                                data-placeholder="Select Groups">
                                <option value="">Select Learner</option>
                                @foreach ($groups as $group)
                                    <option value="{{ $group->id }}">{{ $group->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>


                    <div class="mb-3 cov-photo">
                        <label class="form-label">Image: <span>*</span></label>
                        <div class="up-pit-rel">
                            @if (Auth::user()->hasRole('super_admin'))
                                <div class="browser-file-bor form-input-icon browserbox bor-photobg">
                                    <div class="uploadpitcicon"><i class="ti ti-photo"></i></div>
                                    <div class="uploadOuter">
                                        <div class="photo-text-cover">Image </div>
                                        <span class="dragBox">
                                            <input type="file" name="image" onChange="show_preview(event)"
                                                accept="image/*" ondragover="support_drag()" ondrop="support_drop()"
                                                id="cover_image" />
                                        </span>
                                    </div>
                                </div>
                            @endif
                            <div class="photo-max-widht">
                                <div class="photoposi">
                                    <div id="preview_cover_image" class="file-img-prev"><img src=""
                                            alt=""></div>
                                    @if (Auth::user()->hasRole('super_admin'))
                                        <div class="closephoto"><a href="javascript:void(0);"><i
                                                    class="ti ti-x"></i></a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <span class="text-danger error-text image_error" id="image_error"></span>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status:</label>
                        <div class="status-radio">
                            <div class="form-check radio-div">
                                <input type="radio" name="status" value="1" id="status-active"
                                    class="form-check-input {{ !Auth::user()->hasRole('super_admin') ? 'disabled-field' : '' }}"
                                    checked>
                                <label for="status-active"
                                    class="form-check-label {{ !Auth::user()->hasRole('super_admin') ? 'radio-deactive disabled-field' : '' }}">Active</label>
                            </div>
                            <div class="form-check radio-div">
                                <input type="radio" name="status" value="0" id="status-inactive"
                                    class="form-check-input {{ !Auth::user()->hasRole('super_admin') ? 'disabled-field' : '' }}">
                                <label for="status-inactive"
                                    class="form-check-label {{ !Auth::user()->hasRole('super_admin') ? 'radio-deactive disabled-field' : '' }}">Inactive</label>
                            </div>
                            <span class="text-danger error-text status_error"></span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="bntsize table-sm-btn big-btn blackbg"
                    data-bs-dismiss="modal">Cancel</button>
                    <button id="submitBtn" type="submit"
                    class="bntsize table-sm-btn big-btn location_add_save redbg">Create</button>
                </div>
            </form>
        </div>
    </div>
</div>


@endsection
@section('script')
<script>
    $(document).ready(function() {
        // Open Modal
        $('#opencategoryModal').click(function() {
            $('#categoryForm')[0].reset(); // Reset form fields
            $('#adminModalLabel').text('Add New Category');
            $('#submitBtn').text('Submit');
            $('input[name="category_id"]').val("");
            $('#preview_cover_image img').attr('src', '');
            $('#image_error').text('');
            validator.resetForm();
            $('#categoryForm').find('.is-invalid').removeClass('is-invalid');
            $('#locationModal').modal('show');
        });

        let maxSizes = {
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
            if (!el.files.length) return true; // No file selected
            let ext = el.files[0].name.split('.').pop().toLowerCase();
            return types.includes(ext);
        }, function(types, el) {
            let fieldLabel = toCamelCase(el.name);
            $(".invalid-feedback").remove();
            return "Please upload " + fieldLabel.trim() + " in " + types.join(", ")
                .toUpperCase() + " format only.";
        });


        let validator = $("#categoryForm").validate({
            rules: {
                title: {
                    required: true,
                    maxlength: 255
                },
                description: {
                    required: true,
                    maxlength: 2000
                },
                image: {
                    required: function() {
                        return !$("#categoryForm input[name=category_id]").val();
                    },
                    fileType: maxSizes.image_type,
                    filesize: maxSizes.cover_image
                }
            },
            messages: {
                title: {
                    required: "Title is required.",
                    maxlength: "Title cannot exceed 100 characters."
                },
                description: {
                    required: "Description is required.",
                    maxlength: "Description cannot exceed 2000 characters."
                },
                image: {
                    required: "Image is required."
                }
            },
            errorPlacement: function(error, element) {
                if (element.attr("name") === "image") {
                    error.insertAfter(element.closest(".cov-photo").find(".up-pit-rel"));
                } else {
                    error.insertAfter(element);
                }
            },
            highlight: function(element) {
                $(element).addClass("is-invalid");
            },
            unhighlight: function(element) {
                $(element).removeClass("is-invalid");
            },
            submitHandler: function(form, event) {
                // $('#screenLoader').show();
                event.preventDefault();

                let category_id = $("#categoryForm input[name=category_id]").val();
                


                let updateUrl = "{{ route('janitorial_categories.update', ':id') }}";
                updateUrl = updateUrl.replace(':id', category_id);

                let url = category_id ? updateUrl : "{{ route('janitorial_categories.store') }}";

                let method = category_id ? "PUT" : "POST";

                // Create FormData object
                let formData = new FormData(form);
                formData.append("_method", method);

                $.ajax({
                    url: url,
                    method: "POST",
                    data: formData,
                    processData: false, // Prevent jQuery from processing data
                    contentType: false, // Prevent jQuery from setting contentType
                    success: function(response) {
                        if (response.success) {
                            $('#locationModal').modal('hide');
                            // category_table.ajax.reload();
                            show_success(response.message);
                            applyFilter();
                        }
                    },
                    error: function(response) {
                        if (response.status == 422) {
                            display_errors(response.responseJSON.errors);
                        } else {
                            show_error(response.message);
                        }
                    }
                });
            }
        });

        $(document).on('click', '.edit-btn', function() {

            $('#categoryForm')[0].reset()
            let category_id = $(this).data('id');
            $.get('{{ route('janitorial_categories.edit', ':id') }}'.replace(':id', category_id), function(
                category) {
                $('#adminModalLabel').text('Edit Category');
                $('#modalTitle').text('Edit Room');
                $('#submitBtn').text('Update');
                $('input[name="category_id"]').val(category.id);
                $('input[name="title"]').val(category.title);
                $('textarea[name="description"]').val(category.description);
                $('input[name="status"][value="' + category.status + '"]').prop('checked',
                    true);
                $('#cover_image').val('');
                if (category.image != null) {
                    categoryimage = "{{ asset('storage') }}/" + category.image;
                    $('.closephoto').show();
                } else {
                    categoryimage = '';
                }
                let selectedGroups = category.groups ? category.groups.map(g => g.id) : [];
                $('select[name="groups[]"]').val(selectedGroups);
                let selectedLearners = category.learners ? category.learners.map(l => l
                    .id) : [];
                $('select[name="learners[]"]').val(selectedLearners);
                $('#preview_cover_image img').attr('src', categoryimage);
                $('.file-img-prev img').css('display', 'block');
                validator.resetForm();
                $('#image_error').text('');
                $('#categoryForm').find(".is-invalid").removeClass("is-invalid");
                $('#locationModal').modal('show');
            });
        });
    });


    $(document).on('click', '.deletecategory', function(event) {
        let id = $(this).data('id');
        let $clickedBtn = $(this);
        $.ajax({
            url: "{{ route('janitorial_categories.isdeletable', ':id') }}".replace(':id', id),
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}"
            },
            success: function(response) {
                let form = $clickedBtn.closest('.delete-form');
                let title, text, btnName, new_url, method;
                if (response.is_deletable == true) {
                    title = 'Are you sure?';
                    text = response.message;
                    // 'You want to remove this Category? Once removed, it cannot be recovered.';
                    btnName = 'Delete';
                } else {
                    title = 'Alert!';
                    text = response.message;
                    btnName = 'Inactive';
                    new_url = '{{ route('janitorial_categories.deactive', ':id') }}'.replace(':id',
                        id);
                    method = 'POST';
                }
                Swal.fire({
                    title: title,
                    html: text,
                    icon: 'warning', // Set the icon to warning
                    showCancelButton: true, // Display a cancel button
                    confirmButtonText: btnName, // Text for the confirm button
                    customClass: {
                        popup: 'my-custom-popup cust-pop-mess delete-popup-note', // Custom class for the popup
                        title: 'my-custom-title', // Custom class for the title
                        confirmButton: 'btn btn-primary table-sm-btn big-btn redbg', // Custom class for the confirm button
                        cancelButton: 'btn btn-secondary table-sm-btn big-btn blackbg', // Custom class for the cancel button
                        icon: 'my-custom-icon swal2-warning'
                    }

                }).then((result) => {
                    if (result.isConfirmed) {
                        if (method == 'POST') {
                            // $('#screenLoader').show();
                            $.ajax({
                                url: new_url,
                                type: 'POST',
                                data: {
                                    _method: method,
                                    _token: '{{ csrf_token() }}'
                                },
                                success: function(response) {
                                    // category_table.ajax.reload();
                                    show_success(response.msg);
                                    applyFilter();
                                }
                            });
                        } else {
                            form.submit(); // Submit form if confirmed
                        }
                    }
                })
            },
            error: function(xhr) {
                show_error(response.message);
            }
        });
    });

    function display_errors(errors) {
        $("#categoryForm .error-text").text('');
        $("#categoryForm label.error").remove();
        $("#categoryForm .is-invalid").removeClass("is-invalid");
        $.each(errors, function(key, value) {
            let message = Array.isArray(value) ? value[0] : value;
            if (key === 'image') {
                $('#image_error').text(message);
                $('.cov-photo .browser-file-bor').addClass('is-invalid');
                return;
            }
            let field = $("#categoryForm [name='" + key + "']");
            if (field.length) {
                field.addClass('is-invalid');
                $('<label class="error"></label>').text(message).insertAfter(field.first());
            }
            $('.' + key + '_error').text(message);
        });
    }

    $("#cover_image").change(function() {
        $('#image_error').text('');
        if ($("#categoryForm").validate().element(this)) showPreview(this);
        else resetPreview();
    });

    function showPreview(input) {
        let reader = new FileReader();
        reader.onload = e => $("#preview_cover_image img").attr("src", e.target.result).show();
        reader.readAsDataURL(input.files[0]);
        $(".closephoto").show();
    }

    function resetPreview() {
        $("#preview_cover_image img").attr("src", "").hide();
        // $("#cover_image").val("");
        $(".closephoto").hide();
    }

    $(".closephoto").click(resetPreview);


    function show_preview(event) {
        var fileName = URL.createObjectURL(event.target.files[0]);
        var preview = document.getElementById("preview_cover_image");
        var previewImg = document.createElement("img");
        previewImg.setAttribute("src", fileName);
        preview.innerHTML = "";
        preview.appendChild(previewImg);
    }
</script>

<script>
    let isLoading = false;
    let currentSearch = ''; //  Track current search keyword
    $(document).scrollTop(0);
    applyFilter();
    $(document).ready(function() {
        $('#search_cat').on('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                applyFilter();
            }
        });
        $(document).scrollTop(0);

        // Infinite scroll handler
        $(window).on('scroll', function() {
            if (isLoading) return;
            if ($(window).scrollTop() + $(window).height() >= $(document).height() - 50) {
                const nextPageUrl = $('#next-page-url').val();
                if (nextPageUrl) {
                    loadMore(nextPageUrl);
                }
            }
        });
    });

    function applyFilter() {
        let currentSearch = ($('#search_cat').val() || '').trim();
        const $categoryList = $('#category-list').html('');
        $('.clsloader').show();

        $.get(`{{ route('janitorial_categories.index') }}?search=${encodeURIComponent(currentSearch)}`, function(data) {
            setTimeout(function() {

                if (!data.count) {
                    $categoryList.html(`
                        <div class="col-12">
                            <div class="messageler">
                                <div class="text-center w-100 p-2">
                                    <img src="{{ asset(Config::get('custom.no_data_image')) }}" />
                                </div>
                                <div class="text-center w-100 p-2 message-text">No Categories Found.</div>
                            </div>
                        </div>
                        `);
                    $('#next-page-url').val(data.nextPageUrl || '');
                    $('#total_cat').text('(' + data.count + ')');
                    $('.clsloader').hide();
                } else {

                    $('#total_cat').text('(' + data.count + ')');
                    $categoryList.html(data.html);
                    $('#next-page-url').val(data.nextPageUrl || '');
                    $('.clsloader').hide();
                }
            }, 600); // ?? Delay by 600 milliseconds
        });
    }

    function loadMore(url) {
        isLoading = true;
        $('.clsloader').show();
        if (currentSearch) {
            const connector = url.includes('?') ? '&' : '?';
            url += `${connector}search=${encodeURIComponent(currentSearch)}`;
        }
        $.get(url, function(data) {
            setTimeout(function() {
                $('#category-list').append(data.html);
                const nextPage = data.nextPageUrl || '';
                $('#next-page-url').val(nextPage);
                $('.clsloader').hide();
                isLoading = false;
            }, 600); // Always hide loader after 600 milliseconds
        }).fail(function() {
            isLoading = false;
            $('.clsloader').hide();
        });
    }
</script>
@endsection



{{-- // let url = category_id ? "{{ route('categories.update', '') }}/" + category_id : "{{ route('categories.store') }}"; --}}
