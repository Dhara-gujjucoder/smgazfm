
<div class="all-filter-group multifilter w250">
    <label for="filter_learner" class="form-label"><i class="ti ti-adjustments"></i>Learner</label>
    <select name="filter_learner[]" id="filter_learner" class="form-select select2" multiple onchange="applyfilters()">
        <option value="">All Learners</option>
            @foreach($learners as $learner)
                <option value="{{ $learner->id }}">{{ $learner->name }}</option>
            @endforeach
    </select>
</div>
