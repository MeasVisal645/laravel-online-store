<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartCheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_ajax_add_to_cart_endpoint_returns_json_with_the_new_count(): void
    {
        $product = Product::factory()->create(['stock' => 10]);

        $this->postJson(route('cart.add', $product), ['quantity' => 2])
            ->assertOk()
            ->assertJson(['ok' => true, 'count' => 2]);

        $this->postJson(route('cart.add', $product), ['quantity' => 1])
            ->assertJson(['count' => 3]);
    }

    public function test_adding_an_out_of_stock_product_returns_a_json_error(): void
    {
        $product = Product::factory()->create(['stock' => 0]);

        $this->postJson(route('cart.add', $product))
            ->assertStatus(422)
            ->assertJson(['ok' => false, 'count' => 0]);
    }

    public function test_cart_quantity_is_validated(): void
    {
        $product = Product::factory()->create();

        $this->postJson(route('cart.add', $product), ['quantity' => 0])
            ->assertStatus(422)
            ->assertJsonValidationErrors('quantity');
    }

    public function test_a_customer_can_update_and_remove_cart_items(): void
    {
        $product = Product::factory()->create(['stock' => 10]);

        $this->withSession(['cart' => [$product->id => 1]])
            ->patch(route('cart.update', $product), ['quantity' => 3])
            ->assertRedirect(route('cart.index'));

        $this->assertSame(3, session('cart')[$product->id]);

        $this->delete(route('cart.remove', $product))
            ->assertRedirect(route('cart.index'));

        $this->assertArrayNotHasKey($product->id, session('cart', []));
    }

    public function test_updating_cart_quantity_to_zero_removes_the_item(): void
    {
        $product = Product::factory()->create();

        $this->withSession(['cart' => [$product->id => 2]])
            ->patch(route('cart.update', $product), ['quantity' => 0])
            ->assertRedirect(route('cart.index'));

        $this->assertArrayNotHasKey($product->id, session('cart', []));
    }

    public function test_checkout_requires_login(): void
    {
        $product = Product::factory()->create();

        $this->withSession(['cart' => [$product->id => 1]])
            ->get(route('checkout.create'))
            ->assertRedirect(route('login'));
    }

    public function test_checkout_creates_the_order_and_decrements_stock(): void
    {
        $user = User::factory()->create();
        $a = Product::factory()->create(['price' => 10.00, 'stock' => 10]);
        $b = Product::factory()->create(['price' => 5.50, 'stock' => 4]);

        $this->actingAs($user)
            ->withSession(['cart' => [$a->id => 2, $b->id => 1]])
            ->post(route('checkout.store'), ['shipping_address' => '12 Example Street, Phnom Penh'])
            ->assertRedirect();

        $order = Order::firstOrFail();
        $this->assertSame($user->id, $order->user_id);
        $this->assertEquals(25.50, (float) $order->total);
        $this->assertDatabaseHas('order_items', ['order_id' => $order->id, 'product_id' => $a->id, 'quantity' => 2]);
        $this->assertDatabaseHas('order_items', ['order_id' => $order->id, 'product_id' => $b->id, 'quantity' => 1]);
        $this->assertSame(8, $a->fresh()->stock);
        $this->assertSame(3, $b->fresh()->stock);
        $this->assertSessionMissing('cart');
    }

    public function test_checkout_validates_the_address(): void
    {
        $product = Product::factory()->create();

        $this->actingAs(User::factory()->create())
            ->withSession(['cart' => [$product->id => 1]])
            ->post(route('checkout.store'), ['shipping_address' => ''])
            ->assertSessionHasErrors('shipping_address');

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_checkout_rolls_back_when_stock_is_insufficient(): void
    {
        $product = Product::factory()->create(['stock' => 1]);

        $this->actingAs(User::factory()->create())
            ->withSession(['cart' => [$product->id => 5]])
            ->post(route('checkout.store'), ['shipping_address' => '12 Example Street, Phnom Penh'])
            ->assertSessionHasErrors('cart');

        $this->assertDatabaseCount('orders', 0);
        $this->assertSame(1, $product->fresh()->stock);
    }
}
