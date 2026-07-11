<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Seed roles and default accounts
        $this->seed(RoleAndPermissionSeeder::class);
    }

    public function test_guest_cannot_access_user_management(): void
    {
        $response = $this->get(route('users.index'));
        $response->assertRedirect(route('login'));
    }

    public function test_non_admin_cannot_access_user_management(): void
    {
        $user = User::factory()->create();
        $user->assignRole('user');

        $response = $this->actingAs($user)->get(route('users.index'));
        $response->assertStatus(403);
    }

    public function test_admin_can_access_user_management_and_ajax_datatables(): void
    {
        $admin = User::role('admin')->first();

        $response = $this->actingAs($admin)->get(route('users.index'));
        $response->assertStatus(200);

        $responseAjax = $this->actingAs($admin)->get(route('users.index'), ['HTTP_X-Requested-With' => 'XMLHttpRequest']);
        $responseAjax->assertStatus(200);
        $responseAjax->assertJsonStructure(['data', 'draw', 'recordsTotal', 'recordsFiltered']);
    }

    public function test_admin_can_create_user_with_roles(): void
    {
        $admin = User::role('admin')->first();

        $userData = [
            'name' => 'New User Test',
            'email' => 'newuser@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'roles' => ['penulis']
        ];

        $response = $this->actingAs($admin)->post(route('users.store'), $userData);
        $response->assertRedirect(route('users.index'));

        $this->assertDatabaseHas('users', ['email' => 'newuser@example.com']);
        
        $createdUser = User::where('email', 'newuser@example.com')->first();
        $this->assertTrue($createdUser->hasRole('penulis'));
    }

    public function test_admin_cannot_delete_themselves(): void
    {
        $admin = User::role('admin')->first();

        $response = $this->actingAs($admin)->delete(route('users.destroy', $admin->id));
        $response->assertRedirect(route('users.index'));
        $response->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }
}
