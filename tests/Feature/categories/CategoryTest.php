<?php

namespace Tests\Feature\categories;

use App\Jobs\GeneralCronJob;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Http\Middleware\PreventRequestsDuringMaintenance;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

/**
 * Feature tests for the Category CRUD module.
 *
 * Prerequisites (no DB refresh is used):
 *  - At least one user with role 'super_admin' or 'admin' must exist.
 *  - At least one Category record must exist for update tests.
 *
 * Routes under test (resource routes, middleware: auth + role:admin,super_admin,…):
 *  GET    /categories          → categories.index
 *  POST   /categories          → categories.store
 *  GET    /categories/{id}/edit → categories.edit  (returns JSON)
 *  PUT    /categories/{id}     → categories.update
 *  DELETE /categories/{id}     → categories.destroy
 *
 * Note on validation test:
 *  test_category_requires_required_fields() expects the controller to call
 *  $request->validate([...]). Add that guard to CategoriesController::store()
 *  for the assertion to pass (see inline comment in that test).
 */
class CategoryTest extends TestCase
{
    // -------------------------------------------------------------------------
    // Properties
    // -------------------------------------------------------------------------

    protected User $user;
    use DatabaseTransactions;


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

        // The app may be in maintenance mode (storage/framework/down exists).
        // PreventRequestsDuringMaintenance returns HTTP 503 for every request
        // when that file is present — bypass it so tests always reach the routes.
        $this->withoutMiddleware(PreventRequestsDuringMaintenance::class);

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
     * Returns a request builder pre-configured with:
     *  - actingAs() for the privileged user
     *  - a CSRF token written into the session
     *
     * Chain ->get() / ->post() / ->put() / ->delete() on the return value
     * and remember to include ['_token' => $this->csrfToken] in POST/PUT/DELETE data.
     */
    protected function authRequest(): static
    {
        return $this->actingAs($this->user)
            ->withSession(['_token' => $this->csrfToken]);
    }

    /**
     * Returns a base category payload with a valid CSRF token.
     * Override individual keys by passing $overrides.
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

    /**
     *
     * Verify the category listing page loads with the expected view and data.
     */
    public function test_category_index_page_loads(): void
    {
        $response = $this->authRequest()
            ->get(route('categories.index'));

        $response->assertStatus(200);
        $response->assertViewIs('categories.index');

        // The controller always passes these keys to the view
        $response->assertViewHasAll(['categories', 'total_cat', 'learners', 'groups']);
    }

    // =========================================================================
    // I. CPD category Index
    // =========================================================================
    public function test_CPD_category_index_page_loads(): void
    {
        $response = $this->authRequest()
            ->get(route('learner.cpd_categories.index'));

        $response->assertStatus(200);
        $response->assertViewIs('learner.cpd_categories.index');

        // The controller always passes these keys to the view
        $response->assertViewHasAll(['categories', 'total_category_count']);
    }



    // =========================================================================
    // 2. Create page
    // =========================================================================

    /**
     *
     * The create form is rendered as a modal on the index page (no dedicated
     * /categories/create view exists in this application).  We confirm that the
     * index page loads successfully and that both 'learners' and 'groups' — the
     * data required to populate the create form — are present in the view.
     */
    public function test_category_create_page_loads(): void
    {
        $response = $this->authRequest()
            ->get(route('categories.index'));

        $response->assertStatus(200);
        $response->assertViewIs('categories.index');

        // 'learners' and 'groups' populate the dropdowns in the create modal
        $response->assertViewHas('learners');
        $response->assertViewHas('groups');
    }
    // =========================================================================
    // II. CPD category Create page
    // =========================================================================
    public function test_CPD_category_create_page_loads(): void
    {
        $response = $this->authRequest()
            ->get(route('learner.cpd_categories.index'));

        $response->assertStatus(200);
        $response->assertViewIs('learner.cpd_categories.index');

        // 'learners' and 'groups' populate the dropdowns in the create modal
        $response->assertViewHas('learner');
        $response->assertViewHas('total_category_count');
        $response->assertViewHas('categories');
    }



    // =========================================================================
    // 3. Store — happy path
    // =========================================================================

