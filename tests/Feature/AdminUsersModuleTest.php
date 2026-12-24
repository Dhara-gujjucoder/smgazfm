<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Group;
use App\Models\TrainingLocation;
use App\Models\User;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Str;
use Tests\TestCase;

/**
 * Feature tests for the Admin Users module (UserController).
 *
 * Source files:
 *   app/Http/Controllers/UserController.php
 *   routes/web.php  (Route::resource('admin/users', ...), plus named extras)
 *
 * Key facts:
 *   - index()     : requires super_admin role; non-super_admin redirected to admin.dashboard
 *   - store()     : POST /users-store   → JSON {success, message}
 *   - edit()      : GET  /admin/users/{id}/edit → JSON user object
 *   - update()    : PUT  /admin/users/{id}      → JSON {success, message}
 *   - destroy()   : DELETE /admin/users/{id}    → redirect /admin/users
 *   - deactive()  : POST /admin/deactive/{id}   → JSON {success, msg}
 *   - isDeletable : POST /admin/is-deletable/{id} → JSON {is_deletable, message}
 */
class AdminUsersModuleTest extends TestCase
{
    use DatabaseTransactions;

    // ---------------------------------------------------------------------------
    // Properties
    // ---------------------------------------------------------------------------

    /** Stores the original maintenance-mode payload so tearDown can restore it. */
    private array $maintenancePayload = [];

    /** Authenticated super_admin user used as the acting user for most tests. */
    private User $superAdmin;

    /** Target admin user that tests operate on (edit, update, delete, etc.). */
    private User $targetAdmin;

    // ---------------------------------------------------------------------------
    // Bootstrap
    // ---------------------------------------------------------------------------

    protected function setUp(): void
    {
        parent::setUp();

        // Disable CSRF checks — POST/PUT/DELETE requests in tests don't carry tokens.
        $this->withoutMiddleware(ValidateCsrfToken::class);

        // Deactivate maintenance mode for each test (works for both file and cache
        // drivers regardless of config cache state).
        if ($this->app->isDownForMaintenance()) {
            try {
                $this->maintenancePayload = $this->app->maintenanceMode()->data();
            } catch (\Throwable) {
                $this->maintenancePayload = [];
            }
            $this->artisan('up');
        }

        // Prevent any queued jobs (welcome emails, credential emails) from running.
        Queue::fake();

        // Build the two reusable users once per test (rolled back by DatabaseTransactions).
        $this->superAdmin  = $this->createUser('super_admin');
        $this->targetAdmin = $this->createUser('admin');
    }

    protected function tearDown(): void
    {
        if (!empty($this->maintenancePayload)) {
            $args = array_filter([
                '--secret' => $this->maintenancePayload['secret'] ?? null,
            ]);
            $this->artisan('down', $args);
            $this->maintenancePayload = [];
        }

        parent::tearDown();
    }

    // ---------------------------------------------------------------------------
    // Helpers
    // ---------------------------------------------------------------------------

    /**
     * Factory-create an active, verified user and assign exactly one Spatie role.
     * syncRoles() replaces any stale roles from earlier test runs.
     */
    private function createUser(string $role, array $overrides = []): User
    {
        /** @var User $user */
        $user = User::factory()->create(array_merge([
            'status'            => 1,
            'created_by'        => 1,
            'email_verified_at' => now(),
            'password'          => Hash::make('password'),
        ], $overrides));

        $user->syncRoles([$role]);

        return $user;
    }

