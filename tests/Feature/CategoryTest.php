<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Category;
use App\Models\EmailNotification;
use App\Models\EmailCredSettings;
use App\Models\GeneralSetting;
use App\Models\NotificationMaster;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Foundation\Http\Middleware\PreventRequestsDuringMaintenance;

/**
 * Feature tests for the Category CRUD module.
 *
 * Prerequisites (no DB refresh is used):
 *  - At least one user with role 'super_admin' or 'admin' must exist.
 *  - At least one Category record must exist for the update test.
 *
 * Routes under test (resource routes, middleware: auth + role:admin,super_admin,…):
 *  GET    /categories       → categories.index
 *  POST   /categories       → categories.store
 *  PUT    /categories/{id}  → categories.update
 *  DELETE /categories/{id}  → categories.destroy
 */
class CategoryTest extends TestCase
{
    // -------------------------------------------------------------------------
    // Properties
    // -------------------------------------------------------------------------

    protected User $user;

    /**
     * A fixed token written to the session and echoed back in form data so that
     * VerifyCsrfToken middleware accepts every POST / PUT / DELETE request.
     */
    protected string $csrfToken = 'test-csrf-token-smartlearn';

    // -------------------------------------------------------------------------
    // Bootstrap
    // -------------------------------------------------------------------------

    protected function setUp(): void
    {
        parent::setUp();

        // storage/framework/down causes PreventRequestsDuringMaintenance to return
        // 503 for every request — bypass it so tests always reach the routes.
        $this->withoutMiddleware(PreventRequestsDuringMaintenance::class);

        // ── Seed lookup records that CategoriesController::store() dereferences ──
        //
        // Calling ->property on a null model throws TypeError → 500.
        // firstOrCreate() is a no-op when the row already exists in the DB.

        // 1. getemailnotification(15)->email_subject / email_body
        EmailNotification::firstOrCreate(
            ['id' => 15],
            [
                'email_type'    => 'category_add',
                'email_subject' => '[Test] New Category Added',
                'email_body'    => 'A new category has been added.',
            ]
        );

        // 2. NotificationMaster::find(13)->message  (inside sendRoleBasedNotification)
        NotificationMaster::firstOrCreate(
            ['id' => 13],
            [
                'key'     => 'category_add',
                'message' => 'Category <strong>[categoryname]</strong> was added by <strong>[createdby]</strong>.',
            ]
        );

        // 3. get_general_settings()->company_name / company_logo
        //    Used in emails/header.blade.php and emails/category_add.blade.php
        GeneralSetting::firstOrCreate(
            ['id' => 1],
            [
                'company_name' => 'Test Company',
                'company_logo' => '',
            ]
        );

        // 4. get_email_cred_settings()->footer_message / copyright_message
        //    Used in emails/footer.blade.php
        EmailCredSettings::firstOrCreate(
            ['id' => 1],
            [
                'footer_message'    => 'This is a test footer.',
                'copyright_message' => '© Test Company',
            ]
        );

        // Resolve a privileged user that already exists — no database wipe needed.
        $this->user = User::role('super_admin')->first()
            ?? User::role('admin')->first()
            ?? User::first();

        $this->assertNotNull(
            $this->user,
            'No admin/super_admin user found in the database. '
            . 'Please seed users (e.g. php artisan db:seed) before running these tests.'
        );
    }

    // -------------------------------------------------------------------------
    // Helpers
    // -------------------------------------------------------------------------

    /**
     * Returns a request builder pre-configured with auth + a CSRF session token.
     */
    protected function authRequest(): static
    {
        return $this->actingAs($this->user)
                    ->withSession(['_token' => $this->csrfToken]);
    }

    /**
     * Returns a base category payload that always includes the CSRF token.
     */
    protected function categoryPayload(array $overrides = []): array
    {
        return array_merge([
            '_token'      => $this->csrfToken,
            'title'       => 'Test Category ' . Str::random(6),
            'description' => 'A sample description for the test category.',
            'status'      => 1,
        ], $overrides);
    }

    // =========================================================================
    // 1. Index
    // =========================================================================

