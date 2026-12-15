@extends('layouts.app')

@section('title', $product->name)

@section('content')
    <div class="topbar">
        <h1>{{ $product->name }}</h1>
        <a href="{{ route('products.index') }}" class="btn btn-secondary">&larr; Back</a>
    </div>

    @if (session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    <div class="card">
        <table>
            <tbody>
                <tr>
                    <th style="width: 30%;">Price</th>
                    <td>Rs. {{ number_format((float) $product->price, 2) }}</td>
                </tr>
                <tr>
                    <th>Stock</th>
                    <td>{{ $product->stock }}</td>
                </tr>
                <tr>
                    <th>Description</th>
                    <td>{{ $product->description ?: '—' }}</td>
                </tr>
                <tr>
                    <th>Created</th>
                    <td>{{ $product->created_at?->format('Y-m-d H:i') }}</td>
                </tr>
                <tr>
                    <th>Updated</th>
                    <td>{{ $product->updated_at?->format('Y-m-d H:i') }}</td>
                </tr>
            </tbody>
        </table>

        <div class="form-actions">
            <a href="{{ route('products.edit', $product) }}" class="btn">Edit</a>
            <form action="{{ route('products.destroy', $product) }}" method="POST"
                  onsubmit="return confirm('Delete this product?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Delete</button>
            </form>
        </div>
    </div>
@endsection
