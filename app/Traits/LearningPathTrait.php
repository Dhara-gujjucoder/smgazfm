<?php

namespace App\Traits;

use App\Models\CourseEnrollment;
use App\Models\LearningPathCourse;
use Illuminate\Support\Facades\Log;
use App\Models\LearningPathEnrollment;
use App\Jobs\SendTrainingAssignedMailJob;
use App\Models\LearningPath;

trait LearningPathTrait
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function enroll_learners_in_learning_path($learners, $learning_path_id)
    {
        $mail_data = [];
        $courses = LearningPathCourse::where('learning_path_id', $learning_path_id)
            ->whereHas('course', function ($query) {
                $query->whereNull('deleted_at');
            })
            ->pluck('course_id');
        foreach ($learners as $learner) {
            $enrollment = LearningPathEnrollment::firstOrCreate(
                [
                    'user_id' => $learner['user_id'],
                    'learning_path_id' => $learning_path_id,
                ],
                [
                    'created_by' => auth()->id(),
                    'via_group_id' => $learner['group_id'] ?? null,

                ]
            );

            // Create Course Enrollment for each course in the learning path

            foreach ($courses as $courseId) {
                CourseEnrollment::firstOrCreate(
                    [
                        'user_id' => $learner['user_id'],
                        'course_id' => $courseId,
                    ],
                    [
                        'learning_path_id' => $learning_path_id,
                        'created_by' => auth()->id(),
                        'via_group' => isset($learner['group_id']) ? 1 : 0,
                        'via_group_id' => $learner['group_id'] ?? null,
                    ]
                );
            }


            // Prepare data for email notification
            $mail_data[] = [
                'user_id' => $learner['user_id'],
                'course_id' => $learning_path_id,
                'note' => !$enrollment->wasRecentlyCreated, // If the enrollment was just created, no note needed
                'type' => 'learning_path', // Type of enrollment is set to Learning Path
            ];

            $this->updateStatusBasedOnCourses($learning_path_id, $learner['user_id']);

            if ($enrollment->wasRecentlyCreated) {
                $users[] = ['user_id' => $learner['user_id']];
            }
        }
        Log::info($mail_data);

        //Queue the job to send emails
        SendTrainingAssignedMailJob::dispatch($mail_data);
        $learning_path = LearningPath::where('id', $learning_path_id)->first();
        sendRoleBasedNotification(
            2,
            8,
            [
                'createdby' => auth()->user()->name,
                'learning_path_name' => $learning_path->title
            ],
            'learning-path.learn:' . $learning_path_id,
            [],
            $users
        );
    }

    public function enroll_existing_learners_in_new_course($learningPathId, $newCourseId)
    {
        $mailData = [];

        // Get all users already enrolled in the learning path
        $learners = LearningPathEnrollment::where('learning_path_id', $learningPathId)->get();

        foreach ($learners as $learner) {

            // Check if this user is already enrolled in the course
            $courseEnrollment = CourseEnrollment::firstOrCreate(
                [
                    'user_id'           => $learner->user_id,
                    'course_id'         => $newCourseId,
                ],
                [
                    'learning_path_id'  => $learningPathId,
                    'created_by'        => auth()->id(),
                    'via_group'         => $learner->via_group_id ? 1 : 0, // Set via_group based on whether the learner was enrolled via a group
                    'via_group_id'      => $learner->via_group_id,
                    'via_self'      => $learner->via_self,
                ]
            );

            // Only notify if newly enrolled
            if ($courseEnrollment->wasRecentlyCreated) {
                $mailData[] = [
                    'user_id'  => $learner->user_id,
                    'course_id' => $newCourseId,
                    'type'     => 'course',
                    'note'     => false,
                ];
            }
            $this->updateStatusBasedOnCourses($learningPathId, $learner->user_id);
        }

        // Send email notification via queued job
        if (!empty($mailData)) {
            SendTrainingAssignedMailJob::dispatch($mailData);
        }
    }

    public function updateStatusBasedOnCourses($learning_path_id, $user_id)
    {
        Log::info($learning_path_id.'__'. $user_id);
        $courses = LearningPathCourse::where('learning_path_id', $learning_path_id)
            ->whereHas('course', function ($query) {
                $query->whereNull('deleted_at');
            })->pluck('course_id');
            
        $enrollment = LearningPathEnrollment::where('user_id', $user_id)
            ->where('learning_path_id', $learning_path_id)->first();
        // After all courses enrolled, check status
        $courseStatuses = CourseEnrollment::where('user_id', $user_id)
            ->whereIn('course_id', $courses)
            ->pluck('status');

        if ($courseStatuses->every(fn($status) => $status == 3)) {
            // All completed
            $enrollment->status = 3;
        } elseif ($courseStatuses->contains(2)) {
            // At least one in progress
            $enrollment->status = 2;
        } else {
            // Still not started
            $enrollment->status = 1;
        }

        $enrollment->save();
    }
}
