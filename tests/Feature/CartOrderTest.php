<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class CartOrderTest extends TestCase
{
    use RefreshDatabase;

    private function makeProduct(): Product
    {
        $category = Category::forceCreate(['name' => 'Телефоны', 'slug' => 'phones']);

        return Product::forceCreate([
            'category_id' => $category->id,
            'name' => 'Phone',
            'specs' => 'test',
            'price' => '1000 BYN',
            'stock' => 5,
            'sold' => 0,
            'image' => '/test.jpg',
        ]);
    }

    private function orderData(): array
    {
        return [
            'first_name' => 'Иван',
            'last_name' => 'Иванов',
            'phone' => '+375291234567',
            'email' => 'ivan@test.com',
            'address' => 'Минск, ул. Примерная, 1',
        ];
    }

    public function test_cart_requires_auth(): void
    {
        $this->getJson('/api/cart')->assertStatus(401);
    }

    public function test_user_can_add_product_to_cart(): void
    {
        Sanctum::actingAs(User::factory()->create());
        $product = $this->makeProduct();

        $this->postJson('/api/cart', ['product_id' => $product->id, 'quantity' => 2])
            ->assertSuccessful();

        $this->assertDatabaseHas('carts', ['product_id' => $product->id, 'quantity' => 2]);
    }

    public function test_order_is_created_from_cart(): void
    {
        Http::fake();
        $user = User::factory()->create();
        Sanctum::actingAs($user);
        $product = $this->makeProduct();

        $this->postJson('/api/cart', ['product_id' => $product->id, 'quantity' => 2])->assertSuccessful();
        $this->postJson('/api/orders', $this->orderData())->assertStatus(201);

        $this->assertDatabaseHas('orders', [
            'user_id' => $user->id,
            'total_price' => 2000,
            'phone' => '+375291234567',
            'address' => 'Минск, ул. Примерная, 1',
        ]);
        $this->assertDatabaseCount('carts', 0);
    }

    public function test_order_requires_contact_data(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->postJson('/api/orders', [])->assertStatus(422);
    }

    public function test_order_with_empty_cart_fails(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->postJson('/api/orders', $this->orderData())->assertStatus(400);
    }
}