<?php

namespace App\Models;


use App\Models\ResourceDocument;
use App\Models\ResourceDocumentLearner;
use App\Models\ScheduleInstructor;
use App\Models\TrainingScheduleLearner;
use App\Notifications\CustomResetPasswordNotification;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Lab404\Impersonate\Models\Impersonate;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements MustVerifyEmail

{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasRoles, HasFactory, Notifiable, SoftDeletes, Impersonate;
    protected $appends = ['profile_image', 'scheduling_role', 'last_deactive_date', 'learner_type_text', 'is_instructor'];
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'payroll_id',
        'primary_location_id',
        'dept_id',
        'name',
        'email',
        'first_name',
        'last_name',
        'company',
        'company_id',
        'phone',
        'status',
        'learner_type',
        'job_title',
        'created_by',
        'otp',
        'otp_expires_at',
        'google2fa_secret',
        'password',
        'profile_path',
        'email_verified_at',
        'deleted_at',
        'imported',
        'user_msha_id'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'google2fa_secret',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function scopeActive($query)
    {
        return $query->where('status', 1); //active groups
    }

    public static function parseIdList($value): array
    {
        if (is_array($value)) {
            $value = implode(',', array_map(static fn ($id) => is_array($id) ? implode(',', $id) : $id, $value));
        }

        if ($value === null || $value === '') {
            return [];
        }

        return array_values(array_unique(array_filter(
            array_map('intval', preg_split('/\s*,\s*/', (string) $value)),
            static fn ($id) => $id > 0
        )));
    }

    public static function implodeIdList($value): ?string
    {
        $ids = self::parseIdList($value);

        return $ids ? implode(',', $ids) : null;
    }

    public function siteIdList(): array
    {
        return self::parseIdList($this->getAttributes()['primary_location_id'] ?? null);
    }

    public function departmentIdList(): array
    {
        return self::parseIdList($this->getAttributes()['dept_id'] ?? null);
    }

    public function siteTitles(): string
    {
        $ids = $this->siteIdList();
        if (! $ids) {
            return '';
        }

        $titles = TrainingLocation::whereIn('id', $ids)->pluck('title', 'id');

        return collect($ids)->map(fn ($id) => $titles[$id] ?? null)->filter()->implode(', ');
    }

    public function departmentTitles(): string
    {
        $ids = $this->departmentIdList();
        if (! $ids) {
            return '';
        }

        $departments = Department::with('parentLocation:id,title')->whereIn('id', $ids)->get()->keyBy('id');

        return collect($ids)->map(function ($id) use ($departments) {
            $department = $departments[$id] ?? null;
            if (! $department) {
                return null;
            }

            $siteTitle = $department->parentLocation?->title;

            return $siteTitle ? $department->title.' ('.$siteTitle.')' : $department->title;
        })->filter()->implode(', ');
    }

    public function scopeWhereMatchesAnyId($query, string $column, $ids)
    {
        $ids = self::parseIdList($ids);
        if (! $ids) {
            return $query;
        }

        return $query->where(function ($inner) use ($column, $ids) {
            foreach ($ids as $id) {
                $inner->orWhereRaw('FIND_IN_SET(?, '.$column.')', [$id]);
            }
        });
    }

    /**
     * External contractors by learner_type (includes former learners converted to admin).
     */
    public function scopeExternalContractors($query)
    {
        return $query->where('learner_type', 0);
    }

    /**
     * Current learners or users who still have course/SCORM history (e.g. converted admins).
     */
    public function scopeWithLearnerRoleOrHistory($query)
    {
        return $query->where(function ($q) {
            $q->whereHas('roles', function ($r) {
                $r->where('name', 'learner');
            })
                ->orWhereHas('enrollments')
                ->orWhereExists(function ($sub) {
                    $sub->select(DB::raw(1))
                        ->from('scorm_sessions')
                        ->whereColumn('scorm_sessions.user_id', 'users.id');
                });
        });
    }

    public function getLearnerTypeTextAttribute()
    {
        if ($this->hasRole('super_admin')) {
            return 'Super Admin';
        }

        if ($this->hasRole('admin')) {
            return 'Admin';
        }

        if ($this->hasRole('manager')) {
            return 'Manager';
        }

        $types = [
            0 => 'External Contractors',
            1 => 'Salaried Employees',
            2 => 'Hourly Employees',
            3 => 'Internal Contractors',
        ];
        return $types[$this->learner_type] ?? 'Unknown';
    }

    public function getProfileImageAttribute()
    {
        return getProfileImage($this->profile_path, $this->name); // use your helper here
    }

    /**
     * Returns the scheduling role name if the user has any of the roles
     * scheduling_admin, scheduling_clerk, scheduling_manager.
     * Otherwise, returns null.
     *
     * @return string|null
     */
    public function getSchedulingRoleAttribute()
    {
        if ($this->hasRole(['scheduling_admin', 'scheduling_clerk', 'scheduling_manager'])) {
            return optional(
                $this->roles->first(function ($role) {
                    return Str::startsWith($role->name, 'scheduling_');
                })
            )->name;
        }
        // return $this->hasRole(['scheduling_admin','scheduling_clerk','scheduling_manager']) ? $this->roles->firstWhere('name', 'like', 'scheduling_%')->name : null;
    }

    public function getLastDeactiveDateAttribute()
    {
        $lastRecord = $this->relationLoaded('learner_deactive_history')
            ? $this->learner_deactive_history->sortByDesc('inactive_date')->first()
            : $this->learner_deactive_history()->orderBy('inactive_date', 'desc')->first();

        return $lastRecord ? \Carbon\Carbon::parse($lastRecord->inactive_date)->format('d M Y') : null;
    }

    public function statusBadge()
    {
        switch ($this->status) {
            case 1: // Active
                return '<span class="table-sm-btn round-border-btn greenbg">Active</span>';
            case 0: // Deactive
                return '<span class="table-sm-btn round-border-btn darkgraybg">Inactive</span>';
            case 2: // Unverified
                return '<span class="table-sm-btn round-border-btn orangebg">Unverified</span>';
            default:
                return '<span class="table-sm-btn round-border-btn darkgraybg">Unknown</span>';
        }
    }

    /**
     * Send the password reset notification.
     *
     * @param  string  $token
     * @return void
     */
    // public function sendPasswordResetNotification($token)
    // {
    //     $this->notify(new CustomResetPasswordNotification($token));
    // }

    public function sendPasswordResetNotification($token)
    {
        $notification = new CustomResetPasswordNotification($token);
        $notification->sendCustomEmail($this);
    }


    public function groups()
    {
        return $this->belongsToMany(Group::class, 'group_users', 'user_id', 'group_id');
    }

    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function courses()
    {
        return $this->belongsToMany(Course::class, 'course_enrollments', 'user_id', 'course_id')
            ->whereNull('course_enrollments.learning_path_id') // Exclude  learning path (not started)
            ->withPivot(['id', 'user_id', 'course_id', 'progress', 'quiz_score', 'passing_score', 'created_at'])
            ->wherePivotNull('course_enrollments.deleted_at')
            ->orderBy('course_enrollments.created_at', 'desc')
            ->whereNull('courses.deleted_at')
            ->with(['completion' => function ($query) {
                // $query->whereNotNull('id'); // Ensures only completed courses show up in the relationship
            }]);
    }

    public function learning_paths()
    {
        return $this->belongsToMany(LearningPath::class, 'learning_path_enrollments', 'user_id', 'learning_path_id')
            ->with('learning_path_courses')
            ->whereNull('learning_path_enrollments.deleted_at')     // exclude soft-deleted enrollments
            // ->whereNull('learning_paths.deleted_at')                // exclude soft-deleted learning paths
            ->whereHas('learning_path_courses', function ($q) {
                $q->whereNull('deleted_at')                    // course not removed from path
                    ->whereHas('course', function ($subQ) {
                        $subQ->whereNull('deleted_at');          // exclude soft-deleted main course
                    });
            })
            ->withPivot(['id', 'user_id', 'learning_path_id', 'status', 'created_at'])
            ->orderBy('learning_path_enrollments.created_at', 'desc');
    }

    // public function learning_paths()
    // {
    //     return $this->belongsToMany(LearningPath::class, 'learning_path_enrollments', 'user_id', 'learning_path_id')
    //         ->withPivot(['id', 'user_id', 'learning_path_id', 'status', 'created_at'])
    //         ->whereHas('learning_path_courses', function ($q) {
    //             $q->whereNull('deleted_at'); // if soft deletes exist on this table
    //         }) // only paths with at least 1 non-deleted course
    //         ->whereNull('learning_path_enrollments.deleted_at')     // only active enrollments
    //         ->orderBy('learning_path_enrollments.created_at', 'desc');
    // }

    public function resource_document()
    {
        return $this->hasMany(ResourceDocument::class, 'user_id', 'id');
    }

    public function resource_document_learner()
    {
        return $this->hasMany(ResourceDocumentLearner::class, 'user_id', 'id');
    }

    public function getDocumentStatsAttribute()
    {
        //$total = $this->resource_document->count();
        $total = ResourceDocument::whereRaw("FIND_IN_SET(?, learner_type)", [$this->learner_type])->where('status', 1)->count();
        $resourceIds = ResourceDocument::whereRaw("FIND_IN_SET(?, learner_type)", [$this->learner_type])->where('status', 1)->pluck('id')->toArray();
        $read = $this->resource_document_learner->whereIn('resource_document_id', $resourceIds)->where('status', 1)->count();
        $acknowledge = $this->resource_document_learner->whereIn('resource_document_id', $resourceIds)->where('status', 2)->count();

        $unread = $total - ($read + $acknowledge);
        $percentage = $total > 0 ? number_format(($acknowledge * 100) / $total, 2) : 0;

        return [
            'total_documents' => $total,
            'read' => $read,
            'acknowledge' => $acknowledge,
            'unread' => $unread,
            'percentage' => $percentage,
        ];
    }

    public function getDocumentCompletionStatusAttribute()
    {
        $total = $this->resource_document_learner->count();
        if ($total === 0) {
            return 0; // no documents
        }

        $read_count = $this->resource_document_learner->where('status', 1)->count();
        $acknowledge_count = $this->resource_document_learner->where('status', 2)->count();

        if ($read_count === $total) {
            return 1; // all documents read
        } elseif ($acknowledge_count === $total) {
            return 2; // all documents acknowledged
        } else {
            return 0; // unread
        }
    }

    public function coursenrollment()
    {
        return $this->hasMany(CourseEnrollment::class, 'user_id')
            ->whereNull('course_enrollments.learning_path_id');
    }

    public function learning_path_enrollment()
    {
        return $this->hasMany(LearningPathEnrollment::class, 'user_id');
    }


    public function favorites()
    {
        //Here learner_id is the user id
        return $this->hasMany(Favorite::class, 'learner_id');
    }

    public function favoriteCourses()
    {
        return $this->belongsToMany(Course::class, 'favorites', 'learner_id', 'course_id');
    }

    public function favoriteLearningPaths()
    {
        return $this->belongsToMany(LearningPath::class, 'favorites', 'learner_id', 'learning_path_id');
    }


    public function sessions()
    {
        return $this->hasMany(ScormSession::class, 'user_id');
    }

    public function last_scorm_session()
    {
        return $this->hasOne(ScormSession::class, 'user_id')
            ->latest('created_at');
    }


    public function categories()
    {
        return $this->belongsToMany(Category::class, 'category_connection', 'ref_id', 'category_id')
            ->where('ref_type', '3')->withTimestamps();
    }

    /* public function company()
        {
            return $this->hasOne(Company::class,'id', 'company_id');
        }
    */

    /**
     * Returns all the course enrollments of the user
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function enrollments()
    {
        return $this->hasMany(CourseEnrollment::class, 'user_id');
    }

    /**
     * Get the groups that the user is a manager of.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function group_managers()
    {
        return $this->belongsToMany(Group::class, 'group_managers', 'user_id', 'group_id')->withTimestamps();
    }

    // Training for learners
    public function training_schedules()
    {
        return $this->belongsToMany(TrainingSchedule::class, 'training_schedule_learners', 'user_id', 'schedule_id')->where('is_draft', 0);
    }

    /**
     * Returns a string containing HTML badges representing the user's roles.
     *
     * Each badge is given a Bootstrap color class based on the role name.
     * The colors are as follows:
     * - admin: bg-danger text-white
     * - manager: bg-primary text-white
     * - editor: bg-success text-white
     * - user: bg-secondary text-white
     * - super_admin: bg-dark text-white
     *
     * @return string
     */
    public function getRoleBadgesAttribute()
    {
        return $this->roles->map(function ($role) {
            $colors = [
                'admin'       => 'bg-danger-subtle text-bg-light',
                'manager'     => 'bg-primary-subtle text-bg-light',
                'scheduling_admin'      => 'bg-success-subtle text-bg-light',
                'scheduling_clerk'        => 'bg-secondary-subtle text-bg-light',
                'scheduling_manager' => 'bg-dark-subtle text-bg-light',
                'super_admin'     => 'bg-primary-subtle text-bg-light',
            ];

            $colorClass = $colors[$role->name] ?? 'bg-info text-dark';

            return '<span class="badge ' . $colorClass . '">' . ucfirst($role->title) . '</span>';
        })->implode(', ');
    }

    public function schedule_invited_learner()
    {
        return $this->hasMany(TrainingScheduleLearner::class, 'user_id');
    }

    /* public function trainingSchedules()
        {
               return $this->hasManyThrough(
                      TrainingSchedule::class,
                      TrainingScheduleLearner::class,
                      'user_id',      // Foreign key on TrainingScheduleLearner
                      'id',           // Foreign key on TrainingSchedule
                      'id',           // Local key on User
                      'schedule_id'   // Local key on TrainingScheduleLearner
               );
        }
    */

    public function canImpersonate()
    {
        return $this->hasAnyRole(['super_admin']);
    }

    public function learner_deactive_history()
    {
        return $this->hasmany(UserDeactiveHistory::class, 'user_id');
    }


    public function task_training_certificates()
    {
        return $this->hasMany(TaskTrainingCertificate::class, 'user_id');
    }

    public function scheduleInstructors()
    {
        return $this->hasMany(ScheduleInstructor::class, 'instructor_id');
    }


    public function parent_location()
    {
        return $this->belongsTo(TrainingLocation::class, 'primary_location_id');
    }


    public function child_location()
    {
        return $this->belongsTo(TrainingLocation::class, 'dept_id');
    }


    public function department()
    {
        return $this->belongsTo(Department::class, 'dept_id');
    }


    public function getIsInstructorAttribute()
    {
        if ($this->relationLoaded('scheduleInstructors')) {
            return $this->scheduleInstructors->isNotEmpty();
        }

        return $this->scheduleInstructors()->exists();
    }

    public function getCertificateStatusAttribute()
    {
        return (int) $this->resolveCertificateStatus();
    }

    public function getCertificateStatusBadgeAttribute()
    {
        return match ((int) $this->resolveCertificateStatus()) {
            1 => 'Valid',
            2 => 'This Month',
            3 => 'Next Month',
            4 => 'Expired',
            5 => 'Never',
            default => 'No Certificate',
        };
    }

    public function getCertificateStatusColorAttribute()
    {
        return match ((int) $this->resolveCertificateStatus()) {
            1 => 'table-greenbg',   /* valid(1) */
            2 => 'table-orangebg',  /* Expire in this month(2) */
            3 => 'table-yellowbg',  /* Expire in next month(3) */
            4 => 'table-redbg',     /* expired(4) */
            5 => 'table-greenbg',   /* Never Expire(5) */
            default => 'profile-default-box',
        };
    }

    protected function resolveCertificateStatus(): ?int
    {
        $statuses = $this->task_training_certificates->pluck('status')->unique();

        if ($statuses->contains(4)) {
            return 4;
        }
        if ($statuses->contains(2)) {
            return 2;
        }
        if ($statuses->contains(3)) {
            return 3;
        }
        if ($statuses->contains(1)) {
            return 1;
        }
        if ($statuses->contains(5)) {
            return 5;
        }

        return null;
    }
}
