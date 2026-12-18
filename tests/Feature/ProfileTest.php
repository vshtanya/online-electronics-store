<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    private function profileData(array $override = []): array
    {
        return array_merge([
            'name' => 'Иван',
            'last_name' => 'Иванов',
            'email' => 'ivan@test.com',
            'phone' => '+375291234567',
            'address' => 'Минск, ул. Примерная, 1',
        ], $override);
    }

    public function test_guest_cannot_update_profile(): void
    {
        $this->putJson('/api/user', $this->profileData())->assertStatus(401);
    }

    public function test_user_can_update_profile(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $this->putJson('/api/user', $this->profileData())
            ->assertOk()
            ->assertJsonPath('user.last_name', 'Иванов');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'last_name' => 'Иванов',
            'phone' => '+375291234567',
            'address' => 'Минск, ул. Примерная, 1',
        ]);

        $this->getJson('/api/user')->assertOk()->assertJsonPath('phone', '+375291234567');
    }

    public function test_profile_phone_is_normalized(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $this->putJson('/api/user', $this->profileData(['phone' => '+375 (29) 123-45-67']))->assertOk();

        $this->assertDatabaseHas('users', ['id' => $user->id, 'phone' => '+375291234567']);
    }

    public function test_profile_rejects_bad_phone(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->putJson('/api/user', $this->profileData(['phone' => '+37533']))
            ->assertStatus(422)
            ->assertJsonValidationErrors('phone');
    }

    public function test_profile_rejects_email_taken_by_another_user(): void
    {
        User::factory()->create(['email' => 'taken@test.com']);
        Sanctum::actingAs(User::factory()->create());

        $this->putJson('/api/user', $this->profileData(['email' => 'taken@test.com']))
            ->assertStatus(422)
            ->assertJsonValidationErrors('email');
    }

    public function test_user_can_keep_own_email(): void
    {
        $user = User::factory()->create(['email' => 'own@test.com']);
        Sanctum::actingAs($user);

        $this->putJson('/api/user', $this->profileData(['email' => 'own@test.com']))->assertOk();
    }
}
