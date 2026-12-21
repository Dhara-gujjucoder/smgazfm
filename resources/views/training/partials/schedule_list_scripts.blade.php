@php
    // Shared list-action scripts for training schedule cards
@endphp
<script>
         $(document).on('click', '.view-recurring-btn', function() {
             var id = $(this).data('id');
             var defaultIcon = '{{ getFavicon(get_general_settings()->favicon) ?? asset('images/favicon.png') }}';
             $('#recurringModalContent').hide();
             $('#recurringModalLoader').show();
             $('#recurringModalTitle').text('Recurring Details');
             $('#recurringModalSubtitle').text('View the current meeting and other meetings in this series.');
             $('#recurringModalIcon').attr('src', defaultIcon);
             $('#r-current-meeting').empty();
             $('#r-occurrences-cards').empty();
             $('#recurringDetailsModal').modal('show');

             $.ajax({
                 url: '{{ route('class_schedule.recurring_details', ':id') }}'.replace(':id', id),
                 type: 'GET',
                 success: function(res) {
                     $('#recurringModalLoader').hide();
                     if (!res.success) { show_error(res.message || 'Error loading details.'); return; }
                     $('#recurringModalTitle').text(res.title || 'Recurring Details');
                     $('#recurringModalSubtitle').text(res.subtitle || 'View the current meeting and other meetings in this series.');
                     if (res.icon_url) { $('#recurringModalIcon').attr('src', res.icon_url); }
                     $('#r-current-meeting').html(res.current_html || '');
                     $('#r-occurrences-cards').html(res.html || '');
                     $('#recurringModalContent').show();
                 },
                 error: function() {
                     $('#recurringModalLoader').hide();
                     show_error('Failed to load recurring schedule details.');
                 }
             });
         });

         $(document).on('click', 'a.edit-btn[data-recurring="1"]', function(event) {
             event.preventDefault();
             let id = $(this).data('id');
             let fallbackUrl = $(this).attr('href');

             $.ajax({
                 url: "{{ route('training.iseditable', ':id') }}".replace(':id', id),
                 type: "POST",
                 data: {
                     _token: "{{ csrf_token() }}"
                 },
                 success: function(response) {
                     if (response.is_editable === true) {
                         window.location.href = response.edit_url || fallbackUrl;
                         return;
                     }

                     Swal.fire({
                         title: 'Edit Not Allowed',
                         html: response.message || 'This recurring schedule cannot be edited because one or more learners have already been marked present in this series.',
                         icon: 'warning',
                         confirmButtonText: 'OK',
                         customClass: {
                             popup: 'my-custom-popup cust-pop-mess delete-popup-note',
                             title: 'my-custom-title',
                             confirmButton: 'btn btn-primary table-sm-btn big-btn blackbg',
                             icon: 'my-custom-icon swal2-warning'
                         }
                     });
                 },
                 error: function() {
                     show_error("Something went wrong.");
                 }
             });
         });

         $(document).on('click', '.deleteTraining', function(event) {
             let id = $(this).data('id');
             let $clickedBtn = $(this);
             let isRecurring = String($clickedBtn.data('recurring') || '') === '1';

             if (isRecurring) {
                 openSeriesActionPopup(id, 'delete', $clickedBtn);
                 return;
             }

             let newStatus = 4; // Cancelled status
             $.ajax({
                 url: "{{ route('training.isdeletable', ':id') }}".replace(':id', id),
                 type: "POST",
                 data: {
                     _token: "{{ csrf_token() }}"
                 },
                 success: function(response) {
                     let title, content, btnName, new_url = null,
                         method = null;

                     if (response.is_deletable === true) {
                         // ✔ case 1: deletable → show delete confirm
                         title = 'Are you sure?';
                         content = response.message;
                         btnName = 'Delete';
                         method = 'DELETE';
                         new_url = '{{ route('class_schedule.destroy', ':id') }}'.replace(
                             ':id',
                             id);
                     } else {
                         // ✔ case 2: not deletable → cancel training
                         title = 'Alert!';
                         content = response.message;
                         btnName = 'Cancel Training';
                         method = 'POST';
                         new_url =
                             "{{ route('training.cancel', ['id' => ':id']) }}"
                             .replace(':id', id);
                     }

                     Swal.fire({
                         title: title,
                         html: content,
                         icon: 'warning',
                         showCancelButton: true,
                         confirmButtonText: btnName,
                         customClass: {
                             popup: 'my-custom-popup cust-pop-mess delete-popup-note',
                             title: 'my-custom-title',
                             confirmButton: 'btn btn-primary table-sm-btn big-btn redbg',
                             cancelButton: 'btn btn-secondary table-sm-btn big-btn blackbg',
                             icon: 'my-custom-icon swal2-warning'
                         }
                     }).then((result) => {
                         if (result.isConfirmed) {

                             $.ajax({
                                 url: new_url,
                                 type: 'POST',
                                 data: {
                                     _method: method,
                                     _token: '{{ csrf_token() }}'
                                 },
                                 success: function(response) {
                                     loadData();
                                     show_success(response.message);
                                     let parent = $clickedBtn.parent();

                                     parent.find(".edit-btn")
                                         .hide(); // first sibling
                                     parent.find(".deleteTraining")
                                         .hide(); // second sibling
                                     parent.find(".cancelTraining")
                                         .hide();
                                     $clickedBtn.hide();
                                 }
                             });

                         }
                     });
                 },
                 error: function(xhr) {
                     show_error("Something went wrong.");
                 }
             });
         });

         $(document).on('click', '.cancelTraining', function(event) {
             let id = $(this).data('id');
             let $clickedBtn = $(this);
             let isRecurring = String($clickedBtn.data('recurring') || '') === '1';

             if (isRecurring) {
                 openSeriesActionPopup(id, 'cancel', $clickedBtn);
                 return;
             }

             Swal.fire({
                 title: 'Are you sure want to cancel this schedule?',
                 html: 'All learners and instructors will be notified via email about the cancellation.',
                 icon: 'warning',
                 showCancelButton: true,
                 confirmButtonText: 'Cancel Training',
                 customClass: {
                     popup: 'my-custom-popup cust-pop-mess delete-popup-note',
                     title: 'my-custom-title',
                     confirmButton: 'btn btn-primary table-sm-btn big-btn redbg',
                     cancelButton: 'btn btn-secondary table-sm-btn big-btn blackbg',
                     icon: 'my-custom-icon swal2-warning'
                 }
             }).then((result) => {
                 if (result.isConfirmed) {

                     $.ajax({
                         url: "{{ route('training.cancel', ['id' => ':id']) }}"
                             .replace(':id', id),
                         type: 'POST',
                         data: {
                             _method: 'POST',
                             _token: '{{ csrf_token() }}'
                         },
                         success: function(response) {
                             loadData();
                             show_success(response.message);
                             // Hide clicked cancel button

                             let parent = $clickedBtn.parent();

                             parent.find(".edit-btn").hide(); // first sibling
                             parent.find(".deleteTraining").hide(); // second sibling
                             $clickedBtn.hide();
                         }
                     });

                 }
             });
         });

         function openSeriesActionPopup(id, action, $clickedBtn) {
             let previewUrl = "{{ route('training.series_action_preview', ':id') }}".replace(':id', id) +
                 '?action=' + encodeURIComponent(action);
             let confirmUrl = action === 'delete' ?
                 "{{ route('training.delete_series', ':id') }}".replace(':id', id) :
                 "{{ route('training.cancel_series', ':id') }}".replace(':id', id);
             let title = action === 'delete' ? 'Delete Recurring Schedule?' : 'Cancel Recurring Schedule?';
             let confirmText = action === 'delete' ? 'Delete' : 'Cancel Training';

             $.ajax({
                 url: previewUrl,
                 type: 'GET',
                 success: function(response) {
                     if (!response.success) {
                         show_error(response.message || 'Unable to load series details.');
                         return;
                     }

                     let hasTargets = Number(response.target_count || 0) > 0;

                     Swal.fire({
                         title: title,
                         html: response.html,
                         icon: 'warning',
                         showConfirmButton: hasTargets,
                         showCancelButton: true,
                         confirmButtonText: confirmText,
                         cancelButtonText: hasTargets ? 'Cancel' : 'Close',
                         width: '70%',
                         customClass: {
                             popup: 'my-custom-popup cust-pop-mess delete-popup-note series-action-swal cancel-series-swal',
                             title: 'my-custom-title',
                             actions: 'series-action-swal-actions',
                             confirmButton: 'btn table-sm-btn redbg series-action-confirm-btn',
                             cancelButton: 'btn table-sm-btn blackbg series-action-cancel-btn',
                             icon: 'my-custom-icon swal2-warning',
                             htmlContainer: 'series-action-swal-body'
                         }
                     }).then((result) => {
                         if (!result.isConfirmed || !hasTargets) {
                             return;
                         }

                         $.ajax({
                             url: confirmUrl,
                             type: 'POST',
                             data: {
                                 _token: '{{ csrf_token() }}'
                             },
                             success: function(res) {
                                 loadData();
                                 show_success(res.message);
                                 $('#recurringDetailsModal').modal('hide');
                                 let parent = $clickedBtn.parent();
                                 parent.find('.edit-btn').hide();
                                 parent.find('.deleteTraining').hide();
                                 parent.find('.cancelTraining').hide();
                                 $clickedBtn.hide();
                             },
                             error: function() {
                                 show_error('Something went wrong.');
                             }
                         });
                     });
                 },
                 error: function() {
                     show_error('Failed to load recurring schedule details.');
                 }
             });
         }

         $(document).on('click', '.revertTraining', function() {

             let id = $(this).data('id');
             //  alert(id);
             let $clickedBtn = $(this);
             let newStatus = 4; // Cancelled status

             Swal.fire({
                 title: 'Are you sure want to reschedule this training?',
                 html: 'All learners and instructors will be notified via email about the updated schedule.',
                 icon: 'warning',
                 showCancelButton: true,
                 confirmButtonText: 'Revert Training',
                 customClass: {
                     popup: 'my-custom-popup cust-pop-mess delete-popup-note',
                     title: 'my-custom-title',
                     confirmButton: 'btn btn-primary table-sm-btn big-btn redbg',
                     cancelButton: 'btn btn-secondary table-sm-btn big-btn blackbg',
                     icon: 'my-custom-icon swal2-warning'
                 }
             }).then((result) => {
                 if (result.isConfirmed) {

                     $.ajax({
                         url: '{{ route('training.revert', ':id') }}'.replace(':id', id),
                         type: 'POST',
                         data: {
                             _token: '{{ csrf_token() }}'
                         },
                         success: function(response) {
                             if (response.success) {
                                 show_success(response.message);
                             } else {
                                 show_error(response.message);
                             }
                             loadData();
                             // Hide clicked cancel button

                             let parent = $clickedBtn.parent();

                             parent.find(".revertTraining").hide(); // first sibling
                             //  parent.find(".deleteTraining").hide(); // second sibling
                             $clickedBtn.hide();
                         }
                     });
                 }
             });
         });
         /*=============================== Invite learners script    ===============================*/

         /* ========================= GLOBAL STATE ========================= */

         window.selected_learner = [];
         window.selected_group = [];

         window.preselected_learners = [];
         window.preselected_groups = [];

         /* ========================= HTML BUILDER ========================= */

         function getHtml(id, name, email, img, learner_type, learner_count, isPreRequired) {

             let cardHtml = `<div class="card"
                        data-id="${id}"
                        data-name="${name}"
                        data-email="${email ?? ''}"
                        data-img="${img ?? ''}"
                        data-learners-count="${learner_count || 0}">`;

             if (img) {
                 cardHtml += `<div class="card-img"><img src="${img}" class="img-fluid"></div>`;
             }

             cardHtml += `<div class="card-body p-0">
                        <h5 class="card-title">${name}</h5>
                        <p class="card-email">
                            ${email ? email : (learner_count ? 'Learners: ' + learner_count : '')}
                        </p>`;

             if (learner_type) {
                 cardHtml += `<div class="learner-type">
                            <span class="badge ${learner_type}">${learner_type}</span>
                        </div>`;
             }

             cardHtml += `
                        <div class="checkboxcls">
                            <input type="checkbox" class="required-check" id="mandatory_${id}" ${isPreRequired ? 'checked' : ''}>
                            <label for="mandatory_${id}">Mandatory Attendance</label>
                        </div>
                    </div>

                    <div class="check-box">
                        <input type="checkbox" class="form-check-input remove-from-right border-0" checked>
                    </div>
                    </div>`;

             return cardHtml;
         }

         /* ========================= INIT ========================= */

         function initDualList(type) {

             const leftList = `#${type}_left_list`;
             const rightList = `#${type}_right_list`;

             // ADD SINGLE
             $(document).on("click", `${leftList} .add-to-right`, function() {

                 let el = $(this);
                 let id = el.data("id");

                 if ($(`${rightList} .card[data-id='${id}']`).length) return;

                 let cardHtml = getHtml(
                     id,
                     el.data("name"),
                     el.data("email"),
                     el.data("img"),
                     el.data("learner-type") ?? null,
                     el.data("learners-count"),
                     el.closest('.card').find('.pre-required-check').is(':checked')
                 );

                 el.closest(".card").hide();
                 $(`${rightList} .card-cls`).append(cardHtml);

                 updateSelected(type);
             });

             // REMOVE SINGLE
             $(document).on("click", `${rightList} .remove-from-right`, function() {

                 let card = $(this).closest(".card");
                 let id = card.data("id");

                 $(`${leftList} .card[data-id='${id}']`).show();
                 card.remove();

                 updateSelected(type);
             });

             // REQUIRED CHANGE
             $(document).on("change", `${rightList} .required-check`, function() {
                 updateSelected(type);
             });

             // ADD ALL
             $(document).on("click", `#${type}_addAllBtn`, function() {

                 let html = '';

                 $(`${leftList} .card:visible`).each(function() {

                     let el = $(this).find('.add-to-right');
                     let id = el.data("id");

                     if ($(`${rightList} .card[data-id='${id}']`).length) return;

                     html += getHtml(
                         id,
                         el.data("name"),
                         el.data("email"),
                         el.data("img"),
                         el.data("learner-type") ?? null,
                         el.data("learners-count"),
                         el.closest('.card').find('.pre-required-check').is(':checked')
                     );

                     $(this).hide();
                 });

                 $(`${rightList} .card-cls`).append(html);
                 updateSelected(type);
             });

             // REMOVE ALL
             $(document).on("click", `#${type}_removeAllBtn`, function() {

                 $(`${rightList} .card-cls`).empty();
                 $(`${leftList} .card`).show();

                 updateSelected(type);
             });
         }

         /* ========================= PRESELECT ========================= */

         function renderPreselected(type) {

             let data = window[`preselected_${type}s`] || [];
             let rightList = `#${type}_right_list`;
             let leftList = `#${type}_left_list`;

             let html = '';

             data.forEach(item => {

                 let id = item.id;

                 // skip duplicate
                 if ($(`${rightList} .card[data-id='${id}']`).length) return;

                 html += getHtml(
                     id,
                     item.name,
                     item.email ?? null,
                     item.profile_image ?? null,
                     item.learner_type_text?.toLowerCase() ?? null,
                     item.learner_count ?? 0,
                     item.is_pre_required ?? false
                 );

                 // hide from left
                 $(`${leftList} .card[data-id='${id}']`).hide();
             });

             $(`${rightList} .card-cls`).append(html);
         }

         /* ========================= UPDATE STATE ========================= */

         function updateSelected(type) {

             window[`selected_${type}`] = [];

             $(`#${type}_right_list .card`).each(function() {

                 let obj = {
                     id: $(this).data('id'),
                     name: $(this).data('name'),
                     email: $(this).data('email'),
                     img: $(this).data('img'),
                     learner_type: $(this).data('learner-type') ?? null,
                     isRequired: $(this).find('.required-check').is(':checked')
                 };

                 if (type === 'group') {
                     obj.learner_count = $(this).data('learners-count') || 0;
                 }

                 window[`selected_${type}`].push(obj);
             });

             // COUNT
             let totalLearners = window.selected_learner.length;
             let groupCount = window.selected_group.reduce((sum, g) => sum + (parseInt(g.learner_count) || 0), 0);

             $('#learners_count').text(totalLearners + groupCount);
             $('#selected_learners').val(
                 (window.selected_learner || [])
                 .map(l => `${l.id}:${l.isRequired ? 1 : 0}`)
                 .join(',')
             );
             $('#selected_groups').val(
                 (window.selected_group || [])
                 .map(g => `${g.id}:${g.isRequired ? 1 : 0}`)
                 .join(',')
             );


         }

         /* ========================= FETCH LEARNERS ========================= */

         let learnerPage = 1;
         let learnerSearch = '';
         let loading = false;
         let hasMore = true;

         function fetchLearners(init = false) {

             if (loading || !hasMore) return;

             loading = true;
             $('#learner_left_loader').show();
             $('#loadMoreLearners').show();
             $.ajax({
                 url: "{{ route('schedule.learners.get') }}",
                 type: 'GET',
                 data: {
                     search: learnerSearch,
                     page: learnerPage
                 },
                 success: function(res) {

                     $('#loadMoreLearners').before(res.html);

                     hasMore = res.next_page;
                     learnerPage++;

                     if (!hasMore) $('#loadMoreLearners').hide();

                     // hide already selected
                     let ids = (window.selected_learner || []).map(l => l.id);

                     ids.forEach(id => {
                         $(`#learner_left_list .card[data-id='${id}']`).hide();
                     });
                 },
                 complete: function() {
                     loading = false;
                     $('#learner_left_loader').hide();

                     if (init) {
                         initDualList('learner');
                         initDualList('group');
                     }
                 }
             });
         }

         /* ========================= INVITE CLICK ========================= */

         $(document).on('click', '.invite-btn', function() {

             let trainingId = $(this).data('training-id');
             $('#training_id').val(trainingId);
             let capacity = $(this).data('capacity');
             $('#capacity').text(capacity); // set capacity
             // reset everything
             window.selected_learner = [];
             window.selected_group = [];
             window.preselected_learners = [];
             window.preselected_groups = [];

             $('#learner_right_list .card-cls').empty();
             $('#group_right_list .card-cls').empty();

             $('#learner_left_list .card').show();
             $('#group_left_list .card').show();

             $.ajax({
                 url: "{{ route('training.get_participants', ':id') }}".replace(':id', trainingId),
                 type: 'GET',
                 success: function(res) {

                     window.preselected_learners = res.learners;
                     window.preselected_groups = res.groups;

                     renderPreselected('learner');
                     renderPreselected('group');

                     updateSelected('learner');
                     updateSelected('group');




                     $('#inviteModal').modal('show');
                 }
             });
         });

         /* ========================= SEARCH ========================= */

         $('#learner_left_search').on('keyup', function() {

             clearTimeout(window.searchTimer);

             learnerSearch = $(this).val();
             learnerPage = 1;
             hasMore = true;

             window.searchTimer = setTimeout(() => {

                 $('#learner_left_list .card').remove();
                 fetchLearners();

             }, 400);
         });


         function initReorderSearch(inputSelector, listSelector) {

             let timer;

             $(document).on('keyup', inputSelector, function() {

                 clearTimeout(timer);

                 let keyword = $(this).val().toLowerCase().trim();

                 timer = setTimeout(() => {

                     let container = $(listSelector);

                     let cards = container.find('.card');

                     cards.sort(function(a, b) {

                         let aEl = $(a);
                         let bEl = $(b);

                         let nameA = (aEl.data('name') || aEl.find('.card-title').text())
                             .toLowerCase();
                         let emailA = (aEl.data('email') || aEl.find('.card-email').text())
                             .toLowerCase();

                         let nameB = (bEl.data('name') || bEl.find('.card-title').text())
                             .toLowerCase();
                         let emailB = (bEl.data('email') || bEl.find('.card-email').text())
                             .toLowerCase();

                         let matchA = keyword && (nameA.includes(keyword) || emailA.includes(
                             keyword));
                         let matchB = keyword && (nameB.includes(keyword) || emailB.includes(
                             keyword));

                         // matching first
                         if (matchA && !matchB) return -1;
                         if (!matchA && matchB) return 1;

                         // fallback alphabetical
                         return nameA.localeCompare(nameB);
                     });

                     container.append(cards);

                     // scroll to top
                     container.animate({
                         scrollTop: 0
                     }, 200);

                 }, 250);
             });
         }

         // 1. RIGHT SIDE LEARNER LIST
         initReorderSearch('#learner_right_search', '#learner_right_list .card-cls');

         // 2. LEFT SIDE GROUP LIST
         initReorderSearch('#group_left_search', '#group_left_list .card-cls');

         // 3. RIGHT SIDE GROUP LIST
         initReorderSearch('#group_right_search', '#group_right_list .card-cls');
         /* ========================= LOAD MORE ========================= */

         $(document).on('click', '#loadMoreLearners', function() {
             fetchLearners();
         });

         function checkCapacity() {
             const maxCapacity = parseInt($('#capacity').text() || 0);
             const selectedLearners = window.selected_learner || [];
             const selectedGroups = window.selected_group || [];
             console.log(selectedLearners);
             const learnerCount = selectedLearners.length;
             const groupLearnerCount = selectedGroups.reduce((sum, g) => sum + (parseInt(g.learner_count) || 0), 0);
             const total = learnerCount + groupLearnerCount;

             console.log(`Learners: ${learnerCount}, From groups: ${groupLearnerCount}, Total: ${total}`);
             return total <= maxCapacity;
         }

         $(document).on('click', '#saveInvitation', function() {

             let trainingId = $('#training_id').val();

             // optional capacity check
             if (!checkCapacity()) {
                 $('.capacity-msg').show();
                 return;
             }

             let learners = $('#selected_learners').val();
             let groups = $('#selected_groups').val();

             // Prepare data object
             let postData = {
                 _token: '{{ csrf_token() }}'
             };

             // Only add if not empty
             if (learners.length > 0) {
                 postData.learners = learners;
             }

             if (groups.length > 0) {
                 postData.groups = groups;
             }


             $.ajax({
                 url: `{{ route('training.store_participants', ':id') }}`.replace(':id', trainingId),
                 type: 'POST',
                 data: postData,
                 beforeSend: function() {
                     $('#saveInviteBtn').prop('disabled', true).text('Saving...');
                 },
                 success: function(res) {

                     if (res.status) {

                         // optional: update hidden inputs if needed
                         // Only update if exists

                         // if (learners.length > 0) {
                         //     $('#selected_learners').val(JSON.stringify(learners));
                         // }

                         // if (groups.length > 0) {
                         //     $('#selected_groups').val(JSON.stringify(groups));
                         // }

                         //  $('#inviteModal').modal('hide');

                         // optional toast
                         show_success(res.message || 'Saved successfully');

                         if ($('#inviteModal').data('fromCal')) {
                             $('#inviteModal').data('fromCal', false).modal('hide');
                         } else if (typeof loadData === 'function') {
                             loadData();
                         }
                     }
                 },
                 error: function(xhr) {

                     let msg = xhr.responseJSON?.message || 'Something went wrong';
                     show_error(msg);
                 },
                 complete: function() {
                     $('#saveInviteBtn').prop('disabled', false).text('Save');
                 }
             });
         });
         $(document).ready(function() {
             let maxSizes = {
                 file: {{ config('custom.max_scorm_file_size') * 1024 * 1024 }},
                 profile_photo: {{ config('custom.max_image_size') * 1024 * 1024 }},
                 profile_type: @json(config('custom.image_types'))
             };

             $.validator.addMethod("strictEmail", function(value, element) {
                 return this.optional(element) || /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/.test(
                     value);
             }, "Please enter a valid Email");

             $.validator.addMethod("passwordStrength", function(value, element) {
                     if (value === "") {
                         return true;
                     }

                     if (value.length < 8 || value.length > 16 || !/[A-Z]/.test(value) || !/\d/.test(value) || !
                         /[^A-Za-z\d@]/.test(value) || /@/.test(value)) {
                         return false;
                     }

                     return true;
                 },
                 "Password must be 8-16 characters long, have at least one uppercase letter, one number, one special character, and must not contain '@'."
             );

             $.validator.addMethod("filesize", function(value, el, max) {
                 return !el.files.length || el.files[0].size <= max;
             }, function(params, el) {

                 let fieldLabel = toCamelCase(el.name);
                 return "Upload  " + fieldLabel.trim() + " with a maximum size of " + Math.round(
                     params / (1024 * 1024)) + " MB.";
             });

             $.validator.addMethod("fileType", function(value, el, types) {
                 if (!el.files.length) return true; // No file selected
                 let ext = el.files[0].name.split('.').pop().toLowerCase();
                 return types.includes(ext);
             }, function(types, el) {
                 let fieldLabel = toCamelCase(el.name);
                 return "Please upload " + fieldLabel.trim() + " in " + types.join(", ")
                     .toUpperCase() + " format only.";
             });

             //validate model popup form via js
             let validator = $("#learnerForm").validate({
                 ignore: "#inline_company_name, #company_select",
                 rules: {
                     payroll_id: {
                         required: function() {
                             return $("#learnerForm input[name=learner_type]:checked").val() >
                                 0; // Required only if learner_id is empty
                         },
                         minlength: 6,
                         remote: {
                             url: "{{ route('check-payroll_id') }}", // Update this with your route to check email existence
                             type: "POST",
                             data: {
                                 payroll_id: function() {
                                     return $("#learnerForm input[name=payroll_id]").val();
                                 },
                                 learner_id: function() {
                                     return $("#learnerForm input[name=learner_id]")
                                         .val(); // Pass learner ID
                                 },
                                 _token: "{{ csrf_token() }}" // Include CSRF token for security
                             }
                         },
                         maxlength: 255
                     },
                     first_name: {
                         required: true,
                         maxlength: 255
                     },
                     last_name: {
                         required: true,
                         maxlength: 255
                     },
                     email: {
                         required: function() {
                             return $("#learnerForm input[name=learner_type]:checked").val() !=
                                 2; // Required only if learner_id is empty
                         },
                         strictEmail: true,
                         remote: {
                             url: "{{ route('check-email') }}", // Update this with your route to check email existence
                             type: "POST",
                             data: {
                                 email: function() {
                                     return $("#learnerForm input[name=email]").val();
                                 },
                                 learner_id: function() {
                                     return $("#learnerForm input[name=learner_id]")
                                         .val(); // Pass learner ID
                                 },
                                 _token: "{{ csrf_token() }}" // Include CSRF token for security
                             }
                         },
                         maxlength: 255
                     },
                     phone: {
                         maxlength: 255,
                         maxlength: 10,
                         minlength: 10
                     },
                     'group_id[]': {
                         required: {{ Auth::user()->hasRole('manager') ? 'true' : 'false' }},
                     },
                     password: {
                         required: function() {
                             return $("#learnerForm input[name=learner_id]").val() ===
                                 ""; // Required only if learner_id is empty
                         },
                         passwordStrength: true,
                     },
                     password_confirmation: {
                         equalTo: "#learnerForm input[name=password]"
                     },
                     profile_photo: {
                         fileType: maxSizes.profile_type,
                         filesize: maxSizes.profile_photo
                     }
                 },
                 messages: {
                     payroll_id: {
                         required: "The Payroll ID field is required",
                         remote: "Payroll ID is already taken",
                         minlength: "The minimum allowed length is 6 digits",
                     },
                     first_name: {
                         required: "The First Name field is required",
                         maxlength: "Maximum length is 255 characters"
                     },
                     last_name: {
                         required: "The Last Name field is required",
                         maxlength: "Maximum length is 255 characters"
                     },
                     email: {
                         required: "The Email field is required",
                         strictEmail: "Please enter a valid Email",
                         remote: "Email is already taken",
                         maxlength: "Maximum length is 255 characters"
                     },
                     phone: {
                         minlength: "The minimum allowed length is 10 digits",
                         maxlength: "The maximum allowed length is 10 digits"
                     },
                     'group_id[]': {
                         required: "Please select a Group"
                     },
                     password: {
                         required: "The Password field is required",
                     },
                     password_confirmation: {
                         equalTo: "Passwords do not match"
                     },
                 },
                 errorPlacement: function(error, element) {
                     if (element.is("select")) {
                         error.insertAfter(element.closest("div.mb-3"));
                     } else {
                         error.insertAfter(element); // Show error message after input field
                     }
                 },
                 highlight: function(element) {
                     var $element = $(element);
                     if ($element.is("select")) {
                         // $element.closest('.select2').addClass('is-invalid');
                         $element.closest("div.mb-3").addClass('is-invalid');
                     } else {
                         $(element).addClass("is-invalid"); // Add red border
                     }
                 },
                 unhighlight: function(element) {
                     var $element = $(element);
                     if ($element.is("select")) {
                         $element.closest("div.mb-3").removeClass('is-invalid');
                     } else {
                         $(element).removeClass("is-invalid"); // Remove red border when valid
                     }
                 },
                 //  FIX: Prevent normal submission and call AJAX instead
                 submitHandler: function(form, event) {
                     event.preventDefault(); // Prevent normal submission
                     let reloadPage = $("#learnerForm").data('reload-page');
                     let user_id = $("#learnerForm").attr("data-id");
                     $('.error-text').text('');
                     let action = $("#learnerForm").attr("data-action");
                     let url = action === "edit" ?
                         "{{ route('learners.update', ':id') }}".replace(':id', user_id) :
                         "{{ route('training.learner_add_enroll') }}";
                     let method = action === "edit" ? "PUT" : "POST";
                     let trainingId = $('#schedule_id').val();

                     // Create FormData object
                     let formData = new FormData(form);
                     formData.append("_method", method);

                     // Append the selected image
                     let profilePhoto = $("#PFUploadPhoto")[0].files[0];
                     if (profilePhoto) {
                         formData.append("profile_photo", profilePhoto);
                     }

                     $('#submitBtn').text('Loading...').prop('disabled', true);
                     $('#submitBtn').append(
                         '<span class="spinner-border spinner-border-sm ms-2" role="status" aria-hidden="true"></span>'
                     );

                     $.ajax({
                         url: url,
                         method: "POST",
                         data: formData,
                         processData: false,
                         contentType: false,
                         beforeSend: function() {
                             // $('button[type="submit"]').prop('disabled', true);
                         },
                         success: function(response) {
                             if (response.success) {
                                 $('#adminModal').modal('hide');
                                 // users_table.ajax.reload();
                                 show_success(response.message);
                                 $('#submitBtn').text('Save').prop('disabled', false);
                                 $('#submitBtn').find('.spinner-border').remove();

                                 if (reloadPage && $('#loadMoreTraining').length) {
                                     $('#loadMoreTraining').data('page', reloadPage)
                                         .data('reload', true).trigger('click');
                                 } else if (typeof loadData === 'function') {
                                     loadData();
                                 }


                                 //  $('#loadMoreTraining')
                                 //      .data('page', 1) // any page
                                 //      .data('reload', true)
                                 //      .trigger('click');
                                 // window.location.reload();
                                 // Increment the pending count
                                 //  let pendingElem = $(`.pen-count-${trainingId}`);
                                 //  let currentCount = parseInt(pendingElem.text()) || 0;
                                 //  let newCount = currentCount + 1;
                                 //  pendingElem.empty().text(newCount);
                             }
                         },
                         error: function(response) {
                             // $('button[type="submit"]').prop('disabled', false);
                             if (response.status == 422) {
                                 // display_errors(response.responseJSON.errors);
                             } else {
                                 show_error(response.message);

                                 $('#submitBtn').text('Save').prop('disabled', false);
                                 $('#submitBtn').find('.spinner-border').remove();
                             }
                         }
                     });
                 }
             });

             // On change of category
             $('#category_id').on('change', function() {
                 $(this).valid();
             });

             $("#PFUploadPhoto").change(function() {
                 if ($("#learnerForm").validate().element(this)) showPreview(this);
                 else resetPreview();
             });

             function showPreview(input) {
                 let reader = new FileReader();
                 reader.onload = e => $("#uploadzip-conv-browser img").attr("src", e.target.result).show();
                 reader.readAsDataURL(input.files[0]);
                 $(".closephoto").show();
             }

             function resetPreview() {
                 $("#uploadzip-conv-browser img").attr("src", "").hide();
                 // $("#cover_image").val("");
                 $(".closephoto").hide();
             }

             $(document).on('click', '.openModal', function() {

                 $('#learnerForm')[0].reset();

                 $('.error-text').text('');
                 $('#learner_id').val('');
                 $('#adminModalLabel').text('Add Learner');
                 $('#learnerForm').attr('data-action', 'create');
                 $('#learnerForm').attr('data-reload-page', $(this).closest('.training-item').attr(
                     'data-page'));
                 $('#submitBtn').text('Create');
                 validator.resetForm(); // Reset validation messages
                 $('.closephoto').show();
                 $('#PFUploadPhoto').val('');
                 $('#uploadzip-conv-browser img').attr('src', "");
                 $('#learnerForm').find(".is-invalid").removeClass("is-invalid");
                 $('input[name="learner_type"]:checked').trigger('change');
                 $("#new-company-inline").hide();
                 $("#showAddCompanyInput").show();
                 $(".deactive_date").hide().html('');
                 let training_id = $(this).data('training-id');
                 let template_id = $(this).data('template-id');
                 let is_draft = $(this).data('is-draft');
                 let title = $(this).data('title');
                 $('input[name="schedule_id"]').val(training_id);
                 $('input[name="template_id"]').val(template_id);
                 $('input[name="is_draft"]').val(is_draft);
                 $('input[name="training_title"]').val(title);

                 $('#adminModal').modal('show');
             });

         });

         // display error of array in modal popup form
         function display_errors(errors) {
             $("#learnerForm .error-text").text('');
             $.each(errors, function(key, value) {
                 $('.' + key + '_error').text(value[0]);
             });
         }

         $('#clearRadio').on('click', function() {
             $('input[name="scheduling_role"]').prop('checked', false);
         });

         $(document).ready(function() {
             $('#contractorFields').hide();
             $('#hourlyEmployeeFields').hide();
             $('input[name="learner_type"]').change(function() {

                 if ($(this).val() == 1) {
                     $('#employeeFields').show();
                     $('#contractorFields').hide();
                     $('#hourlyEmployeeFields').hide();
                     $('#emailField').show();

                 } else if ($(this).val() == 2) {
                     $('#hourlyEmployeeFields').show();
                     $('#employeeFields').hide();
                     $('#contractorFields').hide();
                     $('#emailField').hide().val('');
                     $('input[name="scheduling_role"]').prop('checked', false);

                 } else {
                     $('#contractorFields').show();
                     $('#employeeFields').hide();
                     $('#hourlyEmployeeFields').hide();
                     $('#emailField').show();
                     $('input[name="scheduling_role"]').prop('checked', false);
                 }
             });

             $(".bor-photobg").click(function() {
                 if ($("#uploadzip-conv-browser img").length === 0) {
                     $("#UploadFileZip").click(); // Trigger file input if no image is present
                 } else {
                     $(".photoposi").fadeIn(500); // Show div if image exists
                 }
             });

             $(".closephoto a").click(function() {
                 let learner_id = $('input[name="learner_id"]').val();
                 if (learner_id == "") {
                     $(".photoposi").fadeOut(500, function() {
                         $('#uploadzip-conv-browser img').attr('src', "");
                         $("#UploadFileZip").click();
                         $(".photoposi").fadeIn(500);
                     });
                 } else {

                 }
             });

             $("#UploadFileZip").change(function(event) {
                 var file = event.target.files[0];
                 if (file) {
                     var fileName = URL.createObjectURL(file);
                     var preview = $("#uploadzip-conv-browser");
                     preview.html(
                         `<img src="${fileName}" style="max-width:100%; max-height:200px; object-fit: cover;" />`
                     );
                     $(".photoposi").fadeIn(500);
                 }
             });

         });

         $(document).on('click', '.openCapacity', function() {
             $('#capacityForm')[0].reset();
             let reload_page_no = $(this).closest('.training-item').attr('data-page');
             $('#current_page').val(reload_page_no);
             $('#capacityForm').find(".is-invalid").removeClass("is-invalid");
             $('#capacityModal').modal('show');

             $('#training-info').html(`<p> <strong>${$(this).data('title')}</strong>`);

             $('#accepted-count').text($(this).data('accepted'));
             $('#pending-count').text($(this).data('pending'));
             $('#declined-count').text($(this).data('decline'));
             $('input[name="current_capacity"]').val($(this).data('capacity'));
             $('input[name="capacity_schedule_id"]').val($(this).data('training-id'));
         });

         //  $.validator.addMethod("greaterThanCurrentCapacity", function(value, element) {
         //      let currentCapacity = parseInt($('input[name="current_capacity"]').val() || 0);
         //      let newCapacity = parseInt(value || 0);
         //      return newCapacity >= currentCapacity;
         //  }, "Capacity must be greater than current capacity");

         $(document).on('submit', '#capacityForm', function(e) {
             e.preventDefault();

             let trainingId = $('#capacity_schedule_id').val();
             let capacity = $('#training_capacity').val();
             let reload_page_no = $('#current_page').val();
             //  alert(reload_page_no);
             let accepted_count = parseInt($('#accepted-count').text() || 0);
             let currentCapacity = parseInt($('input[name="current_capacity"]').val() || 0);
             let newCapacity = parseInt(capacity || 0);
             // console.log(currentCapacity);
             // reset
             $('#training_capacity').removeClass('is-invalid');
             $('.capacity-error').remove();

             // validation
             if (!capacity) {
                 showError('The Capacity field is required');
                 return;
             }

             if (!/^\d+$/.test(capacity)) {
                 showError('Please enter a valid number');
                 return;
             }

             if (newCapacity < accepted_count) {
                 showError(
                     'You cannot set the capacity lower than the total number of accepted participants.'
                 );
                 return;
             }

             if (newCapacity < 1) {
                 showError(
                     'You cannot set the capacity lower than the total number of accepted and pending participants.'
                 );
                 return;
             }
             //  console.log(newCapacity >= currentCapacity);
             //  if (newCapacity > currentCapacity) {
             //      showError('Capacity must be greater than current capacity');
             //      return;
             //  }



             // loader
             $('#submitBtncapacity')
                 .prop('disabled', true)
                 .html('Loading... <span class="spinner-border spinner-border-sm ms-2"></span>');

             $.ajax({
                 url: `{{ route('training.update_capacity', ':id') }}`.replace(':id', trainingId),
                 type: 'POST',
                 data: {
                     scheduled_capacity: capacity,
                     _token: '{{ csrf_token() }}'
                 },

                 success: function(response) {
                     if (response.success) {
                         $('#capacityModal').modal('hide');
                         show_success(response.message);

                         if (reload_page_no && $('#loadMoreTraining').length) {
                             $('#loadMoreTraining')
                                 .data('page', reload_page_no)
                                 .data('reload', true)
                                 .trigger('click');
                         } else if (typeof loadData === 'function') {
                             loadData();
                         }

                         $(`button[data-training-id="${trainingId}"]`)
                             .attr('data-capacity', capacity);
                     }
                 },

                 error: function(xhr) {
                     let msg = xhr.responseJSON?.message || 'Something went wrong';
                     show_error(msg);
                 },

                 complete: function() {
                     $('#submitBtncapacity')
                         .prop('disabled', false)
                         .text('Save');
                 }
             });

             function showError(msg) {
                 $('#training_capacity').addClass('is-invalid');
                 $('#training_capacity').after(
                     `<div class="invalid-feedback capacity-error">${msg}</div>`
                 );
             }
         });

         $(document).ready(function() {
             if (typeof fetchLearners === 'function') {
                 fetchLearners(1);
             }
         });
</script>
