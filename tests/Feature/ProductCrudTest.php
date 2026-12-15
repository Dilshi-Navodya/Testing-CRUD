<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_products_index_lists_products(): void
    {
        Product::factory()->create(['name' => 'Wireless Mouse']);

        $this->get(route('products.index'))
            ->assertOk()
            ->assertSee('Wireless Mouse');
    }

    public function test_product_can_be_created(): void
    {
        $this->post(route('products.store'), [
            'name' => 'USB-C Hub',
            'description' => 'Seven ports',
            'price' => 6750.50,
            'stock' => 15,
        ])->assertRedirect(route('products.index'));

        $this->assertDatabaseHas('products', [
            'name' => 'USB-C Hub',
            'stock' => 15,
        ]);
    }

    public function test_product_requires_a_name(): void
    {
        $this->post(route('products.store'), [
            'name' => '',
            'price' => 100,
            'stock' => 1,
        ])->assertSessionHasErrors('name');

        $this->assertDatabaseCount('products', 0);
    }

    public function test_product_can_be_updated(): void
    {
        $product = Product::factory()->create(['name' => 'Old Name']);

        $this->put(route('products.update', $product), [
            'name' => 'New Name',
            'description' => $product->description,
            'price' => 9999.99,
            'stock' => 3,
        ])->assertRedirect(route('products.index'));

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'New Name',
            'stock' => 3,
        ]);
    }

    public function test_product_can_be_deleted(): void
    {
        $product = Product::factory()->create();

        $this->delete(route('products.destroy', $product))
            ->assertRedirect(route('products.index'));

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }
}
