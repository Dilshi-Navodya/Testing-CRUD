@extends('layouts.app')

@section('title', 'Edit Product')

@section('content')
    <div class="topbar">
        <h1>Edit Product</h1>
        <a href="{{ route('products.index') }}" class="btn btn-secondary">&larr; Back</a>
    </div>

    <div class="card">
        @include('products._form', [
            'product' => $product,
            'action' => route('products.update', $product),
            'method' => 'PUT',
            'submitLabel' => 'Update Product',
        ])
    </div>
@endsection
