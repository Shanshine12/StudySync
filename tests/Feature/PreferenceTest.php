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
        $this->post(route('preferences.update'), ['font_size' => 'huge'])->assertSessionHasErrors('font_size');
    }

    public function test_language_and_font_size_are_saved_per_user(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('preferences.update'), ['locale' => 'en', 'font_size' => 'large']);

        $user->refresh();
        $this->assertSame('en', $user->locale);
        $this->assertSame('large', $user->font_size);
    }

    public function test_navigation_follows_user_language(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/dashboard')->assertSee('Tugas saya');

        $this->actingAs($user)->post(route('preferences.update'), ['locale' => 'en']);
        $this->actingAs($user)->get('/dashboard')->assertSee('My tasks')->assertDontSee('Tugas saya');
    }
}