<?php

namespace Tests\Feature;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

/**
 * Reproduces when users can have status=1 while email_verified_at stays null.
 */
class UserEmailVerificationStatusTest extends TestCase
{
    use DatabaseTransactions;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);

        if ($this->app->isDownForMaintenance()) {
            $this->artisan('up');
        }

        Queue::fake();

        config(['app.url' => 'http://localhost']);
        \Illuminate\Support\Facades\URL::forceRootUrl('http://localhost');

        $this->admin = User::role('admin')->firstOrFail();
    }

    private function createSelfRegisteredContractor(): User
    {
        $user = User::create([
            'first_name'        => 'Contractor',
            'last_name'         => 'Test',
            'name'              => 'Contractor Test',
            'email'             => 'contractor.' . uniqid() . '@example.com',
            'phone'             => '1234567890',
            'password'          => Hash::make('Password@123'),
            'status'            => 2,
            'learner_type'      => 0,
            'email_verified_at' => null,
            'created_by'        => 0,
        ]);
        $user->assignRole('learner');

        return $user;
    }

    public function test_self_registration_starts_unverified_with_status_two(): void
    {
        $user = $this->createSelfRegisteredContractor();

        $this->assertSame(2, (int) $user->status);
        $this->assertNull($user->email_verified_at);
        $this->assertSame(0, (int) $user->created_by);
        $this->assertSame(0, (int) $user->learner_type);
    }

    public function test_admin_edit_can_activate_without_email_verification(): void
    {
        $user = $this->createSelfRegisteredContractor();

        $response = $this->actingAs($this->admin)
            ->putJson(route('learners.update', $user->id), [
                'first_name'   => $user->first_name,
                'last_name'    => $user->last_name,
                'email'        => $user->email,
                'status'       => 1,
                'learner_type' => 0,
            ]);

        $response->assertJson(['success' => true]);

        $user->refresh();
        $this->assertSame(1, (int) $user->status);
        $this->assertNull($user->email_verified_at, 'Admin edit sets status=1 but leaves email_verified_at null');
    }

    public function test_bulk_status_update_can_activate_without_email_verification(): void
    {
        $user = $this->createSelfRegisteredContractor();

        $response = $this->actingAs($this->admin)
            ->postJson(route('learners.bulk-status'), [
                'ids'    => [$user->id],
                'status' => 1,
            ]);

        $response->assertJson(['message' => 'Learner statuses updated successfully.']);

        $user->refresh();
        $this->assertSame(1, (int) $user->status);
        $this->assertNull($user->email_verified_at, 'Bulk status update sets status=1 but leaves email_verified_at null');
    }

    public function test_email_verification_link_sets_both_status_and_verified_at(): void
    {
        $user = $this->createSelfRegisteredContractor();

        $url = URL::temporarySignedRoute(
            'verification.verify',
            Carbon::now()->addMinutes(60),
            [
                'id'   => $user->id,
                'hash' => sha1($user->email),
            ]
        );

        $response = $this->get($url);
        $response->assertRedirect('/login');

        $user->refresh();
        $this->assertSame(1, (int) $user->status);
        $this->assertNotNull($user->email_verified_at);
    }

    public function test_admin_verify_endpoint_sets_both_status_and_verified_at(): void
    {
        $user = $this->createSelfRegisteredContractor();

        $response = $this->actingAs($this->admin)
            ->getJson(route('learners.verify', $user->id));

        $response->assertJson(['success' => true]);

        $user->refresh();
        $this->assertSame(1, (int) $user->status);
        $this->assertNotNull($user->email_verified_at);
    }

    public function test_active_unverified_user_login_is_blocked_with_error_but_session_may_remain(): void
    {
        $user = $this->createSelfRegisteredContractor();
        $user->update(['status' => 1]);

        $response = $this->post(route('login'), [
            'email'    => $user->email,
            'password' => 'Password@123',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('email');
        // LoginController checks hasVerifiedEmail() but does not call logout(),
        // so credentials are accepted before the redirect.
        $this->assertAuthenticatedAs($user);
    }
}
