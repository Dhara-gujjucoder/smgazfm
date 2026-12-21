<?php

namespace Tests\Feature;

use App\Jobs\SendOtpEmailJob;
use App\Models\EmailNotification;
use App\Models\User;
use App\Services\TotpService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

/**
 * Feature tests for the two-step authentication flow.
 *
 * Flow summary:
 *   - Admin / super_admin → POST /login → OTP email sent → GET /admin/otp form
 *       → POST /admin/otp (email OTP) OR POST /admin/otp/totp (Google Authenticator) → redirect /
 *   - Learner             → POST /login → redirect /learner  (OTP step skipped)
 *
 * Key source files:
 *   app/Http/Controllers/Auth/LoginController.php  (authenticated() hook)
 *   app/Http/Controllers/OtpController.php
 *   app/Services/TotpService.php
 *   routes/web.php  (Auth::routes(), /admin/otp GET+POST, /admin/otp/totp POST)
 */
class LoginAuthenticationTest extends TestCase
{
    // Wraps every test in a DB transaction that auto-rolls back on completion.
    // This prevents factory users and role assignments from accumulating in the
    // real database across test runs — without the overhead of re-running migrations.
    use DatabaseTransactions;

    // ---------------------------------------------------------------------------
    // Bootstrap
    // ---------------------------------------------------------------------------

    /** Stores the original maintenance-mode payload so tearDown can restore it. */
    private array $maintenancePayload = [];

    protected function setUp(): void
    {
        parent::setUp(); // boots the Laravel application container — must be first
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

        // Prevent actual queue jobs (emails) from dispatching during tests.
        Queue::fake();

        // OTP flow tests require email_otp (id 37) to be enabled.
        $this->setEmailOtpStatus(1);
    }

    /**
     * Toggle Portal Notifications → 2FA Email OTP (email_notification id 37).
     */
    private function setEmailOtpStatus(int $status): void
    {
        EmailNotification::updateOrCreate(
            ['id' => 37],
            [
                'email_type'    => 'email_otp',
                'email_subject' => 'Email OTP',
                'email_body'    => 'Email OTP',
                'email_status'  => $status,
            ]
        );
    }

