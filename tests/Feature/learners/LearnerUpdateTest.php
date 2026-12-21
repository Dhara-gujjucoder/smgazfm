<?php

namespace Tests\Feature\learners;

use App\Models\Group;
use App\Models\GroupUser;
use App\Models\User;
use App\Models\UserDeactiveHistory;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LearnerUpdateTest extends TestCase
{
    use DatabaseTransactions;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);

        // Deactivate maintenance mode for each test (same approach as LearnerCreateTest)
        if ($this->app->isDownForMaintenance()) {
            try {
                $this->app->maintenanceMode()->data();
            } catch (\Throwable) {
            }
            $this->artisan('up');
        }

        $this->admin = User::role('admin')->first();

        Queue::fake();
        Storage::fake('public');
    }

    // -----------------------------------------------------------------------
    // Helper: create a learner for update tests
    // -----------------------------------------------------------------------

    private function makeLearner(array $overrides = []): User
    {
        $learner = User::factory()->create(array_merge([
            'first_name'   => 'Original',
            'last_name'    => 'Learner',
            'email'        => 'original.learner' . uniqid() . '@example.com',
            'password'     => Hash::make('OldPassword@1'),
            'status'       => 1,
            'learner_type' => 1,
            'created_by'   => $this->admin->id,
        ], $overrides));

        $learner->assignRole('learner');

        return $learner;
    }

    private function basePayload(User $learner, array $overrides = []): array
    {
        return array_merge([
            'first_name'   => $learner->first_name,
            'last_name'    => $learner->last_name,
            'email'        => $learner->email,
            'status'       => $learner->status,
            'learner_type' => $learner->learner_type,
        ], $overrides);
    }

    // -----------------------------------------------------------------------
    // Happy Path
    // -----------------------------------------------------------------------


    public function it_updates_basic_fields_of_a_learner()
    {
        $learner = $this->makeLearner();

        $response = $this->actingAs($this->admin)
            ->putJson(route('learners.update', $learner->id), $this->basePayload($learner, [
                'first_name' => 'Updated',
                'last_name'  => 'Name',
                'phone'      => '9876543210',
                'status'     => 1,
            ]));

        $response->assertJson(['success' => true]);
        $this->assertDatabaseHas('users', [
            'id'         => $learner->id,
            'first_name' => 'Updated',
            'last_name'  => 'Name',
            'name'       => 'Updated Name',
            'phone'      => '9876543210',
        ]);
    }


    public function it_updates_a_salaried_learner_email()
    {
        $learner = $this->makeLearner(['learner_type' => 1]);

        $newEmail = 'newemail' . uniqid() . '@example.com';

        $response = $this->actingAs($this->admin)
            ->putJson(route('learners.update', $learner->id), $this->basePayload($learner, [
                'email' => $newEmail,
            ]));

        $response->assertJson(['success' => true]);
        $this->assertDatabaseHas('users', ['id' => $learner->id, 'email' => $newEmail]);
    }


    public function it_updates_an_hourly_learner_without_email()
    {
        $learner = $this->makeLearner(['learner_type' => 2]);

        $response = $this->actingAs($this->admin)
            ->putJson(route('learners.update', $learner->id), $this->basePayload($learner, [
                'learner_type' => 2,
                // no email sent — it is nullable for type 2
            ]));

        $response->assertJson(['success' => true]);
        $updated = $learner->fresh();
        // Controller generates a random @learner.com email for type 2
        $this->assertStringContainsString('@learner.com', $updated->email);
    }


    public function it_updates_password_when_provided()
    {
        $learner = $this->makeLearner();
        $oldHash = $learner->password;

        $response = $this->actingAs($this->admin)
            ->putJson(route('learners.update', $learner->id), $this->basePayload($learner, [
                'password'              => 'NewPassword@456',
                'password_confirmation' => 'NewPassword@456',
            ]));

        $response->assertJson(['success' => true]);
        $updated = $learner->fresh();
        $this->assertNotEquals($oldHash, $updated->password);
        $this->assertTrue(Hash::check('NewPassword@456', $updated->password));
    }


    public function it_keeps_existing_password_when_not_provided()
    {
        $learner = $this->makeLearner();
        $oldHash = $learner->password;

        $response = $this->actingAs($this->admin)
            ->putJson(route('learners.update', $learner->id), $this->basePayload($learner));

        $response->assertJson(['success' => true]);
        $this->assertEquals($oldHash, $learner->fresh()->password);
    }


    public function it_updates_profile_photo_when_uploaded()
    {
        $learner = $this->makeLearner();
        $file    = UploadedFile::fake()->image('new_avatar.jpg');

        $response = $this->actingAs($this->admin)
            ->putJson(route('learners.update', $learner->id), $this->basePayload($learner, [
                'profile_photo' => $file,
            ]));

        $response->assertJson(['success' => true]);
        $this->assertNotNull($learner->fresh()->profile_path);
    }


    public function it_assigns_scheduling_role_for_salaried_learner()
    {
        $learner = $this->makeLearner(['learner_type' => 1]);

        $response = $this->actingAs($this->admin)
            ->putJson(route('learners.update', $learner->id), $this->basePayload($learner, [
                'scheduling_role' => 'scheduling_manager',
            ]));

        $response->assertJson(['success' => true]);
        $this->assertTrue($learner->fresh()->hasRole('scheduling_manager'));
    }


    public function it_syncs_groups_on_update()
    {
        $oldGroup = Group::create(['name' => 'Old Group','status' => 1,'created_by' => $this->admin->id]);
        $newGroup = Group::create(['name' => 'New Group','status' => 1,'created_by' => $this->admin->id]);

        $learner = $this->makeLearner();
        // Attach old group before update
        GroupUser::create(['user_id' => $learner->id, 'group_id' => $oldGroup->id]);

        $response = $this->actingAs($this->admin)
            ->putJson(route('learners.update', $learner->id), $this->basePayload($learner, [
                'group_id' => [$newGroup->id],
            ]));

        $response->assertJson(['success' => true]);
        // New group should be present
        $this->assertDatabaseHas('group_users', ['user_id' => $learner->id, 'group_id' => $newGroup->id]);
        // Old group should be removed after sync
        $this->assertDatabaseMissing('group_users', ['user_id' => $learner->id, 'group_id' => $oldGroup->id]);
    }


    public function it_records_deactivation_history_when_status_set_to_inactive()
    {
        $learner = $this->makeLearner(['status' => 1]);

        $response = $this->actingAs($this->admin)
            ->putJson(route('learners.update', $learner->id), $this->basePayload($learner, [
                'status' => 0,
            ]));

        $response->assertJson(['success' => true]);
        $this->assertDatabaseHas('user_deactive_histroy', ['user_id' => $learner->id]);
    }


    public function it_removes_company_id_for_salaried_learner()
    {
        $learner = $this->makeLearner(['learner_type' => 1, 'company_id' => 1]);

        $response = $this->actingAs($this->admin)
            ->putJson(route('learners.update', $learner->id), $this->basePayload($learner, [
                'learner_type' => 1, // salaried — controller sets company_id to null
            ]));

        $response->assertJson(['success' => true]);
        $this->assertNull($learner->fresh()->company_id);
    }

    public function it_updates_an_internal_contractor_learner()
    {
        $learner = $this->makeLearner([
            'learner_type' => 3,
            'email'        => 'internal.update' . uniqid() . '@example.com',
        ]);

        $response = $this->actingAs($this->admin)
            ->putJson(route('learners.update', $learner->id), $this->basePayload($learner, [
                'first_name'   => 'UpdatedInternal',
                'learner_type' => 3,
            ]));

        $response->assertJson(['success' => true]);
        $this->assertDatabaseHas('users', [
            'id'         => $learner->id,
            'first_name' => 'UpdatedInternal',
            'learner_type' => 3,
        ]);
    }

    // -----------------------------------------------------------------------
    // Validation Failures
    // -----------------------------------------------------------------------


    public function it_fails_when_first_name_is_missing()
    {
        $learner = $this->makeLearner();

        $response = $this->actingAs($this->admin)
            ->putJson(route('learners.update', $learner->id), $this->basePayload($learner, [
                'first_name' => '',
            ]));

        $response->assertStatus(422)->assertJsonValidationErrors(['first_name']);
    }


    public function it_fails_when_last_name_is_missing()
    {
        $learner = $this->makeLearner();

        $response = $this->actingAs($this->admin)
            ->putJson(route('learners.update', $learner->id), $this->basePayload($learner, [
                'last_name' => '',
            ]));

        $response->assertStatus(422)->assertJsonValidationErrors(['last_name']);
    }


    public function it_fails_when_email_is_missing_for_salaried_learner()
    {
        $learner = $this->makeLearner(['learner_type' => 1]);

        $response = $this->actingAs($this->admin)
            ->putJson(route('learners.update', $learner->id), $this->basePayload($learner, [
                'email'        => '',
                'learner_type' => 1,
            ]));

        $response->assertStatus(422)->assertJsonValidationErrors(['email']);
    }


    public function it_fails_when_email_belongs_to_another_user()
    {
        $learner      = $this->makeLearner();
        $otherLearner = $this->makeLearner(); // has its own unique email

        $response = $this->actingAs($this->admin)
            ->putJson(route('learners.update', $learner->id), $this->basePayload($learner, [
                'email' => $otherLearner->email, // taken by another user
            ]));

        $response->assertStatus(422)->assertJsonValidationErrors(['email']);
    }


    public function it_allows_same_email_on_update()
    {
        $learner = $this->makeLearner();

        // Submitting the learner's OWN email must not trigger a uniqueness error
        $response = $this->actingAs($this->admin)
            ->putJson(route('learners.update', $learner->id), $this->basePayload($learner, [
                'email' => $learner->email,
            ]));

        $response->assertJson(['success' => true]);
        $response->assertJsonMissingValidationErrors(['email']);
    }


    public function it_fails_when_group_id_does_not_exist()
    {
        $learner = $this->makeLearner();

        $response = $this->actingAs($this->admin)
            ->putJson(route('learners.update', $learner->id), $this->basePayload($learner, [
                'group_id' => [99999],
            ]));

        $response->assertStatus(422)->assertJsonValidationErrors(['group_id']);
    }

    // -----------------------------------------------------------------------
    // Auth Guard
    // -----------------------------------------------------------------------


    public function it_returns_401_for_unauthenticated_update_request()
    {
        $learner = $this->makeLearner();

        $response = $this->putJson(route('learners.update', $learner->id), $this->basePayload($learner));

        $response->assertStatus(401);
    }
}
