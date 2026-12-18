<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AdminOrdersTest extends TestCase
{
    use RefreshDatabase;

    private function makeProduct(int $stock = 5): Product
    {
        $category = Category::forceCreate(['name' => 'Телефоны', 'slug' => 'phones']);

        return Product::forceCreate([
            'category_id' => $category->id,
            'name' => 'Phone',
            'specs' => 'test',
            'price' => '1000 BYN',
            'stock' => $stock,
            'sold' => 0,
            'image' => '/test.jpg',
        ]);
    }

    private function makeOrder(Product $product, string $email = 'ivan@test.com', ?int $userId = null, string $status = 'processing'): Order
    {
        $order = Order::forceCreate([
            'user_id' => $userId,
            'status' => $status,
            'total_price' => 2000,
            'first_name' => 'Иван',
            'last_name' => 'Иванов',
            'phone' => '+375291234567',
            'email' => $email,
            'address' => 'Минск, ул. Примерная, 1',
        ]);

        OrderItem::forceCreate([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 2,
            'price' => 1000,
        ]);

        return $order;
    }

    private function actAsAdmin(): void
    {
        Sanctum::actingAs(User::factory()->create(['role' => 'admin']));
    }

    public function test_guest_cannot_see_admin_orders(): void
    {
        $this->getJson('/api/admin/orders')->assertStatus(401);
    }

    public function test_regular_user_cannot_see_admin_orders(): void
    {
        Sanctum::actingAs(User::factory()->create(['role' => 'user']));

        $this->getJson('/api/admin/orders')->assertStatus(403);
        $this->getJson('/api/admin/customers')->assertStatus(403);
    }

    public function test_admin_can_list_orders(): void
    {
        $this->makeOrder($this->makeProduct());
        $this->actAsAdmin();

        $this->getJson('/api/admin/orders')
            ->assertOk()
            ->assertJsonPath('data.0.customer.firstName', 'Иван')
            ->assertJsonPath('data.0.items.0.name', 'Phone')
            ->assertJsonPath('data.0.items.0.category', 'Телефоны')
            ->assertJsonPath('data.0.total', 2000)
            ->assertJsonPath('data.0.status', 'processing');
    }

    public function test_admin_can_change_order_status(): void
    {
        $order = $this->makeOrder($this->makeProduct());
        $this->actAsAdmin();

        $this->patchJson('/api/admin/orders/' . $order->id, ['status' => 'shipped'])
            ->assertOk()
            ->assertJsonPath('data.status', 'shipped');

        $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'shipped']);
    }

    public function test_invalid_order_status_is_rejected(): void
    {
        $order = $this->makeOrder($this->makeProduct());
        $this->actAsAdmin();

        $this->patchJson('/api/admin/orders/' . $order->id, ['status' => 'wrong'])
            ->assertStatus(422);
    }

    public function test_delivered_order_reduces_stock_only_once(): void
    {
        $product = $this->makeProduct(5);
        $order = $this->makeOrder($product);
        $this->actAsAdmin();

        $this->patchJson('/api/admin/orders/' . $order->id, ['status' => 'delivered'])->assertOk();
        $this->patchJson('/api/admin/orders/' . $order->id, ['status' => 'delivered'])->assertOk();

        $this->assertDatabaseHas('products', ['id' => $product->id, 'stock' => 3, 'sold' => 2]);
    }

    public function test_admin_can_delete_order(): void
    {
        $order = $this->makeOrder($this->makeProduct());
        $this->actAsAdmin();

        $this->deleteJson('/api/admin/orders/' . $order->id)->assertOk();

        $this->assertDatabaseMissing('orders', ['id' => $order->id]);
        $this->assertDatabaseCount('order_items', 0);
    }

    public function test_admin_customers_are_grouped_by_email(): void
    {
        $product = $this->makeProduct();
        $this->makeOrder($product, 'ivan@test.com');
        $this->makeOrder($product, 'ivan@test.com');
        $this->makeOrder($product, 'anna@test.com');
        $this->actAsAdmin();

        $response = $this->getJson('/api/admin/customers')->assertOk()->assertJsonCount(2);

        $ivan = collect($response->json())->firstWhere('email', 'ivan@test.com');
        $this->assertSame(2, $ivan['orders']);
        $this->assertEquals(4000, $ivan['totalSpent']);
    }

    public function test_user_sees_only_own_orders(): void
    {
        $product = $this->makeProduct();
        $user = User::factory()->create(['role' => 'user']);
        $this->makeOrder($product, 'ivan@test.com', $user->id);
        $this->makeOrder($product, 'other@test.com', null);
        Sanctum::actingAs($user);

        $this->getJson('/api/orders')
            ->assertOk()
            ->assertJsonCount(1, 'data');
    }
}