    /**
     * Build a valid payload for the store/update endpoints.
     */
    private function validUserPayload(array $overrides = []): array
    {
        $groupId = Group::query()->value('id');
        if (! $groupId) {
            $groupId = Group::create([
                'name' => 'Admin Test Group',
                'status' => 1,
                'created_by' => 1,
            ])->id;
        }

        $siteId = TrainingLocation::query()->where('is_primary', 1)->value('id');
        if (! $siteId) {
            $siteId = TrainingLocation::create([
                'title' => 'Admin Test Site',
                'status' => 1,
                'is_primary' => 1,
                'created_by' => 1,
            ])->id;
        }

        $departmentId = Department::query()->where('primary_location_id', $siteId)->value('id');
        if (! $departmentId) {
            $departmentId = Department::create([
                'title' => 'Admin Test Department',
                'status' => 1,
                'primary_location_id' => $siteId,
                'created_by' => 1,
            ])->id;
        }

        return array_merge([
            'first_name'            => 'Test',
            'last_name'             => 'User',
            'email'                 => 'testuser_' . Str::random(6) . '@example.com',
            'phone'                 => '555-1234',
            'password'              => 'secret123',
            'password_confirmation' => 'secret123',
            'role'                  => 'admin',
            'status'                => 1,
            'groups'                => [$groupId],
            'primary_location_id'   => [$siteId],
            'dept_id'               => [$departmentId],
        ], $overrides);
    }

    // ---------------------------------------------------------------------------
    // 1. Authentication & Authorization
    // ---------------------------------------------------------------------------

    /**
     * An unauthenticated visitor must be redirected to the login page
     * when attempting to access the admin users list.
     */
    public function test_unauthenticated_user_is_redirected_to_login(): void
    {
        $response = $this->get('/admin/users');

        $response->assertRedirect(route('login'));
    }

    /**
     * A user without the super_admin role is redirected to the admin dashboard
     * because index() explicitly checks hasRole('super_admin').
     */
    public function test_non_super_admin_is_redirected_to_dashboard_on_users_list(): void
    {
        $response = $this->actingAs($this->targetAdmin) // admin role, not super_admin
                         ->get('/admin/users');

        $response->assertRedirect(route('admin.dashboard'));
    }

    /**
     * A super_admin can successfully reach the users list page.
     */
    public function test_super_admin_can_access_users_list_page(): void
    {
        $response = $this->actingAs($this->superAdmin)
                         ->get('/admin/users');

        $response->assertStatus(200);
    }

    // ---------------------------------------------------------------------------
    // 2. Index — View & DataTable AJAX
    // ---------------------------------------------------------------------------

    /**
     * A regular (non-AJAX) GET request returns the admin.index Blade view.
     */
    public function test_users_index_returns_html_view_for_normal_request(): void
    {
        $response = $this->actingAs($this->superAdmin)
                         ->get('/admin/users');

        $response->assertStatus(200);
        $response->assertViewIs('admin.index');
    }

    /**
     * An AJAX request to the index triggers the DataTables JSON response.
     * The response must contain the standard DataTables keys.
     */
    public function test_users_index_returns_datatable_json_for_ajax_request(): void
    {
        $response = $this->actingAs($this->superAdmin)
                         ->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
                         ->get('/admin/users');

        $response->assertStatus(200);
        $response->assertJsonStructure(['data', 'recordsTotal', 'recordsFiltered']);
    }

    /**
     * The DataTable JSON must NOT include learner-role users — they belong to
     * a different module (LearnerController). index() uses whereDoesntHave roles=learner.
     */
    public function test_users_index_excludes_learner_role_users_from_datatable(): void
    {
        $learner = $this->createUser('learner');

        $response = $this->actingAs($this->superAdmin)
                         ->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
                         ->get('/admin/users');

        $ids = collect($response->json('data'))->pluck('id')->toArray();
        $this->assertNotContains($learner->id, $ids);
    }

    // ---------------------------------------------------------------------------
    // 3. Create Form
    // ---------------------------------------------------------------------------

    /**
     * A super_admin can open the create-admin form.
     */
    public function test_super_admin_can_access_create_admin_form(): void
    {
        $response = $this->actingAs($this->superAdmin)
                         ->get('/admin/users/create');

        $response->assertStatus(200);
        $response->assertViewIs('admin.create');
    }

    // ---------------------------------------------------------------------------
    // 4. Store — Create User
    // ---------------------------------------------------------------------------

