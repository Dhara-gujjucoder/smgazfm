<div class=" bg-body-secondary">

    <table class="table-data dataTable no-footer no">
        <thead class="bg-light">
        </thead>
        <tbody>
            <tr>
                <th> {{ __('Learner') }}</th>
                <th> {{ __('Status') }}</th>
                <th> {{ __('Duration') }} </th>
                <th> {{ __('Quiz') }}</th>
                <th> {{ __('Last Accessed') }} </th>
            </tr>
            @foreach ($learners as $learner)
                <tr>
                    <td>{{ $learner->user->name }} {!! $learner->user->trashed()
                        ? " &nbsp;<div class='table-sm-btn round-border-btn darkgraybg'>Deleted</div>"
                        : '' !!}{!! $learner->user->status == 0
                        ? " &nbsp;<div class='table-sm-btn round-border-btn darkgraybg'>Inactive</div>"
                        : '' !!} </td>
                    <td>
                        <div class="table-status-cell">
                        {!! $course->userCourseEnrollment($learner->user_id)->statusBadge() !!}
                        @if (
                            $course->userCourseEnrollment($learner->user_id)->status == 3 &&
                                $course->userCourseEnrollment($learner->user_id)->learner_certificate &&
                                $course->certificate_status == 1)
                                @php
                                    $encryptedId = encrypt($course->userCourseEnrollment($learner->user_id)->learner_certificate->id);
                                @endphp
                                <a class="text-link-unline" 
                                href="{{ route('certi.download', ['id' => $encryptedId]) }}" 
                                download>
                                    Certificate<i class="ti ti-download"></i>
                                </a>
                                @if(auth()->user()->hasRole('super_admin'))
                                    <a data-id="{{$encryptedId}}" class="btn btn-outline-warning btn-sm table-sm-btn bluebg sendcertificate" 
                                    data-bs-toggle="tooltip" data-html="true" data-bs-placement="top" title="Regenerate the certificate and resend it to the learner">Regenerate</a>
                                @endif
                        @endif
                        </div>
                    </td>
                    <td>{{ convertSecondsToHuman($course->userCourseEnrollment($learner->user_id)->scorm_sessions()->sum('session_time')) }}
                    </td>
                    <td>
                        {!! $course->userCourseEnrollment($learner->user_id)->quiz !!}
                    </td>
                    <td>{{ optional($course->userCourseEnrollment($learner->user_id)?->scorm_sessions)->max('updated_at')?->format('d M Y, h:i A') }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

</div>