    protected function tearDown(): void
    {
        // Restore maintenance mode if it was active before this test ran.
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
     * Create an active, email-verified user and assign the given Spatie role.
     *
     * @param  string  $role      e.g. 'admin', 'super_admin', 'learner'
     * @param  array   $overrides Additional factory attribute overrides.
     */
    private function createUser(string $role, array $overrides = []): User
    {
        /** @var User $user */
        $user = User::factory()->create(array_merge([
            'status'            => 1,          // active — required by LoginController
            'created_by'        => 1,          // required by User model
            'email_verified_at' => now(),      // verified — required by LoginController
            'password'          => Hash::make('password'),
        ], $overrides));

        // syncRoles() replaces ALL existing roles with exactly the one specified.
        // Using assignRole() instead would ADD the role on top of any stale roles
        // that survive in model_has_roles from previous test runs (since tests run
        // against the real DB and DatabaseTransactions only rolls back within a run).
        $user->syncRoles([$role]);
        return $user;
    }

    /**
     * Simulate a login POST request with the given credentials.
     */
    private function postLogin(string $email, string $password): \Illuminate\Testing\TestResponse
    {
        return $this->post(route('login'), [
            'email'    => $email,
            'password' => $password,
        ]);
    }

    // ---------------------------------------------------------------------------
    // Test 1 — Admin login triggers OTP flow
    // ---------------------------------------------------------------------------

    /**
     * An admin user should NOT be logged in immediately after submitting
     * correct credentials. Instead they are redirected to the OTP page and
     * a temporary session key is stored.
     */
    public function test_admin_login_redirects_to_otp_page(): void
    {
        $user = $this->createUser('admin');

        $response = $this->postLogin($user->email, 'password');
    
        // Must redirect to the OTP verification page
        $response->assertRedirect(route('admin.otp.verify'));

        // User ID stored in session for the OTP step
        $response->assertSessionHas('admin_otp_user_id', $user->id);

        // User must NOT be authenticated yet (they were logged out after OTP generation)
        $this->assertGuest();
    }

    // ---------------------------------------------------------------------------
    // Test 2 — Super-admin login triggers OTP flow
    // ---------------------------------------------------------------------------

    /**
     * A super_admin user follows the same OTP flow as admin.
     */
    public function test_super_admin_login_redirects_to_otp_page(): void
    {
        Queue::fake(); // Ensure no real jobs are dispatched during this test
        
        $user = $this->createUser('super_admin');
        
        $response = $this->postLogin($user->email, 'password');
        $response->assertRedirect(route('admin.otp.verify'));
        $response->assertSessionHas('admin_otp_user_id', $user->id);
        $this->assertGuest();
    }

    // ---------------------------------------------------------------------------
    // Test 3 — Admin submits valid OTP and is authenticated
    // ---------------------------------------------------------------------------

    /**
     * After login, the admin supplies the correct 6-digit OTP.
     * They should be logged in and redirected to the application root.
     */
    public function test_admin_can_verify_valid_otp_and_is_authenticated(): void
    {
        $otp  = 123456;
        $user = $this->createUser('admin', [
            'otp'            => (string) $otp,
            'otp_expires_at' => now()->addMinutes(5), // still valid
        ]);

        // Simulate the session state that LoginController sets after a successful
        // credential check (before OTP verification).
        $this->withSession(['admin_otp_user_id' => $user->id]);

        $response = $this->post(route('admin.otp.submit'), ['otp' => $otp]);

        // Successful OTP → redirected to application root
        $response->assertRedirect('/');

        // User should now be authenticated
        $this->assertAuthenticatedAs($user);

        // OTP columns must be cleared from the database
        $user->refresh();
        $this->assertNull($user->otp);
        $this->assertNull($user->otp_expires_at);

        // Temporary session key must be removed
        $response->assertSessionMissing('admin_otp_user_id');
    }

    // ---------------------------------------------------------------------------
    // Test 4 — Learner login bypasses OTP entirely
    // ---------------------------------------------------------------------------

    /**
     * A learner with correct credentials is logged in immediately and
     * redirected to the learner dashboard — no OTP step.
     */
    public function test_learner_login_redirects_directly_to_learner_dashboard(): void
    {
        $user = $this->createUser('learner');

        $response = $this->postLogin($user->email, 'password');

        // Learner lands on the learner dashboard
        $response->assertRedirect('/learner');

        // No OTP session must have been created
        $response->assertSessionMissing('admin_otp_user_id');

        // User is immediately authenticated
        $this->assertAuthenticatedAs($user);
    }

    // ---------------------------------------------------------------------------
    // Test 4b — Admin login bypasses OTP when email_otp status is off
    // ---------------------------------------------------------------------------

    /**
     * When Portal Notifications → 2FA Email OTP is disabled (email_status = 0),
     * admin users log in directly without the OTP screen.
     */
    public function test_admin_login_bypasses_otp_when_email_otp_disabled(): void
    {
        $this->setEmailOtpStatus(0);

        $user = $this->createUser('admin');

        $response = $this->postLogin($user->email, 'password');

        $response->assertRedirect('/');
        $response->assertSessionMissing('admin_otp_user_id');
        $this->assertAuthenticatedAs($user);
        Queue::assertNothingPushed();
    }

    // ---------------------------------------------------------------------------
    // Test 5 — Login fails with invalid credentials
    // ---------------------------------------------------------------------------

    /**
     * Submitting a wrong password must return a validation error and leave
     * the user unauthenticated.
     */
    public function test_login_fails_with_invalid_credentials(): void
    {
        $user = $this->createUser('learner');

        $response = $this->postLogin($user->email, 'wrong-password');

        // Custom error message set in LoginController::sendFailedLoginResponse()
        $response->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    // ---------------------------------------------------------------------------
    // Test 6 — OTP verification fails when OTP has expired
    // ---------------------------------------------------------------------------

    /**
     * An OTP that was issued more than 5 minutes ago must be rejected.
     */
    public function test_otp_verification_fails_with_expired_otp(): void
    {
        $otp  = 654321;
        $user = $this->createUser('admin', [
            'otp'            => (string) $otp,
            'otp_expires_at' => now()->subMinutes(6), // expired
        ]);

        $this->withSession(['admin_otp_user_id' => $user->id]);

        $response = $this->post(route('admin.otp.submit'), ['otp' => $otp]);

        $response->assertSessionHasErrors('otp');
        $this->assertGuest();
    }

    // ---------------------------------------------------------------------------
    // Test 7 — OTP verification fails when OTP value is wrong
    // ---------------------------------------------------------------------------

    /**
     * Submitting an OTP that does not match the one stored in the database
     * must be rejected, even if it has not expired.
     */
    public function test_otp_verification_fails_with_wrong_otp(): void
    {
        $user = $this->createUser('admin', [
            'otp'            => '111111',
            'otp_expires_at' => now()->addMinutes(5),
        ]);

        $this->withSession(['admin_otp_user_id' => $user->id]);

        // Submit a different OTP
        $response = $this->post(route('admin.otp.submit'), ['otp' => '999999']);

        $response->assertSessionHasErrors('otp');
        $this->assertGuest();
    }

    // ---------------------------------------------------------------------------
    // Test 8 — OTP page is inaccessible without an active session
    // ---------------------------------------------------------------------------

    /**
     * Directly visiting the OTP page without going through the login step
     * (i.e., no 'admin_otp_user_id' in the session) must redirect to login.
     */
    public function test_otp_page_requires_active_session(): void
    {
        // No session set — simulates a direct URL visit
        $response = $this->get(route('admin.otp.verify'));

        $response->assertRedirect(route('login'));
    }

    // ---------------------------------------------------------------------------
    // Test 9 — Inactive user cannot log in
    // ---------------------------------------------------------------------------

    /**
     * A user whose status is 0 (inactive) must not be able to log in,
     * even if their credentials are correct.
     */
    public function test_inactive_user_cannot_login(): void
    {
        $user = $this->createUser('learner', ['status' => 0]);

        $response = $this->postLogin($user->email, 'password');

        // LoginController logs the user out and returns an 'email' validation error
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    // ---------------------------------------------------------------------------
    // Test 10 — OTP email job is dispatched when admin logs in
    // ---------------------------------------------------------------------------

    /**
     * Confirm that the SendOtpEmailJob is pushed to the queue (not sent
     * synchronously) when a non-learner user successfully authenticates.
     */
    public function test_otp_email_job_is_dispatched_on_admin_login(): void
    {
        $user = $this->createUser('admin');

        $this->postLogin($user->email, 'password');

        Queue::assertPushed(SendOtpEmailJob::class, function (SendOtpEmailJob $job) use ($user) {
            // Verify the job targets the correct email address.
            // SendOtpEmailJob stores the email as a public property.
            return $job->email === $user->email;
        });
    }

    // ---------------------------------------------------------------------------
    // Test 11 — OTP page creates and shows a persistent Google Authenticator secret
    // ---------------------------------------------------------------------------

    public function test_otp_page_creates_and_shows_google_authenticator_secret(): void
    {
        $user = $this->createUser('admin');

        $this->assertNull($user->google2fa_secret);

        $response = $this->withSession(['admin_otp_user_id' => $user->id])
            ->get(route('admin.otp.verify'));

        $response->assertOk();
        $response->assertSee('Google Authenticator');
        $response->assertSee('Verify Google Authenticator');
        $response->assertSee('Secret Key');

        $user->refresh();
        $this->assertNotEmpty($user->google2fa_secret);
        $response->assertSee(implode(' ', str_split($user->google2fa_secret, 4)));
    }

    // ---------------------------------------------------------------------------
    // Test 12 — Later OTP page visits reuse the same TOTP secret
    // ---------------------------------------------------------------------------

    public function test_otp_page_reuses_existing_google_authenticator_secret(): void
    {
        $totpService = app(TotpService::class);
        $secret = (new \PragmaRX\Google2FA\Google2FA())->generateSecretKey(16);

        $user = $this->createUser('admin', [
            'google2fa_secret' => $secret,
        ]);

        $this->withSession(['admin_otp_user_id' => $user->id])
            ->get(route('admin.otp.verify'))
            ->assertOk();

        $this->withSession(['admin_otp_user_id' => $user->id])
            ->get(route('admin.otp.verify'))
            ->assertOk();

        $user->refresh();
        $this->assertSame($secret, $user->google2fa_secret);
        $this->assertSame($secret, $totpService->ensureSecret($user));
    }

    // ---------------------------------------------------------------------------
    // Test 13 — Admin can log in with a valid Google Authenticator code
    // ---------------------------------------------------------------------------

    public function test_admin_can_verify_valid_totp_and_is_authenticated(): void
    {
        $totpService = app(TotpService::class);
        $secret = (new \PragmaRX\Google2FA\Google2FA())->generateSecretKey(16);
        $user = $this->createUser('admin', [
            'google2fa_secret' => $secret,
            'otp' => '123456',
            'otp_expires_at' => now()->addMinutes(5),
        ]);

        $this->withSession(['admin_otp_user_id' => $user->id]);

        $response = $this->post(route('admin.otp.totp'), [
            'totp' => $totpService->currentOtp($secret),
        ]);

        $response->assertRedirect('/');
        $this->assertAuthenticatedAs($user);

        $user->refresh();
        $this->assertNull($user->otp);
        $this->assertNull($user->otp_expires_at);
        $this->assertSame($secret, $user->google2fa_secret);
        $response->assertSessionMissing('admin_otp_user_id');
    }

    // ---------------------------------------------------------------------------
    // Test 14 — Invalid Google Authenticator code is rejected
    // ---------------------------------------------------------------------------

    public function test_totp_verification_fails_with_wrong_code(): void
    {
        $secret = (new \PragmaRX\Google2FA\Google2FA())->generateSecretKey(16);
        $user = $this->createUser('admin', [
            'google2fa_secret' => $secret,
        ]);

        $this->withSession(['admin_otp_user_id' => $user->id]);

        $response = $this->post(route('admin.otp.totp'), ['totp' => '000000']);

        $response->assertSessionHasErrors('totp');
        $this->assertGuest();
        $this->assertSame($secret, $user->fresh()->google2fa_secret);
    }

    // ---------------------------------------------------------------------------
    // Test 15 — Resend refreshes email OTP only and does not rotate TOTP secret
    // ---------------------------------------------------------------------------

    public function test_resend_otp_does_not_rotate_google_authenticator_secret(): void
    {
        $secret = (new \PragmaRX\Google2FA\Google2FA())->generateSecretKey(16);
        $user = $this->createUser('admin', [
            'google2fa_secret' => $secret,
            'otp' => '111111',
            'otp_expires_at' => now()->addMinutes(5),
        ]);

        $this->withSession(['admin_otp_user_id' => $user->id]);

        $response = $this->post(route('admin.otp.resend'));

        $response->assertSessionHas('status');

        $user->refresh();
        $this->assertSame($secret, $user->google2fa_secret);
        $this->assertNotSame('111111', (string) $user->otp);
        $this->assertNotNull($user->otp_expires_at);
        Queue::assertPushed(SendOtpEmailJob::class);
    }
}
