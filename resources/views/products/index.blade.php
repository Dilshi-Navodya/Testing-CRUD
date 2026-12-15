@extends('layouts.app')

@section('title', 'Products')

@section('content')
    <div class="topbar">
        <div>
            <h1>Products</h1>
            <div class="meta">A simple Laravel CRUD demo</div>
        </div>
        <a href="{{ route('products.create') }}" class="btn">+ New Product</a>
    </div>

    @if (session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    <div class="card">
        @if ($products->isEmpty())
            <p class="empty">No products yet. Click "New Product" to add the first one.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $product)
                        <tr>
                            <td>
                                <a href="{{ route('products.show', $product) }}" style="color: inherit;">{{ $product->name }}</a>
                                @if ($product->description)
                                    <div class="meta">{{ \Illuminate\Support\Str::limit($product->description, 60) }}</div>
                                @endif
                            </td>
                            <td>Rs. {{ number_format((float) $product->price, 2) }}</td>
                            <td>{{ $product->stock }}</td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('products.edit', $product) }}" class="btn btn-secondary btn-sm">Edit</a>
                                    <form action="{{ route('products.destroy', $product) }}" method="POST"
                                          onsubmit="return confirm('Delete this product?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    @if ($products->hasPages())
        <div class="pagination">
            @if ($products->onFirstPage())
                <span>&larr; Previous</span>
            @else
                <a href="{{ $products->previousPageUrl() }}">&larr; Previous</a>
            @endif

            <span>Page {{ $products->currentPage() }} of {{ $products->lastPage() }}</span>

            @if ($products->hasMorePages())
                <a href="{{ $products->nextPageUrl() }}">Next &rarr;</a>
            @else
                <span>Next &rarr;</span>
            @endif
        </div>
    @endif
@endsection
