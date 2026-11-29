@extends('admin.products.layout')

@section('title', 'Edit product')
@section('page-title', 'Edit product')

@section('content')
    <div class="product-page-header">
        <div>
            <p class="section-eyebrow">CATALOGUE</p>
            <h1>Edit product</h1>
            <p>Update the details for {{ $product->name }}.</p>
        </div>
        <a class="product-secondary-button" href="{{ route('admin.products.index') }}">Cancel</a>
    </div>

    @include('admin.products._form', [
        'product' => $product,
        'submitLabel' => 'Update product',
        'formAction' => route('admin.products.update', $product),
    ])
@endsection
