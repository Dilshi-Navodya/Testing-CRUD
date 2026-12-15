@php($product = $product ?? null)

<form action="{{ $action }}" method="POST">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    @if ($errors->any())
        <ul class="errors">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <div class="field">
        <label for="name">Name</label>
        <input type="text" id="name" name="name" value="{{ old('name', $product->name ?? '') }}" autofocus>
    </div>

    <div class="field">
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="4">{{ old('description', $product->description ?? '') }}</textarea>
    </div>

    <div class="grid">
        <div class="field">
            <label for="price">Price (Rs.)</label>
            <input type="number" id="price" name="price" step="0.01" min="0"
                   value="{{ old('price', $product->price ?? '0.00') }}">
        </div>

        <div class="field">
            <label for="stock">Stock</label>
            <input type="number" id="stock" name="stock" min="0"
                   value="{{ old('stock', $product->stock ?? 0) }}">
        </div>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn">{{ $submitLabel }}</button>
        <a href="{{ route('products.index') }}" class="btn btn-secondary">Cancel</a>
    </div>
</form>
