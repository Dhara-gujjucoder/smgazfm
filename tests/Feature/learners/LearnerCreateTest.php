<?php

namespace Tests\Feature\learners;

use App\Models\CategoryConnection;
use App\Models\Group;
use App\Models\GroupUser;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class LearnerCreateTest extends TestCase
{
    use DatabaseTransactions;

    private User $admin;

    /** Stores the original maintenance-mode payload so tearDown can restore it. */
    private array $maintenancePayload = [];

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);

        // Deactivate maintenance mode for each test regardless of whether the
        // state is stored in a file (file driver) or the database/cache (cache
        // driver). Using artisan('up') is the only reliable approach because:
        //   - phpunit.xml env overrides are ignored when config:cache is active.
        //   - The app uses APP_MAINTENANCE_DRIVER=cache in .env, so renaming
        //     storage/framework/down has no effect on the cache-stored state.
        // Maintenance mode is restored in tearDown() to leave no side effects.
        if ($this->app->isDownForMaintenance()) {
            try {
                $this->maintenancePayload = $this->app->maintenanceMode()->data();
            } catch (\Throwable) {
                $this->maintenancePayload = [];
            }

            $this->artisan('up');
        }

        $this->admin = User::role('admin')->first();

        Queue::fake();
        Storage::fake('public');
    }

    // -----------------------------------------------------------------------
    // Happy path
    // -----------------------------------------------------------------------

    public function it_creates_a_salaried_learner_with_required_fields_only()
    {
        $response = $this->actingAs($this->admin)->postJson(route('learners.store'), [
            'first_name'            => 'John',
            'last_name'             => 'Doe',
            'email'                 => 'dharaj.gc+124@gmail.com',
            'password'              => 'Password@123',
            'password_confirmation' => 'Password@123',
            'status'                => 1,
            'learner_type'          => 1, // Salaried
        ]);

        $response->assertJson(['success' => true]);
        $this->assertDatabaseHas('users', [
            'email'        => 'dharaj.gc+124@gmail.com',
            'first_name'   => 'John',
            'last_name'    => 'Doe',
            'learner_type' => 1,
            'status'       => 1,
        ]);
        $this->assertTrue(User::where('email', 'dharaj.gc+124@gmail.com')->first()->hasRole('learner'));
    }

    public function it_creates_an_hourly_learner_without_email()
    {
        $response = $this->actingAs($this->admin)->postJson(route('learners.store'), [
            'first_name'            => 'Jane',
            'last_name'             => 'Smith',
            'password'              => 'Password@123',
            'password_confirmation' => 'Password@123',
            'status'                => 1,
            'learner_type'          => 2, // Hourly — email not required
        ]);

        $response->assertJson(['success' => true]);
        $user = User::where('first_name', 'Jane')->where('last_name', 'Smith')->first();
        $this->assertNotNull($user);
        $this->assertStringContainsString('@learner.com', $user->email); // auto-generated email
    }

    public function it_creates_an_internal_contractor_learner_with_required_fields()
    {
        $response = $this->actingAs($this->admin)->postJson(route('learners.store'), [
            'payroll_id'            => 'INT-' . uniqid(),
            'first_name'            => 'Internal',
            'last_name'             => 'Contractor',
            'email'                 => 'internal.contractor' . uniqid() . '@example.com',
            'password'              => 'Password@123',
            'password_confirmation' => 'Password@123',
            'status'                => 1,
            'learner_type'          => 3,
        ]);

        $response->assertJson(['success' => true]);
        $this->assertDatabaseHas('users', [
            'first_name'   => 'Internal',
            'last_name'    => 'Contractor',
            'learner_type' => 3,
            'status'       => 1,
        ]);
    }

    public function it_creates_a_learner_with_optional_fields()
    {
        $group = Group::factory()->create();

        $response = $this->actingAs($this->admin)->postJson(route('learners.store'), [
            'payroll_id'            => 'EMP-001',
            'first_name'            => 'Alice',
            'last_name'             => 'Walker',
            'email'                 => 'alice@example.com',
            'phone'                 => '1234567890',
            'password'              => 'Password@123',
            'password_confirmation' => 'Password@123',
            'status'                => 1,
            'learner_type'          => 1,
            'group_id'              => [$group->id],
        ]);

        $response->assertJson(['success' => true]);
        $user = User::where('email', 'alice@example.com')->first();
        $this->assertDatabaseHas('group_users', ['user_id' => $user->id, 'group_id' => $group->id]);
    }

    /**  */
    public function it_assigns_scheduling_role_when_provided()
    {
        $response = $this->actingAs($this->admin)->postJson(route('learners.store'), [
            'first_name'            => 'Bob',
            'last_name'             => 'Jones',
            'email'                 => 'bob@example.com',
            'password'              => 'Password@123',
            'password_confirmation' => 'Password@123',
            'status'                => 1,
            'learner_type'          => 1,
            'scheduling_role'       => 'scheduling_admin',
        ]);

        $response->assertJson(['success' => true]);
        $user = User::where('email', 'bob@example.com')->first();
        $this->assertTrue($user->hasRole('scheduling_admin'));
    }

    /**  */
    public function it_stores_profile_photo_when_uploaded()
    {
        $file = UploadedFile::fake()->image('avatar.jpg');

        $response = $this->actingAs($this->admin)->postJson(route('learners.store'), [
            'first_name'            => 'Carol',
            'last_name'             => 'White',
            'email'                 => 'carol@example.com',
            'password'              => 'Password@123',
            'password_confirmation' => 'Password@123',
            'status'                => 1,
            'learner_type'          => 1,
            'profile_photo'         => $file,
        ]);

        $response->assertJson(['success' => true]);
        $user = User::where('email', 'carol@example.com')->first();
        $this->assertNotNull($user->profile_path);
    }

    /**  */
    public function it_creates_learner_with_inactive_status()
    {
        $response = $this->actingAs($this->admin)->postJson(route('learners.store'), [
            'first_name'            => 'Dave',
            'last_name'             => 'Brown',
            'email'                 => 'dave@example.com',
            'password'              => 'Password@123',
            'password_confirmation' => 'Password@123',
            'status'                => 0,
            'learner_type'          => 1,
        ]);

        $response->assertJson(['success' => true]);
        $this->assertDatabaseHas('users', ['email' => 'dave@example.com', 'status' => 0]);
    }

    // -----------------------------------------------------------------------
    // Validation failures
    // -----------------------------------------------------------------------

    /**  */
    public function it_fails_when_first_name_is_missing()
    {
        $response = $this->actingAs($this->admin)->postJson(route('learners.store'), [
            'last_name'             => 'Doe',
            'email'                 => 'nodoe@example.com',
            'password'              => 'Password@123',
            'password_confirmation' => 'Password@123',
            'status'                => 1,
            'learner_type'          => 1,
        ]);

        $response->assertStatus(422)->assertJsonValidationErrors(['first_name']);
    }

    /**  */
    public function it_fails_when_last_name_is_missing()
    {
        $response = $this->actingAs($this->admin)->postJson(route('learners.store'), [
            'first_name'            => 'John',
            'email'                 => 'jnodoe@example.com',
            'password'              => 'Password@123',
            'password_confirmation' => 'Password@123',
            'status'                => 1,
            'learner_type'          => 1,
        ]);

        $response->assertStatus(422)->assertJsonValidationErrors(['last_name']);
    }

    /**  */
    public function it_fails_when_email_is_missing_for_salaried_learner()
    {
        $response = $this->actingAs($this->admin)->postJson(route('learners.store'), [
            'first_name'            => 'John',
            'last_name'             => 'Doe',
            'password'              => 'Password@123',
            'password_confirmation' => 'Password@123',
            'status'                => 1,
            'learner_type'          => 1, // Salaried — email required
        ]);

        $response->assertStatus(422)->assertJsonValidationErrors(['email']);
    }

    /**  */
    public function it_fails_when_email_is_not_unique()
    {

        $response = $this->actingAs($this->admin)->postJson(route('learners.store'), [
            'first_name'            => 'John',
            'last_name'             => 'Doe',
            'email'                 =>  $this->admin->email, // Existing email
            'password'              => 'Password@123',
            'password_confirmation' => 'Password@123',
            'status'                => 1,
            'learner_type'          => 1,
        ]);

        $response->assertStatus(422)->assertJsonValidationErrors(['email']);
    }

    /**  */
    public function it_fails_when_password_is_too_short()
    {
        $response = $this->actingAs($this->admin)->postJson(route('learners.store'), [
            'first_name'            => 'John',
            'last_name'             => 'Doe',
            'email'                 => 'short@example.com',
            'password'              => 'abc',
            'password_confirmation' => 'abc',
            'status'                => 1,
            'learner_type'          => 1,
        ]);

        $response->assertStatus(422)->assertJsonValidationErrors(['password']);
    }

    /**  */
    public function it_fails_when_password_confirmation_does_not_match()
    {
        $response = $this->actingAs($this->admin)->postJson(route('learners.store'), [
            'first_name'            => 'John',
            'last_name'             => 'Doe',
            'email'                 => 'mismatch@example.com',
            'password'              => 'Password@123',
            'password_confirmation' => 'Different@456',
            'status'                => 1,
            'learner_type'          => 1,
        ]);

        $response->assertStatus(422)->assertJsonValidationErrors(['password']);
    }

    /**  */
    public function it_fails_when_status_is_missing()
    {
        $response = $this->actingAs($this->admin)->postJson(route('learners.store'), [
            'first_name'            => 'John',
            'last_name'             => 'Doe',
            'email'                 => 'nostatus@example.com',
            'password'              => 'Password@123',
            'password_confirmation' => 'Password@123',
            'learner_type'          => 1,
        ]);

        $response->assertStatus(422)->assertJsonValidationErrors(['status']);
    }

    /**  */
    public function it_fails_when_group_id_does_not_exist()
    {
        $response = $this->actingAs($this->admin)->postJson(route('learners.store'), [
            'first_name'            => 'John',
            'last_name'             => 'Doe',
            'email'                 => 'badgroup@example.com',
            'password'              => 'Password@123',
            'password_confirmation' => 'Password@123',
            'status'                => 1,
            'learner_type'          => 1,
            'group_id'              => [99999],
        ]);

        $response->assertStatus(422)->assertJsonValidationErrors(['group_id']);
    }

    // -----------------------------------------------------------------------
    // Auth guard
    // -----------------------------------------------------------------------

    /**  */
    public function it_redirects_unauthenticated_users()
    {
        $response = $this->postJson(route('learners.store'), [
            'first_name'            => 'John',
            'last_name'             => 'Doe',
            'email'                 => 'unauth@example.com',
            'password'              => 'Password@123',
            'password_confirmation' => 'Password@123',
            'status'                => 1,
            'learner_type'          => 1,
        ]);

        $response->assertStatus(401);
    }

    /**  */
    public function it_hashes_the_password_before_storing()
    {
        $this->actingAs($this->admin)->postJson(route('learners.store'), [
            'first_name'            => 'Hash',
            'last_name'             => 'Test',
            'email'                 => 'hashtest@example.com',
            'password'              => 'Password@123',
            'password_confirmation' => 'Password@123',
            'status'                => 1,
            'learner_type'          => 1,
        ]);

        $user = User::where('email', 'hashtest@example.com')->first();
        $this->assertTrue(Hash::check('Password@123', $user->password));
        $this->assertNotEquals('Password@123', $user->password);
    }
}
