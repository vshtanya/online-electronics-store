<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FeedbackTest extends TestCase
{
    use RefreshDatabase;

    private function data(): array
    {
        return [
            'name' => 'Ivan',
            'email' => 'ivan@test.com',
            'phone' => '+375291234567',
            'message' => 'Отличный магазин',
            'additional' => 'Перезвоните после 18:00',
        ];
    }

    public function test_api_feedback_is_saved(): void
    {
        $this->postJson('/api/feedbacks', $this->data())->assertStatus(201);

        $this->assertDatabaseHas('feedbacks', [
            'email' => 'ivan@test.com',
            'phone' => '+375291234567',
            'additional' => 'Перезвоните после 18:00',
        ]);
    }

    public function test_api_feedback_validation_fails(): void
    {
        $this->postJson('/api/feedbacks', ['name' => 'A'])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['email', 'phone', 'message']);
    }

    public function test_api_feedback_rejects_bad_phone(): void
    {
        $this->postJson('/api/feedbacks', array_merge($this->data(), ['phone' => 'abc']))
            ->assertStatus(422)
            ->assertJsonValidationErrors(['phone']);
    }

    public function test_feedback_page_is_available(): void
    {
        $this->get('/pages/feedback')->assertStatus(200)->assertSee('Обратная связь');
    }

    public function test_feedback_page_form_saves_data(): void
    {
        $this->post('/pages/feedback', $this->data())->assertRedirect('/pages/feedback');

        $this->assertDatabaseHas('feedbacks', ['email' => 'ivan@test.com']);
    }

    public function test_feedback_page_form_shows_validation_errors(): void
    {
        $this->post('/pages/feedback', [])
            ->assertSessionHasErrors(['name', 'email', 'phone', 'message']);
    }
}