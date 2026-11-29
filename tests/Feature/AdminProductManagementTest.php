<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminProductManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_and_non_admin_users_cannot_access_product_management(): void
    {
        $this->get(route('admin.products.index'))->assertRedirect('/admin/login');

        $user = User::factory()->create();

        $this->actingAs($user, 'web')
            ->get(route('admin.products.index'))
            ->assertForbidden();
    }

    public function test_admin_can_view_the_product_list_and_form(): void
    {
        $this->actingAs($this->createAdmin(), 'web')
            ->get(route('admin.products.index'))
            ->assertOk()
            ->assertSee('Product Management')
            ->assertSee('No products yet')
            ->assertSee(route('admin.products.create'));

        $this->get(route('admin.products.create'))
            ->assertOk()
            ->assertSee('name="name"', false)
            ->assertSee('name="price"', false)
            ->assertSee('name="stock_quantity"', false)
            ->assertSee('name="status"', false);
    }

    public function test_admin_can_search_by_complete_and_partial_product_name(): void
    {
        $admin = $this->createAdmin();
        Product::query()->create($this->productData(['name' => 'Premium Shirt']));
        Product::query()->create($this->productData(['name' => 'Cotton Shirt']));
        Product::query()->create($this->productData(['name' => 'Casual Shirt']));
        Product::query()->create($this->productData(['name' => 'Linen Tote']));

        $this->actingAs($admin, 'web')
            ->get(route('admin.products.index', ['search' => 'Premium Shirt']))
            ->assertOk()
            ->assertSee('Premium Shirt')
            ->assertDontSee('Cotton Shirt')
            ->assertDontSee('Linen Tote');

        $this->get(route('admin.products.index', ['search' => 'sHiRt']))
            ->assertOk()
            ->assertSee('Premium Shirt')
            ->assertSee('Cotton Shirt')
            ->assertSee('Casual Shirt')
            ->assertDontSee('Linen Tote')
            ->assertSee('value="sHiRt"', false);
    }

    public function test_search_without_matches_shows_a_clearable_no_results_message(): void
    {
        Product::query()->create($this->productData(['name' => 'Premium Shirt']));

        $this->actingAs($this->createAdmin(), 'web')
            ->get(route('admin.products.index', ['search' => 'nonexistent']))
            ->assertOk()
            ->assertSee('No matching products')
            ->assertSee('Clear filters')
            ->assertDontSee('No products yet');
    }

    public function test_status_filter_and_clear_show_the_expected_products(): void
    {
        $admin = $this->createAdmin();
        Product::query()->create($this->productData(['name' => 'Active Shirt', 'status' => 'active']));
        Product::query()->create($this->productData(['name' => 'Inactive Shirt', 'status' => 'inactive']));

        $this->actingAs($admin, 'web')
            ->get(route('admin.products.index', ['status' => 'active']))
            ->assertOk()
            ->assertSee('Active Shirt')
            ->assertDontSee('Inactive Shirt');

        $this->get(route('admin.products.index', ['status' => 'inactive']))
            ->assertOk()
            ->assertSee('Inactive Shirt')
            ->assertDontSee('Active Shirt');

        $this->get(route('admin.products.index'))
            ->assertOk()
            ->assertSee('Active Shirt')
            ->assertSee('Inactive Shirt');
    }

    public function test_search_and_status_filters_are_combined(): void
    {
        $admin = $this->createAdmin();
        Product::query()->create($this->productData(['name' => 'Active Shirt', 'status' => 'active']));
        Product::query()->create($this->productData(['name' => 'Inactive Shirt', 'status' => 'inactive']));
        Product::query()->create($this->productData(['name' => 'Active Trousers', 'status' => 'active']));

        $this->actingAs($admin, 'web')
            ->get(route('admin.products.index', ['search' => 'shirt', 'status' => 'active']))
            ->assertOk()
            ->assertSee('Active Shirt')
            ->assertDontSee('Inactive Shirt')
            ->assertDontSee('Active Trousers')
            ->assertSee('value="shirt"', false);

        $this->get(route('admin.products.index', ['search' => 'shirt', 'status' => 'inactive']))
            ->assertOk()
            ->assertSee('Inactive Shirt')
            ->assertDontSee('Active Shirt')
            ->assertDontSee('Active Trousers');
    }

    public function test_pagination_preserves_search_and_status_filters(): void
    {
        $admin = $this->createAdmin();

        foreach (range(1, 13) as $number) {
            Product::query()->create($this->productData([
                'name' => "Cotton Shirt {$number}",
                'status' => 'active',
            ]));
        }

        Product::query()->create($this->productData([
            'name' => 'Cotton Shirt Inactive',
            'status' => 'inactive',
        ]));

        $this->actingAs($admin, 'web')
            ->get(route('admin.products.index', ['search' => 'shirt', 'status' => 'active']))
            ->assertOk()
            ->assertSee('search=shirt', false)
            ->assertSee('status=active', false)
            ->assertSee('page=2', false);

        $this->get(route('admin.products.index', [
            'search' => 'shirt',
            'status' => 'active',
            'page' => 2,
        ]))
            ->assertOk()
            ->assertSee('Cotton Shirt 1')
            ->assertDontSee('Cotton Shirt Inactive')
            ->assertSee('value="shirt"', false);
    }

    public function test_invalid_search_and_status_filters_are_rejected(): void
    {
        $admin = $this->createAdmin();
        $this->actingAs($admin, 'web');

        $this->get(route('admin.products.index').'?search='.str_repeat('x', 192))
            ->assertRedirect(route('admin.products.index'))
            ->assertSessionHasErrors('search');

        $this->get(route('admin.products.index', ['status' => 'archived']))
            ->assertRedirect(route('admin.products.index'))
            ->assertSessionHasErrors('status');
    }

    public function test_product_list_displays_existing_images_and_a_placeholder_for_missing_images(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('products/available.png', 'image-content');

        Product::query()->create($this->productData([
            'name' => 'Product with image',
            'image' => 'products/available.png',
        ]));
        Product::query()->create($this->productData([
            'name' => 'Product without image',
            'image' => 'products/missing.png',
        ]));

        $this->actingAs($this->createAdmin(), 'web')
            ->get(route('admin.products.index'))
            ->assertOk()
            ->assertSee(Storage::disk('public')->url('products/available.png'), false)
            ->assertSee('No image for Product without image');
    }

    public function test_dashboard_and_products_share_navigation_with_correct_active_states(): void
    {
        $this->actingAs($this->createAdmin(), 'web');

        $dashboard = $this->get(route('admin.dashboard'))->assertOk();
        $dashboard
            ->assertSee('>Dashboard</span>', false)
            ->assertSee('>Products</span>', false);
        $this->assertMatchesRegularExpression(
            '/<a class="sidebar-link is-active" href="'.preg_quote(route('admin.dashboard'), '/').'"[^>]*aria-current="page"/',
            $dashboard->getContent(),
        );
        $this->assertMatchesRegularExpression(
            '/<a class="sidebar-link" href="'.preg_quote(route('admin.products.index'), '/').'"[^>]*>/',
            $dashboard->getContent(),
        );

        $products = $this->get(route('admin.products.index'))->assertOk();
        $products
            ->assertSee('>Dashboard</span>', false)
            ->assertSee('>Products</span>', false);
        $this->assertMatchesRegularExpression(
            '/<a class="sidebar-link" href="'.preg_quote(route('admin.dashboard'), '/').'"[^>]*>/',
            $products->getContent(),
        );
        $this->assertMatchesRegularExpression(
            '/<a class="sidebar-link is-active" href="'.preg_quote(route('admin.products.index'), '/').'"[^>]*aria-current="page"/',
            $products->getContent(),
        );
    }

    public function test_product_list_displays_status_badges_and_pagination(): void
    {
        $admin = $this->createAdmin();

        foreach (range(1, 13) as $number) {
            Product::query()->create($this->productData([
                'name' => "Product {$number}",
                'status' => $number % 2 === 0 ? 'active' : 'inactive',
            ]));
        }

        $this->actingAs($admin, 'web')
            ->get(route('admin.products.index'))
            ->assertOk()
            ->assertSee('is-active', false)
            ->assertSee('is-inactive', false)
            ->assertSee('page=2', false);
    }

    public function test_admin_can_create_product_and_upload_image(): void
    {
        Storage::fake('public');

        $image = UploadedFile::fake()->image('linen-shirt.webp');

        $this->actingAs($this->createAdmin(), 'web')
            ->post(route('admin.products.store'), [
                'name' => 'Linen Shirt',
                'description' => 'Soft cotton linen shirt.',
                'price' => '39.95',
                'stock_quantity' => 12,
                'image' => $image,
                'status' => 'active',
            ])
            ->assertRedirect(route('admin.products.index'))
            ->assertSessionHas('status', 'Product created successfully.');

        $product = Product::query()->firstOrFail();

        $this->assertSame('Linen Shirt', $product->name);
        $this->assertSame('39.95', $product->price);
        $this->assertSame(12, $product->stock_quantity);
        $this->assertSame('active', $product->status);
        $this->assertStringStartsWith('products/', $product->image);
        Storage::disk('public')->assertExists($product->image);
    }

    public function test_product_fields_are_required_and_invalid_values_are_rejected(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin, 'web')
            ->from(route('admin.products.create'))
            ->post(route('admin.products.store'), [])
            ->assertRedirect(route('admin.products.create'))
            ->assertSessionHasErrors(['name', 'price', 'stock_quantity', 'status']);

        $this->from(route('admin.products.create'))
            ->post(route('admin.products.store'), [
                'name' => 'Invalid product',
                'price' => '-1.00',
                'stock_quantity' => '-1',
                'status' => 'pending',
                'image' => UploadedFile::fake()->create('document.jpg', 10, 'text/plain'),
            ])
            ->assertRedirect(route('admin.products.create'))
            ->assertSessionHasErrors(['price', 'stock_quantity', 'status', 'image']);

        $this->assertDatabaseCount('products', 0);
    }

    public function test_admin_can_update_product_and_keep_image_when_no_replacement_is_uploaded(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('products/coat.png', 'existing-image');
        $product = Product::query()->create($this->productData([
            'image' => 'products/coat.png',
        ]));

        $this->actingAs($this->createAdmin(), 'web')
            ->put(route('admin.products.update', $product), [
                'name' => 'Updated Coat',
                'description' => 'Updated description.',
                'price' => '74.50',
                'stock_quantity' => 4,
                'status' => 'inactive',
            ])
            ->assertRedirect(route('admin.products.index'))
            ->assertSessionHas('status', 'Product updated successfully.');

        $product->refresh();
        $this->assertSame('Updated Coat', $product->name);
        $this->assertSame('74.50', $product->price);
        $this->assertSame(4, $product->stock_quantity);
        $this->assertSame('inactive', $product->status);
        $this->assertSame('products/coat.png', $product->image);
        Storage::disk('public')->assertExists('products/coat.png');
    }

    public function test_edit_form_shows_the_current_image_and_missing_images_gracefully(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('products/current.png', 'current-image');

        $product = Product::query()->create($this->productData([
            'image' => 'products/current.png',
        ]));

        $this->actingAs($this->createAdmin(), 'web')
            ->get(route('admin.products.edit', $product))
            ->assertOk()
            ->assertSee('value="Canvas Tote"', false)
            ->assertSee('Current product image')
            ->assertSee(Storage::disk('public')->url('products/current.png'), false);

        $product->update(['image' => 'products/missing.png']);

        $this->get(route('admin.products.edit', $product))
            ->assertOk()
            ->assertSee('The saved image is unavailable.');
    }

    public function test_admin_can_replace_a_product_image_and_the_old_file_is_removed(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('products/old.png', 'old-image');
        $product = Product::query()->create($this->productData([
            'image' => 'products/old.png',
        ]));

        $this->actingAs($this->createAdmin(), 'web')
            ->put(route('admin.products.update', $product), [
                'name' => $product->name,
                'description' => $product->description,
                'price' => $product->price,
                'stock_quantity' => $product->stock_quantity,
                'status' => 'active',
                'image' => UploadedFile::fake()->image('replacement.png'),
            ])
            ->assertRedirect(route('admin.products.index'));

        $product->refresh();
        $this->assertNotSame('products/old.png', $product->image);
        Storage::disk('public')->assertExists($product->image);
        Storage::disk('public')->assertMissing('products/old.png');
    }

    public function test_admin_can_delete_product_and_only_its_product_image(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('products/to-delete.png', 'product-image');
        Storage::disk('public')->put('unrelated/keep.png', 'unrelated-image');
        $product = Product::query()->create($this->productData([
            'image' => 'products/to-delete.png',
        ]));

        $this->actingAs($this->createAdmin(), 'web')
            ->delete(route('admin.products.destroy', $product))
            ->assertRedirect(route('admin.products.index'))
            ->assertSessionHas('status', 'Product deleted successfully.');

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
        Storage::disk('public')->assertMissing('products/to-delete.png');
        Storage::disk('public')->assertExists('unrelated/keep.png');
    }

    private function productData(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Canvas Tote',
            'description' => 'Everyday carry bag.',
            'price' => '24.00',
            'stock_quantity' => 8,
            'image' => null,
            'status' => 'active',
        ], $overrides);
    }

    private function createAdmin(): User
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => User::ROLE_ADMIN])->save();

        return $admin;
    }
}
