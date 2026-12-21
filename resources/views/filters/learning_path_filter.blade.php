 {{-- <div class="all-filter-group multifilter w250">
        <label for="filter_course" class="form-label"><i class="ti ti-adjustments"></i>Course</label>
        <select name="filter_course[]" id="filter_course" class="form-select select2" multiple onchange="applyfilters()">
            <option value="">All Courses</option>
                @foreach($courses as $course)
                    <option value="{{ $course->id }}">{{ $course->title }}</option>
                @endforeach
        </select>
    </div>
   --}}