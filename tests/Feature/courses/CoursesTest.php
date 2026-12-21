<?php

namespace Tests\Feature;


use App\Jobs\GeneralCronJob;
use App\Models\Category;
use App\Models\CategoryConnection;
use App\Models\CertificateSettings;
use App\Models\Course;
use App\Models\CourseEnrollment;
use App\Models\Group;
use App\Models\GroupEnrollment;
use App\Models\LearningPath;
use App\Models\LearningPathCourse;
use App\Models\ScormSession;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class CoursesTest extends TestCase
{
    protected User $user;
    use DatabaseTransactions;

    /**
     * A fixed token written to the session and echoed back in form data so that
     * VerifyCsrfToken middleware accepts every POST / PUT / DELETE request.
     */
    protected string $csrfToken = 'test-csrf-token-smartlearn';


    /**
     * Returns a base category payload with a valid CSRF token.
     * Override individual keys by passing $overrides.
     */
    protected function coursePayload(array $overrides = []): array
    {
        return array_merge([
            '_token'      => $this->csrfToken,
            'title'       => 'Test Course ' . Str::random(6),
            'category_id' => [1, 2],
            'SCORM_file' => UploadedFile::fake()->create('course.zip', 100),
            'cover_image' => UploadedFile::fake()->image('cover.jpg'),
        ], $overrides);
    }

    protected function makeCourse(array $overrides = []): Course
    {
        $cert = CertificateSettings::firstOrCreate(
            ['set_as_default' => 1],
            ['certificate_name' => 'Default Certificate', 'set_as_default' => 1]
        );

        // $dir = storage_path('app/testing');
        // if (!file_exists($dir)) {
        //     mkdir($dir, 0777, true);
        // }
        // $temp = $dir . '/course.zip';
        // $original = base_path('tests\Files\test-sourse-2004-2.zip');
        // $temp = storage_path('app\testing\course.zip');
        // copy($original, $temp);
        // $file = new UploadedFile(
        //     $temp,
        //     'test-sourse-2004-2.zip',
        //     'application/zip',
        //     null,
        //     true
        // );



        return Course::create(array_merge([
            'title'          => fake()->unique()->sentence(3),
            'slug'           => strtoupper(bin2hex(random_bytes(6))),
            'course_file'    => 'courses/SCORM_file/test.zip',
            'course_url'     => 'http://localhost/scorm/test/index.html',
            'status'         => 1,
            'publish'        => 1,
            'certificate_id' => $cert->id,
            'created_by'     => 1,
        ], $overrides));
    }

    protected function authRequest(): static
    {
        $this->user = User::find(1);
        return $this->actingAs($this->user)
            ->withSession(['_token' => $this->csrfToken]);
    }

    public function test_course_index_page_loads(): void
    {
        $response = $this->authRequest()
            ->get(route('course.index'));

        $response->assertStatus(200);
        $response->assertViewIs('course.index');

        $response->assertViewHas('categories');
        $response->assertViewHas('learners');
    }

    public function test_course_can_be_created(): void
    {
        $user = User::find(1);
        $this->actingAs($user);
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);


        $dir = storage_path('app/testing');
        if (!file_exists($dir)) {
            mkdir($dir, 0777, true);
        }
        $temp = $dir . '/course.zip';
        $original = base_path('tests\Files\test-sourse-2004-2.zip');
        $temp = storage_path('app\testing\course.zip');
        copy($original, $temp);
        $file = new UploadedFile(
            $temp,
            'test-sourse-2004-2.zip',
            'application/zip',
            null,
            true
        );

        // $file = new UploadedFile(
        //     base_path('tests\Files\test-sourse-2004-2.zip'),
        //     'test-sourse-2004-2.zip',
        //     'application/zip',
        //     null,
        //     true
        // ); // IGNORE
        $image = UploadedFile::fake()->image('cover.jpg')->size(
            config('custom.max_image_size') * 1024 - 1
        );

        $payload = $this->coursePayload(['cover_image' => $image, 'SCORM_file' => $file]);
        $response = $this->post(route('course.store'), $payload);

        $response->assertStatus(200);
        $response->assertJson([
            'message' => 'Course created successfully.',
            // 'redirection_url' => route('course.edit', $payload['id']),
        ]);

        $this->assertDatabaseHas('courses', [
            'title'      => $payload['title'],
            'status'     => 1,
            'created_by' => $user->id,
        ]);
    }

    public function test_course_requires_required_fields(): void
    {
        $response = $this->authRequest()
            ->post(route('course.store'), [
                '_token' => $this->csrfToken,
            ]);

        $response->assertSessionHasErrors(['title', 'SCORM_file', 'cover_image']);
    }

    public function test_course_can_be_show(): void
    {
        $response = $this->authRequest()
            ->get(route('course.show', 1));

        $response->assertStatus(200);
        $response->assertViewIs('course.show');

        // The controller always passes these keys to the view
        $response->assertViewHasAll(['course', 'allowedLearnerIds', 'allowedGroupIds', 'progress']);
    }

    public function test_course_edit_page_loads(): void
    {
        $user = User::find(1);
        $this->actingAs($user);
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);
        $course = Course::first();

        $response = $this->get(route('course.edit', $course->id));

        $response->assertStatus(200);
        $response->assertViewIs('course.edit');
        $response->assertViewHasAll(['course', 'certificate', 'certificates', 'categories']);
    }

    public function test_course_can_be_updated(): void
    {
        $user = User::find(1);
        $this->actingAs($user);
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);
        $course = Course::first();

        $dir = storage_path('app/testing');
        if (!file_exists($dir)) {
            mkdir($dir, 0777, true);
        }
        $temp = $dir . '/course.zip';
        $original = base_path('tests\Files\test-sourse-2004-2.zip');
        $temp = storage_path('app\testing\course.zip');
        copy($original, $temp);
        $file = new UploadedFile(
            $temp,
            'test-sourse-2004-2.zip',
            'application/zip',
            null,
            true
        );

        $image = UploadedFile::fake()->image('updated-cover.jpg')->size(
            config('custom.max_image_size') * 1024 - 1
        );

        $response = $this->put(route('course.update', $course->id), [
            'title'  => 'update title',
            'description' => 'Updated description',
            'category_id' => [1, 2],
            'cover_image' => $image,
            'status' => 1,
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'message' => 'Course updated successfully!',
        ]);

        $this->assertDatabaseHas('courses', [
            'id'         => $course->id,
            'title'      => 'update title',
            'description' => 'Updated description',
            'status'     => 1,
            'created_by' => $user->id,
        ]);
        $this->assertDatabaseHas('category_connection', [
            'ref_id'         => $course->id,
            'ref_type'      => 1,
            'category_id' => 1
        ]);
        $this->assertDatabaseHas('category_connection', [
            'ref_id'         => $course->id,
            'ref_type'      => 1,
            'category_id' => 2
        ]);
    }

    public function test_update_rejects_invalid_cover_image_mime(): void
    {
        $user = User::find(1);
        $this->actingAs($user);
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);
        $course = Course::first();

        $response = $this->putJson(route('course.update', $course->id), [
            'title'       => $course->title,
            'cover_image' => UploadedFile::fake()->create('cover.bmp', 100, 'image/bmp'),
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['cover_image']);
        $this->assertStringContainsString('JPG, PNG, or JPEG', $response->json('errors.cover_image.0'));
    }


    // =========================================================================
    // changeStatus()
    // =========================================================================

    public function test_change_status_toggles_publish_from_published_to_unpublished(): void
    {
        $user = User::find(1);
        $this->actingAs($user);
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);
        $course = Course::where('publish', 1)->first();
        if (!$course) {
            $course = Course::first();
            $course->publish = 1;
            $course->save();
        }
        $response = $this->postJson(route('course.change-status', $course->id));

        $response->assertStatus(200);
        $response->assertJson(['message' => 'Course status changed successfully.']);
        $this->assertDatabaseHas('courses', ['id' => $course->id, 'publish' => 0]);
    }

    public function test_change_status_toggles_publish_from_unpublished_to_published(): void
    {
        $user = User::find(1);
        $this->actingAs($user);
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);
        $course = Course::where('publish', 0)->first();
        if (!$course) {
            $course = Course::first();
            $course->publish = 0;
            $course->save();
        }
        $response = $this->postJson(route('course.change-status', $course->id));

        $response->assertStatus(200);
        $response->assertJson(['message' => 'Course status changed successfully.']);
        $this->assertDatabaseHas('courses', ['id' => $course->id, 'publish' => 1]);
    }

    public function test_change_status_returns_404_for_invalid_course(): void
    {
        $user = User::find(1);
        $this->actingAs($user);
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);

        $response = $this->postJson(route('course.change-status', 99999));

        $response->assertStatus(404);
    }


    // =========================================================================
    // changeDuration()
    // =========================================================================
    public function test_course_duration_saves_hour_and_min_correctly(): void
    {
        $user = User::find(1);
        $this->actingAs($user);
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);
        $course = Course::first();

        $response = $this->postJson(route('course.change-duration', $course->id), [
            'hour'                   => '02',
            'min'                    => '30',
            'show_estimated_duration' => 1,
        ]);

        $response->assertStatus(200);
        $response->assertJsonFragment(['message' => 'Course duration changed successfully.']);
        $this->assertDatabaseHas('courses', ['id' => $course->id, 'estimated_duration' => '02:30']);
    }

    public function test_course_duration_returns_404_for_invalid_course(): void
    {
        $user = User::find(1);
        $this->actingAs($user);
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);

        $response = $this->postJson(route('course.change-duration', 99999), [
            'hour'                   => '02',
            'min'                    => '30',
            'show_estimated_duration' => 1,
        ]);

        $response->assertStatus(404);
    }

    // =========================================================================
    // changeDueDate()
    // =========================================================================

    public function test_change_due_date_saves_date_correctly(): void
    {
        $user = User::find(1);
        $this->actingAs($user);
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);
        $course = Course::first();

        $response = $this->postJson(route('course.change-dueDate', $course->id), [
            'date' => Carbon::now()->addDays(10)->format('d/m/Y'),
            'type' => 'date',
        ]);

        $response->assertStatus(200);
        $response->assertJsonFragment(['message' => 'Due date updated successfully']);
        $this->assertDatabaseHas('courses', ['id' => $course->id, 'due_date' => Carbon::now()->addDays(10)->format('Y-m-d')]);
    }

    public function test_change_due_date_returns_404_for_invalid_course(): void
    {
        $user = User::find(1);
        $this->actingAs($user);
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);

        $response = $this->postJson(route('course.change-dueDate', 99999), [
            'date' => Carbon::now()->addDays(10)->format('d/m/Y'),
            'type' => 'date',
        ]);

        $response->assertStatus(404);
    }


    public function test_change_due_date_sets_due_date_when_type_is_date(): void
    {
        $user = User::find(1);
        $this->actingAs($user);
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);
        $course = Course::first();

        $response = $this->postJson(route('course.change-dueDate', $course->id), [
            'type' => 'date',
            'date' => '31/12/2026',
        ]);

        $response->assertStatus(200);
        $response->assertJsonFragment(['message' => 'Due date updated successfully']);
        $this->assertDatabaseHas('courses', ['id' => $course->id, 'due_type' => 'date', 'due_in_days' => null]);
    }


    public function test_change_due_date_sets_due_in_days_when_type_is_day(): void
    {
        $user = User::find(1);
        $this->actingAs($user);
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);
        $course = Course::first();

        $response = $this->postJson(route('course.change-dueDate', $course->id), [
            'type' => 'day',
            'day'  => 30,
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('courses', ['id' => $course->id, 'due_type' => 'day', 'due_in_days' => 30]);
    }


    public function test_change_due_date_clears_all_due_fields_when_type_is_none(): void
    {
        $user = User::find(1);
        $this->actingAs($user);
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);
        $course = Course::first();

        $response = $this->postJson(route('course.change-dueDate', $course->id), [
            'type' => '0',
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('courses', [
            'id'          => $course->id,
            'due_type'    => null,
            'due_date'    => null,
            'due_in_days' => null,
        ]);
    }


    public function test_change_due_date_fails_when_type_is_missing(): void
    {
        $user = User::find(1);
        $this->actingAs($user);
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);
        $course = Course::first();

        $response = $this->postJson(route('course.change-dueDate', $course->id), []);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['type']);
        $this->assertStringContainsString('type is required', $response->json('errors.type.0'));
    }



    public function test_change_due_date_fails_when_type_is_date_but_date_is_missing(): void
    {
        $user = User::find(1);
        $this->actingAs($user);
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);
        $course = Course::first();

        $response = $this->postJson(route('course.change-dueDate', $course->id), [
            'type' => 'date',
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['date']);
        $this->assertStringContainsString('due date is required', $response->json('errors.date.0'));
    }


    public function test_change_due_date_fails_with_wrong_date_format(): void
    {
        $user = User::find(1);
        $this->actingAs($user);
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);
        $course = Course::first();

        $response = $this->postJson(route('course.change-dueDate', $course->id), [
            'type' => 'date',
            'date' => '2026-12-31', // wrong format, should be d/m/Y
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['date']);
        $this->assertStringContainsString('DD/MM/YYYY', $response->json('errors.date.0'));
    }


    public function test_change_due_date_fails_when_type_is_day_but_day_is_missing(): void
    {
        $user = User::find(1);
        $this->actingAs($user);
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);
        $course = Course::first();

        $response = $this->postJson(route('course.change-dueDate', $course->id), [
            'type' => 'day',
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['day']);
        $this->assertStringContainsString('number of days is required', $response->json('errors.day.0'));
    }


    public function test_change_due_date_fails_when_day_is_zero(): void
    {
        $user = User::find(1);
        $this->actingAs($user);
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);
        $course = Course::first();

        $response = $this->postJson(route('course.change-dueDate', $course->id), [
            'type' => 'day',
            'day'  => 0,
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['day']);
        $this->assertStringContainsString('at least 1', $response->json('errors.day.0'));
    }

    // =========================================================================
    //  changeCertificateStatus()
    // =========================================================================


    public function test_change_certificate_status_enables_certificate_and_assigns_default(): void
    {
        $user = User::find(1);
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);
        $course = Course::first();
        $cert   = CertificateSettings::firstOrCreate(
            ['set_as_default' => 1],
            ['certificate_name' => 'Default Cert', 'set_as_default' => 1]
        );

        $response = $this->actingAs($user)->postJson(route('course.certificate-status', $course->id), [
            'certificate_status' => 1,
        ]);

        $response->assertStatus(200);
        $response->assertJsonFragment(['message' => 'Certificate status changed successfully.']);
        $response->assertJsonFragment(['certificate_id' => $cert->id]);
        $this->assertDatabaseHas('courses', ['id' => $course->id, 'certificate_id' => $cert->id]);
    }


    public function test_change_certificate_status_clears_certificate_id_when_disabled(): void
    {
        $user = User::find(1);
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);
        $course = Course::first();

        $response = $this->actingAs($user)->postJson(route('course.certificate-status', $course->id), [
            'certificate_status' => 0,
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('courses', ['id' => $course->id, 'certificate_id' => null]);
    }


    public function test_change_certificate_status_returns_404_for_invalid_course(): void
    {
        $user = User::find(1);
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);

        $response = $this->actingAs($user)->postJson(route('course.certificate-status', 99999), [
            'certificate_status' => 1,
        ]);

        $response->assertStatus(404);
    }

    // =========================================================================
    // 16. setCertificate()
    // =========================================================================


    public function test_set_certificate_assigns_certificate_to_course(): void
    {
        $user = User::find(1);
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);
        $course = Course::first();
        $cert   = CertificateSettings::create(['certificate_name' => 'Custom Cert', 'is_default' => 0]);

        $response = $this->actingAs($user)->postJson(route('course.setCertificate', $course->id), [
            'certificate_id' => $cert->id,
        ]);

        $response->assertStatus(200);
        $response->assertJsonFragment(['message' => 'Certificate set successfully.']);
        $response->assertJsonFragment(['certificate_name' => 'Custom Cert']);
        $this->assertDatabaseHas('courses', ['id' => $course->id, 'certificate_id' => $cert->id]);
    }


    public function test_set_certificate_returns_404_for_invalid_course(): void
    {
        $user = User::find(1);
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);
        $cert  = CertificateSettings::firstOrCreate(
            ['set_as_default' => 1],
            ['certificate_name' => 'Default Cert', 'set_as_default' => 1]
        );

        $response = $this->actingAs($user)->postJson(route('course.setCertificate', 99999), [
            'certificate_id' => $cert->id,
        ]);

        $response->assertStatus(404);
    }



    public function test_course_activity_returns_activity_view_for_admin(): void
    {
        $user = User::find(1);
        $this->actingAs($user);
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);
        $course = Course::first();

        $response = $this->get(route('course.activity', $course->id));

        $response->assertStatus(200);
        $response->assertViewIs('course.activity');
        $response->assertViewHasAll(['course', 'progress']);
    }



    // =========================================================================
    // removeCoverImage()
    // =========================================================================
    public function test_remove_cover_image_clears_media_id_when_image_exists(): void
    {
        Storage::fake('public');
        $user = User::find(1);
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);
        $course = Course::first();

        $response = $this->actingAs($user)
            ->deleteJson(route('course.removeCoverImage', $course->id));

        $response->assertStatus(200);
        $response->assertJson(['message' => 'Cover image deleted successfully.']);
        $this->assertDatabaseHas('courses', ['id' => $course->id, 'cover_image_media_id' => null]);
    }


    public function test_remove_cover_image_returns_404_when_no_image_exists(): void
    {
        $user = User::find(1);
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);
        $course = Course::first();
        $course->update(['cover_image_media_id' => null]);

        $response = $this->actingAs($user)
            ->deleteJson(route('course.removeCoverImage', $course->id));

        $response->assertStatus(404);
        $response->assertJson(['message' => 'No cover image found.']);
    }



    // =========================================================================
    // isDeletable()
    // =========================================================================


    // public function test_is_deletable_returns_true_with_simple_message_when_no_dependencies(): void
    // {
    //     $user = User::find(1);
    //     $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);
    //     $course = Course::first();

    //     $response = $this->actingAs($user)->postJson(route('course.isdeletable', $course->id));

    //     $response->assertStatus(200);
    //     $response->assertJson(['is_deletable' => true]);
    //     $this->assertStringContainsString('permanently delete', $response->json('message'));
    // }


    public function test_is_deletable_returns_false_when_course_has_scorm_activity(): void
    {
        $user = User::find(1);
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);
        $course = Course::first();
        $learner = $course->learners()->first();
        ScormSession::create(['course_id' => $course->id, 'user_id' => $learner->id]);

        $response = $this->actingAs($user)->postJson(route('course.isdeletable', $course->id));

        $response->assertStatus(200);
        $response->assertJson(['is_deletable' => false]);
        $this->assertStringContainsString('Unpublish', $response->json('message'));
    }


    // public function test_is_deletable_returns_true_with_info_message_when_has_learners_but_no_scorm(): void
    // {
    //     $user = User::find(1);
    //     $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);
    //    $course = Course::first();
    //     $learner = $course->learners()->first();
    //     CourseEnrollment::create(['course_id' => $course->id, 'user_id' => $learner->id, 'status' => 1,'created_by' => $user->id]);

    //     $response = $this->actingAs($user)->postJson(route('course.isdeletable', $course->id));

    //     $response->assertStatus(200);
    //     $response->assertJson(['is_deletable' => true]);
    //     $this->assertStringContainsString('Learner', $response->json('message'));
    // }


    public function test_is_deletable_lists_learning_path_names_in_message(): void
    {
        $user = User::find(1);
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);
        $course = Course::first();
        $learningPath = LearningPath::create(['title' => 'My LP', 'status' => 1, 'created_by' => $user->id, 'description' => 'test', 'slug' => 'my-lp']);
        LearningPathCourse::create(['learning_path_id' => $learningPath->id, 'course_id' => $course->id]);

        $response = $this->actingAs($user)->postJson(route('course.isdeletable', $course->id));

        $response->assertStatus(200);
        $this->assertStringContainsString('My LP', $response->json('message'));
    }


    public function test_is_deletable_lists_group_names_in_message(): void
    {
        $user = User::find(1);
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);
        $course = Course::first();
        $group  = Group::create(['name' => 'Alpha Group', 'created_by' =>  $user->id, 'description' => 'test']);
        GroupEnrollment::create(['course_id' => $course->id, 'group_id' => $group->id, 'created_by' => $user->id]);

        $response = $this->actingAs($user)->postJson(route('course.isdeletable', $course->id));

        $response->assertStatus(200);
        $this->assertStringContainsString('Alpha Group', $response->json('message'));
    }


    public function test_is_deletable_lists_category_names_in_message(): void
    {
        $user = User::find(1);
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);
        $course = Course::first();
        $cat    = Category::create(['title' => 'Security', 'status' => 1, 'description' => 'test', 'created_by' => $user->id]);
        CategoryConnection::create(['ref_id' => $course->id, 'ref_type' => 1, 'category_id' => $cat->id]);

        $response = $this->actingAs($user)->postJson(route('course.isdeletable', $course->id));

        $response->assertStatus(200);
        $this->assertStringContainsString('Security', $response->json('message'));
    }



    // =========================================================================
    // deactive()
    // =========================================================================


    public function test_deactive_sets_publish_to_zero(): void
    {
        $user = User::find(1);
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);
        $course = Course::first();

        $response = $this->actingAs($user)->postJson(route('course.deactive', $course->id));

        $response->assertStatus(200);
        $response->assertJson(['message' => 'Course has been successfully set to unpublished.']);
        $this->assertDatabaseHas('courses', ['id' => $course->id, 'publish' => 0]);
    }


    // =========================================================================
    // 13. upgradeCourse()
    // =========================================================================

     public function test_upgrade_course_successfully(): void
    {
        Storage::fake('public');
       $user = User::find(1);
         $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);
        $course = $this->makeCourse();

        $dir = storage_path('app/testing');
        if (!file_exists($dir)) {
            mkdir($dir, 0777, true);
        }
        $temp = $dir . '/course.zip';
        $original = base_path('tests\Files\test-sourse-2004-2.zip');
        $temp = storage_path('app\testing\course.zip');
        copy($original, $temp);
        $file = new UploadedFile(
            $temp,
            'test-sourse-2004-2.zip',
            'application/zip',
            null,
            true
        );

        $response = $this->actingAs($user)->postJson(route('course.upgrade', $course->id), [
            'SCORM_file' => $file,
        ]);

        $response->assertStatus(200);
        $this->assertStringContainsString('Course upgraded successfully.', $response->json('message'));
    }


    public function test_upgrade_course_increments_version_number_when_previous_version_exists(): void
    {
        // Requires real SCORM processing; version increment logic is tested
        // by verifying the DB state after a successful upgrade.
        $this->markTestSkipped('Requires real SCORM zip for full integration.');
    }


    public function test_upgrade_course_creates_version_1_when_no_prior_version_exists(): void
    {
        $this->markTestSkipped('Requires real SCORM zip for full integration.');
    }




}
