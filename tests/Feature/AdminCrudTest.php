<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Association;
use App\Models\EmergencyInfo;
use App\Models\Hotel;
use App\Models\Restaurant;
use App\Models\Role;
use App\Models\Transportation;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
        $this->admin = User::factory()->admin()->create();
    }

    public function test_admin_dashboard_and_all_resource_views_render(): void
    {
        $association = Association::factory()->create();
        $hotel = Hotel::factory()->create();
        $restaurant = Restaurant::factory()->create();
        $emergency = EmergencyInfo::factory()->create();
        $transport = Transportation::factory()->create();
        $role = Role::query()->where('slug', UserRole::Member->value)->firstOrFail();

        $views = [
            '/admin',
            '/admin/associations',
            '/admin/associations/create',
            "/admin/associations/{$association->id}",
            "/admin/associations/{$association->id}/edit",
            '/admin/hotels',
            '/admin/hotels/create',
            "/admin/hotels/{$hotel->id}",
            "/admin/hotels/{$hotel->id}/edit",
            '/admin/restaurants',
            '/admin/restaurants/create',
            "/admin/restaurants/{$restaurant->id}",
            "/admin/restaurants/{$restaurant->id}/edit",
            '/admin/emergency-infos',
            '/admin/emergency-infos/create',
            "/admin/emergency-infos/{$emergency->id}",
            "/admin/emergency-infos/{$emergency->id}/edit",
            '/admin/transportations',
            '/admin/transportations/create',
            "/admin/transportations/{$transport->id}",
            "/admin/transportations/{$transport->id}/edit",
            '/admin/users',
            '/admin/users/create',
            "/admin/users/{$this->admin->id}",
            "/admin/users/{$this->admin->id}/edit",
            '/admin/roles',
            '/admin/roles/create',
            "/admin/roles/{$role->id}",
            "/admin/roles/{$role->id}/edit",
        ];

        foreach ($views as $uri) {
            $this->actingAs($this->admin)->get($uri)->assertOk();
        }
    }

    public function test_admin_can_crud_soft_delete_restore_and_force_delete_associations(): void
    {
        $this->actingAs($this->admin)
            ->post('/admin/associations', [
                'name' => 'Sylhet Association',
                'district' => 'Sylhet',
                'description' => 'Student support team.',
            ])
            ->assertRedirect('/admin/associations');

        $association = Association::query()->where('name', 'Sylhet Association')->firstOrFail();

        $this->actingAs($this->admin)
            ->put("/admin/associations/{$association->id}", [
                'name' => 'Sylhet Divisional Association',
                'district' => 'Sylhet',
                'description' => 'Updated support details.',
            ])
            ->assertRedirect('/admin/associations');

        $this->assertDatabaseHas('associations', ['name' => 'Sylhet Divisional Association']);

        $this->actingAs($this->admin)
            ->delete("/admin/associations/{$association->id}")
            ->assertRedirect('/admin/associations');

        $this->assertSoftDeleted('associations', ['id' => $association->id]);

        $this->actingAs($this->admin)
            ->get('/admin/associations?trashed=1')
            ->assertOk()
            ->assertSee('Sylhet Divisional Association');

        $this->actingAs($this->admin)
            ->post("/admin/associations/{$association->id}/restore")
            ->assertRedirect('/admin/associations?trashed=1');

        $this->assertNotSoftDeleted('associations', ['id' => $association->id]);

        $this->actingAs($this->admin)
            ->delete("/admin/associations/{$association->id}")
            ->assertRedirect('/admin/associations');

        $this->actingAs($this->admin)
            ->delete("/admin/associations/{$association->id}/force-delete")
            ->assertRedirect('/admin/associations?trashed=1');

        $this->assertDatabaseMissing('associations', ['id' => $association->id]);
    }

    public function test_admin_can_bulk_destroy_and_manage_all_helpline_resources(): void
    {
        $routes = Transportation::factory()->count(2)->create();

        $this->actingAs($this->admin)
            ->post('/admin/transportations/bulk-destroy', [
                'ids' => $routes->pluck('id')->all(),
            ])
            ->assertRedirect('/admin/transportations');

        foreach ($routes as $route) {
            $this->assertSoftDeleted('transportations', ['id' => $route->id]);
        }

        $this->actingAs($this->admin)->post('/admin/hotels', [
            'name' => 'Rose View Hotel',
            'address' => 'Uposhohor, Sylhet',
            'phone' => '01700-000000',
            'description' => '5-star hotel in Uposhohor.',
        ])->assertRedirect('/admin/hotels');

        $hotel = Hotel::query()->where('name', 'Rose View Hotel')->firstOrFail();

        $this->actingAs($this->admin)->put("/admin/hotels/{$hotel->id}", [
            'name' => 'Rose View Hotel Sylhet',
            'address' => 'Uposhohor, Sylhet',
            'phone' => '01700-000000',
            'description' => 'Updated description.',
        ])->assertRedirect('/admin/hotels');

        $this->actingAs($this->admin)->post('/admin/restaurants', [
            'name' => 'Woondaal King Kebab',
            'address' => 'Zindabazar, Sylhet',
            'phone' => '01700-111111',
            'description' => 'Grill and dining.',
        ])->assertRedirect('/admin/restaurants');

        $this->actingAs($this->admin)->post('/admin/emergency-infos', [
            'title' => 'SUST Proctor Office',
            'category' => 'Security',
            'phone' => '999',
            'description' => 'Campus security assistance.',
        ])->assertRedirect('/admin/emergency-infos');

        $this->assertDatabaseHas('hotels', ['name' => 'Rose View Hotel Sylhet']);
        $this->assertDatabaseHas('restaurants', ['name' => 'Woondaal King Kebab']);
        $this->assertDatabaseHas('emergency_infos', ['title' => 'SUST Proctor Office']);
    }

    public function test_admin_can_manage_users_and_custom_roles_with_guards(): void
    {
        $adminRole = Role::query()->where('slug', UserRole::Admin->value)->firstOrFail();
        $memberRole = Role::query()->where('slug', UserRole::Member->value)->firstOrFail();

        $this->actingAs($this->admin)->post('/admin/roles', [
            'name' => 'Content Editor',
        ])->assertRedirect('/admin/roles');

        $editorRole = Role::query()->where('slug', 'content-editor')->firstOrFail();

        $this->actingAs($this->admin)->post('/admin/users', [
            'name' => 'Editor User',
            'email' => 'editor@sust.test',
            'password' => 'password123',
            'role_id' => $editorRole->id,
        ])->assertRedirect('/admin/users');

        $editor = User::query()->where('email', 'editor@sust.test')->firstOrFail();

        $this->actingAs($this->admin)->put("/admin/users/{$editor->id}", [
            'name' => 'Updated Editor',
            'email' => 'editor@sust.test',
            'role_id' => $memberRole->id,
        ])->assertRedirect('/admin/users');

        $this->assertSame('Updated Editor', $editor->fresh()->name);

        // Cannot delete own account or demote self
        $this->actingAs($this->admin)
            ->delete("/admin/users/{$this->admin->id}")
            ->assertSessionHasErrors('user');

        $this->actingAs($this->admin)
            ->put("/admin/users/{$this->admin->id}", [
                'name' => $this->admin->name,
                'email' => $this->admin->email,
                'role_id' => $memberRole->id,
            ])
            ->assertSessionHasErrors('role_id');

        // Cannot delete built-in role
        $this->actingAs($this->admin)
            ->delete("/admin/roles/{$adminRole->id}")
            ->assertSessionHasErrors('role');

        // Can delete unused custom role and non-self user
        $this->actingAs($this->admin)->delete("/admin/roles/{$editorRole->id}")->assertRedirect('/admin/roles');
        $this->actingAs($this->admin)->delete("/admin/users/{$editor->id}")->assertRedirect('/admin/users');

        $this->assertDatabaseMissing('roles', ['id' => $editorRole->id]);
        $this->assertDatabaseMissing('users', ['id' => $editor->id]);
    }
}
