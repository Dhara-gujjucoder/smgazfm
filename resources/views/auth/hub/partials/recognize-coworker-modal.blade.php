{{-- Recognize a Coworker — Nomination Form Modal --}}
<div class="modal fade" id="recognizeCoworkerModal" tabindex="-1" aria-labelledby="recognizeCoworkerModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <form id="recognize-coworker-form" method="POST" action="{{ route('coworker-nominations.store') }}" novalidate>
      <div class="modal-header">
        <div class="modal-main-title">
          <h5 class="modal-title" id="recognizeCoworkerModalLabel">Recognize a Coworker</h5>
        </div>
        <button type="button" class="btn-close recognizeClose" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body">
        <div class="nom-form">
          <div class="nom-form-head">
            <h3 class="nom-form-title">Employee / Leader of the Month Nomination Form</h3>
          </div>

            @csrf

            <div id="nom-form-alert" class="alert d-none" role="alert"></div>

            {{-- Name of Nominee + Date --}}
            <div class="row g-3 mb-3">
              <div class="col-md-7">
                <label class="form-label" for="nom_nominee">Name of Nominee</label>
                <input type="text" class="form-control" id="nom_nominee" name="nominee_name" placeholder="Enter nominee's full name" autocomplete="off">
                <strong class="invalid-feedback" id="nom_nominee-msg"></strong>
              </div>
              <div class="col-md-5">
                <label class="form-label" for="nom_date">Date</label>
                <input type="text" class="form-control datepicker" id="nom_date" name="nomination_date" value="{{ \Carbon\Carbon::today()->toDateString() }}" placeholder="Select date" autocomplete="off" readonly>
                <strong class="invalid-feedback" id="nom_date-msg"></strong>
              </div>
            </div>

            {{-- Nomination type --}}
            <div class="nom-block">
              <label class="form-label">Nomination</label>
              <div class="nom-check-row" id="nomination_type-group">
                <label class="nom-check">
                  <input type="radio" name="nomination_type" value="employee_of_the_month" id="nom_type_employee">
                  <span>Employee of the Month</span>
                </label>
                <label class="nom-check">
                  <input type="radio" name="nomination_type" value="leader_of_the_month" id="nom_type_leader">
                  <span>Leader of the Month</span>
                </label>
              </div>
              <strong class="invalid-feedback" id="nomination_type-msg"></strong>
            </div>

            {{-- Submission Month / Year --}}
            <div class="mb-3">
              <label class="form-label" for="nom_submission">Nomination Submission Month / Year</label>
              <input type="text" class="form-control" id="nom_submission" name="submission_month_year" placeholder="e.g. August 2026" autocomplete="off">
              <strong class="invalid-feedback" id="nom_submission-msg"></strong>
            </div>

            {{-- Nominated for --}}
            <div class="nom-block nom-nominated-block">
              <label class="form-label">Nominated for</label>
              <div class="row g-3">
                <div class="col-md-6" id="employee_values-col">
                  <div class="nom-values-card" id="employee_values-card">
                    <h6>Employee Of the Month Values <span class="nom-required-star d-none">*</span></h6>
                    @foreach (['Safety','Teamwork','Work Ethic','Initiative','Leadership'] as $val)
                      <label class="nom-check">
                        <input type="checkbox" class="nom-emp-value" name="employee_values[]" value="{{ $val }}">
                        <span>{{ $val }}</span>
                      </label>
                    @endforeach
                  </div>
                </div>
                <div class="col-md-6" id="leader_goals-col">
                  <div class="nom-values-card" id="leader_goals-card">
                    <h6>Leader of the Month Goals <span class="nom-required-star d-none">*</span></h6>
                    @foreach (['Safety','Environmental','Human Capital','Productivity','Leadership'] as $goal)
                      <label class="nom-check">
                        <input type="checkbox" class="nom-leader-goal" name="leader_goals[]" value="{{ $goal }}">
                        <span>{{ $goal }}</span>
                      </label>
                    @endforeach
                  </div>
                </div>
              </div>
              <div class="row g-3 nom-values-errors">
                <div class="col-md-6" id="employee_values-error-col">
                  <strong class="invalid-feedback" id="employee_values-msg"></strong>
                </div>
                <div class="col-md-6" id="leader_goals-error-col">
                  <strong class="invalid-feedback" id="leader_goals-msg"></strong>
                </div>
              </div>
            </div>

            {{-- Specific examples --}}
            <div class="mb-2 nom-examples-block">
              <label class="form-label" for="nom_examples">
                Nominations are evaluated based on clarity of information that best aligns with
                demonstrated Values (Employee) or Company Goals (Leader). Please provide specific examples:
              </label>
              <textarea class="form-control" id="nom_examples" name="examples" rows="4" placeholder="Provide specific examples"></textarea>
              <strong class="invalid-feedback" id="nom_examples-msg"></strong>
              <!-- <small class="nom-note">Please use an additional form if needing to provide more supporting information.</small> -->
            </div>

            <div class="nom-confirm-box">
              <label class="nom-check nom-confirm-check" for="nom_is_confirmed">
                <input type="checkbox" name="is_confirmed" value="1" id="nom_is_confirmed">
                <span>I confirm this nomination is accurate and may be reviewed by authorized management.</span>
              </label>
            </div>
            <strong class="invalid-feedback" id="nom_is_confirmed-msg"></strong>

            {{-- HR use only --}}
            <!-- <div class="nom-hr-block">
              <label class="form-label">For HR Use Only</label>
              <div class="row g-3">
                <div class="col-md-4">
                  <label class="form-label" for="nom_received">Received Date</label>
                  <input type="text" class="form-control datepicker" id="nom_received" name="hr_received_date" placeholder="Select date" autocomplete="off" readonly>
                </div>
                <div class="col-md-4">
                  <label class="form-label" for="nom_reviewed">Reviewed Date</label>
                  <input type="text" class="form-control datepicker" id="nom_reviewed" name="hr_reviewed_date" placeholder="Select date" autocomplete="off" readonly>
                </div>
                <div class="col-md-4">
                  <label class="form-label" for="nom_selected">Nomination Selected</label>
                  <input type="text" class="form-control" id="nom_selected" name="hr_selected" autocomplete="off">
                </div>
              </div>
            </div> -->

        </div>
      </div>
          <div class="modal-footer">
            <div class="nom-form-actions">
              <button type="button" class="btn btn-outline-secondary recognizeClose" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="btn btn-primary" id="nom_submit">Submit Nomination</button>
            </div>
          </div>
          </form>
    </div>
  </div>
</div>
