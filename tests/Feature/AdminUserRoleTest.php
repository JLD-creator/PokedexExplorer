<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminUserRoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_cannot_change_user_roles(): void
    {
        $admin = User::factory()->create();
        $admin->role = 'admin';
        $admin->save();

        $user = User::factory()->create();
        $user->role = 'user';
        $user->save();

        $this->actingAs($admin)
            ->patch(route('admin.users.update-role', $user), [
                'role' => 'admin',
            ])
            ->assertForbidden();

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'role' => 'user',
        ]);
    }

    public function test_owner_cannot_change_own_role(): void
    {
        $owner = User::factory()->create();
        $owner->role = 'owner';
        $owner->save();

        $this->actingAs($owner)
            ->patch(route('admin.users.update-role', $owner), [
                'role' => 'user',
            ])
            ->assertForbidden();

        $this->assertDatabaseHas('users', [
            'id' => $owner->id,
            'role' => 'owner',
        ]);
    }

    public function test_owner_cannot_assign_owner_role_to_another_user(): void
    {
        $owner = User::factory()->create();
        $owner->role = 'owner';
        $owner->save();

        $user = User::factory()->create();
        $user->role = 'user';
        $user->save();

        $this->actingAs($owner)
            ->from('/admin/users')
            ->patch(route('admin.users.update-role', $user), [
                'role' => 'owner',
            ])
            ->assertSessionHasErrors('role');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'role' => 'user',
        ]);
    }

    public function test_owner_can_promote_user_to_admin_and_action_is_logged(): void
    {
        $owner = User::factory()->create();
        $owner->role = 'owner';
        $owner->save();

        $user = User::factory()->create();
        $user->role = 'user';
        $user->save();

        $this->actingAs($owner)
            ->patch(route('admin.users.update-role', $user), [
                'role' => 'admin',
            ])
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'role' => 'admin',
        ]);

        $this->assertDatabaseHas('admin_activity_logs', [
            'user_id' => $owner->id,
            'action' => 'user.role_updated',
            'subject_id' => $user->id,
        ]);
    }
}