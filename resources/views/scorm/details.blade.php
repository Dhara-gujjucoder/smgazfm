<div class=" bg-body-secondary">

    <table class="table-data dataTable no-footer no">
        <thead class="bg-light">
        </thead>
        <tbody>
            <tr>
                <th> {{ __('Date') }}</th>
                <th> {{ __('Duration') }} </th>
                <th> {{ __('Lessons Viewed') }} </th>
                <th> {{ __('Quiz') }}</th>
            </tr>
            @foreach ($sessions as $session)
                <tr>
                    <td>{{ $session->created_at->format('d M Y h:i A') }}</td>
                    <td>{{ convertSecondsToHuman($session->session_time) }}</td>
                    <td>{{ $session->visited_lesson_count ?? '' }}</td>

                    <td>
                        {!! $session->quiz_print !!}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    @if ($course_enrollment->status == 3 && $course_enrollment->learner_certificate && $course->certificate_status == 1)
        <div class="text-left d-flex p-3">
            
            @php
                $encryptedId = encrypt($course_enrollment->learner_certificate->id);
            @endphp
            <a href="{{ route('certi.download', ['id' => $encryptedId]) }}" 
            download>
                <div class="com-down-col text-link-unline">Download Certificate:</div>
                <i class="ti ti-download"></i>
            </a>
            @if(auth()->user()->hasRole('super_admin'))
                <a data-id="{{$encryptedId}}" class="btn btn-outline-warning btn-sm table-sm-btn bluebg sendcertificate" 
            data-bs-toggle="tooltip" data-html="true" data-bs-placement="top" title="Regenerate the certificate and resend it to the learner">Regenerate</a>
            @endif
        </div>
    @endif
</div>
