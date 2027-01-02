<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class CalculatorSettingsTest extends TestCase
{
    use DatabaseTransactions;

    protected string $apiKey;
    protected User $adminUser;

    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();

        $this->apiKey = config('custom_config.api_key');

        $this->adminUser = User::first() ?? User::create([
            'full_name' => 'Admin Test User',
            'mobile_number' => 9999999999,
            'is_active' => 'yes',
        ]);
    }

    protected function apiHeaders(): array
    {
        return [
            'ApiKey' => $this->apiKey,
            'Accept' => 'application/json',
        ];
    }

    public function test_calculator_settings_admin_requires_auth(): void
    {
        Auth::guard('admin')->logout();
        $this->get('/admin/calculator-settings')->assertStatus(302);
    }

    public function test_calculator_settings_update_and_api_response_with_cache_invalidation(): void
    {
        Auth::guard('admin')->login($this->adminUser);
        Sanctum::actingAs($this->adminUser);

        $this->get('/admin/calculator-settings')
            ->assertOk()
            ->assertSee('BNPL Calculator')
            ->assertSee('Renewal Calculator');

        // Reject unsafe URL scheme
        $this->put('/admin/calculator-settings', [
            'bnpl_calculator_url' => 'javascript:alert(1)',
            'renewal_calculator_url' => 'https://example.com/renewal',
        ])->assertSessionHasErrors('bnpl_calculator_url');

        // Save valid URLs
        $this->put('/admin/calculator-settings', [
            'bnpl_calculator_url' => 'https://example.com/bnpl',
            'renewal_calculator_url' => 'https://example.com/renewal',
        ])->assertRedirect(route('admin.calculator_settings.index'));

        $this->withHeaders($this->apiHeaders())
            ->getJson('/api/calculator-settings')
            ->assertOk()
            ->assertJsonPath('data.bnpl_calculator.url', 'https://example.com/bnpl')
            ->assertJsonPath('data.renewal_calculator.url', 'https://example.com/renewal');

        // Clear one URL and verify cache invalidation
        $this->put('/admin/calculator-settings', [
            'bnpl_calculator_url' => '',
            'renewal_calculator_url' => 'https://example.com/renewal-v2',
        ])->assertRedirect(route('admin.calculator_settings.index'));

        $this->withHeaders($this->apiHeaders())
            ->getJson('/api/calculator-settings')
            ->assertOk()
            ->assertJsonPath('data.bnpl_calculator.url', null)
            ->assertJsonPath('data.renewal_calculator.url', 'https://example.com/renewal-v2');
    }
}
