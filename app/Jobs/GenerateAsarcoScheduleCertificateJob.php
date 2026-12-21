<?php

namespace App\Jobs;

use App\Models\AsarcoScheduleCertificate;
use App\Models\ScheduleCertificateSettings;
use App\Models\TaskTrainingCertificate;
use App\Models\TrainingSchedule;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class GenerateAsarcoScheduleCertificateJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 600;
    public $tries = 3;

    protected $trainingId;
    protected $selectedLearnerIds;
    protected $createdBy;
    protected $onlySelectedLearners;

    public function __construct($trainingId, $selectedLearnerIds = null, $createdBy = null, $onlySelectedLearners = false)
    {
        $this->trainingId = $trainingId;
        $this->selectedLearnerIds = $selectedLearnerIds;
        $this->createdBy = $createdBy;
        $this->onlySelectedLearners = (bool) $onlySelectedLearners;
    }

    public function handle()
    {
        $training = TrainingSchedule::with([
            'template',
            'instructors',
            'location.parentLocation',
            'attendees.learners',
            'parentSchedule',
        ])->find($this->trainingId);

        if (!$training) {
            return;
        }

        // Sub occurrence: mode comes from the main (parent) schedule
        if ($training->parent_schedule_id) {
            $mode = $training->parentSchedule?->recurrence_certificate_mode;
            if ($mode === 'last_schedule') {
                $this->generateLastScheduleCertificates($training);
                return;
            }
            if ($mode !== 'per_schedule') {
                return;
            }
            $this->generatePerScheduleCertificates($training);
            return;
        }

        // Main recurring schedule (no parent_schedule_id): use its own mode
        if ((int) $training->is_recurring === 1) {
            // if ($training->recurrence_certificate_mode === 'last_schedule') {
            //     $this->generateLastScheduleCertificates($training);
            //     return;
            // }
            if ($training->recurrence_certificate_mode !== 'per_schedule') {
                return;
            }
            $this->generatePerScheduleCertificates($training);
            return;
        }

        // Standalone non-recurring schedule (is_recurring = 0, no parent)
        $this->generatePerScheduleCertificates($training);
    }

    /**
     * Generate Asarco schedule certificates for a standalone schedule
     * or a recurring occurrence with recurrence_certificate_mode = per_schedule.
     */
    private function generatePerScheduleCertificates(TrainingSchedule $training): void
    {
        Log::info('Generating per schedule certificates for training', ['training_id' => $training->id]);
        $template = $training->template;
        if (!$template || !(int) $template->asarco_certificate || empty($template->schedule_certificate_id)) {
            return;
        }

        $certificateSettings = ScheduleCertificateSettings::find($template->schedule_certificate_id);
        if (!$certificateSettings) {
            return;
        }

        $issueDate = Carbon::today();
        $months = (int) ($template->expire_month ?? 0);
        $expiryDate = $months > 0
            ? Carbon::today()->addMonthsNoOverflow($months)->toDateString()
            : null;
        $title = $template->title ?? 'Asarco Certificate';

        foreach ($training->attendees as $attendee) {
            $user = $attendee->learners;
            if (!$user) {
                continue;
            }

            if ($this->onlySelectedLearners && !empty($this->selectedLearnerIds)) {
                $selectedIds = array_map('intval', (array) $this->selectedLearnerIds);
                if (!in_array((int) $user->id, $selectedIds, true)) {
                    continue;
                }
            }

            try {
                $training->overlayAsarcoCertificateSignatories();

                $pdf = Pdf::loadView('certificate.schedule_certificate', [
                    'certificateSettings' => $certificateSettings,
                    'training' => $training,
                    'user' => $user,
                    'title' => $title,
                    'expiryDate' => $expiryDate,
                ])->setPaper('a4', 'landscape');

                $filename = 'asarco_' . $training->id . '_' . $user->id . '_' . bin2hex(random_bytes(8)) . '.pdf';
                $relativePath = 'certificates/schedule/' . $filename;

                $existing = AsarcoScheduleCertificate::where('user_id', $user->id)
                    ->where('training_id', $training->id)
                    ->first();

                if ($existing && !empty($existing->file_path) && Storage::disk('public')->exists($existing->file_path)) {
                    Storage::disk('public')->delete($existing->file_path);
                }

                Storage::disk('public')->put($relativePath, $pdf->output());

                AsarcoScheduleCertificate::updateOrCreate(
                    [
                        'user_id' => $user->id,
                        'training_id' => $training->id,
                    ],
                    [
                        'template_id' => $template->id,
                        'schedule_certificate_id' => $certificateSettings->id,
                        'title' => $title,
                        'file_path' => $relativePath,
                        'issue_date' => $issueDate->toDateString(),
                        'expiry_date' => $expiryDate,
                    ]
                );

                $this->syncTaskTrainingCertificate(
                    (int) $user->id,
                    (int) $training->id,
                    (int) $template->id,
                    $relativePath,
                    $issueDate->toDateString(),
                    $expiryDate,
                    $this->asarcoCertificateListTitle($training, $title)
                );
            } catch (\Throwable $e) {
                Log::error('Asarco schedule certificate generation failed for learner', [
                    'training_id' => $training->id,
                    'user_id' => $user->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }
    }

    /**
     * Used for last_schedule mode on child occurrences (and carry_learners 0/1 via $this->selectedLearnerIds).
     * No extra method params — parent, last occurrence, and per-learner schedule are derived here.
     */
    private function generateLastScheduleCertificates(TrainingSchedule $training): void
    {
        Log::info('Generating last schedule certificates for training', ['training_id' => $training->id]);

        $parentId = $training->parent_schedule_id ?? $training->id;
        $parent = TrainingSchedule::find($parentId);

        if (!$parent) {
            return;
        }

        $template = $training->template ?? $parent->template;
        if (!$template || !(int) $template->asarco_certificate || empty($template->schedule_certificate_id)) {
            return;
        }

        $certificateSettings = ScheduleCertificateSettings::find($template->schedule_certificate_id);
        if (!$certificateSettings) {
            return;
        }

        $seriesSchedules = TrainingSchedule::where(function ($q) use ($parentId) {
                $q->where('parent_schedule_id', $parentId)
                    ->orWhere('id', $parentId);
            })
            ->orderBy('scheduled_on')
            ->orderBy('id')
            ->get();

        $scheduleIds = $seriesSchedules->pluck('id')->unique()->values()->toArray();
        $totalScheduleCount = count($scheduleIds);

        $lastOccurrence = $seriesSchedules->firstWhere('is_last_occurrence', 1) ?? $training;

        $startDate = $parent->scheduled_on
            ? Carbon::parse($parent->scheduled_on)->toDateString()
            : Carbon::today()->toDateString();
        $endDate = $lastOccurrence->scheduled_on
            ? Carbon::parse($lastOccurrence->scheduled_on)->toDateString()
            : Carbon::today()->toDateString();

        $months = (int) ($template->expire_month ?? 0);
        $expiryDate = $months > 0
            ? Carbon::parse($endDate)->addMonthsNoOverflow($months)->toDateString()
            : null;
        $title = $template->title ?? 'Asarco Certificate';

        $attendanceRows = DB::table('training_schedule_learners')
            ->whereIn('schedule_id', $scheduleIds)
            ->where('attendance_status', 2)
            ->select('user_id', 'schedule_id')
            ->get();

        $attendedByUser = [];
        foreach ($attendanceRows as $row) {
            $attendedByUser[$row->user_id][] = (int) $row->schedule_id;
        }

        $commonLearnerIds = [];
        foreach ($attendedByUser as $userId => $attendedIds) {
            if (count(array_unique($attendedIds)) >= $totalScheduleCount) {
                $commonLearnerIds[] = $userId;
            }
        }

        $eligibleLearnerIds = $commonLearnerIds;

        if ($this->onlySelectedLearners && !empty($this->selectedLearnerIds)) {
            $eligibleLearnerIds = array_values(array_unique(array_map('intval', (array) $this->selectedLearnerIds)));
        } elseif ((int) $parent->carry_learners === 0 && !empty($this->selectedLearnerIds)) {
            $eligibleLearnerIds = array_unique(array_merge($eligibleLearnerIds, $this->selectedLearnerIds));
        }

        if (empty($eligibleLearnerIds)) {
            return;
        }

        $schedulesById = $seriesSchedules->keyBy('id');
        $learners = User::whereIn('id', $eligibleLearnerIds)->get();

        foreach ($learners as $user) {
            try {
                $userAttendedIds = array_unique($attendedByUser[$user->id] ?? []);
                if (empty($userAttendedIds)) {
                    continue;
                }

                $certTrainingId = $seriesSchedules
                    ->whereIn('id', $userAttendedIds)
                    ->sortBy([
                        ['scheduled_on', 'asc'],
                        ['id', 'asc'],
                    ])
                    ->last()
                    ?->id;

                if (!$certTrainingId) {
                    continue;
                }

                $certTraining = TrainingSchedule::with([
                    'template',
                    'instructors',
                    'location.parentLocation',
                ])->find($certTrainingId);

                if (!$certTraining) {
                    $certTraining = $schedulesById->get($certTrainingId) ?? $training;
                }

                $certTraining->overlayAsarcoCertificateSignatories(
                    $training->resolveAsarcoCertificateSignatories()
                );

                $pdf = Pdf::loadView('certificate.schedule_certificate', [
                    'certificateSettings' => $certificateSettings,
                    'training' => $certTraining,
                    'user' => $user,
                    'title' => $title,
                    'expiryDate' => $expiryDate,
                    'startDate' => $startDate,
                    'endDate' => $endDate,
                ])->setPaper('a4', 'landscape');

                $filename = 'asarco_' . $certTrainingId . '_' . $user->id . '_' . bin2hex(random_bytes(8)) . '.pdf';
                $relativePath = 'certificates/schedule/' . $filename;

                $existing = AsarcoScheduleCertificate::where('user_id', $user->id)
                    ->where('training_id', $certTrainingId)
                    ->first();

                if ($existing && !empty($existing->file_path) && Storage::disk('public')->exists($existing->file_path)) {
                    Storage::disk('public')->delete($existing->file_path);
                }

                Storage::disk('public')->put($relativePath, $pdf->output());

                AsarcoScheduleCertificate::updateOrCreate(
                    [
                        'user_id' => $user->id,
                        'training_id' => $certTrainingId,
                    ],
                    [
                        'template_id' => $template->id,
                        'schedule_certificate_id' => $certificateSettings->id,
                        'title' => $title,
                        'file_path' => $relativePath,
                        'issue_date' => $startDate,
                        'expiry_date' => $expiryDate,
                    ]
                );

                $this->syncTaskTrainingCertificate(
                    (int) $user->id,
                    (int) $certTrainingId,
                    (int) $template->id,
                    $relativePath,
                    Carbon::today()->toDateString(),
                    $expiryDate,
                    $this->asarcoCertificateListTitle($certTraining, $title)
                );
            } catch (\Throwable $e) {
                Log::error('Last schedule certificate generation failed for learner', [
                    'training_id' => $training->id,
                    'user_id' => $user->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }
    }

    private function syncTaskTrainingCertificate(
        int $userId,
        int $trainingId,
        int $templateId,
        string $filePath,
        string $issueDate,
        ?string $expiryDate,
        ?string $title = null
    ): void {
        TaskTrainingCertificate::updateOrCreate(
            [
                'user_id' => $userId,
                'training_id' => $trainingId,
                'type' => 6,
            ],
            [
                'template_id' => $templateId,
                'title' => $title ?: 'ASARCO Certificate',
                'status' => '1',
                'file_path' => $filePath,
                'issue_date' => $issueDate,
                'expiry_date' => $expiryDate,
                'created_by' => $this->createdBy,
            ]
        );
    }

    private function asarcoCertificateListTitle(TrainingSchedule $training, string $templateTitle): string
    {
        $templateName = trim($templateTitle);
        if ($templateName === '') {
            $templateName = 'ASARCO Certificate';
        }

        if ((int) ($training->training_type ?? 0) === 1) {
            $room = !empty($training->meeting_url) ? $training->meeting_url : 'Online';
            return $templateName . ' - ' . $room;
        }

        $training->loadMissing('location');
        $roomTitle = trim((string) ($training->location?->title ?? ''));

        if ($roomTitle !== '') {
            return $templateName . ' - ' . $roomTitle;
        }

        return $templateName;
    }

    public function failed(\Throwable $e)
    {
        Log::error('Asarco schedule certificate generation job failed', [
            'training_id' => $this->trainingId,
            'error' => $e->getMessage(),
        ]);
    }
}
