<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_guest_can_view_the_catalog(): void
    {
        $product = Product::factory()->create(['name' => 'Garden Hose']);

        $this->get(route('shop.index'))->assertOk()->assertSee('Garden Hose');
        $this->get(route('shop.show', $product->slug))->assertOk()->assertSee('Garden Hose');
    }

    public function test_search_narrows_the_product_list(): void
    {
        Product::factory()->create(['name' => 'Red Shoes']);
        Product::factory()->create(['name' => 'Blue Lamp']);

        $this->get(route('shop.index', ['q' => 'Shoes']))
            ->assertOk()
            ->assertSee('Red Shoes')
            ->assertDontSee('Blue Lamp');
    }

    public function test_category_filter_narrows_the_product_list(): void
    {
        $shoes = Category::factory()->create(['name' => 'Footwear', 'slug' => 'footwear']);
        $home = Category::factory()->create(['name' => 'Homeware', 'slug' => 'homeware']);
        Product::factory()->for($shoes)->create(['name' => 'Trail Runner']);
        Product::factory()->for($home)->create(['name' => 'Tea Towel']);

        $this->get(route('shop.index', ['category' => 'footwear']))
            ->assertSee('Trail Runner')
            ->assertDontSee('Tea Towel');
    }

    public function test_inactive_products_are_hidden(): void
    {
        $product = Product::factory()->create(['name' => 'Secret Item', 'is_active' => false]);

        $this->get(route('shop.index'))->assertDontSee('Secret Item');
        $this->get(route('shop.show', $product->slug))->assertNotFound();
    }

    public function test_user_input_is_escaped_in_the_search_box(): void
    {
        $this->get(route('shop.index', ['q' => '<script>alert(1)</script>']))
            ->assertOk()
            ->assertDontSee('<script>alert(1)</script>', false);
    }
}
