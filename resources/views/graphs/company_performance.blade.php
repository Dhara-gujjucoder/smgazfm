  @if (count($company_wise_learners))
      {{ $company_wise_learners->links('pagination::bootstrap-5') }}
  @endif
  @foreach ($company_wise_learners as $performance)
      <div class="perf-card">
          <div class="left">
              <h3>{{ $performance->company_name }}</h3>
          </div>
          <div class="right">
              <div class="metric"><span>{{ $performance->total_learners ?? 0 }}</span> Learners</div>
              <div class="metric"><span>{{ $performance->completion_percentage ?? 0 }}%</span> Avg Completion
              </div>
              <div class="metric"><span>{{ $performance->avg_time_hours ?? 0 }}h</span> Avg Time</div>
              <div class="metric"><span>{{ $performance->avg_quiz_score ?? 0 }}%</span> Avg Quiz Score</div>
              {{-- <div class="metric"><span>{{ $performance->total_time }}</span> Total Time</div> --}}

          </div>
      </div>
  @endforeach
  @if (count($company_wise_learners))
      {{ $company_wise_learners->links('pagination::bootstrap-5') }}
  @else
      <div class="text-center w-100 p-2"><img src="{{ asset(Config::get('custom.no_data_image')) }}" /></div>
      <div class="text-center w-100 p-2 message-text">No Data Found.</div>
  @endif
