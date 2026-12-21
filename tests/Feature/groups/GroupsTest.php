<?php

namespace Tests\Feature\groups;

use App\Models\Group;
use App\Models\GroupEnrollment;
use App\Models\GroupManager;
use App\Models\GroupUser;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class GroupsTest extends TestCase
{

    private User $user;
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        // Use an existing admin/super_admin user
        $this->user = User::find(1);
        $this->actingAs($this->user);
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);
    }

    // =========================================================
    //  INDEX
    // =========================================================


    public function test_index_returns_view_for_authenticated_user(): void
    {
        $response = $this->get(route('groups.index'));

        $response->assertStatus(200);
        $response->assertViewIs('groups.index');
        $response->assertViewHasAll(['groups', 'categories', 'learner']);
    }


    public function test_index_requires_authentication(): void
    {
        auth()->logout();

        $response = $this->get(route('groups.index'));

        $response->assertRedirect(route('login'));
    }


    public function test_index_returns_datatable_json_for_ajax_request(): void
    {
        $response = $this->getJson(route('groups.index'), [
            'X-Requested-With' => 'XMLHttpRequest',
        ]);

        $response->assertStatus(200);
    }

    // =========================================================
    //  STORE
    // =========================================================


    public function test_store_creates_group_successfully(): void
    {
        $payload = [
            'name'   => 'Test Group ' . uniqid(),
            'status' => 1,
        ];

        $response = $this->postJson(route('groups.store'), $payload);

        $response->assertStatus(200)
            ->assertJson(['success' => true, 'msg' => 'Group created successfully']);

        $this->assertDatabaseHas('groups', ['name' => $payload['name']]);
    }


    public function test_store_fails_validation_without_name(): void
    {
        $response = $this->postJson(route('groups.store'), [
            'status' => 1,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name']);
    }


    public function test_store_fails_with_duplicate_group_name(): void
    {
        $existingName = 'Duplicate Group ' . uniqid();
        Group::create(['name' => $existingName, 'status' => 1, 'created_by' => $this->user->id]);

        $response = $this->postJson(route('groups.store'), [
            'name'   => $existingName,
            'status' => 1,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name']);
    }


    public function test_store_fails_with_name_exceeding_max_length(): void
    {
        $response = $this->postJson(route('groups.store'), [
            'name'   => str_repeat('A', 256),
            'status' => 1,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name']);
    }


    public function test_store_creates_group_with_category(): void
    {
        $payload = [
            'name'        => 'Group With Category ' . uniqid(),
            'status'      => 1,
            'category_id' => [1],
        ];

        $response = $this->postJson(route('groups.store'), $payload);

        $response->assertStatus(200)
            ->assertJson(['success' => true]);
    }

    // =========================================================
    //  EDIT
    // =========================================================


    public function test_edit_returns_group_json(): void
    {
        $group = Group::create([
            'name'       => 'Edit Group ' . uniqid(),
            'status'     => 1,
            'created_by' => $this->user->id,
        ]);

        $response = $this->getJson(route('groups.edit', $group->id));

        $response->assertStatus(200)
            ->assertJsonFragment(['id' => $group->id, 'name' => $group->name]);
    }


    public function test_edit_returns_404_for_nonexistent_group(): void
    {
        $response = $this->getJson(route('groups.edit', 999999));

        $response->assertStatus(404);
    }

    // =========================================================
    //  SHOW
    // =========================================================


    public function test_show_returns_view_for_valid_group(): void
    {
        $group = Group::create([
            'name'       => 'Show Group ' . uniqid(),
            'status'     => 1,
            'created_by' => $this->user->id,
        ]);

        $response = $this->get(route('groups.show', $group->id));

        $response->assertStatus(200)
            ->assertViewIs('groups.show')
            ->assertViewHasAll(['group', 'id', 'page_title', 'tab']);
    }


    public function test_show_ajax_learners_tab_returns_datatable(): void
    {
        $group = Group::create([
            'name'       => 'Learners Tab Group ' . uniqid(),
            'status'     => 1,
            'created_by' => $this->user->id,
        ]);

        $response = $this->getJson(route('groups.show', $group->id) . '?tab=learners', [
            'X-Requested-With' => 'XMLHttpRequest',
        ]);

        $response->assertStatus(200);
    }


    public function test_show_ajax_courses_tab_returns_datatable(): void
    {
        $group = Group::create([
            'name'       => 'Courses Tab Group ' . uniqid(),
            'status'     => 1,
            'created_by' => $this->user->id,
        ]);

        $response = $this->getJson(route('groups.show', $group->id) . '?tab=courses', [
            'X-Requested-With' => 'XMLHttpRequest',
        ]);

        $response->assertStatus(200);
    }


    public function test_show_ajax_activity_tab_returns_datatable(): void
    {
        $group = Group::create([
            'name'       => 'Activity Tab Group ' . uniqid(),
            'status'     => 1,
            'created_by' => $this->user->id,
        ]);

        $response = $this->getJson(route('groups.show', $group->id) . '?tab=activity', [
            'X-Requested-With' => 'XMLHttpRequest',
        ]);

        $response->assertStatus(200);
    }


    public function test_show_ajax_learning_path_tab_returns_datatable(): void
    {
        $group = Group::create([
            'name'       => 'LP Tab Group ' . uniqid(),
            'status'     => 1,
            'created_by' => $this->user->id,
        ]);

        $response = $this->getJson(route('groups.show', $group->id) . '?tab=learning_path', [
            'X-Requested-With' => 'XMLHttpRequest',
        ]);

        $response->assertStatus(200);
    }

    // =========================================================
    //  UPDATE
    // =========================================================


    public function test_update_group_successfully(): void
    {
        $group = Group::create([
            'name'       => 'Old Name ' . uniqid(),
            'status'     => 1,
            'created_by' => $this->user->id,
        ]);

        $newName = 'Updated Name ' . uniqid();

        $response = $this->putJson(route('groups.update', $group->id), [
            'name'   => $newName,
            'status' => 1,
        ]);

        $response->assertStatus(200)
            ->assertJson(['success' => true, 'msg' => 'Group updated successfully']);

        $this->assertDatabaseHas('groups', ['id' => $group->id, 'name' => $newName]);
    }


    public function test_update_fails_without_name(): void
    {
        $group = Group::create([
            'name'       => 'Group To Update ' . uniqid(),
            'status'     => 1,
            'created_by' => $this->user->id,
        ]);

        $response = $this->putJson(route('groups.update', $group->id), [
            'status' => 1,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name']);
    }


    public function test_update_fails_with_duplicate_name_of_another_group(): void
    {
        $existingName = 'Existing Group ' . uniqid();
        Group::create(['name' => $existingName, 'status' => 1, 'created_by' => $this->user->id]);

        $group = Group::create([
            'name'       => 'Group To Update ' . uniqid(),
            'status'     => 1,
            'created_by' => $this->user->id,
        ]);

        $response = $this->putJson(route('groups.update', $group->id), [
            'name'   => $existingName,
            'status' => 1,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name']);
    }


    public function test_update_allows_same_name_for_same_group(): void
    {
        $group = Group::create([
            'name'       => 'Same Name Group ' . uniqid(),
            'status'     => 1,
            'created_by' => $this->user->id,
        ]);

        $response = $this->putJson(route('groups.update', $group->id), [
            'name'   => $group->name,
            'status' => 0,
        ]);

        $response->assertStatus(200)
            ->assertJson(['success' => true]);
    }


    public function test_update_fails_with_name_exceeding_max_length(): void
    {
        $group = Group::create([
            'name'       => 'Max Length Group ' . uniqid(),
            'status'     => 1,
            'created_by' => $this->user->id,
        ]);

        $response = $this->putJson(route('groups.update', $group->id), [
            'name'   => str_repeat('B', 256),
            'status' => 1,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name']);
    }

    // =========================================================
    //  DESTROY
    // =========================================================


    public function test_destroy_deletes_group_successfully(): void
    {
        $group = Group::create([
            'name'       => 'Delete Group ' . uniqid(),
            'status'     => 1,
            'created_by' => $this->user->id,
        ]);

        $response = $this->deleteJson(route('groups.destroy', $group->id));

        $response->assertStatus(200)
            ->assertJson(['success' => true, 'msg' => 'Group deleted successfully']);

        $this->assertDatabaseMissing('groups', ['id' => $group->id]);
    }


    public function test_destroy_cleans_up_related_group_users(): void
    {
        $group = Group::create([
            'name'       => 'Group With Relations ' . uniqid(),
            'status'     => 1,
            'created_by' => $this->user->id,
        ]);

        GroupUser::create([
            'group_id' => $group->id,
            'user_id'  => $this->user->id,
        ]);

        $response = $this->deleteJson(route('groups.destroy', $group->id));

        $response->assertStatus(200)
            ->assertJson(['success' => true]);

        $this->assertDatabaseMissing('group_users', ['group_id' => $group->id]);
    }

    // =========================================================
    //  SEARCH GROUPS
    // =========================================================


    public function test_search_groups_returns_results_when_search_term_provided(): void
    {
        $uniqueName = 'SearchableGroup' . uniqid();
        Group::create([
            'name'       => $uniqueName,
            'status'     => 1,
            'created_by' => $this->user->id,
        ]);

        $response = $this->postJson(route('groups.search'), [
            'search' => 'SearchableGroup',
        ]);

        $response->assertStatus(200);
        $data = $response->json();
        $this->assertNotEmpty($data);
    }


    public function test_search_groups_returns_empty_when_no_search_term(): void
    {
        $response = $this->postJson(route('groups.search'), []);

        $response->assertStatus(200);
        $data = $response->json();
        $this->assertEmpty($data);
    }


    public function test_search_groups_returns_empty_for_nonmatching_term(): void
    {
        $response = $this->postJson(route('groups.search'), [
            'search' => 'zzz_nonexistent_xyz_' . uniqid(),
        ]);

        $response->assertStatus(200);
        $data = $response->json();
        $this->assertEmpty($data);
    }


    public function test_search_groups_only_returns_active_groups(): void
    {
        $uniqueName = 'InactiveGroup' . uniqid();
        Group::create([
            'name'       => $uniqueName,
            'status'     => 0,
            'created_by' => $this->user->id,
        ]);

        $response = $this->postJson(route('groups.search'), [
            'search' => $uniqueName,
        ]);

        $response->assertStatus(200);
        $data = $response->json();
        $this->assertEmpty($data);
    }

    // =========================================================
    //  DEACTIVATE
    // =========================================================


    public function test_deactivate_group_successfully(): void
    {
        $group = Group::create([
            'name'       => 'Active Group ' . uniqid(),
            'status'     => 1,
            'created_by' => $this->user->id,
        ]);

        $response = $this->post(route('group.deactivate', $group->id));

        $response->assertStatus(200)
            ->assertJson(['success' => true, 'msg' => 'Group Status Deactivated']);

        $this->assertDatabaseHas('groups', ['id' => $group->id, 'status' => 0]);
    }


    public function test_deactivate_returns_404_for_nonexistent_group(): void
    {
        $response = $this->postJson(route('group.deactivate', 999999));

        $response->assertStatus(404)
            ->assertJson(['success' => false, 'msg' => 'Group not found']);
    }

    // =========================================================
    //  SHOW LEARNERS
    // =========================================================


    public function test_show_learners_returns_view(): void
    {
        $group = Group::create([
            'name'       => 'Learners Group ' . uniqid(),
            'status'     => 1,
            'created_by' => $this->user->id,
        ]);

        $response = $this->get(route('groups.show_learners', $group->id));

        $response->assertStatus(200)
            ->assertViewIs('groups.show_learners');
    }


    public function test_show_learners_ajax_returns_datatable(): void
    {
        $group = Group::create([
            'name'       => 'Learners Ajax Group ' . uniqid(),
            'status'     => 1,
            'created_by' => $this->user->id,
        ]);

        $response = $this->getJson(route('groups.show_learners', $group->id), [
            'X-Requested-With' => 'XMLHttpRequest',
        ]);

        $response->assertStatus(200);
    }

    // =========================================================
    //  REMOVE USER
    // =========================================================


    public function test_remove_user_from_group_successfully(): void
    {
        $group = Group::create([
            'name'       => 'Remove User Group ' . uniqid(),
            'status'     => 1,
            'created_by' => $this->user->id,
        ]);

        GroupUser::create([
            'group_id' => $group->id,
            'user_id'  => $this->user->id,
        ]);

        $response = $this->deleteJson(route('groups.removeUser', [
            'group' => $group->id,
            'user'  => $this->user->id,
        ]));

        $response->assertStatus(200)
            ->assertJson(['message' => 'Learner removed from group successfully.']);

        $this->assertDatabaseMissing('group_users', [
            'group_id' => $group->id,
            'user_id'  => $this->user->id,
        ]);
    }

    // =========================================================
    //  IS DELETABLE
    // =========================================================


    public function test_is_deletable_returns_simple_message_for_empty_group(): void
    {
        $group = Group::create([
            'name'       => 'Empty Group ' . uniqid(),
            'status'     => 1,
            'created_by' => $this->user->id,
        ]);

        $response = $this->postJson(route('group.isdeletable', $group->id));

        $response->assertStatus(200)
            ->assertJson([
                'is_deletable' => true,
                'message'      => 'You want to remove this Group? Once removed, it cannot be recovered.',
            ]);
    }


    public function test_is_deletable_returns_info_message_for_group_with_learners(): void
    {
        $group = Group::create([
            'name'       => 'Group With Learners ' . uniqid(),
            'status'     => 1,
            'created_by' => $this->user->id,
        ]);

        GroupUser::create([
            'group_id' => $group->id,
            'user_id'  => $this->user->id,
        ]);

        $response = $this->postJson(route('group.isdeletable', $group->id));

        $response->assertStatus(200)
            ->assertJsonFragment(['is_deletable' => true]);

        $data = $response->json();
        $this->assertStringContainsString('1 Learner', $data['message']);
    }


    public function test_is_deletable_returns_404_for_nonexistent_group(): void
    {
        $response = $this->postJson(route('group.isdeletable', 999999));

        $response->assertStatus(404);
    }
}
