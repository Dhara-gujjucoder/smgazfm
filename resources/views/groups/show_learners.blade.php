@extends('layouts.main')
@section('content')
@section('title')
    {{ $page_title }}
@endsection

<section class="page-content common-wrap-box">
    <div class="row ">
        <div class="">
             <div class="fil-left-col">
            <div class="fil-exp-btns">
                <a href="javascript:void(0)" class="table-sm-btn big-btn bluebg" id="opencategoryModal">
                    <i class="ti ti-plus"></i> Add New Learner
                </a>
            </div>
        </div>
            <div class="hide_entries">
                <div class="col-sm-12">
                    <div
                        class="commontable tablesection table-responsive invoice-table oddeven-table camp-tab-dark-color ">
                        <table class="table" id="users">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Invite Learners Modal --}}
<div class="modal fade" id="inviteLearnerModal" tabindex="-1" aria-labelledby="inviteLearnerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable modal-dialog-centered invite-learner-sec">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title" id="inviteLearnerModalLabel">Add Learners</h5>
                    <p class="text-muted mb-0" style="font-size:13px;">Manage list of learners in group.</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="d-flex justify-content-end gap-2 mb-3">
                    <div class="count-cap">Learners : <span id="modal_learners_count">0</span></div>
                </div>

                <div class="search-panel">
                    <div class="search-result">
                        <div class="row">
                            {{-- LEFT: Available Learners --}}
                            <div class="col-lg-6 position-relative left-list" id="group_left_panel">
                                <div class="form-setting form-search">
                                    <i class="ti ti-search"></i>
                                    <input type="text" class="form-control form-control-small"
                                        id="group_learner_left_search" placeholder="Search Learners">
                                    <div class="like-tooltip ms-2">
                                        <i class="ti ti-info-square-rounded"></i>
                                        <div class="note-box"><strong>Note: </strong>Search the learners you'd like to add to this group.</div>
                                    </div>
                                </div>
                                <div class="add_all_btn">
                                    <button type="button" class="table-sm-btn redbg" id="group_learner_addAllBtn">ADD ALL</button>
                                </div>
                                <div id="group_learner_left_list" class="loader-vertical-center">
                                    <div id="group_learner_left_loader" class="loader-overlay add-remove-loader" style="display:none;">
                                        <div class="spinner-border text-primary" role="status"></div>
                                    </div>
                                    <div class="card-cls learner_card-section">
                                        <div class="card-cls-flex-body">
                                            <button type="button" class="table-sm-btn bluebg m-auto flex-shrink-0"
                                                id="group_loadMoreLearners" style="display:none;">Load More</button>
                                        </div>
                                    </div>
                                </div>
                                <div class="note-box mt-2"><strong>Note: </strong>We have displayed the default 100 learners here. To load more learners, please use the "Load More" button at the bottom of the list. Also, by using the "Add All" button, you will be able to Add only the learners that are currently loaded.</div>
                            </div>

                            {{-- RIGHT: Selected Learners --}}
                            <div class="col-lg-6 position-relative right-list" id="group_right_panel">
                                <div class="form-setting form-search">
                                    <i class="ti ti-search"></i>
                                    <input type="text" class="form-control form-control-small"
                                        id="group_learner_right_search" placeholder="Search Learners">
                                    <div class="like-tooltip ms-2">
                                        <i class="ti ti-info-square-rounded"></i>
                                        <div class="note-box"><strong>Note: </strong>Search the learners you'd like to remove from selection.</div>
                                    </div>
                                </div>
                                <div class="remove_all_btn">
                                    <button type="button" class="table-sm-btn redbg" id="group_learner_removeAllBtn">REMOVE ALL</button>
                                </div>
                                <div id="group_learner_right_list">
                                    <div class="card-cls learner_card-section"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary table-sm-btn big-btn blackbg" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary table-sm-btn big-btn redbg" id="saveGroupLearners">Save changes</button>
            </div>
        </div>
    </div>
</div>