    public function test_category_index_page_loads(): void
    {
        $response = $this->authRequest()
                         ->get(route('categories.index'));

        $response->assertStatus(200);
        $response->assertViewIs('categories.index');
        $response->assertViewHasAll(['categories', 'total_cat', 'learners', 'groups']);
    }

    // =========================================================================
    // 2. Create page
    // =========================================================================

    public function test_category_create_page_loads(): void
    {
        // The create form lives inside a modal on the index page — no /categories/create view.
        // 'learners' and 'groups' are the data that populate the modal dropdowns.
        $response = $this->authRequest()
                         ->get(route('categories.index'));

        $response->assertStatus(200);
        $response->assertViewIs('categories.index');
        $response->assertViewHas('learners');
        $response->assertViewHas('groups');
    }

    // =========================================================================
    // 3. Store — happy path
    // =========================================================================

    public function test_category_can_be_created(): void
    {
        Queue::fake();            // prevent GeneralCronJob from hitting SendGrid
        Storage::fake('public'); // intercept storeImage() — uses Storage::disk('public')

        $image   = UploadedFile::fake()->image('category.jpg', 200, 200);
        $payload = $this->categoryPayload(['image' => $image]);

        $response = $this->authRequest()
                         ->post(route('categories.store'), $payload);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'message' => 'Category added successfully',
        ]);

        $this->assertDatabaseHas('categories_master', [
            'title'      => $payload['title'],
            'status'     => 1,
            'created_by' => $this->user->id,
        ]);

        // Clean up so re-runs stay idempotent
        Category::where('title', $payload['title'])->forceDelete();

        // Note: GeneralCronJob is only dispatched when email_notification.email_status = 1.
        // We don't assert Queue::assertPushed here because that column value is
        // controlled by existing DB seed data, not by this test.
    }

    // =========================================================================
    // 4. Store — validation
    // =========================================================================

    public function test_category_requires_required_fields(): void
    {
        // Validation is in CategoriesController::store() via $request->validate().
        // For a non-AJAX request Laravel redirects back and flashes errors to the
        // session — assertSessionHasErrors() reads those flashed errors.
        $response = $this->authRequest()
                         ->post(route('categories.store'), [
                             '_token' => $this->csrfToken,
                             // title, status, image intentionally omitted
                         ]);

        $response->assertSessionHasErrors(['title', 'status', 'image']);
    }

    // =========================================================================
    // 5. Update
    // =========================================================================

    public function test_category_can_be_updated(): void
    {
        Storage::fake('public');

        $category = Category::first();

        $this->assertNotNull(
            $category,
            'No category found. Please seed categories before running tests.'
        );

        $originalTitle = $category->title;
        $updatedTitle  = 'Updated Category ' . Str::random(6);

        $response = $this->authRequest()
                         ->put(
                             route('categories.update', $category->id),
                             $this->categoryPayload([
                                 'title'  => $updatedTitle,
                                 'status' => $category->status,
                             ])
                         );

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'message' => 'Category updated successfully',
        ]);

        $this->assertDatabaseHas('categories_master', [
            'id'    => $category->id,
            'title' => $updatedTitle,
        ]);

        // Restore original title so subsequent runs find the same state
        $category->update(['title' => $originalTitle]);
    }

    // =========================================================================
    // 6. Destroy
    // =========================================================================

    public function test_category_can_be_deleted(): void
    {
        Storage::fake('public');

        // Create a throw-away category — image='' is falsy, so the controller's
        // `if ($category->image)` branch is skipped and unlinkFile() is never called.
        $category = Category::create([
            'title'       => 'Delete Test ' . Str::random(6),
            'description' => 'Temporary record for the deletion test.',
            'image'       => '',
            'status'      => 1,
            'created_by'  => $this->user->id,
        ]);

        $this->assertDatabaseHas('categories_master', ['id' => $category->id]);

        $response = $this->authRequest()
                         ->delete(route('categories.destroy', $category), [
                             '_token' => $this->csrfToken,
                         ]);

        $response->assertRedirect(route('categories.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('categories_master', ['id' => $category->id]);
    }
}
