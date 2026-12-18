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

    private function contactData(): array
    {
        return [
            'first_name' => 'Иван',
            'last_name' => 'Иванов',
            'phone' => '+375291234567',
            'email' => 'ivan@test.com',
            'address' => 'Минск, ул. Примерная, 1',
        ];
    }

    private function orderData(string $productName = 'Phone', int $quantity = 2): array
    {
        return $this->contactData() + [
            'items' => [
                ['name' => $productName, 'price' => 1000, 'quantity' => $quantity],
            ],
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

    public function test_order_is_created_with_items(): void
    {
        Http::fake();
        $product = $this->makeProduct();

        $this->postJson('/api/orders', $this->orderData())->assertStatus(201);

        $this->assertDatabaseHas('orders', [
            'total_price' => 2000,
            'phone' => '+375291234567',
            'address' => 'Минск, ул. Примерная, 1',
        ]);
        $this->assertDatabaseHas('order_items', [
            'product_id' => $product->id,
            'quantity' => 2,
        ]);
    }

    public function test_order_requires_contact_data(): void
    {
        $this->postJson('/api/orders', [])->assertStatus(422);
    }

    public function test_order_requires_items(): void
    {
        $this->postJson('/api/orders', $this->contactData())
            ->assertStatus(422)
            ->assertJsonValidationErrors('items');
    }

    public function test_order_with_unknown_product_fails(): void
    {
        Http::fake();
        $this->makeProduct();

        $this->postJson('/api/orders', $this->orderData('Несуществующий товар'))
            ->assertStatus(422);

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_order_is_sent_to_telegram(): void
    {
        Http::fake();
        config([
            'services.telegram.token' => 'test-token',
            'services.telegram.chat_id' => '-100123',
        ]);
        $this->makeProduct();

        $this->postJson('/api/orders', $this->orderData())->assertStatus(201);

        Http::assertSent(function ($request) {
            return str_contains($request->url(), 'api.telegram.org/bottest-token/sendMessage')
                && $request['chat_id'] === '-100123'
                && str_contains($request['text'], 'Иван');
        });
    }
}
