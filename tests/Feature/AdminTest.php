<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    private function productData(int $categoryId): array
    {
        return [
            'category_id' => $categoryId,
            'name' => 'Test Phone',
            'specs' => 'test specs',
            'price' => '1000 BYN',
            'stock' => 5,
            'image' => '/test.jpg',
        ];
    }

    private function makeProduct(): Product
    {
        $category = Category::forceCreate(['name' => 'Телефоны', 'slug' => 'phones']);

        return Product::forceCreate($this->productData($category->id) + ['sold' => 0]);
    }

    public function test_regular_user_cannot_create_product(): void
    {
        Sanctum::actingAs(User::factory()->create(['role' => 'user']));

        $this->postJson('/api/admin/products', [])->assertStatus(403);
    }

    public function test_admin_can_create_product(): void
    {
        Sanctum::actingAs(User::factory()->create(['role' => 'admin']));
        $category = Category::forceCreate(['name' => 'Телефоны', 'slug' => 'phones']);

        $this->postJson('/api/admin/products', $this->productData($category->id))->assertStatus(201);

        $this->assertDatabaseHas('products', ['name' => 'Test Phone']);
    }

    public function test_admin_product_validation_fails(): void
    {
        Sanctum::actingAs(User::factory()->create(['role' => 'admin']));

        $this->postJson('/api/admin/products', [])->assertStatus(422);
    }

    public function test_admin_can_update_product(): void
    {
        Sanctum::actingAs(User::factory()->create(['role' => 'admin']));
        $product = $this->makeProduct();

        $data = $this->productData($product->category_id);
        $data['name'] = 'Updated Phone';

        $this->putJson("/api/admin/products/{$product->id}", $data)->assertSuccessful();

        $this->assertDatabaseHas('products', ['id' => $product->id, 'name' => 'Updated Phone']);
    }

    public function test_regular_user_cannot_update_product(): void
    {
        Sanctum::actingAs(User::factory()->create(['role' => 'user']));
        $product = $this->makeProduct();

        $this->putJson("/api/admin/products/{$product->id}", [])->assertStatus(403);
    }

    public function test_admin_can_delete_product(): void
    {
        Sanctum::actingAs(User::factory()->create(['role' => 'admin']));
        $product = $this->makeProduct();

        $this->deleteJson("/api/admin/products/{$product->id}")->assertSuccessful();

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_regular_user_cannot_delete_product(): void
    {
        Sanctum::actingAs(User::factory()->create(['role' => 'user']));
        $product = $this->makeProduct();

        $this->deleteJson("/api/admin/products/{$product->id}")->assertStatus(403);
    }
}