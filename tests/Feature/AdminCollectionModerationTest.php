<?php

namespace Tests\Feature;

use App\Models\Collection;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCollectionModerationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_hide_public_collection_and_action_is_logged(): void
    {
        $admin = User::factory()->create();
        $admin->role = 'admin';
        $admin->save();

        $owner = User::factory()->create();

        $collection = Collection::create([
            'user_id' => $owner->id,
            'name' => 'Colección pública',
            'is_public' => true,
            'is_hidden' => false,
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.collections.hide', $collection))
            ->assertRedirect(route('admin.collections.index'));

        $this->assertDatabaseHas('collections', [
            'id' => $collection->id,
            'is_hidden' => true,
        ]);

        $this->assertDatabaseHas('admin_activity_logs', [
            'user_id' => $admin->id,
            'action' => 'collection.hidden',
            'subject_id' => $collection->id,
        ]);
    }

    public function test_admin_cannot_hide_private_collection(): void
    {
        $admin = User::factory()->create();
        $admin->role = 'admin';
        $admin->save();

        $owner = User::factory()->create();

        $collection = Collection::create([
            'user_id' => $owner->id,
            'name' => 'Colección privada',
            'is_public' => false,
            'is_hidden' => false,
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.collections.hide', $collection))
            ->assertForbidden();

        $this->assertDatabaseHas('collections', [
            'id' => $collection->id,
            'is_hidden' => false,
        ]);
    }

    public function test_admin_can_restore_hidden_public_collection_and_action_is_logged(): void
    {
        $admin = User::factory()->create();
        $admin->role = 'admin';
        $admin->save();

        $owner = User::factory()->create();

        $collection = Collection::create([
            'user_id' => $owner->id,
            'name' => 'Colección oculta',
            'is_public' => true,
            'is_hidden' => true,
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.collections.restore', $collection))
            ->assertRedirect(route('admin.collections.index'));

        $this->assertDatabaseHas('collections', [
            'id' => $collection->id,
            'is_hidden' => false,
        ]);

        $this->assertDatabaseHas('admin_activity_logs', [
            'user_id' => $admin->id,
            'action' => 'collection.restored',
            'subject_id' => $collection->id,
        ]);
    }
}