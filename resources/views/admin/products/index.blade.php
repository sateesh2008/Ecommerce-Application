@extends('admin.products.layout')

@section('title', 'Products')
@section('page-title', 'Products')

@section('content')
    <div class="product-page-header">
        <div>
            <p class="section-eyebrow">CATALOGUE</p>
            <h1>Product Management</h1>
            <p>Search and manage the products in your store.</p>
        </div>
        <a class="product-primary-button" href="{{ route('admin.products.create') }}">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"></path></svg>
            <span>Add product</span>
        </a>
    </div>

    <section class="product-panel" aria-label="Product list">
        <div class="product-panel-heading">
            <div>
                <h2>{{ $search !== '' || $status !== '' ? 'Matching products' : 'All products' }}</h2>
                <p>{{ $products->total() }} {{ \Illuminate\Support\Str::plural('product', $products->total()) }}</p>
            </div>
        </div>

        @if ($errors->any())
            <div class="product-alert is-error product-list-errors" role="alert">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form class="product-list-toolbar" method="GET" action="{{ route('admin.products.index') }}">
            <div class="product-filter-field product-search-field">
                <label for="product-search">Search by name</label>
                <div class="product-search-control">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"></circle><path d="m16 16 4.5 4.5"></path></svg>
                    <input id="product-search" name="search" type="search" value="{{ $search }}" maxlength="191" placeholder="Search products...">
                </div>
            </div>

            <div class="product-filter-field">
                <label for="product-status-filter">Status</label>
                <select id="product-status-filter" name="status">
                    <option value="" @selected($status === '')>All products</option>
                    <option value="active" @selected($status === 'active')>Active</option>
                    <option value="inactive" @selected($status === 'inactive')>Inactive</option>
                </select>
            </div>

            <div class="product-filter-actions">
                <button class="product-filter-button" type="submit">Apply filters</button>
                @if ($search !== '' || $status !== '')
                    <a class="product-clear-button" href="{{ route('admin.products.index') }}">Clear</a>
                @endif
            </div>
        </form>

        @if ($products->isEmpty())
            <div class="product-empty-state">
                <span class="empty-state-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="m4 8 8-4 8 4-8 4-8-4Z"></path><path d="m4 12 8 4 8-4M4 16l8 4 8-4"></path></svg>
                </span>
                @if ($search !== '' || $status !== '')
                    <h3>No matching products</h3>
                    <p>Try another name or status filter.</p>
                    <a class="product-secondary-button" href="{{ route('admin.products.index') }}">Clear filters</a>
                @else
                    <h3>No products yet</h3>
                    <p>Add your first product to begin building your catalogue.</p>
                    <a class="product-primary-button" href="{{ route('admin.products.create') }}">Add your first product</a>
                @endif
            </div>
        @else
            <div class="product-table-wrap">
                <table class="product-table">
                    <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Image</th>
                            <th scope="col">Name</th>
                            <th scope="col">Description</th>
                            <th scope="col">Price</th>
                            <th scope="col">Stock</th>
                            <th scope="col">Status</th>
                            <th scope="col"><span class="visually-hidden">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($products as $product)
                            <tr>
                                <td class="product-id-cell">#{{ $product->id }}</td>
                                <td>
                                    @if ($product->image_url)
                                        <img class="product-thumbnail" src="{{ $product->image_url }}" alt="{{ $product->name }}">
                                    @else
                                        <span class="product-thumbnail is-empty" aria-label="No image for {{ $product->name }}">
                                            <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="4" width="16" height="16" rx="3"></rect><circle cx="9" cy="9" r="1.5"></circle><path d="m5 17 5-5 3 3 2-2 4 4"></path></svg>
                                        </span>
                                    @endif
                                </td>
                                <td class="product-name-cell"><strong>{{ $product->name }}</strong></td>
                                <td class="product-description-cell">{{ $product->description ?: 'No description' }}</td>
                                <td class="product-price">{{ number_format((float) $product->price, 2) }}</td>
                                <td>{{ number_format($product->stock_quantity) }}</td>
                                <td>
                                    <span @class([
                                        'product-status-badge',
                                        'is-active' => $product->status === 'active',
                                        'is-inactive' => $product->status === 'inactive',
                                    ])>{{ ucfirst($product->status) }}</span>
                                </td>
                                <td>
                                    <div class="product-row-actions">
                                        <a class="product-icon-button" href="{{ route('admin.products.edit', $product) }}" aria-label="Edit {{ $product->name }}" title="Edit product">
                                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m14 5 5 5M4 20l4.5-1 10-10a2.1 2.1 0 0 0-3-3l-10 10L4 20Z"></path></svg>
                                        </a>
                                        <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Delete this product? This action cannot be undone.');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="product-icon-button is-delete" type="submit" aria-label="Delete {{ $product->name }}" title="Delete product">
                                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M10 11v6M14 11v6M5 7l1 13h12l1-13M9 7V4h6v3"></path></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($products->hasPages())
                <div class="product-pagination">{{ $products->links() }}</div>
            @endif
        @endif
    </section>
@endsection
