
<div class="all-filter-group multifilter w250">
    <label for="filter_group" class="form-label"><i class="ti ti-adjustments"></i>Group</label>
    <select name="filter_group[]" id="filter_group" class="form-select select2" multiple onchange="applyfilters()">
        <option value="">All Group</option>
            @foreach($groups as $group)
                <option value="{{ $group->id }}">{{ $group->name }}</option>
            @endforeach
    </select>
</div>
