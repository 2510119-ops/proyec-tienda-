<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StoreTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_page_displays_products(): void
    {
        Product::factory()->create([
            'name' => 'iPhone 15',
            'price' => 999.99,
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('iPhone 15');
    }

    public function test_guest_can_add_product_to_cart_and_view_it(): void
    {
        $product = Product::factory()->create([
            'name' => 'Samsung Galaxy S24',
            'price' => 799.99,
        ]);

        $response = $this->post('/cart/add', [
            'product_id' => $product->id,
            'quantity' => 1,
        ]);

        $response->assertRedirect('/cart');

        $this->get('/cart')
            ->assertStatus(200)
            ->assertSee('Samsung Galaxy S24');
    }

    public function test_admin_can_create_products(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)->post('/admin/products', [
            'name' => 'Pixel 8',
            'brand' => 'Google',
            'price' => 699.99,
            'stock' => 5,
            'description' => 'Nuevo Pixel',
        ]);

        $response->assertRedirect('/admin/products');
        $this->assertDatabaseHas('products', ['name' => 'Pixel 8']);
    }
}
