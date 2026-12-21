<div class=" bg-body-secondary">

    <table class="table-data dataTable no-footer no">
        <thead class="bg-light">
        </thead>
        <tbody>
            <tr>
                <th> {{ __('Course') }}</th>
                <th> {{ __('Status') }}</th>
                <th> {{ __('Duration') }} </th>
                <th> {{ __('Quiz') }}</th>
                <th> {{ __('Last Accessed') }} </th>
            </tr>
            @foreach ($courses as $course)
                @if ($course->userCourseEnrollment($user_id))
                    <tr>
                        <td>{{ $course->title }} {!! $course->trashed() ? " &nbsp;<div class='table-sm-btn round-border-btn darkgraybg'>Deleted</div>" : '' !!} {!! $course->publish == 0 ? " &nbsp;<div class='table-sm-btn round-border-btn darkgraybg'>Unpublish</div>" : '' !!} </td>
                        <td>{!! $course->userCourseEnrollment($user_id)->statusBadge() !!}</td>
                        <td>{{ convertSecondsToHuman($course->userCourseEnrollment($user_id)->scorm_sessions()->sum('session_time')) }}
                        </td>
                        <td>
                            {!! $course->userCourseEnrollment($user_id)->quiz !!}
                        </td>
                        <td>{{ optional($course->userCourseEnrollment($user_id)?->scorm_sessions)->max('updated_at')?->format('d M Y, h:i A') }}
                        </td>


                    </tr>
                @endif
            @endforeach
        </tbody>
    </table>
    @if (
        $path_enrollment->status == 3 &&
            $path_enrollment->completedLearningPath &&
            $path_enrollment->learner_certificate &&
            $path_enrollment->learningPath->certificate_status == 1)
        <div class="text-left d-flex p-3">
            @php
                $encryptedId = encrypt($path_enrollment->learner_certificate->id);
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
