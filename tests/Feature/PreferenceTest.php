<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PreferenceTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_switch_language_in_session(): void
    {
        $this->post(route('preferences.update'), ['locale' => 'en'])->assertRedirect();
        $this->assertSame('en', session('locale'));
    }

        public function test_invalid_values_are_rejected(): void
    {
        $this->post(route('preferences.update'), ['locale' => 'fr'])->assertSessionHasErrors('locale');
    }

    public function test_language_is_saved_per_user(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('preferences.update'), ['locale' => 'en']);

        $this->assertSame('en', $user->refresh()->locale);
    }

    public function test_navigation_follows_user_language(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/dashboard')->assertSee('Tugas saya');

        $this->actingAs($user)->post(route('preferences.update'), ['locale' => 'en']);
        $this->actingAs($user)->get('/dashboard')->assertSee('My tasks')->assertDontSee('Tugas saya');
    }
}