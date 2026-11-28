<?php

namespace Tests\Feature;

use App\Models\Group;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GroupTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/groups')->assertRedirect('/login');
    }

    public function test_user_can_create_group_and_becomes_owner(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/groups', ['name' => 'Kelompok A', 'course_name' => 'Web Programming'])
            ->assertRedirect();

        $group = Group::firstOrFail();

        $this->assertMatchesRegularExpression('/^SYNC-[A-Z2-9]{4}$/', $group->invite_code);
        $this->assertDatabaseHas('group_user', [
            'group_id' => $group->id,
            'user_id' => $user->id,
            'role' => 'owner',
        ]);
    }

    public function test_group_name_is_required(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/groups', ['name' => ''])
            ->assertSessionHasErrors('name');
    }

    public function test_user_can_join_with_invite_code(): void
    {
        $owner = User::factory()->create();
        $member = User::factory()->create();
        $group = Group::create(['name' => 'Kelompok A', 'owner_id' => $owner->id]);

        $this->actingAs($member)
            ->post('/groups/join', ['invite_code' => strtolower($group->invite_code)])
            ->assertRedirect(route('groups.show', $group));

        $this->assertDatabaseHas('group_user', [
            'group_id' => $group->id,
            'user_id' => $member->id,
            'role' => 'member',
        ]);
    }

    public function test_joining_twice_does_not_duplicate_membership(): void
    {
        $owner = User::factory()->create();
        $member = User::factory()->create();
        $group = Group::create(['name' => 'Kelompok A', 'owner_id' => $owner->id]);

        $this->actingAs($member)->post('/groups/join', ['invite_code' => $group->invite_code]);
        $this->actingAs($member)->post('/groups/join', ['invite_code' => $group->invite_code]);

        $this->assertSame(2, $group->members()->count()); // owner + member
    }

    public function test_invalid_invite_code_shows_error(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/groups/join', ['invite_code' => 'SYNC-ZZZZ'])
            ->assertSessionHasErrors('invite_code');
    }

    public function test_non_member_cannot_view_group(): void
    {
        $owner = User::factory()->create();
        $outsider = User::factory()->create();
        $group = Group::create(['name' => 'Kelompok A', 'owner_id' => $owner->id]);

        $this->actingAs($outsider)->get(route('groups.show', $group))->assertForbidden();
    }

    public function test_member_can_view_group(): void
    {
        $owner = User::factory()->create();
        $group = Group::create(['name' => 'Kelompok A', 'owner_id' => $owner->id]);

        $this->actingAs($owner)
            ->get(route('groups.show', $group))
            ->assertOk()
            ->assertSee($group->invite_code);
    }
}
