<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Category;
use App\Models\Item;
use App\Models\Location;
use App\Models\Unit;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Phase1InventoryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_users_can_login_with_username_or_email_and_logout_records_audit_log(): void
    {
        $response = $this->post('/login', [
            'login' => 'admin',
            'password' => 'password',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticated();
        $this->assertNotNull(User::where('username', 'admin')->first()->last_login_at);
        $this->assertDatabaseHas('audit_logs', ['action' => 'login', 'module' => 'auth']);

        $logout = $this->post('/logout');
        $logout->assertRedirect('/login');
        $this->assertGuest();
        $this->assertNotNull(User::where('username', 'admin')->first()->last_logout_at);
        $this->assertDatabaseHas('audit_logs', ['action' => 'logout', 'module' => 'auth']);
    }

    public function test_inactive_user_cannot_login(): void
    {
        $staff = User::where('username', 'staff')->first();
        $staff->update(['is_active' => false]);

        $response = $this->post('/login', [
            'login' => 'staff@fnb.test',
            'password' => 'password',
        ]);

        $response->assertSessionHasErrors('login');
        $this->assertGuest();
    }

    public function test_role_protection_for_user_management_and_master_data(): void
    {
        $staff = User::where('username', 'staff')->first();
        $gudang = User::where('username', 'gudang')->first();
        $admin = User::where('username', 'admin')->first();

        // Staff cannot access user management or create items
        $this->actingAs($staff)->get('/users')->assertForbidden();
        $this->actingAs($staff)->get('/items/create')->assertForbidden();
        $this->actingAs($staff)->get('/items')->assertOk();

        // Petugas Gudang cannot access user management, but can access item creation
        $this->actingAs($gudang)->get('/users')->assertForbidden();
        $this->actingAs($gudang)->get('/items/create')->assertOk();

        // Admin can access user management
        $this->actingAs($admin)->get('/users')->assertOk();
    }

    public function test_admin_can_create_user_and_toggle_status_with_audit_log(): void
    {
        $admin = User::where('username', 'admin')->first();

        $this->actingAs($admin)->post('/users', [
            'name' => 'Staff Baru',
            'username' => 'staff_baru',
            'email' => 'staff_baru@fnb.test',
            'role' => 'staff',
            'is_active' => '1',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect('/users');

        $newUser = User::where('username', 'staff_baru')->first();
        $this->assertNotNull($newUser);
        $this->assertTrue($newUser->is_active);
        $this->assertDatabaseHas('audit_logs', ['action' => 'create', 'module' => 'users', 'record_id' => $newUser->id]);

        $this->actingAs($admin)->patch("/users/{$newUser->id}/toggle-status")
            ->assertRedirect('/users');

        $this->assertFalse($newUser->fresh()->is_active);
    }

    public function test_item_current_stock_cannot_be_edited_manually_via_master_update(): void
    {
        $gudang = User::where('username', 'gudang')->first();
        $item = Item::first();
        $originalStock = $item->current_stock;

        $this->actingAs($gudang)->put("/items/{$item->id}", [
            'sku' => $item->sku,
            'name' => $item->name . ' Updated',
            'category_id' => $item->category_id,
            'unit_id' => $item->unit_id,
            'default_location_id' => $item->default_location_id,
            'shelf_life_days' => $item->shelf_life_days,
            'min_stock' => $item->min_stock,
            'current_stock' => 99999,
            'is_active' => '1',
        ])->assertRedirect('/items');

        $fresh = $item->fresh();
        $this->assertEquals($item->name . ' Updated', $fresh->name);
        $this->assertEquals((float) $originalStock, (float) $fresh->current_stock);
    }

    public function test_category_unit_and_location_cannot_be_deleted_when_in_use(): void
    {
        $admin = User::where('username', 'admin')->first();
        $item = Item::first();

        $this->actingAs($admin)->delete("/categories/{$item->category_id}")
            ->assertSessionHas('error');
        $this->assertDatabaseHas('categories', ['id' => $item->category_id]);

        $this->actingAs($admin)->delete("/units/{$item->unit_id}")
            ->assertSessionHas('error');
        $this->assertDatabaseHas('units', ['id' => $item->unit_id]);

        if ($item->default_location_id) {
            $this->actingAs($admin)->delete("/locations/{$item->default_location_id}")
                ->assertSessionHas('error');
            $this->assertDatabaseHas('locations', ['id' => $item->default_location_id]);
        }
    }

    public function test_all_phase_1_index_pages_render_for_admin(): void
    {
        $admin = User::where('username', 'admin')->first();

        foreach (['/dashboard', '/users', '/items', '/categories', '/units', '/suppliers', '/locations'] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }
}
