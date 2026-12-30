<?php

namespace Tests\Feature;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class TrialActivationTest extends TestCase
{
    protected string $apiKey;
    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->apiKey = config('custom_config.api_key');

        $this->user = User::create([
            'full_name' => 'Trial Tester ' . uniqid(),
            'mobile_number' => 8888000000 + rand(1000, 9999),
            'email_id' => 'trial_' . uniqid() . '@example.com',
            'password' => Hash::make('secret123'),
            'is_active' => 'yes',
        ]);
    }

    /**
     * Unauthenticated call to activate-trial must be rejected (401).
     */
    public function test_activate_trial_unauthenticated()
    {
        $response = $this->withHeaders([
            'ApiKey' => $this->apiKey,
            'Accept' => 'application/json',
        ])->postJson('/api/activate-trial');

        $response->assertStatus(401);
    }

    /**
     * Authenticated user activates 30-day trial successfully.
     */
    public function test_activate_trial_success()
    {
        Sanctum::actingAs($this->user);

        $response = $this->withHeaders([
            'ApiKey' => $this->apiKey,
            'Accept' => 'application/json',
        ])->postJson('/api/activate-trial');

        $response->assertStatus(200);
        $response->assertJson([
            'status' => 'success',
            'code' => '1',
            'is_trial_active' => true,
        ]);

        $json = $response->json();
        $this->assertNotEmpty($json['trial_activated_at']);
        $this->assertNotEmpty($json['trial_expires_at']);

        // Expiry should be approx 30 days after activation
        $activated = Carbon::parse($json['trial_activated_at']);
        $expires = Carbon::parse($json['trial_expires_at']);
        $this->assertEquals(30, $activated->diffInDays($expires));

        // User in DB should have trial timestamps
        $freshUser = $this->user->fresh();
        $this->assertNotNull($freshUser->trial_activated_at);
        $this->assertNotNull($freshUser->trial_expires_at);
        $this->assertTrue($freshUser->is_trial_active);
    }

    /**
     * Each user can only activate the trial once. Subsequent attempts return 400.
     */
    public function test_activate_trial_only_once_validation()
    {
        Sanctum::actingAs($this->user);

        // First activation: Success
        $first = $this->withHeaders([
            'ApiKey' => $this->apiKey,
            'Accept' => 'application/json',
        ])->postJson('/api/activate-trial');
        $first->assertStatus(200);

        $initialExpiry = $this->user->fresh()->trial_expires_at;

        // Second activation: Rejected
        $second = $this->withHeaders([
            'ApiKey' => $this->apiKey,
            'Accept' => 'application/json',
        ])->postJson('/api/activate-trial');

        $second->assertStatus(400);
        $second->assertJson([
            'status' => 'error',
            'code' => '0',
            'message' => 'Trial has already been activated for this account.',
        ]);

        // Expiry date must not change
        $this->assertEquals(
            Carbon::parse($initialExpiry)->toDateTimeString(),
            Carbon::parse($this->user->fresh()->trial_expires_at)->toDateTimeString()
        );
    }

    /**
     * Profile endpoints return trial details and is_trial_active flag.
     */
    public function test_user_profile_returns_trial_details()
    {
        $now = Carbon::now();
        $this->user->update([
            'trial_activated_at' => $now,
            'trial_expires_at' => $now->copy()->addDays(30),
        ]);

        Sanctum::actingAs($this->user);

        // Test GET /api/profile-show/{id}
        $respShow = $this->withHeaders([
            'ApiKey' => $this->apiKey,
            'Accept' => 'application/json',
        ])->getJson('/api/profile-show/' . $this->user->id);

        $respShow->assertStatus(200);
        $respShow->assertJsonFragment([
            'is_trial_active' => true,
        ]);
        $data = $respShow->json();
        $this->assertNotEmpty($data['trial_activated_at']);
        $this->assertNotEmpty($data['trial_expires_at']);

        // Test GET /api/user
        $respMe = $this->withHeaders([
            'ApiKey' => $this->apiKey,
            'Accept' => 'application/json',
        ])->getJson('/api/user');

        $respMe->assertStatus(200);
        $respMe->assertJsonFragment([
            'is_trial_active' => true,
        ]);
    }

    /**
     * Login endpoint returns user with trial details.
     */
    public function test_login_returns_trial_details()
    {
        $now = Carbon::now();
        $this->user->update([
            'trial_activated_at' => $now,
            'trial_expires_at' => $now->copy()->addDays(30),
        ]);

        $response = $this->withHeaders([
            'ApiKey' => $this->apiKey,
            'Accept' => 'application/json',
        ])->postJson('/api/login', [
            'mobile_number' => $this->user->mobile_number,
            'firebase_id' => 'fcm_test_token_' . uniqid(),
        ]);

        $response->assertStatus(200);
        $json = $response->json();
        $this->assertEquals('1', $json['code']);
        $this->assertTrue($json['user']['is_trial_active']);
        $this->assertNotEmpty($json['user']['trial_activated_at']);
        $this->assertNotEmpty($json['user']['trial_expires_at']);
        $this->assertNotEmpty($json['user']['token']);
    }

    /**
     * Expired trial returns is_trial_active = false.
     */
    public function test_expired_trial_is_not_active()
    {
        $past = Carbon::now()->subDays(31);
        $this->user->update([
            'trial_activated_at' => $past,
            'trial_expires_at' => Carbon::now()->subDay(),
        ]);

        $this->assertFalse($this->user->fresh()->is_trial_active);

        Sanctum::actingAs($this->user);
        $response = $this->withHeaders([
            'ApiKey' => $this->apiKey,
            'Accept' => 'application/json',
        ])->getJson('/api/profile-show/' . $this->user->id);

        $response->assertStatus(200);
        $response->assertJsonFragment([
            'is_trial_active' => false,
        ]);
    }
}
