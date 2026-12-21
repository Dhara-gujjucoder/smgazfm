 <form id="MSHAForm" enctype="multipart/form-data">
     @csrf
     <style>
         /* Section 2 locked by the class template: checkboxes visible but not editable */
         .msha-type-locked input[type="checkbox"],
         .msha-type-locked .form-check-label {
             pointer-events: none;
             cursor: not-allowed;
         }

         .msha-type-locked input[type="checkbox"]:not(:checked) {
             opacity: .45;
         }

         .msha-type-locked input[type="checkbox"]:not(:checked)+.form-check-label {
             opacity: .55;
         }

         .task-cls {
             width: 151px;
             max-width: 123px !important;
         }

         /* =========================================================
            04-08-2026 : compact layout (div structure)
            (keep this block last - it overrides the values above)
        ========================================================= */

         /* section 2 : each training type stays on one line */
         .training-type-cls .checkbox-grid .radio-item,
         .training-type-cls .checkbox-grid .checkbox-item {
             white-space: nowrap;
         }

         /* ...but the New Task tables inside this div must still wrap */
         .training-type-cls .task-table th,
         .training-type-cls .task-table td {
             white-space: normal;
         }

         /* section 5 : rows closer + long subject titles on one line */
         #subjectsSection .subjects-grid .checkbox-item {
             white-space: nowrap;
             margin-bottom: 4px;
         }

         /* section spacing tightened */
         .form-section .mb-4 {
             margin-bottom: 1rem !important;
         }

         /* footer pulled up */
         .header-right.second-sign {
             margin-top: 8px;
         }
     </style>
     <input type="hidden" name="editing_msha_form_id" id="editing_msha_form_id" value="">
     <div class="contact-container">
         <div class="header">
             <div class="header-left">
                 <h1>Certificate of Training </h1>
                 <p>{{ $msha_form_setting->header_title ?? '' }}</p>
             </div>
             <div class="header-right">
                 <img src="{{ asset('storage/' . $msha_form_setting->logo ?? '') }}" alt="">
                 {{-- <div class="form-number">MSHA Form 5000-23</div> --}}
                 <div class="omb mt-2">{{ $msha_form_setting->header_description ?? '' }}</div>
             </div>
         </div>
         <div class="alert-box">
             <strong>Important:</strong>{{--        $msha_form_setting->important_note ?? '' --}}
         </div>

         <div class="addlearner-popup">
             @php
                 $hasNewTask = ($msha_training_types ?? collect())->contains(fn($t) => $t->is_new_task);
                 // Template-selected MSHA training types (comma-separated ids on schedule_templates.msha_training_type_id).
                 // When the schedule's template defines them, section 2 lists ALL types but locked:
