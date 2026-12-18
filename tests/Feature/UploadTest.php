<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class UploadTest extends TestCase
{
    use RefreshDatabase;

    private function fakePng(): UploadedFile
    {
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkYPhfDwAChwGA60e6kgAAAABJRU5ErkJggg==');

        return UploadedFile::fake()->createWithContent('photo.png', $png);
    }

    public function test_guest_cannot_upload(): void
    {
        $this->postJson('/api/admin/upload', ['image' => $this->fakePng()])->assertStatus(401);
    }

    public function test_regular_user_cannot_upload(): void
    {
        Sanctum::actingAs(User::factory()->create(['role' => 'user']));

        $this->postJson('/api/admin/upload', ['image' => $this->fakePng()])->assertStatus(403);
    }

    public function test_admin_can_upload_image(): void
    {
        Sanctum::actingAs(User::factory()->create(['role' => 'admin']));

        $response = $this->postJson('/api/admin/upload', ['image' => $this->fakePng()])
            ->assertStatus(201);

        $url = $response->json('url');
        $path = public_path(ltrim($url, '/'));

        $this->assertStringStartsWith('/uploads/products/', $url);
        $this->assertFileExists($path);

        @unlink($path);
    }

    public function test_upload_rejects_non_image(): void
    {
        Sanctum::actingAs(User::factory()->create(['role' => 'admin']));

        $file = UploadedFile::fake()->create('notes.txt', 1, 'text/plain');

        $this->postJson('/api/admin/upload', ['image' => $file])
            ->assertStatus(422)
            ->assertJsonValidationErrors('image');
    }
}
