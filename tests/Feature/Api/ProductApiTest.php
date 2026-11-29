<?php

namespace Tests\Feature\Api;

use App\Models\Product;
use Illuminate\Database\ConnectionResolverInterface;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Tests\TestCase;

class ProductApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_returns_only_active_products_with_permitted_fields(): void
    {
        Product::query()->create($this->productData([
            'name' => 'Active Shirt',
            'status' => 'active',
        ]));
        Product::query()->create($this->productData([
            'name' => 'Inactive Shirt',
            'status' => 'inactive',
        ]));

        $this->getJson('/api/products')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('message', 'Active products fetched successfully.')
            ->assertJsonPath('data.0.name', 'Active Shirt')
            ->assertJsonPath('data.0.status', 'active')
            ->assertJsonCount(1, 'data')
            ->assertJsonStructure([
                'success',
                'message',
                'data' => [[
                    'id',
                    'name',
                    'description',
                    'price',
                    'stock_quantity',
                    'image',
                    'status',
                ]],
                'meta' => ['current_page', 'per_page', 'total', 'last_page'],
            ])
            ->assertDontSee('Inactive Shirt');
    }

    public function test_index_returns_an_empty_list_when_no_products_exist(): void
    {
        $this->getJson('/api/products')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data', [])
            ->assertJsonPath('meta.total', 0);
    }

    public function test_show_returns_active_product_details_and_404_for_inactive_or_missing_products(): void
    {
        $active = Product::query()->create($this->productData([
            'name' => 'Active Shirt',
            'status' => 'active',
        ]));
        $inactive = Product::query()->create($this->productData([
            'name' => 'Inactive Shirt',
            'status' => 'inactive',
        ]));

        $this->getJson("/api/products/{$active->id}")
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('message', 'Product details fetched successfully.')
            ->assertJsonPath('data.id', $active->id)
            ->assertJsonPath('data.name', 'Active Shirt')
            ->assertJsonPath('data.status', 'active')
            ->assertJsonMissingPath('data.created_at');

        foreach ([$inactive->id, 99999] as $id) {
            $this->getJson("/api/products/{$id}")
                ->assertNotFound()
                ->assertJsonPath('success', false)
                ->assertJsonPath('message', 'Product not found.')
                ->assertJsonStructure(['success', 'message', 'errors']);
        }
    }

    public function test_show_returns_a_json_validation_error_for_invalid_ids(): void
    {
        $this->getJson('/api/products/not-a-number')
            ->assertBadRequest()
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'The product ID is invalid.')
            ->assertJsonStructure(['success', 'message', 'errors' => ['id']]);

        $this->getJson('/api/products/0')
            ->assertBadRequest()
            ->assertJsonStructure(['success', 'message', 'errors' => ['id']]);
    }

    public function test_product_image_url_uses_public_storage_and_is_null_when_missing(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('products/available.png', 'image-content');

        $withImage = Product::query()->create($this->productData([
            'name' => 'Product with image',
            'image' => 'products/available.png',
        ]));
        $withoutImage = Product::query()->create($this->productData([
            'name' => 'Product without image',
            'image' => 'products/missing.png',
        ]));

        $this->getJson("/api/products/{$withImage->id}")
            ->assertOk()
            ->assertJsonPath('data.image', Storage::disk('public')->url('products/available.png'));

        $this->getJson("/api/products/{$withoutImage->id}")
            ->assertOk()
            ->assertJsonPath('data.image', null);
    }

    public function test_database_errors_return_a_sanitized_json_server_error(): void
    {
        $resolver = $this->createMock(ConnectionResolverInterface::class);
        $resolver->method('connection')
            ->willThrowException(new RuntimeException('Database credentials must not be exposed.'));

        $originalResolver = Product::getConnectionResolver();
        Product::setConnectionResolver($resolver);

        try {
            $this->getJson('/api/products')
                ->assertInternalServerError()
                ->assertJsonPath('success', false)
                ->assertJsonPath('message', 'An unexpected error occurred.')
                ->assertJsonStructure(['success', 'message', 'errors'])
                ->assertDontSee('Database credentials must not be exposed.');
        } finally {
            Product::setConnectionResolver($originalResolver);
        }
    }

    private function productData(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Test Product',
            'description' => 'Test description',
            'price' => '25.00',
            'stock_quantity' => 10,
            'image' => null,
            'status' => 'active',
        ], $overrides);
    }
}
