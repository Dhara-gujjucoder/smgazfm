<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    // public function test_the_application_returns_a_successful_response(): void
    // {
    //     $response = $this->get('/');

    //     $response->assertStatus(200);
    // }

    public function test_the_application(): void
    {
        $user = User::find(1);

        $this->actingAs($user);
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);

        $file = new UploadedFile(
            base_path('tests\Files\course-for-interaction-scorm2004_3-3eopaS1c.zip'),
            'course-for-interaction-scorm2004_3-3eopaS1c.zip',
            'application/zip',
            null,
            true
        ); // IGNORE
        $image = UploadedFile::fake()->image('cover.jpg')->size(
            config('custom.max_image_size') * 1024 - 1
        );


        $response = $this->post(route('course.store'), [
            'title' => 'Laravel Course',
            'category_id' => [1, 2],
            'SCORM_file' => $file,
            'cover_image' => $image,
        ]);

        $response->assertJson([
            'message' => 'Course created successfully.'
        ]);
    }
}
