{{-- Employee Communication Modal --}}
<div class="modal fade" id="employeeCommunicationModal" tabindex="-1" aria-labelledby="employeeCommunicationModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <div class="modal-main-title">
          <h5 class="modal-title" id="employeeCommunicationModalLabel">Employee Communication</h5>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="modal-body-info">
          <span>See it. Say it. Improve it.</span>
          <p class="emp-comm-text">Your voice helps us work safer and better every day.</p>
        </div>
        <div class="emp-comm-grid">

          <div class="emp-comm-box">
            <div class="emp-comm-icon icon-red"><img src="{{ asset('images/login-hub/alert-triangle.svg') }}" alt=""></div>
            <h4>Report a Near Miss</h4>
            <p>Report unsafe conditions, close calls or hazards.</p>
            <a href="https://nearmissapp.theismgroup.com/near-miss/create" target="_blank" class="emp-comm-action btn-red">Report Now</a>
          </div>

          <div class="emp-comm-box">
            <div class="emp-comm-icon icon-green"><img src="{{ asset('images/login-hub/bulb-idea-light.svg') }}" alt=""></div>
            <h4>Submit an Idea</h4>
            <p>Share your ideas to improve our workplace.</p>
            <a href="https://nearmissapp.theismgroup.com/suggestions/create" target="_blank" class="emp-comm-action btn-green">Submit Idea</a>
          </div>

          <div class="emp-comm-box">
            <div class="emp-comm-icon icon-amber"><img src="{{ asset('images/login-hub/star-sharp.svg') }}" alt=""></div>
            <h4>Recognize a Coworker</h4>
            <p>Give a shout-out for great work!</p>
            <a href="#" class="emp-comm-action btn-amber" data-bs-toggle="modal" data-bs-target="#recognizeCoworkerModal">Recognize</a>
          </div>

          <div class="emp-comm-box">
            <div class="emp-comm-icon icon-blue"><img src="{{ asset('images/login-hub/megaphone-speaker.svg') }}" alt=""></div>
            <h4>Employee Board</h4>
            <p>See updates, recognitions and announcements.</p>
            <a href="#" class="emp-comm-action btn-blue" data-bs-toggle="modal" data-bs-target="#employeeBoardModal">View Board</a>
          </div>

        </div>
      </div>
    </div>
  </div>
</div>
