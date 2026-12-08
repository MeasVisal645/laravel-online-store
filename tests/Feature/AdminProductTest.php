<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminProductTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->admin()->create();
    }

    /** @return array<string, mixed> */
    private function payload(array $overrides = []): array
    {
        return array_merge([
            'category_id' => Category::factory()->create()->id,
            'name'        => 'Test Lamp',
            'description' => 'A lamp.',
            'price'       => '19.99',
            'stock'       => 7,
            'is_active'   => 1,
        ], $overrides);
    }

    public function test_an_admin_can_create_a_product_with_an_image(): void
    {
        Storage::fake('public');

        $this->actingAs($this->admin())
            ->post(route('admin.products.store'), $this->payload(['images' => [UploadedFile::fake()->image('lamp.jpg')]]))
            ->assertRedirect(route('admin.products.index'));

        $product = Product::where('name', 'Test Lamp')->firstOrFail();
        $image = $product->images()->firstOrFail();

        $this->assertNotSame('lamp.jpg', basename($image->path)); // generated file name
        Storage::disk('public')->assertExists($image->path);
    }

    public function test_a_php_file_or_oversized_file_is_rejected(): void
    {
        Storage::fake('public');
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post(route('admin.products.store'), $this->payload(['images' => [UploadedFile::fake()->create('shell.php', 10, 'application/x-php')]]))
            ->assertSessionHasErrors('images.0');

        $this->actingAs($admin)
            ->post(route('admin.products.store'), $this->payload(['images' => [UploadedFile::fake()->image('huge.jpg')->size(5000)]]))
            ->assertSessionHasErrors('images.0');

        $this->assertDatabaseCount('products', 0);
    }

    public function test_product_input_is_validated(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.products.store'), ['name' => '', 'price' => 'abc', 'stock' => -1])
            ->assertSessionHasErrors(['category_id', 'name', 'price', 'stock']);
    }

    public function test_a_regular_user_cannot_create_a_product(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('admin.products.store'), $this->payload())
            ->assertForbidden();

        $this->assertDatabaseCount('products', 0);
    }

    public function test_an_admin_can_update_and_delete_a_product(): void
    {
        $admin = $this->admin();
        $product = Product::factory()->create(['name' => 'Old Name']);

        $this->actingAs($admin)
            ->put(route('admin.products.update', $product), $this->payload(['category_id' => $product->category_id, 'name' => 'New Name']))
            ->assertRedirect(route('admin.products.index'));
        $this->assertSame('New Name', $product->fresh()->name);

        $this->actingAs($admin)->delete(route('admin.products.destroy', $product))->assertRedirect();
        $this->assertModelMissing($product);
    }

    public function test_a_product_that_has_been_ordered_cannot_be_deleted(): void
    {
        $product = Product::factory()->create();
        $order = Order::factory()->create();
        $order->products()->attach($product->id, ['quantity' => 1, 'unit_price' => 10]);

        $this->actingAs($this->admin())
            ->delete(route('admin.products.destroy', $product))
            ->assertSessionHas('error');

        $this->assertModelExists($product);
    }
}
