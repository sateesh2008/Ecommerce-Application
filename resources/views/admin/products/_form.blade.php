<section class="product-panel product-form-panel" aria-label="Product details">
    @if ($errors->any())
        <div class="product-alert is-error" role="alert">
            <strong>Please review the form:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ $formAction }}" enctype="multipart/form-data">
        @csrf
        @if ($product->exists)
            @method('PUT')
        @endif

        <div class="product-form-grid">
            <div class="product-form-field">
                <label for="name">Product name <span aria-hidden="true">*</span></label>
                <input id="name" name="name" type="text" value="{{ old('name', $product->name) }}" maxlength="191" required @error('name') aria-invalid="true" @enderror>
            </div>

            <div class="product-form-field">
                <label for="price">Price <span aria-hidden="true">*</span></label>
                <input id="price" name="price" type="number" value="{{ old('price', $product->price) }}" min="0" max="99999999.99" step="0.01" required @error('price') aria-invalid="true" @enderror>
            </div>

            <div class="product-form-field product-form-field-wide">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="4" placeholder="Add a short description for this product...">{{ old('description', $product->description) }}</textarea>
            </div>

            <div class="product-form-field">
                <label for="stock_quantity">Stock quantity <span aria-hidden="true">*</span></label>
                <input id="stock_quantity" name="stock_quantity" type="number" value="{{ old('stock_quantity', $product->stock_quantity ?? 0) }}" min="0" max="4294967295" step="1" required @error('stock_quantity') aria-invalid="true" @enderror>
            </div>

            <div class="product-form-field">
                <label for="status">Status <span aria-hidden="true">*</span></label>
                <select id="status" name="status" required @error('status') aria-invalid="true" @enderror>
                    <option value="active" @selected(old('status', $product->status ?? 'active') === 'active')>Active</option>
                    <option value="inactive" @selected(old('status', $product->status ?? 'active') === 'inactive')>Inactive</option>
                </select>
            </div>

            <div class="product-form-field product-form-field-wide">
                <label for="image">Product image <span class="optional-label">Optional</span></label>
                @if ($product->image_url)
                    <div class="current-image">
                        <img src="{{ $product->image_url }}" alt="Current image for {{ $product->name }}">
                        <span>Current product image</span>
                    </div>
                @elseif ($product->exists && $product->image)
                    <p class="missing-image-note">The saved image is unavailable. Upload a replacement if needed.</p>
                @endif
                <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" @error('image') aria-invalid="true" @enderror>
                <small class="field-help">JPG, JPEG, PNG or WebP. Maximum file size: 5 MB.</small>
            </div>
        </div>

        <div class="product-form-actions">
            <a class="product-secondary-button" href="{{ route('admin.products.index') }}">Cancel</a>
            <button class="product-primary-button" type="submit">{{ $submitLabel }}</button>
        </div>
    </form>
</section>
