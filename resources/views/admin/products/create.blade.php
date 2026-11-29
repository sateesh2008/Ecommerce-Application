@extends('admin.products.layout')

@section('title', 'Add product')
@section('page-title', 'Add product')

@section('content')
    <div class="product-page-header">
        <div>
            <p class="section-eyebrow">CATALOGUE</p>
            <h1>Add product</h1>
            <p>Enter the details for a new product.</p>
        </div>
        <a class="product-secondary-button" href="{{ route('admin.products.index') }}">Cancel</a>
    </div>

    @include('admin.products._form', [
        'product' => $product,
        'submitLabel' => 'Save product',
        'formAction' => route('admin.products.store'),
    ])
@endsection
