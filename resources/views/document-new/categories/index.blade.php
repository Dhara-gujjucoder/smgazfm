@extends('layouts.module')

@section('title')
Document categories
@endsection

<!-- Custom Style Section -->
@section('custom_style')
<link href="{{ asset('css/new-doc.css') }}" rel="stylesheet">
<script src="{{ asset('js/jquery.min.js') }}"></script>
@endsection

<!-- Content Section -->
@section('content')
<div class="main-content">
    <div class="dashboard-middle-wrapper dc-wrap">

        <!-- Page head -->
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
            <div>
                {{-- <p class="dc-eyebrow">SOW-02 · Controlled Document Governance · Copper Core Development Program</p> --}}
                <h2 class="fw-bold mb-1">Documents</h2>
                <p class="mb-0 text-muted">Create, classify, publish and govern every controlled document from one
                    version-aware repository.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="javascript:void(0)" class="btn btn-outline-secondary table-sm-btn big-btn">
                    <i class="ti ti-download"></i> Export repository</a>
                <a href="{{ route('admin.document.create') }}" class="btn table-sm-btn big-btn redbg">
                    <i class="ti ti-plus"></i> Create document</a>
            </div>
        </div>

        <!-- Tabs -->
        <div class="setting-tabs mb-3">
            <ul>
                <li><a href="{{ route('admin.document.dashboard') }}">Repository</a></li>
                <li><a href="{{ route('admin.document.categories.index') }}" class="active">Categories</a></li>
                <li><a href="{{ route('admin.document.workflow') }}">Workflow &amp; reviews</a></li>
                <li><a href="{{ route('admin.document.signature-matrices') }}">Signature matrices</a></li>
                <!-- <li><a href="javascript:void(0)">Audit history</a></li> -->
            </ul>
        </div>

        <!-- Stat cards (theme gradient boxes — same as dashboard) -->
        @include('document-new.partials.stat-cards')

        <!-- Section head -->
        <div class="dc-sec-head">
            <div>
                {{-- <p class="dc-eyebrow">Repository structure</p> --}}
                <h3>Document categories</h3>
                <p>Categories organize controlled content and can define default owners, review cycles and audience
                    boundaries.</p>
            </div>
            <a href="javascript:void(0)" class="btn table-sm-btn big-btn redbg" data-bs-toggle="modal"
                data-bs-target="#createCategoryModal"><i class="ti ti-plus"></i> Create category</a>
        </div>

        <!-- Classification cards -->
        <div class="dc-classcards">
            <div class="dc-classcard">
                <div class="dc-cc-ico red"><i class="ti ti-writing-sign"></i></div>
                <div>
                    <small>Primary classification</small>
                    <h4>Signature Required Document</h4>
                    <p>Creates version-specific user tasks, due dates, reminders and audit-ready acknowledgement
                        records.</p>
                    <div class="dc-examples">Examples: Drug &amp; Alcohol Policy · Safety Rules · Contractor
                        Acknowledgement</div>
                </div>
            </div>
            <div class="dc-classcard">
                <div class="dc-cc-ico blue"><i class="ti ti-file-text"></i></div>
                <div>
                    <small>Primary classification</small>
                    <h4>Company Document</h4>
                    <p>Appears in the permitted library and tracks views or downloads without creating a compliance
                        task by default.</p>
                    <div class="dc-examples">Examples: Insurance Requirements · Maps · Forms · Manuals · General
                        Guidance</div>
                </div>
            </div>
        </div>

        <!-- Category grid -->
        <div class="dc-grid">
            @foreach ($categories as $c)
            @php
                $cardColor = $c->cardColorClass();
            @endphp
            <div class="dc-cat {{ $cardColor }}">
                <div class="dc-cat-top">
                    <div class="dc-cat-ico {{ $cardColor }}"><i class="ti {{ $c->cardIcon() }}"></i></div>
                    <div class="info">
                        <h5>{{ $c->name }}</h5>
                        <span class="eyebrow {{ $cardColor }}">{{ $c->defaultOwner->name ?? 'Unassigned' }}</span>
                    </div>
                    <a href="javascript:void(0)" class="edit-category-btn" data-id="{{ $c->id }}" title="Edit category"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-pencil-bolt"><path stroke="none" d="M0 0h24v24H0z" fill="none" /><path d="M4 20h4l10.5 -10.5a2.828 2.828 0 1 0 -4 -4l-10.5 10.5v4" /><path d="M13.5 6.5l4 4" /><path d="M19 16l-2 3h4l-2 3" /></svg></a>
                    <a href="javascript:void(0)" class="delete-category-btn" data-id="{{ $c->id }}" data-name="{{ $c->name }}" data-docs="{{ (int) $c->documents_count }}" title="Delete category"><i class="ti ti-trash"></i></a>
                    <span class="dc-cat-badge">{{ $c->documents_count }} docs</span>
                </div>
                <div class="dc-cat-foot">
                    
                    <div class="col">
                        <small>Signature</small>
                        <b>{{ $c->signature_count }}</b>
                    </div>
                    <div class="col">
                        <small>Company</small>
                        <b>{{ $c->company_count }}</b>
                    </div>
                </div>
                <div class="dc-cat-actions">
                    <a href="{{ route('admin.document.dashboard', ['category' => $c->id]) }}" class="dc-view-btn">
                        <i class="ti ti-folder-open"></i>
                        <span>View category</span>
                        <i class="ti ti-arrow-right"></i>
                    </a>
                </div>
            </div>
            @endforeach

        </div>

    </div>

    <!-- Create Category Modal (theme modal pattern) -->
    <div class="modal fade addlearner-popup" id="createCategoryModal" tabindex="-1"
        aria-labelledby="createCategoryLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false" data-bs-focus="false">
        <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered enroll-lg-popup">
            <div class="modal-content">
                <form id="createCategoryForm" novalidate>
                <div class="modal-header">
                    <div class="mod-hed-flex">
                        <div class="mod-title-logo"><img
                                src="{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}"
                                alt=""></div>
                        <div class="modal-main-title">
                            <h5 class="modal-title" id="createCategoryLabel">Create a document category</h5>
                            <span>Define the repository structure and its default governance settings.</span>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                        @csrf
                        <input type="hidden" name="category_id" id="categoryId" value="">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="category_name">Category name <span class="text-danger">*</span></label>
                                <input type="text" name="category_name" id="category_name" class="form-control"
                                    placeholder="e.g. Environmental Standards" maxlength="255">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="default_owner_id">Default owner</label>
                                <select name="default_owner_id" id="default_owner_id" class="form-control select2" data-placeholder="Select a default owner">
                                    <option value=""></option>
                                    @foreach ($owners as $owner)
                                        <option value="{{ $owner->id }}">{{ $owner->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 mb-3">
                                <label for="category_description">Description</label>
                                <textarea name="description" id="category_description" class="form-control" rows="4"
                                    maxlength="2000"
                                    placeholder="Describe the documents that belong in this category."></textarea>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="default_review_cycle">Default review cycle</label>
                                <select name="default_review_cycle" id="default_review_cycle" class="form-control select2" data-placeholder="Select a review cycle">
                                    <option value=""></option>
                                    <option value="12">12 months</option>
                                    <option value="24">24 months</option>
                                    <option value="36">36 months</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="default_audience">Default audience</label>
                                <select name="default_audience" id="default_audience" class="form-control select2" data-placeholder="Set per document">
                                    <option value=""></option>
                                    @foreach ($audienceOptions as $value => $label)
                                        <option value="{{ $value }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="dc-modal-note">
                            <i class="ti ti-shield-check"></i>
                            <div class="classification-cls">
                                <b>Classification still controls compliance behavior</b>
                                <p>A category can contain both Signature Required Documents and Company Documents. Each
                                    document keeps its own classification and audience rule.</p>
                            </div>
                        </div>

                </div>
                        <div class="modal-footer mt-3">
                            <button type="button" class="bntsize table-sm-btn big-btn blackbg"
                                data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="bntsize table-sm-btn big-btn redbg" id="categorySubmitBtn">Create category</button>
                        </div>
                    </form>
            </div>
        </div>
    </div>
</div>
@endsection

<!-- Script Section -->
@section('script')
<script>
    const categoryStoreUrl = '{{ route('admin.document.categories.store') }}';
    const categoryEditUrl = '{{ route('admin.document.categories.edit', ['id' => '__ID__']) }}';
    const categoryUpdateUrl = '{{ route('admin.document.categories.update', ['id' => '__ID__']) }}';
    const categoryDeleteUrl = '{{ route('admin.document.categories.destroy', ['id' => '__ID__']) }}';

    function clearCategoryErrors() {
        $('#createCategoryForm .invalid-feedback').remove();
        $('#createCategoryForm .is-invalid').removeClass('is-invalid');
    }

    function showCategoryError(name, message) {
        var $field = $('#createCategoryForm [name="' + name + '"]').first();
        if (!$field.length) {
            return;
        }
        $field.addClass('is-invalid');
        var $error = $('<div class="invalid-feedback d-block" role="alert"></div>');
        $error.append($('<strong></strong>').text(message));
        if ($field.hasClass('select2') || $field.hasClass('select2-hidden-accessible')) {
            $field.next('.select2').after($error);
        } else {
            $field.after($error);
        }
    }

    function validateCategoryForm() {
        clearCategoryErrors();
        var ok = true;
        var name = $.trim($('#createCategoryForm [name="category_name"]').val() || '');
        var description = $.trim($('#createCategoryForm [name="description"]').val() || '');

        if (!name) {
            showCategoryError('category_name', 'The category name field is required.');
            ok = false;
        } else if (name.length > 255) {
            showCategoryError('category_name', 'The category name may not be greater than 255 characters.');
            ok = false;
        }

        if (description.length > 2000) {
            showCategoryError('description', 'The description may not be greater than 2000 characters.');
            ok = false;
        }

        return ok;
    }

    function resetCategoryForm() {
        $('#createCategoryForm')[0].reset();
        $('#categoryId').val('');
        clearCategoryErrors();
        $('#createCategoryLabel').text('Create a document category');
        $('#categorySubmitBtn').text('Create category');
        $('#createCategoryForm select[name="default_owner_id"]').val('');
        $('#createCategoryForm select[name="default_review_cycle"]').val('');
        $('#createCategoryForm select[name="default_audience"]').val('');
        $('#createCategoryForm select.select2').trigger('change');
        $('#categorySubmitBtn').prop('disabled', false).find('.spinner-border').remove();
    }

    function fillCategoryForm(category) {
        $('#categoryId').val(category.id || '');
        $('#createCategoryForm input[name="category_name"]').val(category.name || '');
        $('#createCategoryForm textarea[name="description"]').val(category.description || '');
        $('#createCategoryForm select[name="default_owner_id"]').val(category.default_owner_id ? String(category.default_owner_id) : '');
        $('#createCategoryForm select[name="default_review_cycle"]').val(category.default_review_cycle ? String(category.default_review_cycle) : '');
        $('#createCategoryForm select[name="default_audience"]').val(category.default_audience || '');
        $('#createCategoryForm select.select2').trigger('change');
        $('#createCategoryLabel').text('Edit a document category');
        $('#categorySubmitBtn').text('Update category');
    }

    $('.setting-tabs ul li a').on('click', function() {
        if ($(this).attr('href') === 'javascript:void(0)') {
            $('.setting-tabs ul li a').removeClass('active');
            $(this).addClass('active');
        }
    });

    $('[data-bs-target="#createCategoryModal"]').on('click', function() {
        resetCategoryForm();
    });

    $(document).on('click', '.edit-category-btn', function(e) {
        e.preventDefault();
        var id = $(this).attr('data-id');
        if (!id) {
            return;
        }

        $.ajax({
            url: categoryEditUrl.replace('__ID__', id),
            type: 'GET',
            success: function(response) {
                var category = response.data || {};
                var $modal = $('#createCategoryModal');
                $modal.one('shown.bs.modal', function() {
                    fillCategoryForm(category);
                });
                $modal.modal('show');
                if ($modal.hasClass('show')) {
                    fillCategoryForm(category);
                }
            },
            error: function() {
                show_error('Unable to load category details.');
            }
        });
    });

    $('#createCategoryModal').on('shown.bs.modal', function() {
        $(this).find('select.select2').each(function() {
            if ($(this).hasClass('select2-hidden-accessible')) {
                $(this).select2('destroy');
            }
            $(this).select2({
                placeholder: $(this).data('placeholder') || 'Select an option',
                allowClear: true,
                dropdownParent: $('#createCategoryModal'),
                width: '100%'
            });
        });
    });

    $('#createCategoryModal').on('hidden.bs.modal', function() {
        resetCategoryForm();
    });

    $('#createCategoryForm').on('submit', function(e) {
        e.preventDefault();
        if (!validateCategoryForm()) {
            return;
        }

        let categoryId = $('#categoryId').val();
        let url = categoryId ? categoryUpdateUrl.replace('__ID__', categoryId) : categoryStoreUrl;
        let $submitBtn = $(this).find('button[type="submit"]');
        $submitBtn.prop('disabled', true);
        $submitBtn.find('.spinner-border').remove();
        $submitBtn.append(
            '<span class="spinner-border spinner-border-sm ms-2" role="status" aria-hidden="true"></span>');

        $.ajax({
            url: url,
            type: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                $submitBtn.prop('disabled', false);
                $submitBtn.find('.spinner-border').remove();
                $('#createCategoryModal').modal('hide');
                show_success(response.msg);
                setTimeout(function() {
                    window.location.reload();
                }, 1200);
            },
            error: function(xhr) {
                $submitBtn.prop('disabled', false);
                $submitBtn.find('.spinner-border').remove();
                if (xhr.status === 422) {
                    var errors = xhr.responseJSON.errors || {};
                    clearCategoryErrors();
                    for (var field in errors) {
                        if (errors.hasOwnProperty(field)) {
                            showCategoryError(field, errors[field].join(', '));
                        }
                    }
                } else if (xhr.status === 404) {
                    show_error('Category not found.');
                } else {
                    var fallback = categoryId ? 'Category not updated, please try again.' : 'Category not created, please try again.';
                    var message = (xhr.responseJSON && xhr.responseJSON.msg) ? xhr.responseJSON.msg : fallback;
                    show_error(message);
                }
            }
        });
    });

    $(document).on('click', '.delete-category-btn', function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        var name = $(this).data('name') || 'this category';
        var docs = parseInt($(this).data('docs'), 10) || 0;
        var swalClasses = {
            popup: 'my-custom-popup cust-pop-mess delete-popup-note',
            title: 'my-custom-title',
            confirmButton: 'btn btn-primary table-sm-btn big-btn redbg',
            cancelButton: 'btn btn-secondary table-sm-btn big-btn blackbg',
            icon: 'my-custom-icon swal2-warning'
        };

        if (docs > 0) {
            var label = docs === 1 ? 'document' : 'documents';
            Swal.fire({
                title: 'Cannot delete category',
                html: 'This category cannot be deleted because it contains <strong>' + docs + '</strong> ' + label +
                    '. Remove or reassign those documents first.',
                icon: 'warning',
                confirmButtonText: 'Close',
                customClass: swalClasses
            });
            return;
        }

        Swal.fire({
            title: 'Are you sure?',
            html: 'Are you sure you want to delete <strong>' + $('<div>').text(name).html() + '</strong>? This cannot be undone.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Delete',
            customClass: swalClasses
        }).then(function(result) {
            if (!result.isConfirmed) {
                return;
            }

            $.ajax({
                url: categoryDeleteUrl.replace('__ID__', id),
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    show_success((response && response.msg) || 'Category deleted successfully.');
                    setTimeout(function() {
                        window.location.reload();
                    }, 600);
                },
                error: function(xhr) {
                    var message = (xhr.responseJSON && xhr.responseJSON.msg)
                        || 'This category cannot be deleted.';
                    Swal.fire({
                        title: 'Cannot delete category',
                        html: message,
                        icon: 'warning',
                        confirmButtonText: 'Close',
                        customClass: swalClasses
                    });
                }
            });
        });
    });
</script>
@endsection