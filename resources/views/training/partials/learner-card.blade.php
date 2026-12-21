@foreach ($learners as $learner)
    <div class="card" data-id="{{ $learner->id }}">
         <div class="card-img">
             <img class="ler-fav-main-img"
                src="{{ getProfileImage($learner->profile_path, $learner->name) }}"
                alt="">
        </div>
        <div class="card-body p-0">
            <h5 class="card-title">{{ $learner->name }}</h5>
            <p class="card-email">
                {{ $learner->learner_type != 2 ? $learner->email : $learner->payroll_id }}
            </p>
            <div class="learner-type">
                <span class="badge {{ strtolower($learner->learner_type_text) }}">{{ $learner->learner_type_text }}</span>
            </div>
            <div class="checkboxcls {{ $learner->learner_type == 2 ? 'req_disabled' : '' }}">
                <input type="checkbox" class="pre-required-check" id="mandatory{{ $learner->id }}" {{   $learner->learner_type == 2 ? 'checked readonly' : '' }}>
                <label for="mandatory{{ $learner->id }}">Mandatory Attendance</label>
            </div>
        </div>
        <div class="check-box">
            <input type="checkbox" class="form-check-input add-to-right" data-learner-type="{{ strtolower($learner->learner_type_text) }}"
                data-id="{{ $learner->id }}" data-name="{{ $learner->name }}"
                data-email="{{ $learner->learner_type != 2 ? $learner->email : $learner->payroll_id }}"
                data-img="{{ getProfileImage($learner->profile_path, $learner->name) }}">
        </div>
    </div>
@endforeach
  