{{-- Hourly Employee Access Modal --}}
<div class="modal fade" id="hourlyEmployeeAccessModal" tabindex="-1" aria-labelledby="hourlyEmployeeAccessModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form id="hourly-employee-access-form" method="POST" action="{{ route('hourly-employee-access.store') }}" novalidate>
      <div class="modal-header">
        <div class="modal-main-title">
          <h5 class="modal-title" id="hourlyEmployeeAccessModalLabel">Hourly Employee Access</h5>
          <span>Verify your identity and update your email to access your account.</span>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div id="hourly-form-alert" class="d-none"></div>
          @csrf
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label" for="hourly_payroll_id">Payroll ID</label>
              <div class="form-input-icon">
                <input type="text" class="form-control" name="payroll_id" id="hourly_payroll_id"
                  placeholder="Enter Payroll ID" autocomplete="off">
                <strong class="invalid-feedback validation-msg" id="hourly_payroll_id-msg"></strong>
              </div>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label" for="hourly_last_name">Last Name</label>
              <div class="form-input-icon">
                <input type="text" class="form-control" name="last_name" id="hourly_last_name"
                  placeholder="Enter Last Name" autocomplete="off">
                <strong class="invalid-feedback validation-msg" id="hourly_last_name-msg"></strong>
              </div>
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label" for="hourly_email">New Email</label>
            <div class="form-input-icon">
              <input type="email" class="form-control" name="email" id="hourly_email"
                placeholder="Enter your email" autocomplete="off">
              <strong class="invalid-feedback validation-msg" id="hourly_email-msg"></strong>
            </div>
          </div>
      </div>
          <div class="modal-footer">
            <input class="btn btn-primary w-100" type="submit" id="hourly-submit"
              value="Verify and Update Email">
          </div>
        </form>
    </div>
  </div>
</div>
