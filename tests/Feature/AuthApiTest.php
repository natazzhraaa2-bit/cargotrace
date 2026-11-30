<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_register_via_api(): void
    {
        $response = $this->postJson('/api/register', [
            'name'                  => 'Test Customer',
            'email'                 => 'newcustomer@cargotrace.test',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
            'company'               => 'PT Test Logistik',
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure(['message', 'user' => ['id', 'name', 'email', 'role'], 'token', 'token_type']);

        $this->assertDatabaseHas('users', [
            'email' => 'newcustomer@cargotrace.test',
            'role'  => 'customer',
        ]);
    }

    public function test_user_can_login_with_valid_credentials(): void
    {
        User::create([
            'name'      => 'Operator',
            'email'     => 'op@cargotrace.test',
            'password'  => Hash::make('password123'),
            'role'      => 'operator',
            'is_active' => true,
        ]);

        $response = $this->postJson('/api/login', [
            'email'    => 'op@cargotrace.test',
            'password' => 'password123',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure(['message', 'user', 'token', 'token_type']);
    }

    public function test_login_fails_with_invalid_credentials(): void
    {
        User::create([
            'name'      => 'Operator',
            'email'     => 'op@cargotrace.test',
            'password'  => Hash::make('password123'),
            'role'      => 'operator',
            'is_active' => true,
        ]);

        $response = $this->postJson('/api/login', [
            'email'    => 'op@cargotrace.test',
            'password' => 'wrong-password',
        ]);

        $response->assertStatus(401);
    }

    public function test_unauthenticated_access_returns_401(): void
    {
        $this->getJson('/api/user')->assertStatus(401);
        $this->getJson('/api/shipments')->assertStatus(401);
    }

    public function test_authenticated_user_can_fetch_profile_and_logout(): void
    {
        $user = User::create([
            'name'      => 'Customer',
            'email'     => 'cust@cargotrace.test',
            'password'  => Hash::make('password123'),
            'role'      => 'customer',
            'is_active' => true,
        ]);

        $token = $user->createToken('test-token')->plainTextToken;

        $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/user')
            ->assertStatus(200)
            ->assertJsonPath('user.email', 'cust@cargotrace.test');

        $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/logout')
            ->assertStatus(200);
    }
}