    /**
     *
     * A valid POST to categories.store should create a database record and
     * return a JSON success response.
     */
    public function test_category_can_be_created(): void
    {
        // Prevent GeneralCronJob from actually hitting SendGrid during tests
        Queue::fake();

        // Intercept storeImage() file writes — no real disk access needed
        Storage::fake('public');

        $image   = UploadedFile::fake()->image('category.jpg', 200, 200);
        $payload = $this->categoryPayload(['image' => $image]);

        $response = $this->authRequest()
            ->post(route('categories.store'), $payload);

        // Controller returns JSON for this endpoint
        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'message' => 'Category added successfully',
        ]);

        // The record must exist in the database
        $this->assertDatabaseHas('categories_master', [
            'title'      => $payload['title'],
            'status'     => 1,
            'created_by' => $this->user->id,
        ]);

        if (getemailnotification(15)->email_status == 1) {
            // The notification job must have been queued
            Queue::assertPushed(GeneralCronJob::class);
        } else {
            Queue::assertNotPushed(GeneralCronJob::class);
        }

        // Clean up so re-runs stay idempotent (forceDelete bypasses soft-deletes)
        /* Category::where('title', $payload['title'])->forceDelete(); */
    }

    // =========================================================================
    // III. CPD Store
    // =========================================================================
    public function test_CPD_category_can_be_created(): void
    {
        // Prevent GeneralCronJob from actually hitting SendGrid during tests
        Queue::fake();

        // Intercept storeImage() file writes — no real disk access needed
        Storage::fake('public');

         $image   = UploadedFile::fake()->image('category.jpg', 200, 200);
        $payload = $this->categoryPayload(['image' => $image, 'type' => 1]);

        $response = $this->authRequest()
            ->post(route('cpd_categories.store'), $payload);

        // Controller returns JSON for this endpoint
        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'message' => 'Category added successfully',
        ]);

        // The record must exist in the database
        $this->assertDatabaseHas('categories_master', [
            'title'      => $payload['title'],
            'status'     => 1,
            'type'       => 1,
            'created_by' => $this->user->id,
        ]);

        if (getemailnotification(15)->email_status == 1) {
            // The notification job must have been queued
            Queue::assertPushed(GeneralCronJob::class);
        } else {
            Queue::assertNotPushed(GeneralCronJob::class);
        }

        // Clean up so re-runs stay idempotent (forceDelete bypasses soft-deletes)
        /* Category::where('title', $payload['title'])->forceDelete(); */
    }


    // =========================================================================
    // 4. Store — validation
    // =========================================================================

    /**
     *
     * Submitting the store form without required fields must produce session
     * validation errors for 'title', 'status', and 'image'.
     *
     * ⚠️  PREREQUISITE — add validation to CategoriesController::store():
     *
     *     $request->validate([
     *         'title'  => 'required|string|max:255',
     *         'status' => 'required',
     *         'image'  => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
     *     ]);
     *
     * Without that guard the controller will attempt a database insert and this
     * assertion will fail.  For AJAX callers that send Accept: application/json,
     * swap assertSessionHasErrors() for:
     *     $response->assertStatus(422);
     *     $response->assertJsonValidationErrors(['title', 'status', 'image']);
     */
    public function test_category_requires_required_fields(): void
    {
        $response = $this->authRequest()
            ->post(route('categories.store'), [
                '_token' => $this->csrfToken,
                // 'title', 'status', and 'image' intentionally omitted
            ]);

        // Laravel redirects back and flashes errors to the session on validation failure
        $response->assertSessionHasErrors(['title', 'status', 'image']);
    }

     public function test_CPD_category_requires_required_fields(): void
    {
        $response = $this->authRequest()
            ->post(route('cpd_categories.store'), [
                '_token' => $this->csrfToken,
                // 'title', 'status', and 'image' intentionally omitted
            ]);

        // Laravel redirects back and flashes errors to the session on validation failure
        $response->assertSessionHasErrors(['title', 'status', 'image']);
    }

    // =========================================================================
    // 5. Update
    // =========================================================================

    /**
     *
     * A valid PUT to categories.update should modify the existing record and
     * return a JSON success response.
     */
    public function test_category_can_be_updated(): void
    {
        Queue::fake();
        Storage::fake('public');

        $category = Category::first();

        $this->assertNotNull(
            $category,
            'No category found. Please seed categories (e.g. php artisan db:seed) before running tests.'
        );

        // Save the original title so we can restore it after the test
        $originalTitle = $category->title;
        $updatedTitle  = 'Updated Category ' . Str::random(6);

        $response = $this->authRequest()
            ->put(
                route('categories.update', $category->id),
                $this->categoryPayload([
                    'title'  => $updatedTitle,
                    'status' => $category->status,
                    // no image → update skips the file-replace branch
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

        // Restore the original title so subsequent test runs find the same state
        $category->update(['title' => $originalTitle]);
    }

    // =========================================================================
    // 5. CPD Update
    // =========================================================================

    public function test_CPD_category_can_be_updated(): void
    {
        Queue::fake();
        Storage::fake('public');

        $category = Category::first();

        $this->assertNotNull(
            $category,
            'No category found. Please seed categories (e.g. php artisan db:seed) before running tests.'
        );

        // Save the original title so we can restore it after the test
        $originalTitle = $category->title;
        $updatedTitle  = 'Updated Category ' . Str::random(6);

        $response = $this->authRequest()
            ->put(
                route('cpd_categories.update', $category->id),
                $this->categoryPayload([
                    'title'  => $updatedTitle,
                    'status' => $category->status,
                    'type'   => 1,
                    // no image → update skips the file-replace branch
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
            'type'  => 1,
        ]);

        // Restore the original title so subsequent test runs find the same state
        $category->update(['title' => $originalTitle]);
    }



    // =========================================================================
    // 6. Destroy
    // =========================================================================

    /**
     *
     * A DELETE request to categories.destroy should remove the record from the
     * database and redirect to the index with a success flash message.
     */
    public function test_category_can_be_deleted(): void
    {
        Storage::fake('public');

        // Create a throw-away category for this test alone — no DB refresh needed
        $category = Category::create([
            'title'       => 'Delete Test ' . Str::random(6),
            'description' => 'Temporary record created exclusively for the deletion test.',
            // Empty string is falsy in PHP → the controller's `if ($category->image)` branch
            // is skipped, so unlinkFile() is never called on a non-existent file.
            'image'       => '',
            'status'      => 1,
            'created_by'  => $this->user->id,
        ]);

        $this->assertDatabaseHas('categories_master', ['id' => $category->id]);

        $response = $this->authRequest()
            ->delete(route('categories.destroy', $category), [
                '_token' => $this->csrfToken,
            ]);

        // Controller uses redirect()->route('categories.index')->with('success', …)
        $response->assertRedirect(route('categories.index'));
        $response->assertSessionHas('success');

        // Record must be gone from the database
        $this->assertDatabaseMissing('categories_master', ['id' => $category->id]);
    }

    // =========================================================================
    // 6. CPD Destroy
    // =========================================================================

    public function test_CPD_category_can_be_deleted(): void
    {
        Storage::fake('public');

        // Create a throw-away category for this test alone — no DB refresh needed
        $category = Category::create([
            'title'       => 'Delete Test ' . Str::random(6),
            'description' => 'Temporary record created exclusively for the deletion test.',
            // Empty string is falsy in PHP → the controller's `if ($category->image)` branch
            // is skipped, so unlinkFile() is never called on a non-existent file.
            'image'       => '',
            'status'      => 1,
            'created_by'  => $this->user->id,
            'type'        => 1,
        ]);

        $this->assertDatabaseHas('categories_master', ['id' => $category->id]);

        $response = $this->authRequest()
            ->delete(route('cpd_categories.destroy', $category), [
                '_token' => $this->csrfToken,
            ]);

        // Controller uses redirect()->route('categories.index')->with('success', …)
        $response->assertRedirect(route('cpd_categories.index'));
        $response->assertSessionHas('success');

        // Record must be gone from the database
        $this->assertDatabaseMissing('categories_master', ['id' => $category->id]);
    }
}