@endsection
@section('script')
<script>
    var groupId = '{{ $id }}';

    // ===================== DataTable =====================
    var users_table = $('#users').DataTable({
        "pageLength": '{{ Config::get('custom.pagination_limit')}}',
        responsive: true,
        "dom": 'frtip',
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('groups.show_learners', ':id') }}".replace(':id', groupId)
        },
        columns: [
            { data: 'name',   name: 'name',   searchable: true },
            { data: 'email',  name: 'email',  searchable: true },
            { data: 'action', name: 'action', orderable: false, searchable: false },
        ],
        "language": {
            "paginate": {
                "previous": '<i class="ti ti-chevron-left"></i>',
                "next":     '<i class="ti ti-chevron-right"></i>'
            }
        },
    });

    // ===================== Remove Learner =====================
    $(document).on('click', '.deleteUser', function(event) {
        event.preventDefault();
        let gId   = $(this).data('id');
        let userId = $(this).data('user-id');
        let url    = "{{ route('groups.removeUser', [':groupId', ':userId']) }}"
                        .replace(':groupId', gId).replace(':userId', userId);

        Swal.fire({
            title: 'Are you sure?',
            text: 'You want to remove this Learner from the Group? Once removed, it cannot be recovered.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Delete',
            customClass: {
                popup: 'my-custom-popup cust-pop-mess',
                title: 'my-custom-title',
                confirmButton: 'btn btn-primary table-sm-btn big-btn redbg',
                cancelButton: 'btn btn-secondary table-sm-btn big-btn blackbg',
                icon: 'my-custom-icon swal2-warning'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: url, type: 'POST',
                    data: { _method: 'DELETE', _token: '{{ csrf_token() }}' },
                    success: function(response) {
                        show_success(response.message);
                        users_table.ajax.reload();
                    }
                });
            }
        });
    });

    // ===================== Invite Modal =====================
    var glPage = 1;
    var glSearch = '';
    var glLoading = false;
    var glHasMore = true;

    // Pre-load existing members from server
    var selectedLearners = {};
    @foreach($existing_members as $member)
        selectedLearners[{{ $member['id'] }}] = {
            id:            {{ $member['id'] }},
            name:          @json($member['name']),
            email:         @json($member['email']),
            profile_image: @json($member['profile_image']),
        };
    @endforeach

    function getRightCardHtml(id, name, email, img) {
        return `<div class="card" data-id="${id}">
            <div class="card-img">
                <img class="ler-fav-main-img" src="${img}" alt="">
            </div>
            <div class="card-body p-0">
                <h5 class="card-title">${name}</h5>
                <p class="card-email">${email}</p>
            </div>
            <div class="check-box">
                <button type="button" class="btn gl-remove-from-right" data-id="${id}">
                    <i class="ti ti-trash"></i>
                </button>
            </div>
        </div>`;
    }

    function updateModalCount() {
        $('#modal_learners_count').text(Object.keys(selectedLearners).length);
    }

    function getExcludedIds() {
        return Object.keys(selectedLearners).join(',');
    }

    function fetchGroupLearners() {
        if (glLoading || !glHasMore) return;
        glLoading = true;
        $('#group_learner_left_loader').show();
        $('#group_loadMoreLearners').show();

        $.ajax({
            url: "{{ route('group.learners.get') }}",
            type: 'GET',
            data: { search: glSearch, page: glPage, selected_ids: getExcludedIds() },
            success: function(res) {
                $('#group_loadMoreLearners').before(res.html);
                glHasMore = res.next_page;
                glPage++;
                if (!glHasMore) $('#group_loadMoreLearners').hide();
            },
            complete: function() {
                glLoading = false;
                $('#group_learner_left_loader').hide();
            }
        });
    }

    // Open modal — right list pre-populated from page-load data, left excludes them
    $('#opencategoryModal').on('click', function() {
        glPage = 1; glSearch = ''; glHasMore = true;
        $('#group_learner_left_list .card').remove();
        $('#group_learner_right_list .card-cls').empty();

        Object.values(selectedLearners).forEach(function(m) {
            $('#group_learner_right_list .card-cls').append(getRightCardHtml(m.id, m.name, m.email, m.profile_image));
        });

        updateModalCount();
        fetchGroupLearners();
        $('#inviteLearnerModal').modal('show');
    });

    // Load more
    $(document).on('click', '#group_loadMoreLearners', function() {
        fetchGroupLearners();
    });

    // Search left
    $('#group_learner_left_search').on('keyup', function() {
        clearTimeout(window._glSearchTimer);
        glSearch = $(this).val();
        glPage = 1; glHasMore = true;
        window._glSearchTimer = setTimeout(function() {
            $('#group_learner_left_list .card').remove();
            fetchGroupLearners();
        }, 400);
    });

    // Search right (filter visible)
    $('#group_learner_right_search').on('keyup', function() {
        let kw = $(this).val().toLowerCase();
        $('#group_learner_right_list .card').each(function() {
            let name  = $(this).find('.card-title').text().toLowerCase();
            let email = $(this).find('.card-email').text().toLowerCase();
            $(this).toggle(name.includes(kw) || email.includes(kw));
        });
    });

    // Add individual learner via checkbox
    $(document).on('change', '#group_learner_left_list .add-to-right', function() {
        if (!this.checked) return;
        let id    = $(this).data('id');
        let name  = $(this).data('name');
        let email = $(this).data('email');
        let img   = $(this).data('img');

        if ($(`#group_learner_right_list .card[data-id='${id}']`).length) {
            this.checked = false; return;
        }
        selectedLearners[id] = { id, name, email, img };
        $('#group_learner_right_list .card-cls').append(getRightCardHtml(id, name, email, img));
        $(this).closest('.card').hide();
        this.checked = false;
        updateModalCount();
    });

    // Add all visible on left
    $(document).on('click', '#group_learner_addAllBtn', function() {
        $('#group_learner_left_list .card:visible').each(function() {
            let $cb   = $(this).find('.add-to-right');
            let id    = $cb.data('id');
            let name  = $cb.data('name');
            let email = $cb.data('email');
            let img   = $cb.data('img');
            if ($(`#group_learner_right_list .card[data-id='${id}']`).length) return;
            selectedLearners[id] = { id, name, email, img };
            $('#group_learner_right_list .card-cls').append(getRightCardHtml(id, name, email, img));
            $(this).hide();
        });
        updateModalCount();
    });

    // Remove individual from right
    $(document).on('click', '.gl-remove-from-right', function() {
        let id = $(this).data('id');
        delete selectedLearners[id];
        $(this).closest('.card').remove();
        $(`#group_learner_left_list .card[data-id='${id}']`).show();
        updateModalCount();
    });

    // Remove all from right
    $(document).on('click', '#group_learner_removeAllBtn', function() {
        $('#group_learner_right_list .card-cls .card').each(function() {
            let id = $(this).data('id');
            $(`#group_learner_left_list .card[data-id='${id}']`).show();
        });
        $('#group_learner_right_list .card-cls').empty();
        selectedLearners = {};
        updateModalCount();
    });

    // Save changes
    $('#saveGroupLearners').on('click', function() {
        let ids = Object.keys(selectedLearners).map(Number);
        if (!ids.length) {
            show_error('Please select at least one learner.');
            return;
        }
        let $btn = $(this);
        $btn.text('Saving...').prop('disabled', true);

        $.ajax({
            url:  "{{ route('groups.addUsers', ':group') }}".replace(':group', groupId),
            type: 'POST',
            data: { _token: '{{ csrf_token() }}', user_ids: ids },
            success: function(res) {
                show_success(res.message);
                $('#inviteLearnerModal').modal('hide');
                users_table.ajax.reload();
            },
            error: function(res) {
                show_error(res.responseJSON?.message ?? 'Something went wrong.');
            },
            complete: function() {
                $btn.text('Save changes').prop('disabled', false);
            }
        });
    });
</script>
@endsection
