<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactValidationTest extends TestCase
{
    use RefreshDatabase;

    private function orderData(array $override = []): array
    {
        return array_merge([
            'first_name' => 'Иван',
            'last_name' => 'Иванов',
            'phone' => '+375291234567',
            'email' => 'ivan@test.com',
            'address' => 'Минск, ул. Примерная, 1',
            'items' => [['name' => 'Phone', 'price' => 1000, 'quantity' => 1]],
        ], $override);
    }

    public function test_order_rejects_short_phone(): void
    {
        $this->postJson('/api/orders', $this->orderData(['phone' => '+37533']))
            ->assertStatus(422)
            ->assertJsonValidationErrors('phone');
    }

    public function test_order_rejects_phone_without_plus(): void
    {
        $this->postJson('/api/orders', $this->orderData(['phone' => '375291234567']))
            ->assertStatus(422)
            ->assertJsonValidationErrors('phone');
    }

    public function test_order_rejects_email_without_domain_zone(): void
    {
        $this->postJson('/api/orders', $this->orderData(['email' => 'ivan@test']))
            ->assertStatus(422)
            ->assertJsonValidationErrors('email');
    }

    public function test_register_rejects_email_without_domain_zone(): void
    {
        $this->postJson('/api/register', [
            'name' => 'Иван',
            'email' => 'user@domain',
            'password' => 'secret1',
        ])->assertStatus(422)->assertJsonValidationErrors('email');
    }

    public function test_feedback_rejects_short_phone(): void
    {
        $this->postJson('/api/feedbacks', [
            'name' => 'Иван',
            'email' => 'ivan@test.com',
            'phone' => '+37533',
            'message' => 'Тестовое сообщение',
        ])->assertStatus(422)->assertJsonValidationErrors('phone');
    }

    public function test_feedback_phone_with_separators_is_normalized(): void
    {
        $this->postJson('/api/feedbacks', [
            'name' => 'Иван',
            'email' => 'ivan@test.com',
            'phone' => '+375 (29) 123-45-67',
            'message' => 'Тестовое сообщение',
        ])->assertSuccessful();

        $this->assertDatabaseHas('feedbacks', ['phone' => '+375291234567']);
    }
}