// the template's types come pre-checked, everything stays read-only.
                 // IMPORTANT: this applies ONLY when the form is opened via a class schedule ($training
                 // is passed by the schedule show page). The MSHA form on the learner profile
                 // (digital task training) passes no $training and keeps its original behavior.
                 $templateMshaTypeIds = isset($training)
                     ? collect(explode(',', (string) ($training->template->msha_training_type_id ?? '')))
                         ->map(fn($v) => (int) trim($v))
                         ->filter()
                         ->all()
                     : [];
                 $lockMshaTypes = !empty($templateMshaTypeIds);
                 [$field1Regular, $field1Other] = \App\Models\MSHACheckboxField::splitRegularAndOther(
                     $msha_checkbox_fields->where('field', 1),
                 );
                 // Dynamic checklist fields: training-type-specific fields for fields 2, 3, 4
                 $_trainingTypeIds = ($msha_training_types ?? collect())->pluck('id')->toArray();
                 $_dynamicFieldAllowedTypes = []; // field_id => [training_type_ids]
                 if (!empty($_trainingTypeIds)) {
                     foreach (
                         \App\Models\ScheduleTemplateMshaChecklistField::whereIn(
                             'msha_training_type_id',
                             $_trainingTypeIds,
                         )->get()
                         as $_pivot
                     ) {
                         $_dynamicFieldAllowedTypes[$_pivot->msha_checkbox_field_id][] = $_pivot->msha_training_type_id;
                     }
                 }
                 // Load ALL active checklist fields for field 2, 3, 4.
                 // allowed_for_type_ids is used by JS to auto-check items mapped to selected training types.
                 $dynamicCheckboxFields = \App\Models\MSHACheckboxField::active()
                     ->whereIn('field', [2, 3, 4])
                     ->orderBy('field')
                     ->orderBy('title')
                     ->get()
                     ->each(function ($f) use ($_dynamicFieldAllowedTypes, $templateMshaTypeIds, $lockMshaTypes) {
                         $f->allowed_for_type_ids = $_dynamicFieldAllowedTypes[$f->id] ?? [];
                         // Via class schedule: items mapped to the template's training types start
                         // pre-checked but stay editable (unlike the locked section 2).
                         $f->is_template_prechecked =
                             $lockMshaTypes && !empty(array_intersect($f->allowed_for_type_ids, $templateMshaTypeIds));
                     });
             @endphp
             <div class="form-section">
                 <div class="common-cls">
                     <div class="mb-4">
                         <label>Serial Number: </label>
                         <input type="text" name="serial_number" id="serial_number" class="form-control"
                             placeholder="Serial Number"
                             @if ($learner) value="{{ $learner->payroll_id ?? null }}" @endif>
                         <div class="note-box"><strong>Note: </strong>for operator's use</div>
                     </div>
                 </div>
                 <div class="common-cls learner_div ">
                     <div class="mb-4">
                         <div class="section-header">
                             <div class="section-number">1</div>
                             <div class="section-title">
                                 <label for="">Print Full Name of Person Trained</label>
                             </div>
                         </div>
                         <div class="disabled-section">
                             <select class="form-control select2" name="learner_id" data-placeholder="Select Learner">
                                 <option value="">Select Learner</option>
                                 @if ($learner)
                                     <option value="{{ $learner->id }}" selected>{{ $learner->name }}</option>
                                 @endif
                             </select>
                         </div>
                         {{-- <div class="note-box"><strong>Note: </strong>Enter name (first, middle, last)</div> --}}
                     </div>
                 </div>
                 <div class="mb-4 training-type-cls">
                     <div class="section-header ">
                         <div class="section-number">2</div>
                         <div class="section-title">Check Type of Approved Training Received</div>
                     </div>
                     <div class="checkbox-grid">

                         @foreach ($msha_training_types as $type)
                             @php $isTemplateChecked = $lockMshaTypes && in_array($type->id, $templateMshaTypeIds); @endphp
                             @if ($type->is_other)
                                 @php $otherTypeTextareaId = 'other_text_msha_type_' . $type->id; @endphp
                                 <div class="msha-other-field-block">
                                     <div class="radio-item {{ $lockMshaTypes ? 'msha-type-locked' : '' }}">
                                         <input type="checkbox" id="msha_training_type_{{ $type->id }}"
                                             name="msha_training_type_ids[]" value="{{ $type->id }}"
                                             class="form-check-input {{ $loop->first ? 'check-box-no-error' : '' }}"
                                             data-is-other="1" data-triggers-new-task="0"
                                             {{ $isTemplateChecked ? 'checked' : '' }}
                                             @if ($lockMshaTypes) onclick="return false;" tabindex="-1" @endif
                                             onchange="$('#{{ $otherTypeTextareaId }}').prop('disabled', !this.checked); if(!this.checked) $('#{{ $otherTypeTextareaId }}').val('');">
                                         <label for="msha_training_type_{{ $type->id }}"
                                             class="form-check-label">{{ $type->title }}</label>
                                     </div>
                                     <textarea name="{{ $otherTypeTextareaId }}" id="{{ $otherTypeTextareaId }}" placeholder="Specify other training type"
                                         class="form-control msha-other-textarea" maxlength="255" rows="2" {{ $isTemplateChecked ? '' : 'disabled' }}></textarea>
                                 </div>
                             @else
                                 <div class="radio-item {{ $lockMshaTypes ? 'msha-type-locked' : '' }}">
                                     <input type="checkbox" id="msha_training_type_{{ $type->id }}"
                                         name="msha_training_type_ids[]" value="{{ $type->id }}"
                                         class="form-check-input {{ $loop->first ? 'check-box-no-error' : '' }}"
                                         data-is-other="0"
                                         data-triggers-new-task="{{ $type->is_new_task ? '1' : '0' }}"
                                         {{ $isTemplateChecked ? 'checked' : '' }}
                                         @if ($lockMshaTypes) onclick="return false;" tabindex="-1" @endif>
                                     <label for="msha_training_type_{{ $type->id }}"
                                         class="form-check-label">{{ $type->title }}</label>
                                 </div>
                             @endif
                         @endforeach

                         {{-- @if ($field1Other)
                             @php
                                 $otherTextareaId = 'other_text_' . $field1Other->field . '_' . $field1Other->id;
                             @endphp
                             <div class="msha-other-field-block">
                                 <div class="radio-item">
                                     <input type="checkbox" id="msha_field_{{ $field1Other->id }}"
                                         name="msha_checkbox_fields_{{ $field1Other->field }}[]" value="{{ $field1Other->id }}"
                                         class="form-check-input {{ $msha_training_types->isEmpty() ? 'check-box-no-error' : '' }}"
                                         data-is-other="1"
                                         data-triggers-new-task="0"
                                         {{ $field1Other->is_prechecked ? 'checked' : '' }}
                                         onchange="$('#{{ $otherTextareaId }}').prop('disabled', !this.checked); if(!this.checked) $('#{{ $otherTextareaId }}').val('');">
                                     <label for="msha_field_{{ $field1Other->id }}" class="form-check-label">{{ $field1Other->title }}</label>
                                 </div>
                                 <textarea name="other_text_{{ $field1Other->field }}_{{ $field1Other->id }}" id="{{ $otherTextareaId }}"
                                     placeholder="Specify other training type" class="form-control msha-other-textarea" maxlength="255"
                                     rows="2" {{ $field1Other->is_prechecked ? '' : 'disabled' }}></textarea>
                             </div>
                         @endif --}}

                         {{-- <div class="checkbox-item">
                             <input type="checkbox" id="experiencedMiner" name="training[]" value="experienced_miner"
                                 class="form-check-input">
                             <label for="experiencedMiner" class="form-check-label">Experienced
                                 Miner</label>
                         </div>
                         <div class="checkbox-item">
                             <input type="checkbox" id="hazardTraining" name="training[]" value="hazard_training"
                                 class="form-check-input">
                             <label for="hazardTraining" class="form-check-label">Hazard
                                 Training</label>
                         </div>
                         <div class="checkbox-item">
                             <input type="checkbox" id="newTask" name="training[]" value="new_task"
                                 class="form-check-input">
                             <label for="newTask" class="form-check-label">New Task</label>
                         </div>
                         <div class="checkbox-item">
                             <input type="checkbox" id="newMiner" name="training[]" value="new_miner"
                                 class="form-check-input">
                             <label for="newMiner" class="form-check-label">New Miner</label>
                         </div> --}}
                         {{-- <div class="checkbox-item">
                             <input type="checkbox" id="otherTraining" name="msha_checkbox_fields_1[]" value="other_training"
                                 class="form-check-input"

                                 onchange="{{ if($field->is_other) }} $('#otherTrainingSpecify').attr('disabled', $(this).is(':checked') ? false : true); $('#otherTrainingSpecify').val('')">
                             <label for="otherTraining" class="form-check-label">Other<span
                                     class="note-box speci-cls">Specify</span></label>
                         </div> --}}
                     </div>
                     @if ($lockMshaTypes)
                         <div class="note-box mt-2"><strong>Note: </strong>The training types are pre-selected from
                             this schedule's class template and cannot be changed here.</div>
                     @endif
                     <div id="training-error" class="text-danger"></div>


                     @if ($hasNewTask)
                         <div class="task-training-section" id="taskTrainingSection">
                             <h4>New Task Training Details</h4>
                             <div class="table-responsive" style="display: flex;">
                                 <table class="task-table left_task_table">
                                     <thead>
                                         <tr>
                                             <th>Date</th>
                                             <th>Task</th>
                                             <th>Student Initials</th>
                                             <th>Instructor Initials</th>
                                             <th></th>
                                             <th class="blank_th"></th>
                                         </tr>
                                     </thead>
                                     <tbody id="leftTaskRows">
                                         <tr class="task-row">
                                             <td data-label="Date">
                                                 <input type="hidden" name="task_rows_validator"
                                                     id="task_rows_validator" data-skip>
                                                 <input name="task_date[]" type="text"
                                                     class="form-control datepicker" placeholder="Select date" readonly
                                                     disabled>
                                             </td>
                                             <td data-label="Task" class="task-cls">
                                                 <select name="task_title[]" class="form-control select2 task-select"
                                                     data-placeholder="Select Task" disabled>
                                                     <option value="">Select Task</option>
                                                     @foreach ($tasks as $task)
                                                         <optgroup label="{{ $task->title }}">
                                                             </option>
                                                             @foreach ($task->subLocations as $child)
                                                                 <option value="{{ $child->id }}">
                                                                     {{ $child->title }}
                                                                 </option>
                                                             @endforeach
                                                         </optgroup>
                                                     @endforeach
                                                 </select>
                                             </td>
                                             <td data-label="Student Initials">
                                                 <input type="text" name="task_student_sign[]"
                                                     class="form-control task-initials-input task-student-initials"
                                                     placeholder="Initials" autocomplete="off" readonly>
                                             </td>
                                             <td data-label="Instructor Initials">
                                                 <input type="text" name="task_instructor_sign[]"
                                                     class="form-control task-instructor-initials-input"
                                                     placeholder="Initials" autocomplete="off">
                                             </td>
                                             <td data-label="" class="clear-td"
                                                 style="width: 20px;border-right: 1px solid #c">
                                                 <button type="button"
                                                     class="btn btn-secondary clear-row">Clear</button>
                                             </td>
                                         </tr>
                                     </tbody>
                                 </table>
                                 <table class="task-table right_task_table">
                                     <thead>
                                         <tr>
                                             <th>Date</th>
                                             <th>Task</th>
                                             <th>Student Initials</th>
                                             <th>Instructor Initials</th>
                                             <th></th>
                                             <th class="blank_th"></th>
                                         </tr>
                                     </thead>
                                     <tbody id="RightTaskRows">
                                         <tr class="task-row">
                                             <td data-label="Date">
                                                 <input type="text" name="task_date[]"
                                                     class="form-control datepicker" placeholder="Select date"
                                                     readonly disabled>
                                             </td>
                                             <td data-label="Task" class="task-cls">
                                                 <select name="task_title[]" class="form-control select2 task-select"
                                                     data-placeholder="Select Task" disabled>
                                                     <option value="">Select Task</option>
                                                     @foreach ($tasks as $task)
                                                         <optgroup label="{{ $task->title }}">
                                                             </option>
                                                             @foreach ($task->subLocations as $child)
                                                                 <option value="{{ $child->id }}">
                                                                     {{ $child->title }}
                                                                 </option>
                                                             @endforeach
                                                         </optgroup>
                                                     @endforeach
                                                 </select>
                                             </td>
                                             <td data-label="Student Initials">
                                                 <input type="text" name="task_student_sign[]"
                                                     class="form-control task-initials-input task-student-initials"
                                                     placeholder="Initials" autocomplete="off" readonly>
                                             </td>
                                             <td data-label="Instructor Initials">
                                                 <input type="text" name="task_instructor_sign[]"
                                                     class="form-control task-instructor-initials-input"
                                                     placeholder="Initials" autocomplete="off">
                                             </td>
                                             <td data-label="" class="clear-td"
                                                 style="width: 20px;border-right: 1px solid #c">
                                                 <button type="button"
                                                     class="btn btn-secondary clear-row">Clear</button>
                                             </td>
                                         </tr>
                                     </tbody>
                                 </table>
                             </div>
                             <div id="new-task-error" class="text-danger"></div>
                             <button id="addRowBtn" class="table-sm-btn big-btn redbg" disabled>Add New
                                 Row</button>
                         </div>
                     @endif
                 </div>
                 <div class="mb-4 construc-sec">
                     <div class="section-header">
                         <div class="section-number">3</div>
                         <div class="section-title">Check Type of Operation and Related Industry
                         </div>
                     </div>
                     <div class="form-row">
                         <div class="form-group">
                             <div class="location-cls">Location A:</div>

                             <div class="radio-group">
                                 @php
                                     [
                                         $field2Regular,
                                         $field2Other,
                                     ] = \App\Models\MSHACheckboxField::splitRegularAndOther(
                                         $msha_checkbox_fields->where('field', 2),
                                     );
                                 @endphp
                                 {{-- @foreach ($field2Regular as $field)
                                     <div class="radio-item">
                                         <input type="checkbox" id="msha_field_{{ $field->id }}"
                                             name="msha_checkbox_fields_{{ $field->field }}[]"
                                             value="{{ $field->id }}" {{ $field->is_prechecked ? 'checked' : '' }}
                                             class="form-check-input"
                                             data-is-other="0"
                                             data-triggers-new-task="0">
                                         <label for="msha_field_{{ $field->id }}"
                                             class="form-check-label">{{ $field->title }}</label>
                                     </div>
                                 @endforeach --}}
                                 @if ($field2Other)
                                     @php
                                         $field2OtherTextareaId =
                                             'other_text_' . $field2Other->field . '_' . $field2Other->id;
                                     @endphp
                                     <div class="msha-other-field-block">
                                         <div class="radio-item">
                                             <input type="checkbox" id="msha_field_{{ $field2Other->id }}"
                                                 name="msha_checkbox_fields_{{ $field2Other->field }}[]"
                                                 value="{{ $field2Other->id }}" class="form-check-input"
                                                 data-is-other="1" data-triggers-new-task="0"
                                                 {{ $field2Other->is_prechecked ? 'checked' : '' }}
                                                 onchange="$('#{{ $field2OtherTextareaId }}').prop('disabled', !this.checked); if(!this.checked) $('#{{ $field2OtherTextareaId }}').val('');">
                                             <label for="msha_field_{{ $field2Other->id }}"
                                                 class="form-check-label">{{ $field2Other->title }}</label>
                                         </div>
                                         <textarea name="other_text_{{ $field2Other->field }}_{{ $field2Other->id }}" id="{{ $field2OtherTextareaId }}"
                                             placeholder="Specify other option" class="form-control msha-other-textarea" maxlength="255" rows="2"
                                             disabled></textarea>
                                     </div>
                                 @endif
                                 @foreach ($dynamicCheckboxFields->where('field', 2) as $_dynF)
                                     @php $_dynAllowed = implode(',', $_dynF->allowed_for_type_ids); @endphp
                                     @if ($_dynF->is_other)
                                         @php $_dynOtherTaId = 'other_text_2_' . $_dynF->id; @endphp
                                         <div class="msha-other-field-block dynamic-checklist-field"
                                             data-dynamic-field-id="{{ $_dynF->id }}"
                                             data-allowed-for="{{ $_dynAllowed }}">
                                             <div class="radio-item {{ $lockMshaTypes ? 'msha-type-locked' : '' }}">
                                                 <input type="checkbox" id="msha_field_{{ $_dynF->id }}"
                                                     name="msha_checkbox_fields_2[]" value="{{ $_dynF->id }}"
                                                     class="form-check-input" data-is-other="1"
                                                     data-triggers-new-task="0"
                                                     {{ $_dynF->is_template_prechecked ? 'checked' : '' }}
                                                     @if ($lockMshaTypes) onclick="return false;" tabindex="-1" @endif
                                                     onchange="$('#{{ $_dynOtherTaId }}').prop('disabled', !this.checked); if(!this.checked) $('#{{ $_dynOtherTaId }}').val('');">
                                                 <label for="msha_field_{{ $_dynF->id }}"
                                                     class="form-check-label">{{ $_dynF->title }}</label>
                                             </div>
                                             <textarea name="other_text_2_{{ $_dynF->id }}" id="{{ $_dynOtherTaId }}" placeholder="Specify other option"
                                                 class="form-control msha-other-textarea" maxlength="255" rows="2"
                                                 {{ $_dynF->is_template_prechecked ? '' : 'disabled' }}></textarea>
                                         </div>
                                     @else
                                         <div class="radio-item dynamic-checklist-field {{ $lockMshaTypes ? 'msha-type-locked' : '' }}"
                                             data-dynamic-field-id="{{ $_dynF->id }}"
                                             data-allowed-for="{{ $_dynAllowed }}">
                                             <input type="checkbox" id="msha_field_{{ $_dynF->id }}"
                                                 name="msha_checkbox_fields_2[]" value="{{ $_dynF->id }}"
                                                 class="form-check-input" data-is-other="0"
                                                 data-triggers-new-task="0"
                                                 {{ $_dynF->is_template_prechecked ? 'checked' : '' }}
                                                 @if ($lockMshaTypes) onclick="return false;" tabindex="-1" @endif>
                                             <label for="msha_field_{{ $_dynF->id }}"
                                                 class="form-check-label">{{ $_dynF->title }}</label>
                                         </div>
                                     @endif
                                 @endforeach

                                 {{-- <div class="radio-item">
                                     <input type="checkbox" id="construction" name="location[]" value="construction"
                                         class="form-check-input">
                                     <label for="construction" class="form-check-label">Construction</label>
                                 </div>
                                 <div class="radio-item">
                                     <input type="checkbox" id="underground" name="location[]" value="underground"
                                         class="form-check-input">
                                     <label for="underground" class="form-check-label">Underground</label>
                                 </div>
                                 <div class="radio-item">
                                     <input type="checkbox" id="shaftSlope" name="location[]" value="shaft_slope"
                                         class="form-check-input">
                                     <label for="shaftSlope" class="form-check-label">Shaft &
                                         Slope</label>
                                 </div> --}}
                             </div>
                         </div>
                         <div class="form-group">
                             <div class="location-cls">Industry B:</div>
                             <div class="radio-group">
                                 @php
                                     [
                                         $field3Regular,
                                         $field3Other,
                                     ] = \App\Models\MSHACheckboxField::splitRegularAndOther(
                                         $msha_checkbox_fields->where('field', 3),
                                     );
                                 @endphp
                                 {{-- @foreach ($field3Regular as $field)
                                     <div class="radio-item">
                                         <input type="checkbox" id="msha_field_{{ $field->id }}"
                                             name="msha_checkbox_fields_{{ $field->field }}[]"
                                             value="{{ $field->id }}" class="form-check-input"
                                             data-is-other="0"
                                             data-triggers-new-task="0"
                                             {{ $field->is_prechecked ? 'checked' : '' }}>
                                         <label for="msha_field_{{ $field->id }}"
                                             class="form-check-label">{{ $field->title }}</label>
                                     </div>
                                 @endforeach --}}
                                 @if ($field3Other)
                                     @php
                                         $field3OtherTextareaId =
                                             'other_text_' . $field3Other->field . '_' . $field3Other->id;
                                     @endphp
                                     <div class="msha-other-field-block">
                                         <div class="radio-item">
                                             <input type="checkbox" id="msha_field_{{ $field3Other->id }}"
                                                 name="msha_checkbox_fields_{{ $field3Other->field }}[]"
                                                 value="{{ $field3Other->id }}" class="form-check-input"
                                                 data-is-other="1" data-triggers-new-task="0"
                                                 {{ $field3Other->is_prechecked ? 'checked' : '' }}
                                                 onchange="$('#{{ $field3OtherTextareaId }}').prop('disabled', !this.checked); if(!this.checked) $('#{{ $field3OtherTextareaId }}').val('');">
                                             <label for="msha_field_{{ $field3Other->id }}"
                                                 class="form-check-label">{{ $field3Other->title }}</label>
                                         </div>
                                         <textarea name="other_text_{{ $field3Other->field }}_{{ $field3Other->id }}" id="{{ $field3OtherTextareaId }}"
                                             placeholder="Specify other option" class="form-control msha-other-textarea" maxlength="255" rows="2"
                                             disabled></textarea>
                                     </div>
                                 @endif
                                 @foreach ($dynamicCheckboxFields->where('field', 3) as $_dynF)
                                     @php $_dynAllowed = implode(',', $_dynF->allowed_for_type_ids); @endphp
                                     @if ($_dynF->is_other)
                                         @php $_dynOtherTaId = 'other_text_3_' . $_dynF->id; @endphp
                                         <div class="msha-other-field-block dynamic-checklist-field"
                                             data-dynamic-field-id="{{ $_dynF->id }}"
                                             data-allowed-for="{{ $_dynAllowed }}">
                                             <div class="radio-item {{ $lockMshaTypes ? 'msha-type-locked' : '' }}">
                                                 <input type="checkbox" id="msha_field_{{ $_dynF->id }}"
                                                     name="msha_checkbox_fields_3[]" value="{{ $_dynF->id }}"
                                                     class="form-check-input" data-is-other="1"
                                                     data-triggers-new-task="0"
                                                     {{ $_dynF->is_template_prechecked ? 'checked' : '' }}
                                                     @if ($lockMshaTypes) onclick="return false;" tabindex="-1" @endif
                                                     onchange="$('#{{ $_dynOtherTaId }}').prop('disabled', !this.checked); if(!this.checked) $('#{{ $_dynOtherTaId }}').val('');">
                                                 <label for="msha_field_{{ $_dynF->id }}"
                                                     class="form-check-label">{{ $_dynF->title }}</label>
                                             </div>
                                             <textarea name="other_text_3_{{ $_dynF->id }}" id="{{ $_dynOtherTaId }}" placeholder="Specify other option"
                                                 class="form-control msha-other-textarea" maxlength="255" rows="2"
                                                 {{ $_dynF->is_template_prechecked ? '' : 'disabled' }}></textarea>
                                         </div>
                                     @else
                                         <div class="radio-item dynamic-checklist-field {{ $lockMshaTypes ? 'msha-type-locked' : '' }}"
                                             data-dynamic-field-id="{{ $_dynF->id }}"
                                             data-allowed-for="{{ $_dynAllowed }}">
                                             <input type="checkbox" id="msha_field_{{ $_dynF->id }}"
                                                 name="msha_checkbox_fields_3[]" value="{{ $_dynF->id }}"
                                                 class="form-check-input" data-is-other="0"
                                                 data-triggers-new-task="0"
                                                 {{ $_dynF->is_template_prechecked ? 'checked' : '' }}
                                                 @if ($lockMshaTypes) onclick="return false;" tabindex="-1" @endif>
                                             <label for="msha_field_{{ $_dynF->id }}"
                                                 class="form-check-label">{{ $_dynF->title }}</label>
                                         </div>
                                     @endif
                                 @endforeach

                                 {{-- <div class="radio-item">
                                     <input type="checkbox" id="metal" name="industry[]" value="industry_metal"
                                         class="form-check-input">
                                     <label for="metal" class="form-check-label">Metal</label>
                                 </div>
                                 <div class="radio-item">
                                     <input type="checkbox" id="nonmetal" name="industry[]"
                                         value="industry_nonmetal" class="form-check-input">
                                     <label for="nonmetal" class="form-check-label">Nonmetal</label>
                                 </div> --}}

                             </div>
                         </div>
                     </div>
                 </div>
                 <div class="mb-4">
                     <div class="section-header">
                         <div class="section-number">4</div>
                         <div class="section-title">Date Training Requirements Completed</div>
                     </div>
                     <div class="form-row">
                         <div class="form-group">
                             {{-- Via class schedule the completion date defaults to the schedule date --}}
                             <input type="text" class="form-control d-block datepicker flatpickr-input"
                                 name="training_requirements_completed_date" id="training_requirements_completed_date"
                                 placeholder="Select Date"
                                 value="{{ isset($training) ? date('Y-m-d', strtotime($training->scheduled_on)) : '' }}"
                                 readonly="readonly" aria-invalid="false">
                         </div>
                         <div class="form-group">
                             <div class="checkbox-item trainig-cls">
                                 <input name="training_not_completed" value="1" type="checkbox"
                                     id="training_not_completed" class="form-check-input">
                                 <label for="training_not_completed" class="form-check-label">Training
                                     not completed</label>
                             </div>
                             <div class="note-box"><strong>Note: </strong>If completed, go to item
                                 6, below.</div>
                         </div>
                     </div>
                 </div>
                 <div class="mb-4" id="subjectsSection">
                     <div class="form-sections">
                         <div class="section-header">
                             <div class="section-number">5</div>
                             <div class="section-title">
                                 Check Subjects Completed:
                             </div>
                         </div>
                         <div class="subjects-grid">
                             {{-- @foreach ($field4Regular as $c_s)
                                 <div class="checkbox-item">
                                     <input type="checkbox" class="form-check-input"
                                         name="msha_checkbox_fields_{{ $c_s->field }}[]"
                                         value="{{ $c_s->id }}" id="msha_field_{{ $c_s->id }}"
                                         data-is-other="0"
                                         data-triggers-new-task="0"
                                         {{ $c_s->is_prechecked ? 'checked' : '' }} disabled>
                                     <label class="form-check-label"
                                         for="msha_field_{{ $c_s->id }}">{{ $c_s->title }}</label>
                                 </div>
                             @endforeach --}}

                             {{-- Non-other items first --}}
                             @foreach ($dynamicCheckboxFields->where('field', 4)->where('is_other', 0) as $_dynF)
                                 @php $_dynAllowed = implode(',', $_dynF->allowed_for_type_ids); @endphp
                                 <div class="checkbox-item dynamic-checklist-field {{ $lockMshaTypes ? 'msha-type-locked' : '' }}"
                                     data-dynamic-field-id="{{ $_dynF->id }}"
                                     data-allowed-for="{{ $_dynAllowed }}">
                                     <input type="checkbox" id="msha_field_{{ $_dynF->id }}"
                                         name="msha_checkbox_fields_4[]" value="{{ $_dynF->id }}"
                                         class="form-check-input" data-is-other="0" data-triggers-new-task="0"
                                         {{ $_dynF->is_template_prechecked ? 'checked' : '' }}
                                         @if ($lockMshaTypes) onclick="return false;" tabindex="-1" @endif>
                                     <label for="msha_field_{{ $_dynF->id }}"
                                         class="form-check-label">{{ $_dynF->title }}</label>
                                 </div>
                             @endforeach

                             {{-- Other (Specify) items always last --}}
                             @foreach ($dynamicCheckboxFields->where('field', 4)->where('is_other', 1) as $_dynF)
                                 @php
                                     $_dynAllowed = implode(',', $_dynF->allowed_for_type_ids);
                                     $_dynOtherTaId = 'other_text_4_' . $_dynF->id;
                                 @endphp
                                 <div class="msha-other-field-block dynamic-checklist-field"
                                     data-dynamic-field-id="{{ $_dynF->id }}"
                                     data-allowed-for="{{ $_dynAllowed }}">
                                     <div class="checkbox-item {{ $lockMshaTypes ? 'msha-type-locked' : '' }}">
                                         <input type="checkbox" id="msha_field_{{ $_dynF->id }}"
                                             name="msha_checkbox_fields_4[]" value="{{ $_dynF->id }}"
                                             class="form-check-input" data-is-other="1" data-triggers-new-task="0"
                                             {{ $_dynF->is_template_prechecked ? 'checked' : '' }}
                                             @if ($lockMshaTypes) onclick="return false;" tabindex="-1" @endif
                                             onchange="$('#{{ $_dynOtherTaId }}').prop('disabled', !this.checked); if(!this.checked) $('#{{ $_dynOtherTaId }}').val('');">
                                         <label for="msha_field_{{ $_dynF->id }}"
                                             class="form-check-label">{{ $_dynF->title }}</label>
                                     </div>
                                     <textarea name="other_text_4_{{ $_dynF->id }}" id="{{ $_dynOtherTaId }}" placeholder="Specify other option"
                                         class="form-control msha-other-textarea" maxlength="255" rows="2" data-skip
                                         {{ $_dynF->is_template_prechecked ? '' : 'disabled' }}></textarea>
                                 </div>
                             @endforeach

                             {{-- <div class="checkbox-item">
                                 <input type="checkbox" id="other_completed_subject" name="other_completed_subject"
                                     value="1" class="form-check-input"
                                     onchange="$('#otherSubjectInput').attr('disabled', $(this).is(':checked') ? false : true); $('#otherSubjectInput').val('')">
                                 <label for="other_completed_subject" class="form-check-label">Other
                                     <span class="note-box speci-cls">Specify</span></label>
                             </div> --}}
                         </div>

                     </div>
                 </div>
                 <div class="common-cls">
                     <div class="mb-4 sign-wraps">
                         <div class="section-header">
                             <div class="section-number">6</div>
                             <div class="section-title">False certification is punishable under
                                 section 110(a)
                                 and (f) of the Mine Act</div>
                         </div>

                         <div class="signature-section">
                             <!-- Signature 1 -->
                             <div class="signature-box">
                                 {{-- Hide on class_schedule URL side --}}
                                 @if (!request()->routeIs('class_schedule.*'))
                                     <div class="form-setting msha-schedule-field" id="msha_certificate_instructors">
                                         <label for="msha_instructors">Choose Instructor(s)</label>
                                         <select class="form-select select2" id="msha_instructors"
                                             name="instructors[]" multiple data-placeholder="Select Instructor(s)">
                                             @foreach ($instructors ?? [] as $instructor)
                                                 <option value="{{ $instructor->id }}" @selected(in_array($instructor->id, $selected_instructor_ids ?? []))>{{ $instructor->name }} </option>
                                             @endforeach
                                         </select>
                                     </div>
                                 @endif
                                 {{-- <div class="instructor_list"></div> --}}
                                 <div class="signature-wrapper">
                                     <label class="signature-label">Instructor Signature{{-- Instructor Initials --}}</label>
                                     <div class="signature-cell learner-sign">
                                         <input type="hidden" class="signature-input" name="trainer_sign"
                                             data-sign="trainer" />
                                         <canvas class="signature-pad" data-sign="trainer" width="620"
                                             height="150"
                                             style="background-color: #ffffff; border: 1px solid #ccc;   border-radius: 8px;"></canvas>
                                     </div>
                                     <div class="note-box"><strong>Note: </strong>signature of
                                         person responsible for
                                         training</div>
                                     <div class="signature-actions">
                                         <button type="button" data-sign="trainer"
                                             class="btn btn-secondary sign-clear">Clear</button>
                                     </div>
                                 </div>
                                 <p class="info-text">I certify that the above training has been
                                     completed</p>
                             </div>
                         </div>
                     </div>
                 </div>
                 <div class="common-cls">
                     <div class="mb-4">
                         <div class="section-header">
                             <div class="section-number">7</div>
                             <div class="section-title">Mine Name, ID, and Location of Training
                             </div>
                         </div>
                         {{-- Hide on class_schedule URL side --}}
                         @if (!request()->routeIs('class_schedule.*'))
                             <div class="form-setting msha-schedule-field" id="msha_certificate_location">
                                 <label for="msha_training_room">Class Locations/Rooms</label>
                                 <select class="form-select select2 msha-room-select" id="msha_training_room"
                                     name="room_id" data-placeholder="Select Class Location/Room"
                                     onchange="fillMshaMineDetail(this)">
                                     <option value="">Select Class Location/Room</option>
                                     @foreach ($locations ?? [] as $parent)
                                         <optgroup label="{{ $parent->title }}">
                                             @foreach ($parent->subLocations as $child)
                                                 @php
                                                     $roomMineLocation = preg_replace(
                                                         '/\s+/u',
                                                         ' ',
                                                         trim((string) ($child->mine_location ?? '')),
                                                     );
                                                 @endphp
                                                 <option value="{{ $child->id }}"
                                                     data-capacity="{{ $child->capacity }}"
                                                     data-description="{{ $child->description }}"
                                                     data-mine-location="{{ $roomMineLocation }}"
                                                     @selected(($selected_room_id ?? null) == $child->id)>
                                                     {{ $child->title }}
                                                 </option>
                                             @endforeach
                                         </optgroup>
                                     @endforeach
                                 </select>
                             </div>
                         @endif
                         <div class="form-group full-width">
                             <textarea id="mine_detail" name="mine_detail" placeholder="If institution, give name and address" maxlength="255"
                                 class="form-control" rows="4" required>{{ $mine_location ?? '' }}</textarea>
                         </div>
                         <div class="note-box"><strong>Note: </strong>Automatically populated from location details;
                             you can modify it.</div>

                         <div class="instructor_list"></div>
                     </div>
                 </div>
                 <div class="common-cls">
                     <div class="mb-4 last-cls sign-wraps">
                         <div class="section-header">
                             <div class="section-number">8</div>
                             <div class="section-title">Date & Signature</div>
                         </div>
                         <div class="form-group">
                             <input type="text" class="form-control d-block datepicker" placeholder="Select Date"
                                 name="msha_learner_date" value="{{ date('Y-m-d') }}">
                         </div>
                         <div class="signature-section digitl-sign">
                             <!-- Signature 2 -->
                             <div class="signature-box">
                                 <div class="signature-wrapper">
                                     <label class="signature-label">Student Signature{{-- Student Initials --}}</label>
                                     <div class="signature-cell learner-sign">
                                         <input type="hidden" class="signature-input" name="msha_learner_sign"
                                             data-sign="msha_learner" />
                                         <canvas class="signature-pad" data-sign="msha_learner" width="620"
                                             height="150"
                                             style="background-color: #ffffff; border: 1px solid #ccc;   border-radius: 8px;"></canvas>
                                     </div>
                                     <!-- <canvas class="signature-pad"></canvas> -->
                                     <div class="note-box"><strong>Note: </strong>signature of
                                         person trained</div>
                                     <div class="signature-actions">
                                         <button type="button" data-sign="msha_learner"
                                             class="btn btn-secondary sign-clear">Clear</button>
                                     </div>
                                 </div>
                                 <p class="info-text">I verify that I have completed the above
                                     training</p>
                             </div>
                         </div>
                         {{-- Live Photo temporarily disabled
                         <div class="img-upload">
                             <label class="signature-label">Live Photo</label>
                             <br>
                             <input type="file" id="fileInput" name="live_photo" accept="image/*"
                                 capture="environment">
                             <div class="note-box"><strong>Note: </strong>Allow camera and location access for get live
                                 location</div>
                             <div class="geo_location_div" style="display: none;">
                                 <strong>GEO Location: <span id="geo_location"></span></strong>
                             </div>
                             <input type="hidden" id="latitude" name="latitude">
                             <input type="hidden" id="longitude" name="longitude">
                             <input type="hidden" id="existing_live_photo">
                             <!-- <button type="button" id="chooseFileBtn" class="custom-file-button">Choose
                                 File</button> -->
                             <div class="preview" id="preview" style="margin-top:10px;">
                                 <img id="previewImg" src="" style="display:none; max-width:100%;">
                                 <div id="previewSVG" style="display:none;"></div>
                             </div>
                         </div>
                         --}}
                     </div>
                 </div>
                 <div class="header-right  second-sign">
                     <div class="form-number">{{ $msha_form_setting->footer_title ?? '' }}</div>
                     <div class="omb">{{ $msha_form_setting->footer_description ?? '' }}</div>
                 </div>
                 <div class="form-setting d-flex justify-content-end align-items-center gap-3 mt-4">
                     <button type="button" class="table-sm-btn big-btn blackbg save_msha"
                         onclick="save_msha_form()">Save
                         Certificate</button>
                 </div>
             </div>
         </div>


     </div>

 </form>

 <script>
     window.mshaDefaultMineLocation = @json($mine_location ?? '');
     window.mshaScheduleDefaults = {
         room_id: @json($selected_room_id ?? null),
         instructor_ids: @json($selected_instructor_ids ?? [])
     };

     function getMshaMineDetailTextarea() {
         return document.querySelector('#MSHAForm textarea[name="mine_detail"]') ||
             document.getElementById('mine_detail');
     }

     /** First load / reset: learner (or schedule) mine_location */
     function resetMshaMineDetailToDefault() {
         var textarea = getMshaMineDetailTextarea();
         if (textarea) {
             textarea.value = window.mshaDefaultMineLocation || '';
         }
     }

     /**
      * On class location change: refill from selected room's data-mine-location.
      */
     function fillMshaMineDetail(selectEl) {
         if ($('#MSHAForm').attr('data-skip-mine-detail')) {
             return;
         }
         selectEl = selectEl || document.getElementById('msha_training_room');
         var textarea = getMshaMineDetailTextarea();
         if (!selectEl || !textarea) {
             return;
         }

         var roomId = selectEl.value;
         if (!roomId) {
             // Cleared room → restore learner default
             resetMshaMineDetailToDefault();
             return;
         }

         var mineLocation = '';
         var opt = selectEl.options[selectEl.selectedIndex];
         if (opt) {
             mineLocation = opt.getAttribute('data-mine-location') || '';
         }
         if (!mineLocation) {
             var match = selectEl.querySelector('option[value="' + roomId + '"]');
             if (match) {
                 mineLocation = match.getAttribute('data-mine-location') || '';
             }
         }
         textarea.value = mineLocation;
     }

     function syncMshaScheduleFields() {
         var roomId = $('#Mshamodal').attr('data-room_id') || window.mshaScheduleDefaults.room_id || '';
         var instructorIds = $('#Mshamodal').attr('data-instructor_ids');
         if (instructorIds !== undefined && instructorIds !== null && instructorIds !== '') {
             instructorIds = String(instructorIds).split(',').filter(Boolean);
         } else {
             instructorIds = window.mshaScheduleDefaults.instructor_ids || [];
         }

         // Prefill room/instructors without overwriting learner mine_location
         $('#MSHAForm').attr('data-skip-mine-detail', '1');
         var $room = $('#msha_training_room');
         if (roomId) {
             $room.val(String(roomId)).trigger('change');
         } else {
             $room.val('').trigger('change');
         }
         $('#MSHAForm #msha_instructors').val(instructorIds.map(String)).trigger('change');
         $('#MSHAForm').removeAttr('data-skip-mine-detail');

         // Always start with learner mine_location on open
         resetMshaMineDetailToDefault();
     }

     // Select2 fires jQuery events (inline onchange alone is not enough)
     $(document)
         .off('change.mshaMine select2:select.mshaMine', '#msha_training_room')
         .on('change.mshaMine select2:select.mshaMine', '#msha_training_room', function() {
             fillMshaMineDetail(this);
         });

     // Re-init this select after the modal's global Select2 setup, then restore learner default
     $(document)
         .off('shown.bs.modal.mshaMine', '#Mshamodal')
         .on('shown.bs.modal.mshaMine', '#Mshamodal', function() {
             setTimeout(function() {
                 var $room = $('#msha_training_room');
                 if (!$room.length) {
                     return;
                 }
                 if ($room.hasClass('select2-hidden-accessible')) {
                     $room.select2('destroy');
                 }
                 $room.select2({
                     width: '100%',
                     dropdownParent: $('#Mshamodal'),
                     placeholder: $room.data('placeholder') || 'Select Class Location/Room'
                 });
                 $room
                     .off('change.mshaMineDirect select2:select.mshaMineDirect')
                     .on('change.mshaMineDirect select2:select.mshaMineDirect', function() {
                         fillMshaMineDetail(this);
                     });
                 resetMshaMineDetailToDefault();
             }, 0);
         });
 </script>
