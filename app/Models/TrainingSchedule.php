<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class TrainingSchedule extends Model
{
        protected $guarded = [];
        protected $appends = ['is_running', 'is_due', 'is_cancelable'];

        public function getIsRunningAttribute()
        {
                $currentTime = now('Asia/Kolkata')->format('H:i:s');
                $today = Carbon::now()->toDateString();
                // dd( $currentTime,  $today );
                return (
                        $this->scheduled_on === $today &&
                        $this->scheduled_from <= $currentTime &&
                        $this->scheduled_to >= $currentTime &&
                        $this->is_draft == 0 &&
                        $this->status != 5 &&
                        $this->status != 4
                );
        }


        public function files()
        {
                return $this->hasMany(TrainingScheduleFile::class, 'training_schedule_id');
        }

        /**
         * Master schedule this occurrence was generated from (recurring schedules).
         */
        public function parentSchedule()
        {
                return $this->belongsTo(TrainingSchedule::class, 'parent_schedule_id');
        }

        /**
         * Draft occurrences generated from this master recurring schedule.
         */
        public function recurringOccurrences()
        {
                return $this->hasMany(TrainingSchedule::class, 'parent_schedule_id');
        }

        public function waitingList()
        {
                return $this->hasMany(TrainingScheduleWaitingList::class, 'schedule_id')->orderBy('position');
        }
        /**
         * Get whether the training schedule is cancellable
         *
         * A training schedule is cancellable if it is not draft, not completed, not cancelled and the scheduled date is not before today.
         *
         * @return bool
         */
        public function getIsCancelableAttribute()
        {
                // If any attendee is present, cannot cancel
                if ($this->attendees()
                        ->where('attendance_status', 2)
                        ->exists()
                ) {
                        return false;
                }

                // Status 4 or above cannot be canceled
                return $this->status < 4;
        }

        /**
         * Get the groups associated with this training schedule.
         *
         * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
         */
        public function groups()
        {
                return $this->belongsToMany(Group::class, 'training_schedule_groups', 'schedule_id', 'group_id')
                        ->withPivot(['is_mandatory_attend', 'schedule_id', 'group_id']);
        }

        /**
         * Get the groups associated with this training schedule.
         *
         * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
         */
        public function groupsRequired()
        {
                return $this->belongsToMany(Group::class, 'training_schedule_groups', 'schedule_id', 'group_id')->where('is_mandatory_attend', 1);
        }
        /**
         * Get the learners associated with this training schedule.
         *
         * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
         */
        public function learners()
        {
                return $this->belongsToMany(User::class, 'training_schedule_learners', 'schedule_id', 'user_id')
                        ->withPivot(['invitation_status', 'is_self_enrolled', 'attendance_status', 'attendance_taken_by', 'is_mandatory_attend']);
        }

        /**
         * Get the learners associated with this training schedule not in a group.
         *
         * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
         */
        public function learnersNotInGroup()
        {
                return $this->belongsToMany(User::class, 'training_schedule_learners', 'schedule_id', 'user_id')
                        ->where('training_schedule_learners.is_via_group', 0)
                        ->withPivot(['is_mandatory_attend', 'schedule_id', 'user_id']);
        }

        /**
         * Get the learners associated with this training schedule not in a group.
         *
         * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
         */
        public function learnersNotInGroupRequired()
        {
                return $this->belongsToMany(User::class, 'training_schedule_learners', 'schedule_id', 'user_id')
                        ->where('training_schedule_learners.is_via_group', 0)->where('is_mandatory_attend', 1);
        }

        /**
         * Get the training location associated with this training schedule.
         *
         * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
         */
        public function location()
        {
                return $this->belongsTo(TrainingLocation::class, 'room_id');
        }

        /**
         * Get the schedule template associated with this training schedule.
         *
         * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
         */
        public function template()
        {
                return $this->belongsTo(ScheduleTemplate::class, 'template_id');
        }

        public function creator()
        {
                return $this->belongsTo(User::class, 'created_by');
        }

        public function myInvitation()
        {
                return $this->hasMany(TrainingScheduleLearner::class, 'schedule_id')->where('user_id', auth()->id());
        }


        public function instructors()
        {
                return $this->belongsToMany(User::class, 'schedule_instructors', 'training_id', 'instructor_id')
                        ->whereNull('schedule_instructors.msha_form_id');
        }

        /**
         * Limit schedules to those the given user is allowed to see.
         * Privileged roles see all; others see public, invited, or instructor meetings.
         */
        public function scopeVisibleTo($query, $user = null)
        {
                $user = $user ?? auth()->user();

                if ($user && $user->hasAnyRole([
                        'super_admin', 'admin', 'scheduling_admin'
                ])) {
                        return $query;
                }

                return $query->where(function ($q) use ($user) {
                        $q->where('is_private', 0);

                        if ($user) {
                                $q->orWhereHas('learners', fn ($lq) => $lq->where('user_id', $user->id))
                                        ->orWhereHas('instructors', fn ($iq) => $iq->where('users.id', $user->id));
                        }
                });
        }

        /**
         * Single-record visibility check for show / export / PDF gates.
         */
        public function isVisibleTo($user = null): bool
        {
                $user = $user ?? auth()->user();

                if ($user && $user->hasAnyRole([
                        'super_admin', 'admin', 'scheduling_admin'
                ])) {
                        return true;
                }

                if ((int) $this->is_private === 0) {
                        return true;
                }

                if (!$user) {
                        return false;
                }

                return $this->learners()->where('user_id', $user->id)->exists()
                        || $this->instructors()->where('users.id', $user->id)->exists();
        }


        /**
         * Get the status badge of the training schedule.
         * 
         * @return string
         */
        public function statusBadge()
        {
                switch ($this->status) {
                        case 1:
                                return '<div class="table-sm-btn round-border-btn orangebg">Scheduled</div>';
                        case 2:
                                return '<div class="table-sm-btn round-border-btn blackbg">Ongoing</div>';
                        case 3:
                                return '<div class="table-sm-btn round-border-btn orangebg">Overdue</div>';
                        case 4:
                                return '<div class="table-sm-btn round-border-btn redbg">Cancelled</div>';
                        case 5:
                                return '<div class="table-sm-btn round-border-btn greenbg">Completed</div>';
                        default:
                                return '<span class="table-sm-btn round-border-btn darkgraybg">Unknown</span>';
                };
        }

        public function statusColour()
        {
                // Highest priority → Due check
                // if ($this->isDue == 1) {
                //         return 'due-bg';   // your custom color class
                // }

                switch ($this->status) {
                        case 1:
                                return 'orange-bg add';
                        case 2:
                                return 'black-bg';
                        case 3:
                                return 'sky-bg';
                        case 4:
                                return 'red-bg';
                        case 5:
                                return 'green-bg';
                        default:
                                return 'darkgray-bg';
                };
        }

        public function attendees()
        {
                return $this->hasMany(TrainingScheduleLearner::class, 'schedule_id')->where('attendance_status', 2);
        }


        public function learner()
        {
                return $this->hasOne(TrainingScheduleLearner::class, 'schedule_id');
        }

        public function getIsDueAttribute()
        {
                // Not draft and status must NOT be 4 or 5
                if ($this->is_draft == 1 || in_array($this->status, [4, 5])) {
                        return false;
                }

                $now = Carbon::now();
                $today = $now->toDateString();
                $scheduledDate = Carbon::parse($this->scheduled_on)->toDateString();
                $scheduledTo   = $this->scheduled_to; // HH:MM:SS

                // 1 If scheduled date is before today → automatically due
                if ($scheduledDate < $today) {
                        return true;
                }

                // 2️ If scheduled date is after today → NOT due
                if ($scheduledDate > $today) {
                        return false;
                }

                // 3️ If scheduled date is today → check time
                $currentTime = $now->format('H:i:s');
                return $currentTime >= $scheduledTo;
        }

        public function certificates()
        {
                return $this->hasMany(TaskTrainingCertificate::class, 'training_id');
        }

        /**
         * Resolve the series master (self when this row is the master).
         */
        public function resolveMasterSchedule(): self
        {
                if (!$this->parent_schedule_id) {
                        return $this;
                }

                if ($this->relationLoaded('parentSchedule') && $this->parentSchedule) {
                        return $this->parentSchedule;
                }

                return static::find($this->parent_schedule_id) ?? $this;
        }

        /**
         * True when this schedule is part of a recurring series (master or occurrence).
         * Includes both Recurring Meetings and Bulk Schedule multi-day series.
         */
        public function belongsToRecurringSeries(): bool
        {
                return (int) $this->is_recurring === 1 || ! empty($this->parent_schedule_id);
        }

        /**
         * True only for "Recurring Meetings" (last_schedule certificate mode),
         * not for "Bulk Schedule" (per_schedule).
         */
        public function isRecurringMeetingsSeries(): bool
        {
                if (! $this->belongsToRecurringSeries()) {
                        return false;
                }

                $master = $this->resolveMasterSchedule();

                return ($master->recurrence_certificate_mode ?? null) === 'last_schedule';
        }

        /**
         * Complete Training should collect Asarco signatories when the template
         * uses Asarco certificates and this meeting is a certificate-completion surface:
         * single-day, every Bulk (per_schedule) meeting, or the last Recurring Meeting.
         */
        public function shouldCollectAsarcoSignatoriesOnComplete(): bool
        {
                $template = $this->relationLoaded('template') ? $this->template : $this->template()->first();
                if (!$template || !(int) $template->asarco_certificate) {
                        return false;
                }

                if ($this->isRecurringMeetingsSeries()) {
                        return (int) $this->is_last_occurrence === 1;
                }

                return true;
        }

        /**
         * Toolbar regenerate is allowed when the template uses Asarco certificates,
         * this meeting is a certificate-completion surface, and the schedule is completed.
         */
        public function canRegenerateAsarcoCertificate(): bool
        {
                if ((int) $this->status !== 5) {
                        return false;
                }

                $template = $this->relationLoaded('template') ? $this->template : $this->template()->first();
                if (!$template || !(int) $template->asarco_certificate || empty($template->schedule_certificate_id)) {
                        return false;
                }

                return $this->shouldCollectAsarcoSignatoriesOnComplete();
        }

        /**
         * Left/right name-title and signature paths for the Asarco certificate.
         * Single-day and per_schedule use this row only. last_schedule coalesces
         * empty fields from the parent/master.
         */
        public function resolveAsarcoCertificateSignatories(): array
        {
                $fields = [
                        'left_side_name_title' => trim((string) ($this->left_side_name_title ?? '')),
                        'left_side_signature' => $this->left_side_signature,
                        'right_side_name_title' => trim((string) ($this->right_side_name_title ?? '')),
                        'right_side_signature' => $this->right_side_signature,
                ];

                if ($this->isRecurringMeetingsSeries()) {
                        $parent = $this->resolveMasterSchedule();
                        if ((int) $parent->id !== (int) $this->id) {
                                foreach (['left_side_name_title', 'right_side_name_title'] as $field) {
                                        if ($fields[$field] === '') {
                                                $fields[$field] = trim((string) ($parent->{$field} ?? ''));
                                        }
                                }
                                foreach (['left_side_signature', 'right_side_signature'] as $field) {
                                        if (empty($fields[$field])) {
                                                $fields[$field] = $parent->{$field};
                                        }
                                }
                        }
                }

                return $this->applyTemplateAsarcoSignatoryDefaults($fields);
        }

        /**
         * Fill empty signatory fields from the linked schedule certificate template.
         */
        private function applyTemplateAsarcoSignatoryDefaults(array $fields): array
        {
                $template = $this->relationLoaded('template') ? $this->template : $this->template()->first();
                if (empty($template?->schedule_certificate_id)) {
                        return $fields;
                }

                $settings = ScheduleCertificateSettings::find($template->schedule_certificate_id);
                if (!$settings) {
                        return $fields;
                }

                foreach (['left_side_name_title', 'right_side_name_title'] as $field) {
                        if ($fields[$field] === '') {
                                $fields[$field] = trim((string) ($settings->{$field} ?? ''));
                        }
                }
                foreach (['left_side_signature', 'right_side_signature'] as $field) {
                        if (empty($fields[$field])) {
                                $fields[$field] = $settings->{$field};
                        }
                }

                return $fields;
        }

        /**
         * A side is valid when both name/title and signature are present, or both are absent.
         */
        public static function asarcoSignatorySectionComplete(?string $nameTitle, ?string $signature): bool
        {
                $hasName = trim((string) $nameTitle) !== '';
                $hasSignature = !empty($signature) && trim((string) $signature) !== '';

                return $hasName === $hasSignature;
        }

        /**
         * Write an Asarco signature PNG into storage/app/public (never public/certificates).
         */
        public static function putAsarcoSignatureBinary(string $relative, string $binary): string
        {
                $relative = ltrim(str_replace('\\', '/', $relative), '/');
                Storage::disk('public')->put($relative, $binary);

                $legacy = public_path('certificates/asarco_signatures/' . basename($relative));
                if (is_file($legacy)) {
                        @unlink($legacy);
                }

                return $relative;
        }

        /**
         * Absolute path for a stored signature. Prefers storage/app/public.
         * Older files under public/certificates are copied into storage on first read.
         */
        public static function asarcoSignatureAbsolutePath(?string $path): ?string
        {
                if (empty($path) || str_starts_with($path, 'data:image')) {
                        return null;
                }

                $relative = ltrim(str_replace('\\', '/', $path), '/');
                $filename = basename($relative);
                $minBytes = 500;
                $storageFile = storage_path('app/public/' . $relative);

                $source = self::firstValidAsarcoSignatureFile([
                        $storageFile,
                        public_path('storage/' . $relative),
                        public_path('certificates/asarco_signatures/' . $filename),
                        public_path($relative),
                ], $minBytes);

                if (!$source) {
                        return null;
                }

                $normalizedStorage = strtolower(str_replace('\\', '/', $storageFile));
                $normalizedSource = strtolower(str_replace('\\', '/', $source));
                if ($normalizedSource !== $normalizedStorage && !is_file($storageFile)) {
                        $dir = dirname($storageFile);
                        if (!is_dir($dir)) {
                                mkdir($dir, 0755, true);
                        }
                        @copy($source, $storageFile);
                        if (is_file($storageFile) && filesize($storageFile) >= $minBytes) {
                                return $storageFile;
                        }
                }

                return $source;
        }

        public static function deleteAsarcoSignatureFile(?string $path): void
        {
                if (empty($path) || str_starts_with($path, 'data:image')) {
                        return;
                }

                $relative = ltrim(str_replace('\\', '/', $path), '/');
                Storage::disk('public')->delete($relative);

                $legacy = public_path('certificates/asarco_signatures/' . basename($relative));
                if (is_file($legacy)) {
                        @unlink($legacy);
                }
        }

        /**
         * Public URL or data-URI for an Asarco side signature image.
         * Checks storage first. Ignores tiny/blank PNG stubs.
         * Falls back to the newest valid matching {scheduleId}_{side}_*.png
         * only when the exact stored file is missing.
         */
        public static function asarcoSignatureDisplaySrc(?string $path): ?string
        {
                if (empty($path)) {
                        return null;
                }

                if (str_starts_with($path, 'data:image')) {
                        return $path;
                }

                $source = self::asarcoSignatureAbsolutePath($path);
                $filename = basename(ltrim(str_replace('\\', '/', $path), '/'));
                $minBytes = 500;

                if (!$source && preg_match('/^(\d+)_(left|right)_/i', $filename, $m)) {
                        $globs = array_merge(
                                glob(storage_path('app/public/certificates/asarco_signatures/' . $m[1] . '_' . $m[2] . '_*.png')) ?: [],
                                glob(public_path('storage/certificates/asarco_signatures/' . $m[1] . '_' . $m[2] . '_*.png')) ?: [],
                                glob(public_path('certificates/asarco_signatures/' . $m[1] . '_' . $m[2] . '_*.png')) ?: []
                        );
                        if (!empty($globs)) {
                                usort($globs, static fn ($a, $b) => filemtime($b) <=> filemtime($a));
                                $source = self::firstValidAsarcoSignatureFile($globs, $minBytes);
                        }
                }

                if (!$source) {
                        return null;
                }

                $ext = strtolower(pathinfo($source, PATHINFO_EXTENSION) ?: 'png');
                if ($ext === 'jpg') {
                        $ext = 'jpeg';
                }

                return 'data:image/' . $ext . ';base64,' . base64_encode(file_get_contents($source));
        }

        /**
         * @param  array<int, string>  $candidates
         */
        private static function firstValidAsarcoSignatureFile(array $candidates, int $minBytes = 500): ?string
        {
                $seen = [];
                foreach ($candidates as $candidate) {
                        $key = strtolower(str_replace('\\', '/', $candidate));
                        if (isset($seen[$key])) {
                                continue;
                        }
                        $seen[$key] = true;
                        if (!is_file($candidate) || filesize($candidate) < $minBytes) {
                                continue;
                        }
                        return $candidate;
                }

                return null;
        }

        /**
         * Copy resolved signatory attributes onto this in-memory model (not saved).
         */
        public function overlayAsarcoCertificateSignatories(?array $signatories = null): self
        {
                $signatories = $signatories ?? $this->resolveAsarcoCertificateSignatories();
                $this->left_side_name_title = $signatories['left_side_name_title'] ?: null;
                $this->left_side_signature = $signatories['left_side_signature'] ?: null;
                $this->right_side_name_title = $signatories['right_side_name_title'] ?: null;
                $this->right_side_signature = $signatories['right_side_signature'] ?: null;

                return $this;
        }

        /**
         * Schedule that owns the waiting-list queue for this meeting.
         * Recurring series share one queue on the master; single meetings use themselves.
         */
        public function resolveWaitlistSchedule(): self
        {
                return $this->belongsToRecurringSeries()
                        ? $this->resolveMasterSchedule()
                        : $this;
        }

        /**
         * Recurring series only: true when the master is cancelled/completed
         * or the master's scheduled start date/time has already passed.
         * Blocks self-enroll, waitlist join, and admin add/invite for the series.
         */
        public function isSeriesClosedForEnrollment(): bool
        {
                if (!$this->belongsToRecurringSeries()) {
                        return false;
                }

                $master = $this->resolveMasterSchedule();

                if (in_array((int) $master->status, [4, 5], true)) {
                        return true;
                }

                $today = now()->toDateString();
                $currentTime = now()->format('H:i:s');

                $masterUpcoming = $master->scheduled_on > $today
                        || ($master->scheduled_on == $today && $master->scheduled_from > $currentTime);

                return ! $masterUpcoming;
        }

        /**
         * Whether this schedule still accepts new learners (self-enroll, waitlist, admin add).
         */
        public function acceptsNewLearners(): bool
        {
                if (in_array((int) $this->status, [4, 5], true)) {
                        return false;
                }

                return ! $this->isSeriesClosedForEnrollment();
        }

        /**
         * Recurring series: true when the master schedule has no remaining seats.
         * Series enrollment is gated by master capacity, not child-meeting capacity.
         */
        public function isMasterAtCapacity(): bool
        {
                if (!$this->belongsToRecurringSeries()) {
                        return false;
                }

                $master = $this->resolveMasterSchedule();
                $capacity = (int) $master->scheduled_capacity;
                if ($capacity <= 0) {
                        return false;
                }

                $enrolled = TrainingScheduleLearner::where('schedule_id', $master->id)
                        ->whereIn('invitation_status', [1, 2])
                        ->count();

                return $enrolled >= $capacity;
        }

        /**
         * Active meetings in a recurring series that can receive enrollment/promotion.
         * Excludes drafts, cancelled, and completed schedules.
         */
        public function enrollableSeriesSchedules()
        {
                return $this->seriesSchedules()
                        ->where('is_draft', 0)
                        ->whereNotIn('status', [4, 5])
                        ->values();
        }

        /**
         * All meetings in this recurring series (master + children), ordered by date.
         */
        public function seriesSchedules()
        {
                $parentId = $this->parent_schedule_id ?? $this->id;

                return static::query()
                        ->where(function ($q) use ($parentId) {
                                $q->where('parent_schedule_id', $parentId)
                                        ->orWhere('id', $parentId);
                        })
                        ->orderBy('scheduled_on')
                        ->orderBy('id')
                        ->get();
        }

        /**
         * True when any learner in this recurring series self-enrolled.
         */
        public function seriesHasSelfEnrollment(): bool
        {
                if (! $this->belongsToRecurringSeries()) {
                        return (bool) TrainingScheduleLearner::where('schedule_id', $this->id)
                                ->where('is_self_enrolled', 1)
                                ->exists();
                }

                $seriesIds = $this->seriesSchedules()->pluck('id')->all();
                if (empty($seriesIds)) {
                        return false;
                }

                return TrainingScheduleLearner::whereIn('schedule_id', $seriesIds)
                        ->where('is_self_enrolled', 1)
                        ->exists();
        }

        /**
         * True when any learner in the series has taken an action:
         * self-enrolled, accepted, or rejected an invitation.
         */
        public function seriesHasLearnerResponse(): bool
        {
                $scheduleIds = $this->belongsToRecurringSeries()
                        ? $this->seriesSchedules()->pluck('id')->all()
                        : [$this->id];

                if (empty($scheduleIds)) {
                        return false;
                }

                return TrainingScheduleLearner::whereIn('schedule_id', $scheduleIds)
                        ->where(function ($q) {
                                $q->where('is_self_enrolled', 1)
                                        ->orWhereIn('invitation_status', [2, 3]); // accepted / rejected
                        })
                        ->exists();
        }

        /**
         * Single Class / Bulk Schedule edits are blocked once any invited learner
         * has already been marked present for this schedule.
         */
        public function hasPresentLearners(): bool
        {
                return $this->attendees()->exists();
        }

        /**
         * True when any learner has been marked present on any meeting in the series.
         */
        public function seriesHasPresentLearners(): bool
        {
                $scheduleIds = $this->belongsToRecurringSeries()
                        ? $this->seriesSchedules()->pluck('id')->all()
                        : [$this->id];

                if (empty($scheduleIds)) {
                        return false;
                }

                return TrainingScheduleLearner::whereIn('schedule_id', $scheduleIds)
                        ->where('attendance_status', 2)
                        ->exists();
        }

        /**
         * Published Recurring Meetings (not Bulk Schedule) cannot be edited once any
         * learner has been marked present on any meeting in the series.
         */
        public function isRecurringSeriesEditBlocked(): bool
        {
                if (! $this->isRecurringMeetingsSeries()) {
                        return false;
                }

                $master = $this->resolveMasterSchedule();

                if ((int) $master->is_draft === 1) {
                        return false;
                }

                return $master->seriesHasPresentLearners();
        }

        /**
         * Human label for this meeting's position within its recurring series,
         * e.g. "Day 1 of 2". Only applies to series using the "last schedule"
         * certificate mode; otherwise returns the generic "Recurring Schedule".
         */
        public function seriesDayLabel(): string
        {
                $master = $this->resolveMasterSchedule();

                if (($master->recurrence_certificate_mode ?? null) !== 'last_schedule') {
                        return 'Recurring Schedule';
                }

                $series = $this->seriesSchedules();
                $total = $series->count();
                $index = $series->search(fn ($s) => (int) $s->id === (int) $this->id);

                if ($index === false || $total === 0) {
                        return 'Recurring Schedule';
                }

                return 'Day ' . ($index + 1) . ' of ' . $total;
        }

        /**
         * Full-series calendar (multi-event ICS) only when master is recurring and carries learners.
         */
        public function shouldIncludeSeriesInCalendar(): bool
        {
                $master = $this->resolveMasterSchedule();

                return (int) $master->is_recurring === 1
                        && (int) $master->carry_learners === 1;
        }

        /**
         * Location / meeting URL text used in calendar LOCATION and email location_detail.
         */
        public function calendarLocationDetail(): string
        {
                $this->loadMissing(['location.parentLocation']);

                if ((int) ($this->training_type ?? 0) === 1) {
                        return trim((string) ($this->meeting_url ?: 'Online'));
                }

                return collect([
                        $this->location?->parentLocation?->title,
                        $this->location?->title,
                ])->filter()->implode(' -> ');
        }

        /**
         * Class template / training-type line used in calendar description.
         */
        public function calendarClassDetail(): string
        {
                $this->loadMissing(['template.training_types']);

                return collect([
                        $this->template?->title,
                        $this->template?->training_types?->title,
                ])->filter()->implode(' -> ');
        }

        /**
         * Plain-text schedule details for Google / Yahoo / ICS description.
         * Only meeting location/URL and description.
         */
        public function calendarDescription(): string
        {
                $rows = $this->calendarDescriptionRows();
                $lines = [];

                foreach ($rows as $row) {
                        if (($row['type'] ?? '') !== 'field') {
                                continue;
                        }
                        $lines[] = $row['label'] . ': ' . $row['value'];
                }

                return implode("\n\n", $lines);
        }

        /**
         * HTML schedule details for Outlook body (renders nicer than plain text).
         * Only meeting location/URL and description.
         */
        public function calendarDescriptionHtml(): string
        {
                $rows = $this->calendarDescriptionRows();
                $parts = ['<div style="font-family:Segoe UI,Arial,sans-serif;font-size:14px;line-height:1.6;">'];

                foreach ($rows as $row) {
                        if (($row['type'] ?? '') !== 'field') {
                                continue;
                        }

                        $parts[] = '<div style="margin:0 0 8px 0;"><b>'
                                . e($row['label'])
                                . ':</b><br>'
                                . nl2br(e($row['value']))
                                . '</div>';
                }

                $parts[] = '</div>';

                return implode('', $parts);
        }

        /**
         * Shared field rows for calendar description builders.
         * Only location/meeting URL and schedule description are included.
         *
         * @return array<int, array{type:string,label?:string,value?:string}>
         */
        protected function calendarDescriptionRows(): array
        {
                $this->loadMissing(['location.parentLocation']);

                $rows = [];

                $location = $this->calendarLocationDetail();
                if ($location !== '') {
                        $rows[] = [
                                'type' => 'field',
                                'label' => ((int) ($this->training_type ?? 0) === 1 ? 'Meeting URL' : 'Location'),
                                'value' => $location,
                        ];
                }

                $meetingDetail = trim(strip_tags((string) ($this->description ?? '')));
                if ($meetingDetail !== '') {
                        $rows[] = ['type' => 'field', 'label' => 'Description', 'value' => $meetingDetail];
                }

                return $rows;
        }

        /**
         * HTML "Add to Calendar" links (Google / Yahoo / Outlook / iCal) for invitation emails.
         */
        public function buildAddToCalendarHtml(string $icsScope = 'single'): string
        {
                $fromTime = Carbon::parse($this->scheduled_on . ' ' . $this->scheduled_from);
                $toTime = Carbon::parse($this->scheduled_on . ' ' . $this->scheduled_to);

                $title = rawurlencode((string) ($this->title ?? 'Training'));
                $description = rawurlencode($this->calendarDescription());
                $descriptionHtml = rawurlencode($this->calendarDescriptionHtml());
                $location = rawurlencode($this->calendarLocationDetail());
                $startUtc = $fromTime->utc()->format('Ymd\THis\Z');
                $endUtc = $toTime->utc()->format('Ymd\THis\Z');

                $googleUrl = 'https://calendar.google.com/calendar/render?action=TEMPLATE'
                        . '&text=' . $title
                        . '&dates=' . $startUtc . '/' . $endUtc
                        . '&details=' . $description
                        . '&location=' . $location;

                $outlookUrl = 'https://outlook.live.com/calendar/0/deeplink/compose'
                        . '?path=/calendar/action/compose'
                        . '&rru=addevent'
                        . '&subject=' . $title
                        . '&startdt=' . rawurlencode($fromTime->toIso8601String())
                        . '&enddt=' . rawurlencode($toTime->toIso8601String())
                        . '&body=' . $descriptionHtml
                        . '&location=' . $location;

                $yahooUrl = 'https://calendar.yahoo.com/?v=60'
                        . '&view=d&type=20'
                        . '&title=' . $title
                        . '&st=' . $startUtc
                        . '&et=' . $endUtc
                        . '&desc=' . $description
                        . '&in_loc=' . $location;

                $icsDownloadUrl = route('calendar.download', [
                        'scheduleId' => $this->id,
                        'scope' => $icsScope,
                ]);

                return '
            <div style="margin-top:16px;">
                <strong>Add to Calendar:</strong>&nbsp;
                <a href="' . $googleUrl . '" style="padding:6px 15px;background:#fe5679;color:#fff;text-decoration:none;margin-right:10px;">Google</a>
                <a href="' . $yahooUrl . '" style="padding:6px 12px;background:#7d2eff;color:#fff;text-decoration:none;margin-right:10px;">Yahoo</a>
                <a href="' . $outlookUrl . '" style="padding:6px 12px;background:#0078D4;color:#fff;text-decoration:none;margin-right:10px;">Outlook</a>
                <a href="' . $icsDownloadUrl . '" style="padding:6px 12px;background:#6c757d;color:#fff;text-decoration:none;">iCal (.ics)</a>
            </div>';
        }

        /**
         * Build ICS content for one or more schedules (one VEVENT each).
         *
         * @param  \Illuminate\Support\Collection|iterable  $schedules
         */
        public static function buildIcsContent($schedules): string
        {
                $events = [];

                foreach ($schedules as $schedule) {
                        $fromTime = Carbon::parse($schedule->scheduled_on . ' ' . $schedule->scheduled_from);
                        $toTime = Carbon::parse($schedule->scheduled_on . ' ' . $schedule->scheduled_to);

                        $event = \Spatie\IcalendarGenerator\Components\Event::create($schedule->title ?? 'Training')
                                ->startsAt($fromTime)
                                ->endsAt($toTime)
                                ->description($schedule->calendarDescription());

                        $location = $schedule->calendarLocationDetail();
                        if ($location !== '') {
                                $event->address($location);
                        }

                        $events[] = $event;
                }

                return \Spatie\IcalendarGenerator\Components\Calendar::create()
                        ->event($events)
                        ->get();
        }
}
