<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LearningPath extends Model
{
    use SoftDeletes;
    protected $guarded = [];
    protected $appends = ['cover_image_path'];

    public function courses()
    {
        return $this->belongsToMany(Course::class, 'learning_path_courses', 'learning_path_id', 'course_id')
            ->withTrashed()
            ->withPivot('sequence', 'due_type', 'due_date', 'due_in_days', 'requirement_text')
            ->orderBy('pivot_sequence');
    }

    public function creator()
    {
        return $this->hasOne(User::class, 'id', 'created_by');
    }

    public function cover_image_media()
    {
        return $this->belongsTo(Media::class, 'cover_image_media_id');
    }

    public function getCoverImagePathAttribute()
    {
        return $this->cover_image_media ? asset('storage/' . $this->cover_image_media->image_path) : asset(Config::get('custom.no_data_image'));
    }

    public function learners()
    {
        return $this->belongsToMany(User::class, 'learning_path_enrollments', 'learning_path_id', 'user_id');
        // include soft-deleted if applicable
    }

    public function groups()
    {
        return $this->belongsToMany(Group::class, 'group_enrollments', 'learning_path_id', 'group_id')->wherePivotNull('deleted_at');
    }


    public function certificate()
    {
        return $this->belongsTo(CertificateSettings::class, 'certificate_id', 'id');
    }

    public function getUserLearningPathEnrollmentAttribute() //user_learning_path_enrollment
    {
        $userId = auth()->id(); // or pass this dynamically if needed

        return LearningPathEnrollment::where('user_id', $userId)
            ->where('learning_path_id', $this->id)
            ->first(); // fetch multiple columns
    }

    public function getEarliestDueOnAttribute()
    {

        return $this->learning_path_courses
            ->map(function ($lpCourse) {
                if ($lpCourse->due_type === 'date' && $lpCourse->due_date) {
                    return Carbon::parse($lpCourse->due_date);
                }

                if ($lpCourse->due_type === 'day' && $lpCourse->due_in_days) {
                    // Use user's enrollment date in the learning path
                    $enrolledAt = optional($this->user_learning_path_enrollment)->created_at ?? now();
                    return Carbon::parse($enrolledAt)->addDays((int) $lpCourse->due_in_days);
                }

                return null;
            })
            ->filter()
            ->sort()
            ->first();
    }

    // // In LearningPath.php
    // public function getEarliestDueOnAttribute()
    // {
    //     return $this->courses
    //         ->map(function ($course) {

    //             if ($course->pivot->due_type === 'date' && $course->pivot->due_date) {
    //                 return Carbon::parse($course->pivot->due_date);
    //             }

    //             if ($course->pivot->due_type === 'day' && $course->pivot->due_in_days) {
    //                 $enrolledAt = optional($this->user_learning_path_enrollment)->created_at ?? optional($this->user_learning_path_enrollment)->created_at ?? now();
    //                 // You can adjust this base date if needed (e.g. enrollment date)
    //                 return Carbon::parse($enrolledAt)->addDays((int) $course->pivot->due_in_days);
    //             }

    //             return null;
    //         })->filter()
    //         ->sort()
    //         ->first();
    // }

    public function getCompletePercentageAttribute()
    {
        $userId = Auth::id();

        $courseIds = $this->learning_path_courses()->whereHas('course', function ($query) {
            $query->whereNull('deleted_at');
        })->pluck('course_id');

        $totalCourses = $courseIds->count();

        if ($totalCourses === 0) {
            return 0;
        }

        // Count completed enrollments directly via query
        $completedCount = CourseEnrollment::whereIn('course_id', $courseIds)
            ->where('user_id', $userId)
            ->where('status', 3) // completed
            ->count();

        return round(($completedCount / $totalCourses) * 100);
    }

    public function getNextCourseIdAttribute()
    {

        foreach ($this->learning_paths_courses->where('pivot.deleted_at', null)->sortBy('pivot_sequence') as $course) {
            $enrollment = $course->user_course_enrollment; // this returns a single enrollment or null

            if (!$enrollment || $enrollment->status != 3) {
                return $course->id; // This is the next uncompleted course
            }
        }

        return null; // All courses completed
    }

    public function completedLearningPath()
    {
        return $this->hasOne(LearningPathComplete::class, 'learning_path_id', 'id')
            ->where('user_id', auth()->id());
    }

    public function learner_certificate()
    {
        return $this->hasOne(LearnerCertificate::class, 'learning_path_id', 'id')
            ->where('user_id', auth()->id());
    }


    public function scorm_sessions()
    {
        $courseIds = $this->courses->pluck('id')->toArray();
        $userIds = $this->learners->pluck('id')->toArray();
        // $courseEnrollmentIds = CourseEnrollment::whereIn('course_id', $courseIds)
        //     ->where('learning_path_id', $this->id)
        //     ->pluck('id')
        //     ->toArray();

        return \App\Models\ScormSession::whereIn('course_id', $courseIds)->whereIn('user_id', $userIds);
    }

    /**
     * Get all learning path categories associated with this learning path.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function categories()
    {
        return $this->belongsToMany(Category::class, 'category_connection', 'ref_id', 'category_id')
            ->where('ref_type', '4'); // or 1, if it's stored as integer
    }

    /**
     * Get all learning path courses associated with this learning path.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function learning_path_courses()
    {
        return $this->hasMany(LearningPathCourse::class, 'learning_path_id', 'id');
    }

    /**
     * Get all learning path courses associated with this learning path.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function all_learning_path_courses()
    {
        return $this->belongsToMany(Course::class, 'learning_path_courses')
            ->withTrashed(); // <== this only works if you call it on the related model
    }

    /**
     * Get all enrollments associated with this learning path.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function enrollments()
    {
        return $this->hasMany(LearningPathEnrollment::class, 'learning_path_id', 'id');
    }

    public function learning_paths_courses()
    {
        return $this->belongsToMany(Course::class, 'learning_path_courses', 'learning_path_id', 'course_id')
            ->withPivot('sequence', 'due_type', 'due_date', 'due_in_days', 'requirement_text', 'deleted_at')
            ->orderBy('pivot_sequence');
    }

    /**
     * Returns a collection of objects with the following keys:
     *  - learning_path_title
     *  - course_title
     *  - user_name
     *  - user_email
     *  - enrolled_at
     *  - due_date
     *  - differ_days
     *
     * The collection is flatmapped from each learner's courses in the learning path,
     * and only includes courses with a due_type set and learners with an enrollment in the learning path.
     *
     * The `differ_days` key is the number of days between the current date and the due date.
     * If the due date is in the past, the `differ_days` will be negative.
     * If the due date is in the future, the `differ_days` will be positive.
     * If the due date is today, the `differ_days` will be 0.
     *
     * @return \Illuminate\Support\Collection
     */
    public function getDueDateApproachingAttribute()
    {
        if ($this->learning_paths_courses->isEmpty() || $this->learners->isEmpty()) {
            return collect();
        }

        return $this->learners->flatMap(function ($learner) {
            return $this->learning_paths_courses
                ->filter(function ($course) {
                    // Only include courses with due_type set
                    return !empty($course->pivot->due_type) && $course->pivot->deleted_at === null;
                })
                ->map(function ($course) use ($learner) {
                    // Find learner's enrollment in this learning path
                    $enrollment = $this->enrollments
                        ->where('user_id', $learner->id)
                        ->first();

                    $course_enrollment = CourseEnrollment::where('user_id', $learner->id)
                        ->where('course_id', $course->id)->first();

                    if (!$enrollment || !$course_enrollment || $course_enrollment->status == 3) {
                        return null;
                    }

                    $enrolledDate = Carbon::parse($enrollment->created_at)->startOfDay();
                    $dueDate = null;
                    $differDays = null;
                    $today = Carbon::today();

                    if ($course->pivot->due_type === 'day' && $course->pivot->due_in_days) {
                        $dueDate = $enrolledDate->copy()->addDays((int) $course->pivot->due_in_days)->startOfDay();
                        $differDays = $today->diffInDays($dueDate);
                    }

                    if ($course->pivot->due_type === 'date' && $course->pivot->due_date) {
                        $dueDate = Carbon::parse($course->pivot->due_date)->startOfDay();
                        $differDays = $today->diffInDays($dueDate);
                    }

                    if (!$dueDate) {
                        return null; // skip if due date couldn't be calculated
                    }

                    return [
                        'learning_path_title' => $this->title,
                        'course_title' => $course->title,
                        'user_name' => $learner->name,
                        'user_email' => $learner->email,
                        'enrolled_at' => $enrolledDate->toDateString(),
                        'due_date' => $dueDate->toDateString(),
                        'differ_days' => $differDays,
                    ];
                })
                ->filter(); // remove nulls
        })->values();
    }

    public function getOverdueReminderAttribute()
    {
        if ($this->learning_paths_courses->isEmpty() || $this->learners->isEmpty()) {
            return collect();
        }

        $today = Carbon::today();

        return $this->learners->flatMap(function ($learner) use ($today) {
            return $this->learning_paths_courses
                ->filter(function ($course) {
                    return !empty($course->pivot->due_type) && $course->pivot->deleted_at === null;
                })
                ->map(function ($course) use ($learner, $today) {
                    $enrollment = $this->enrollments
                        ->where('user_id', $learner->id)
                        ->first();

                    $course_enrollment = CourseEnrollment::where('user_id', $learner->id)
                        ->where('course_id', $course->id)->first();

                    if (!$enrollment || $course_enrollment->status == 3) {
                        return null;
                    }

                    $enrolledDate = Carbon::parse($enrollment->created_at)->startOfDay();
                    $dueDate = null;

                    if ($course->pivot->due_type === 'day' && $course->pivot->due_in_days) {
                        $dueDate = $enrolledDate->copy()->addDays((int) $course->pivot->due_in_days)->startOfDay();
                    } elseif ($course->pivot->due_type === 'date' && $course->pivot->due_date) {
                        $dueDate = Carbon::parse($course->pivot->due_date)->startOfDay();
                    }

                    if (!$dueDate || $dueDate->gte($today)) {
                        return null; // Skip if due today or in the future
                    }

                    $differDays = $dueDate->diffInDays($today);

                    return [
                        'user_name'    => $learner->name,
                        'user_email'   => $learner->email,
                        'course_title' => $course->title,
                        'learning_path_title' => $this->title,
                        'enrolled_at'  => $enrolledDate->toDateString(),
                        'due_date'     => $dueDate->toDateString(),
                        'differ_days'  => $differDays,
                    ];
                })
                ->filter(); // remove nulls
        })->values();
    }
}