    /**
     * A super_admin can create a new admin user with valid data.
     * The controller returns a JSON success response.
     */
    public function test_super_admin_can_create_new_admin_user_successfully(): void
    {
        $response = $this->actingAs($this->superAdmin)
                         ->withHeaders(['Accept' => 'application/json'])
                         ->post(route('users.store'), $this->validUserPayload());

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'message' => 'Admin added successfully',
        ]);
    }

    /**
     * After a successful store the new user must exist in the database.
     */
    public function test_store_persists_new_user_to_database(): void
    {
        $email = 'persist_test_' . Str::random(6) . '@example.com';

        $this->actingAs($this->superAdmin)
             ->withHeaders(['Accept' => 'application/json'])
             ->post(route('users.store'), $this->validUserPayload([
                 'first_name' => 'Persisted',
                 'email'      => $email,
             ]));

        $this->assertDatabaseHas('users', [
            'email'      => $email,
            'first_name' => 'Persisted',
        ]);
    }

    /**
     * Store must reject a request with missing first_name.
     */
    public function test_store_fails_with_missing_first_name(): void
    {
        $response = $this->actingAs($this->superAdmin)
                         ->withHeaders(['Accept' => 'application/json'])
                         ->post(route('users.store'), $this->validUserPayload([
                             'first_name' => '',
                         ]));

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['first_name']);
    }

    /**
     * Store must reject a malformed email address.
     */
    public function test_store_fails_with_invalid_email_format(): void
    {
        $response = $this->actingAs($this->superAdmin)
                         ->withHeaders(['Accept' => 'application/json'])
                         ->post(route('users.store'), $this->validUserPayload([
                             'email' => 'not-an-email',
                         ]));

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['email']);
    }

    /**
     * Store must reject an email that already belongs to another user.
     */
    public function test_store_fails_with_duplicate_email(): void
    {
        $response = $this->actingAs($this->superAdmin)
                         ->withHeaders(['Accept' => 'application/json'])
                         ->post(route('users.store'), $this->validUserPayload([
                             'email' => $this->targetAdmin->email, // already taken
                         ]));

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['email']);
    }

    /**
     * Store must reject a password shorter than 6 characters.
     */
    public function test_store_fails_when_password_is_too_short(): void
    {
        $response = $this->actingAs($this->superAdmin)
                         ->withHeaders(['Accept' => 'application/json'])
                         ->post(route('users.store'), $this->validUserPayload([
                             'password'              => 'abc',
                             'password_confirmation' => 'abc',
                         ]));

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['password']);
    }

    /**
     * Store must reject an admin created without at least one group.
     */
    public function test_store_fails_without_groups(): void
    {
        $payload = $this->validUserPayload();
        unset($payload['groups']);

        $response = $this->actingAs($this->superAdmin)
                         ->withHeaders(['Accept' => 'application/json'])
                         ->post(route('users.store'), $payload);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['groups']);
    }

    /**
     * Store must reject passwords that do not match the confirmation field.
     */
    public function test_store_fails_when_passwords_do_not_match(): void
    {
        $response = $this->actingAs($this->superAdmin)
                         ->withHeaders(['Accept' => 'application/json'])
                         ->post(route('users.store'), $this->validUserPayload([
                             'password'              => 'secret123',
                             'password_confirmation' => 'different99',
                         ]));

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['password']);
    }

    // ---------------------------------------------------------------------------
    // 5. Edit — Get User JSON
    // ---------------------------------------------------------------------------

    /**
     * The edit endpoint returns the user object as JSON, including
     * the roles and group_managers relationships.
     */
    public function test_super_admin_can_fetch_user_edit_data_as_json(): void
    {
        $response = $this->actingAs($this->superAdmin)
                         ->withHeaders(['Accept' => 'application/json'])
                         ->get('/admin/users/' . $this->targetAdmin->id . '/edit');

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'id',
            'name',
            'email',
            'first_name',
            'last_name',
            'roles',
            'group_managers',
        ]);
    }

    /**
     * Requesting edit data for a non-existent user ID must return 404.
     */
    public function test_edit_returns_404_for_nonexistent_user(): void
    {
        $response = $this->actingAs($this->superAdmin)
                         ->withHeaders(['Accept' => 'application/json'])
                         ->get('/admin/users/999999999/edit');

        $response->assertStatus(404);
    }

    // ---------------------------------------------------------------------------
    // 6. Update
    // ---------------------------------------------------------------------------

    /**
     * A super_admin can update an admin user with valid data.
     */
    public function test_super_admin_can_update_admin_user_successfully(): void
    {
        $response = $this->actingAs($this->superAdmin)
                         ->withHeaders(['Accept' => 'application/json'])
                         ->put('/admin/users/' . $this->targetAdmin->id, $this->validUserPayload([
                             'email' => $this->targetAdmin->email, // same email is allowed
                         ]));

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'message' => 'Admin updated successfully',
        ]);
    }

    /**
     * Changes made via update() must be persisted in the database.
     */
    public function test_update_persists_changes_to_database(): void
    {
        $this->actingAs($this->superAdmin)
             ->withHeaders(['Accept' => 'application/json'])
             ->put('/admin/users/' . $this->targetAdmin->id, $this->validUserPayload([
                 'first_name' => 'UpdatedFirst',
                 'last_name'  => 'UpdatedLast',
                 'email'      => $this->targetAdmin->email,
             ]));

        $this->assertDatabaseHas('users', [
            'id'         => $this->targetAdmin->id,
            'first_name' => 'UpdatedFirst',
            'last_name'  => 'UpdatedLast',
        ]);
    }

    /**
     * Update must reject a request where a required field is missing.
     */
    public function test_update_fails_with_missing_required_fields(): void
    {
        $response = $this->actingAs($this->superAdmin)
                         ->withHeaders(['Accept' => 'application/json'])
                         ->put('/admin/users/' . $this->targetAdmin->id, $this->validUserPayload([
                             'first_name' => '', // required
                         ]));

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['first_name']);
    }

    /**
     * Update must allow the user to keep their own email (unique exception for same user).
     */
    public function test_update_allows_user_to_keep_their_own_email(): void
    {
        $response = $this->actingAs($this->superAdmin)
                         ->withHeaders(['Accept' => 'application/json'])
                         ->put('/admin/users/' . $this->targetAdmin->id, $this->validUserPayload([
                             'email' => $this->targetAdmin->email, // same email — should pass unique check
                         ]));

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);
    }

    // ---------------------------------------------------------------------------
    // 7. Destroy
    // ---------------------------------------------------------------------------

    /**
     * A super_admin can delete an admin user. The controller force-deletes
     * and then redirects back to the users list with a success flash message.
     */
    public function test_super_admin_can_delete_admin_user(): void
    {
        $userToDelete = $this->createUser('admin');

        $response = $this->actingAs($this->superAdmin)
                         ->delete('/admin/users/' . $userToDelete->id);

        $response->assertRedirect('/admin/users');
        $response->assertSessionHas('success', 'Admin deleted successfully.');
    }

    /**
     * After destroy(), the user row must no longer exist in the database
     * (forceDelete() bypasses soft deletes entirely).
     */
    public function test_destroy_permanently_removes_user_from_database(): void
    {
        $userToDelete = $this->createUser('admin');
        $deletedId    = $userToDelete->id;

        $this->actingAs($this->superAdmin)
             ->delete('/admin/users/' . $deletedId);

        $this->assertDatabaseMissing('users', ['id' => $deletedId]);
    }

    /**
     * Deleting one user must not affect any other users in the database.
     */
    public function test_destroy_does_not_remove_other_users(): void
    {
        $userToDelete = $this->createUser('admin');

        $this->actingAs($this->superAdmin)
             ->delete('/admin/users/' . $userToDelete->id);

        $this->assertDatabaseHas('users', ['id' => $this->superAdmin->id]);
        $this->assertDatabaseHas('users', ['id' => $this->targetAdmin->id]);
    }

    // ---------------------------------------------------------------------------
    // 8. isDeletable
    // ---------------------------------------------------------------------------

    /**
     * isDeletable() must always return a JSON object with the two required keys.
     */
    public function test_is_deletable_returns_correct_json_structure(): void
    {
        $response = $this->actingAs($this->superAdmin)
                         ->post(route('admin.isdeletable', $this->targetAdmin->id));

        $response->assertStatus(200);
        $response->assertJsonStructure(['is_deletable', 'message']);
    }

    /**
     * A freshly created admin user with no SCORM sessions or enrollments
     * must be considered deletable.
     */
    public function test_is_deletable_returns_true_for_user_with_no_activity(): void
    {
        $cleanUser = $this->createUser('admin');

        $response = $this->actingAs($this->superAdmin)
                         ->post(route('admin.isdeletable', $cleanUser->id));

        $response->assertStatus(200);
        $response->assertJson(['is_deletable' => true]);
    }

    // ---------------------------------------------------------------------------
    // 9. Deactivate
    // ---------------------------------------------------------------------------

    /**
     * A super_admin can deactivate an admin user via the deactive endpoint.
     */
    public function test_super_admin_can_deactivate_admin_user(): void
    {
        $response = $this->actingAs($this->superAdmin)
                         ->post(route('admin.deactive', $this->targetAdmin->id));

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'msg'     => 'Admin Status Deactivated',
        ]);
    }

    /**
     * After deactivation the user's status column must be set to 0 in the DB.
     */
    public function test_deactivated_user_has_status_zero_in_database(): void
    {
        $this->actingAs($this->superAdmin)
             ->post(route('admin.deactive', $this->targetAdmin->id));

        $this->assertDatabaseHas('users', [
            'id'     => $this->targetAdmin->id,
            'status' => 0,
        ]);
    }

    /**
     * Attempting to deactivate a non-existent user ID must return a 404 JSON response.
     */
    public function test_deactivate_returns_404_for_nonexistent_user(): void
    {
        $response = $this->actingAs($this->superAdmin)
                         ->withHeaders(['Accept' => 'application/json'])
                         ->post(route('admin.deactive', 999999999));

        $response->assertStatus(404);
        $response->assertJson(['success' => false]);
    }

    // ---------------------------------------------------------------------------
    // 10. Utility Endpoints
    // ---------------------------------------------------------------------------

    /**
     * checkPayrollId() must return JSON `true` when the payroll ID is not yet used.
     */
    public function test_check_payroll_id_returns_true_for_available_payroll_id(): void
    {
        $response = $this->actingAs($this->superAdmin)
                         ->post(route('check-payroll_id'), [
                             'payroll_id' => Str::random(8),
                         ]);

        $response->assertStatus(200);
        $this->assertEquals('true', $response->getContent());
    }

    /**--
     * checkPayrollId() must return JSON `false` when the payroll ID already exists.
     */
    public function test_check_payroll_id_returns_false_for_existing_payroll_id(): void
    {
        // Assign a payroll ID to the target admin so we can check against it.
        $this->targetAdmin->update(['payroll_id' => 'PAY-DUPLICATE-001']);

        $response = $this->actingAs($this->superAdmin)
                         ->post(route('check-payroll_id'), [
                             'payroll_id' => 'PAY-DUPLICATE-001',
                         ]);

        $response->assertStatus(200);
        $this->assertEquals('false', $response->getContent());
    }

    /**
     * checkoldpassword() must return JSON `false` when the supplied password
     * matches the user's stored hash (the boolean semantics: false = "no mismatch").
     */
    public function test_check_old_password_returns_false_when_password_is_correct(): void
    {
        $response = $this->actingAs($this->superAdmin)
                         ->post(route('check-old-password'), [
                             'user_id'  => $this->targetAdmin->id,
                             'password' => 'password', // matches Hash::make('password') in factory
                         ]);
        
        $response->assertStatus(200);
        $this->assertEquals('false', $response->getContent());
    }

    /**
     * checkoldpassword() must return JSON `true` when the supplied password
     * does NOT match the user's stored hash.
     */
    public function test_check_old_password_returns_true_when_password_is_wrong(): void
    {
        $response = $this->actingAs($this->superAdmin)
                         ->post(route('check-old-password'), [
                             'user_id'  => $this->targetAdmin->id,
                             'password' => 'wrong-password',
                         ]);

        $response->assertStatus(200);
        $this->assertEquals('true', $response->getContent());
    }
}
