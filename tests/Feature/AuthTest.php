<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register(): void
    {
        $this->postJson('/api/register', [
            'name' => 'Test',
            'email' => 't@t.com',
            'password' => 'secret1',
        ])->assertSuccessful()->assertJsonStructure(['message', 'user', 'token']);

        $this->assertDatabaseHas('users', ['email' => 't@t.com']);
    }

    public function test_register_validation_fails(): void
    {
        $this->postJson('/api/register', ['email' => 'bad'])->assertStatus(422);
    }

    public function test_user_can_login(): void
    {
        User::factory()->create(['email' => 'a@a.com', 'password' => 'secret1']);

        $this->postJson('/api/login', ['email' => 'a@a.com', 'password' => 'secret1'])
            ->assertSuccessful()
            ->assertJsonStructure(['token']);
    }

    public function test_login_with_wrong_password_fails(): void
    {
        User::factory()->create(['email' => 'a@a.com', 'password' => 'secret1']);

        $this->postJson('/api/login', ['email' => 'a@a.com', 'password' => 'wrong'])
            ->assertStatus(422);
    }
}