<?php

namespace Tests\Feature\LearningPath;

use App\Models\Course;
use App\Models\LearningPath;
use App\Models\User;
use Illuminate\Foundation\Http\Middleware\PreventRequestsDuringMaintenance;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class LearningPathTest extends TestCase
{
    protected User $user;
    protected string $csrfToken;

    

    protected function setUp(): void
    {
        parent::setUp();

        // Bypass maintenance mode (storage/framework/down) so tests reach routes
        // regardless of the app's live operational state.
        $this->withoutMiddleware(PreventRequestsDuringMaintenance::class);

        // Fake storage & queues so no real I/O or jobs fire during tests.
        Storage::fake('public');
        Queue::fake();

        $this->user      = User::factory()->create();
        $this->user->assignRole('admin'); // learning-path routes require admin/manager/super_admin role
        $this->csrfToken = Str::random(40);
    }

   
    protected function authRequest(): static
    {
        return $this->actingAs($this->user)
            ->withSession(['_token' => $this->csrfToken]);
    }

    
    protected function learningPathPayload(array $overrides = []): array
    {
        $course = Course::query()->first();

        $defaults = [
            'title'       => 'Test Learning Path ' . Str::random(6),
            'course_ids'  => $course ? [$course->id] : [],
            'cover_image' => UploadedFile::fake()->image('cover.jpg', 800, 600),
            '_token'      => $this->csrfToken,
        ];

        return array_merge($defaults, $overrides);
    }

    
    protected function createLearningPath(array $attributes = []): LearningPath
    {
        $title = 'Seeded Path ' . Str::random(8);

        return LearningPath::create(array_merge([
            'title'      => $title,
            'slug'       => Str::slug($title) . '-' . Str::random(4),
            'status'     => 1,
            'created_by' => $this->user->id,
        ], $attributes));
    }

    
    public function test_learning_path_index_page_loads(): void
    {
        $response = $this->authRequest()
            ->get(route('learning-path.index'));

        $response->assertStatus(200);
        $response->assertViewIs('learning-path.index');
    }

 
    public function test_it_learning_path_can_be_created(): void
    {
        $payload = $this->learningPathPayload();
        $title   = $payload['title'];

        $response = $this->authRequest()
            ->post(route('learning-path.store'), $payload);

        $response->assertStatus(200);
        $response->assertJson([
            'message' => 'Learning path created successfully.',
        ]);

        $this->assertDatabaseHas('learning_paths', [
            'title' => $title,
        ]);
    }

    public function test_learning_path_requires_required_fields(): void
    {
        // Send only the CSRF token — no title, no course_ids, no cover_image.
        $response = $this->authRequest()
            ->post(route('learning-path.store'), [
                '_token' => $this->csrfToken,
            ]);

        $response->assertSessionHasErrors(['title', 'course_ids', 'cover_image']);
    }

    
    public function test_learning_path_can_be_updated(): void
    {
        $learningPath = $this->createLearningPath();
        $updatedTitle = 'Updated Path ' . Str::random(6);

        $response = $this->authRequest()
            ->put(route('learning-path.update', $learningPath->id), [
                'title'       => $updatedTitle,
                'course_ids'  => [],
                'cover_image' => null,
                '_token'      => $this->csrfToken,
            ]);

        $response->assertStatus(200);
        $response->assertJson([
            'message' => 'Learning Path updated successfully!',
        ]);

        $this->assertDatabaseHas('learning_paths', [
            'id'    => $learningPath->id,
            'title' => $updatedTitle,
        ]);
    }

   
    public function test_learning_path_can_be_deleted(): void
    {
        $learningPath   = $this->createLearningPath();
        $learningPathId = $learningPath->id;

        // Confirm the record exists before we delete it.
        $this->assertDatabaseHas('learning_paths', ['id' => $learningPathId]);

        $response = $this->authRequest()
            ->delete(route('learning-path.destroy', $learningPathId), [
                '_token' => $this->csrfToken,
            ]);

        // Controller redirects to the index on success.
        $response->assertRedirect(route('learning-path.index'));
        $response->assertSessionHas('success', 'LearningPath deleted successfully.');

        // forceDelete() removes the row entirely — no soft-deleted remnant.
        $this->assertDatabaseMissing('learning_paths', ['id' => $learningPathId]);
    }
}
