<?php

namespace App\Models;

use Carbon\Carbon;
use App\Models\Category;
use App\Models\CourseEnrollment;
use Illuminate\Support\Facades\Config;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Course extends Model
{
    use SoftDeletes;
    protected $guarded = [];
    protected $appends = ['due_on', 'expiry_on', 'computed_expiry_date', 'cover_image_path', 'user_course_enrollment'];

    public function scopeActive($query)
    {
        return $query->where('status', 1); //active groups
    }

    public function learners()
    {
        return $this->belongsToMany(User::class, 'course_enrollments', 'course_id', 'user_id')
            ->wherePivotNull('deleted_at');
    }

    public function allLearners()
    {
        return $this->belongsToMany(User::class, 'course_enrollments', 'course_id', 'user_id')
            ->withPivot('deleted_at'); // show both active and soft-deleted pivot rows
    }

    public function creator()
    {
        return $this->hasOne(User::class, 'id', 'created_by');
    }

    public function cover_image_media()
    {
        return $this->belongsTo(Media::class, 'cover_image_media_id');
    }

    public function completion()
    {
        return $this->hasOne(CourseComplete::class, 'course_id', 'id')
            ->whereExists(function ($query) {
                $query->selectRaw(1)
                    ->from('course_enrollments')
                    ->whereColumn('course_enrollments.course_id', 'course_completes.course_id')
                    ->whereColumn('course_enrollments.user_id', 'course_completes.user_id');
            }); // Link completion based on enrolled user
    }

    /**
     * Returns a string representation of the course's due date
     *
     * If the course's due_type is 'day', returns a string in the format 'X Days' where X is the value of due_in_days.
     * If the course's due_type is 'date', returns a string in the format 'DD/MM/YYYY' where the date is the value of due_date.
     * If the course's due_type is neither 'day' nor 'date', returns an empty string.
     *
     * @return string
     */
    public function getDueOnAttribute()
    {
        if ($this->due_type === 'day') {
            return $this->due_in_days ? "{$this->due_in_days} Days" : '13';
        }

        if ($this->due_type === 'date') {
            return $this->due_date ? \Carbon\Carbon::parse($this->due_date)->format('d/m/Y') : 'DD/MM/YYYY';
        }

        return '';
    }

    public function getExpiryOnAttribute()
    {
        if ($this->expiry_date_type === 'day') {
            return $this->expiry_in_days ? "{$this->expiry_in_days} Days" : '13';
        }

        if ($this->expiry_date_type === 'date') {
            return $this->expiry_date ? Carbon::parse($this->expiry_date)->format('d/m/Y') : 'DD/MM/YY';
        }

        return '';
    }

    public function getComputedExpiryDateAttribute()
    {
        if ($this->expiry_date_type === 'day') {
            return $this->expiry_in_days && $this->created_at
            ? $this->created_at->copy()->addDays((int) $this->expiry_in_days)->format('Y-m-d')
            : null;
            // return $this->expiry_in_days ? Carbon::now()->addDays($this->expiry_in_days)->format('Y-m-d')  : null;
        }

        if ($this->expiry_date_type === 'date') {
            return $this->expiry_date ? \Carbon\Carbon::parse($this->expiry_date)->format('Y-m-d') : null;
        }

        return null;
    }

    public function groups()
    {
        return $this->belongsToMany(Group::class, 'course_enrollments', 'course_id', 'via_group_id')
            ->whereNotNull('via_group_id')
            ->distinct();
    }

    // Accessor to get the image path or placeholder
    public function getCoverImagePathAttribute()
    {
        // If the cover_image_media exists, return the image path, else return the placeholder
        return $this->cover_image_media ? asset('storage/' . $this->cover_image_media->image_path) : asset(Config::get('custom.no_data_image'));
    }

    public function completedCourse()
    {
        return $this->hasOne(CourseComplete::class, 'course_id', 'id')
            ->where('user_id', auth()->id());
    }


    public function getUserCourseEnrollmentAttribute() //user_course_enrollment
    {
        $userId = auth()->id(); // or pass this dynamically if needed

        return CourseEnrollment::where('user_id', $userId)
            ->where('course_id', $this->id)
            ->first(); // fetch multiple columns
    }



    public function certificate()
    {
        return $this->belongsTo(CertificateSettings::class, 'certificate_id', 'id');
    }


    public function categories()
    {
        return $this->belongsToMany(Category::class, 'category_connection', 'ref_id', 'category_id')
            ->where('ref_type', '1'); // or 1, if it's stored as integer
    }

    public function learner_certificate()
    {
        return $this->hasOne(LearnerCertificate::class, 'course_id', 'id')
            ->where('user_id', auth()->id());
    }

    public function enrollments()
    {
        return $this->hasMany(CourseEnrollment::class);
    }


    public function userCourseEnrollment($userId = null)
    {
        if (!$userId) {
            $userId = auth()->id();
        }

        return CourseEnrollment::with('scorm_sessions', 'last_scorm_session')->where('user_id', $userId)
            ->where('course_id', $this->id)
            ->first();
    }

    // due date approaching email
    public function getEnrolledLearnersWithDaysAttribute()
    {
        if (!$this->due_type) {
            return collect();
        }

        return $this->enrollments
            ->filter(function ($enrollment) {
                return $enrollment->status != 3 && is_null($enrollment->learning_path_id);
            })
            ->map(function ($enrollment) {
                $enrolledDate = Carbon::parse($enrollment->created_at)->startOfDay();
                $dueDate = null;
                $differDays = null;
                $today = Carbon::today();


                if ($this->due_type === 'day' && $this->due_in_days) {
                    $dueDate = $enrolledDate->copy()->addDays($this->due_in_days)->startOfDay();
                    $differDays = $today->diffInDays($dueDate);
                }

                if ($this->due_type === 'date' && $this->due_date) {
                    $dueDate = Carbon::parse($this->due_date)->startOfDay();
                    $differDays = $today->diffInDays($dueDate);
                }

                return [
                    'course_id' => $this->id,
                    'user_id' => $enrollment->user_id,
                    'enrolled_at' => $enrolledDate->toDateString(),
                    'differ_days' => $differDays,
                    'due_date' => $dueDate?->toDateString(),
                    'course_title' => $this->title,
                    'user_name' => $enrollment->user->name,
                    'user_email' => $enrollment->user->email
                ];
            });
    }


    // after due date email (overdue learners)
    public function getOverdueLearnersWithDaysAttribute()
    {
        if (!$this->due_type) {
            return collect();
        }

        $today = Carbon::today();

        return $this->enrollments->filter(function ($enrollment) use ($today) {
            if ($enrollment->status == 3 || !is_null($enrollment->learning_path_id)) {
                return false;
            }
            // Determine due date
            $enrolledDate = Carbon::parse($enrollment->created_at)->startOfDay();
            if ($this->due_type === 'day' && $this->due_in_days) {
                $dueDate = $enrolledDate->copy()->addDays($this->due_in_days)->startOfDay();
            } elseif ($this->due_type === 'date' && $this->due_date) {
                $dueDate = Carbon::parse($this->due_date)->startOfDay();
            } else {
                return false; // Skip if no due date
            }

            return $dueDate->lt($today); // Only allow overdue
        })->map(function ($enrollment) use ($today) {
            $enrolledDate = Carbon::parse($enrollment->created_at)->startOfDay();
            $dueDate = $this->due_type === 'day'
                ? $enrolledDate->copy()->addDays($this->due_in_days)->startOfDay()
                : Carbon::parse($this->due_date)->startOfDay();

            $differDays = $dueDate->diffInDays($today);

            return [
                'course_id'    => $this->id,
                'user_id'      => $enrollment->user_id,
                'enrolled_at'  => $enrolledDate->toDateString(),
                'differ_days'  => $differDays,
                'due_date'     => $dueDate->toDateString(),
                'course_title' => $this->title,
                'user_name'    => $enrollment->user->name,
                'user_email'   => $enrollment->user->email,
            ];
        })->values();
    }

    public function getCompletedPercentageForUsers(array $userIds): string
    {
        $total = $this->enrollments()->whereIn('user_id', $userIds)->count();
        $completed = $this->enrollments()->whereIn('user_id', $userIds)->where('status', 3)->count();

        return ($total > 0 ? round(($completed / $total) * 100, 2) : 0) . '%';
    }

    /**
     * Returns the average duration in the format 'HH:MM:SS' that learners have spent on this course.
     * If no learners have started the course, returns '00:00:00'.
     *
     * @param array $userIds A list of user IDs to filter by.
     * @return string
     */
    public function getAvgDurationForUsers(array $userIds)
    {
        // Calculate the average session time for the course and users
        $avgDuration = ScormSession::where('course_id', $this->id)
            ->whereIn('user_id', $userIds)
            ->avg('session_time');
        return $avgDuration ? convertSecondsToHuman($avgDuration) : '00:00:00';
    }

    public function group_enroll()
    {
        return $this->belongsToMany(Group::class, 'group_enrollments', 'course_id', 'group_id')
            ->whereNotNull('group_id');
    }
}
