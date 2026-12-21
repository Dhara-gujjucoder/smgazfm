<div class="mt-3">
    {{ $learners->links('pagination::bootstrap-5') }}
</div>

@foreach ($learners as $learner)
    <div class="session-box yellow-bg">
        <div class="session-content">
            <h3 class="session-title">
                {{ $learner->name }}

                <div class="learner-type">
                    @if ($learner->learner_type !== null)
                        <span
                            class="badge {{ strtolower($learner->learner_type_text) }}">{{ $learner->learner_type_text }}</span>
                    @endif
                </div>

                @if ($learner->invitation_status == 2 && $learner->is_self_enrolled == 1)
                    <span class="session-meta session-self-enroll">Self Enroll</span>
                @endif
            </h3>

            <div class="session-meta file-info">
                <span class="">
                    @if ($learner->learner_type == '2')
                        <i class="ti ti-id"></i>
                        {{ $learner->payroll_id }}
                    @else
                        <i class="ti ti-mail"></i>
                        {{ $learner->email }}
                    @endif
                </span>
            </div>

            @if ($learner->groups->isNotEmpty())
                <div class="session-meta file-info">
                    <h5><i class="ti ti-users-group"></i>{{ $learner->groups->pluck('name')->implode(', ') }}</h5>
                </div>
            @endif
        </div>

        <div class="session-status">
            <div class="btn-group">
                <button type="button" class="btn btn-sm table-sm-btn orangebg export_single_learner_excel"
                    data-id="{{ $learner->id }}" id="exportExcel"><i class="ti ti-file-export"></i>Export</button>


                <a href="{{ route('learner.training_report', $learner->id) }}"
                    class="btn btn-sm table-sm-btn btn-view"><i class="ti ti-eye"></i>
                </a>

            </div>
        </div>
    </div>
@endforeach

@if ($learners->isEmpty())
    <div class="no_data_img">
        <div class="text-center w-100 p-2">
            <img src="{{ asset(Config::get('custom.no_data_image')) }}" />
        </div>
        <div class="text-center w-100 p-2 message-text">No Schedule Found.</div>
    </div>
@endif

<div class="mt-3">
    {{ $learners->links('pagination::bootstrap-5') }}
</div>

<script>
    $(document).on('click', '.export_single_learner_excel', function() {
        var learner_id = $(this).data('id');
        var url = "{{ route('training_report.single_learner_export', ':id') }}";
        url = url.replace(':id', learner_id);
        window.location.href = url;
    });
</script>
