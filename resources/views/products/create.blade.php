@extends('layouts.app')

@section('title', 'New Product')

@section('content')
    <div class="topbar">
        <h1>New Product</h1>
        <a href="{{ route('products.index') }}" class="btn btn-secondary">&larr; Back</a>
    </div>

    <div class="card">
        @include('products._form', [
            'product' => null,
            'action' => route('products.store'),
            'method' => 'POST',
            'submitLabel' => 'Create Product',
        ])
    </div>
@endsection
