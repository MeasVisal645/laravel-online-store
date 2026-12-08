<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_admin_can_create_update_and_delete_a_category(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.categories.store'), ['name' => 'Accessories'])
            ->assertRedirect();

        $category = Category::where('name', 'Accessories')->firstOrFail();

        $this->actingAs($admin)
            ->put(route('admin.categories.update', $category), ['name' => 'Phone Accessories'])
            ->assertRedirect();

        $this->assertDatabaseHas('categories', ['id' => $category->id, 'name' => 'Phone Accessories']);

        $this->actingAs($admin)
            ->delete(route('admin.categories.destroy', $category))
            ->assertRedirect();

        $this->assertModelMissing($category);
    }

    public function test_a_category_with_products_cannot_be_deleted(): void
    {
        $admin = User::factory()->admin()->create();
        $product = Product::factory()->create();

        $this->actingAs($admin)
            ->delete(route('admin.categories.destroy', $product->category))
            ->assertSessionHas('error');

        $this->assertModelExists($product->category);
    }

    public function test_an_admin_can_update_an_order_status(): void
    {
        $admin = User::factory()->admin()->create();
        $order = Order::factory()->create(['status' => Order::STATUS_PENDING]);

        $this->actingAs($admin)
            ->patch(route('admin.orders.status', $order), ['status' => 'shipped'])
            ->assertRedirect();

        $this->assertSame('shipped', $order->fresh()->status);
    }

    public function test_an_invalid_order_status_is_rejected(): void
    {
        $admin = User::factory()->admin()->create();
        $order = Order::factory()->create(['status' => Order::STATUS_PENDING]);

        $this->actingAs($admin)
            ->patch(route('admin.orders.status', $order), ['status' => 'hacked'])
            ->assertSessionHasErrors('status');

        $this->assertSame(Order::STATUS_PENDING, $order->fresh()->status);
    }
}
