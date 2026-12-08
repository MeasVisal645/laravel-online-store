<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_guest_is_redirected_away_from_the_admin_area(): void
    {
        $this->get(route('admin.products.index'))->assertRedirect(route('login'));
    }

    public function test_a_regular_user_gets_403_in_the_admin_area(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('admin.products.index'))
            ->assertForbidden();
    }

    public function test_an_admin_can_open_the_admin_area(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->get(route('admin.products.index'))
            ->assertOk();
    }

    public function test_a_user_cannot_view_another_users_order(): void
    {
        $order = Order::factory()->create();            // belongs to a different user
        $stranger = User::factory()->create();

        $this->actingAs($stranger)->get(route('orders.show', $order))->assertForbidden();
    }

    public function test_an_owner_and_an_admin_can_view_the_order(): void
    {
        $order = Order::factory()->create();

        $this->actingAs($order->user)->get(route('orders.show', $order))->assertOk();
        $this->actingAs(User::factory()->admin()->create())->get(route('orders.show', $order))->assertOk();
    }

    public function test_order_history_lists_only_my_orders(): void
    {
        $mine = Order::factory()->create(['shipping_address' => 'MY-ADDRESS-123 Main Street']);
        Order::factory()->create(['shipping_address' => 'OTHER-ADDRESS-999 Side Street']);

        $this->actingAs($mine->user)
            ->get(route('orders.index'))
            ->assertOk()
            ->assertSee('#' . $mine->id)
            ->assertViewHas('orders', fn ($orders) => $orders->count() === 1);
    }
}
