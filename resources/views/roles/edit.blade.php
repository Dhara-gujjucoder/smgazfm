@extends('layouts.main')

@section('title')
    {{ $page_title ?? 'Edit Role' }}
@endsection

@section('content')
    <div class="fillter-add-row">
        <div class="fil-left-col">
            <div class="fil-exp-btns">
                <a href="{{ route('roles.index') }}" class="table-sm-btn big-btn whiteborder-btn">
                    <i class="ti ti-arrow-left"></i> Back to Roles
                </a>
            </div>
        </div>
    </div>

    <div class="user-profile-sec">
        <div class="profile-form-box">
            <h4>Edit Role: {{ $role->title ?: $role->name }}</h4>

            <form action="{{ route('roles.update', $role->id) }}" method="POST" id="roleForm">
                @csrf
                @method('PUT')

                <div class="row col-md-12">
                    <div class="col-md-6 mb-3">
                        <label>Role Name: <span>*</span></label>
                        <input type="text" name="title" class="form-control"
                            value="{{ old('title', $role->title) }}" placeholder="Enter role name" required>
                        @error('title')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Role Slug:</label>
                        <input type="text" name="name" class="form-control" readonly
                            value="{{ $role->name }}">
                        <div>
                            <small>Note: Slug is system-defined and cannot be changed.</small>
                        </div>
                    </div>

                    <div class="col-md-12 mb-2">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <h5 class="mb-0">Permissions</h5>
                            <div>
                                <button type="button" class="table-sm-btn big-btn whiteborder-btn" id="selectAllPermissions">
                                    Select All
                                </button>
                                <button type="button" class="table-sm-btn big-btn whiteborder-btn" id="clearAllPermissions">
                                    Clear All
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12 mb-3">
                        <div class="row">
                            @forelse ($permissions as $permission)
                                <div class="col-md-4 mb-2">
                                    <div class="checkboxcls">
                                        <input type="checkbox" class="permission-check" id="perm_{{ $permission->id }}"
                                            name="permissions[]" value="{{ $permission->name }}"
                                            {{ in_array($permission->id, $rolePermissions) ? 'checked' : '' }}>
                                        <label for="perm_{{ $permission->id }}">{{ $permission->name }}</label>
                                    </div>
                                </div>
                            @empty
                                <div class="col-12">
                                    <p class="text-muted mb-0">No permissions found.</p>
                                </div>
                            @endforelse
                        </div>
                        @error('permissions')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                        @error('permissions.*')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="pro-submitbtn">
                        <button type="submit" class="bntsize table-sm-btn big-btn blackbg">Update</button>
                        <a href="{{ route('roles.index') }}" class="bntsize table-sm-btn big-btn redbg">Cancel</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('script')
<script>
    $('#selectAllPermissions').on('click', function() {
        $('.permission-check').prop('checked', true);
    });

    $('#clearAllPermissions').on('click', function() {
        $('.permission-check').prop('checked', false);
    });

    $("#roleForm").validate({
        rules: {
            title: {
                required: true,
                maxlength: 255
            }
        },
        messages: {
            title: {
                required: "Role name is required.",
                maxlength: "Role name cannot exceed 255 characters."
            }
        },
        errorPlacement: function(error, element) {
            error.insertAfter(element);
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
