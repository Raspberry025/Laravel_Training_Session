@extends('dashboard.layout')

@section('title', $product->exists ? 'Edit Product' : 'Add Product')

@section('content')
    <h2>{{ $product->exists ? 'Edit' : 'Add' }} Product</h2>
    <form method="POST" action="{{ $product->exists ? route('products.update', $product) : route('products.store') }}">
        @csrf
        @if($product->exists)
            @method('PUT')
        @endif
        <div class="form-group">
            <label>Name</label>
            <input type="text" name="name" value="{{ old('name', $product->name) }}" required>
            @error('name')<div class="error">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
            <label>Description</label>
            <input type="text" name="description" value="{{ old('description', $product->description) }}" required>
            @error('description')<div class="error">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
            <label>Price</label>
            <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}">
            @error('price')<div class="error">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
            <label>Size</label>
            <input type="text" name="size" value="{{ old('size', $product->size) }}">
        </div>
        <div class="form-group">
            <label>Color</label>
            <input type="text" name="color" value="{{ old('color', $product->color) }}">
        </div>
        <div class="form-group">
            <label>Material</label>
            <input type="text" name="material" value="{{ old('material', $product->material) }}">
        </div>
        <div class="form-group">
            <label>Category</label>
            <input type="text" name="category" value="{{ old('category', $product->category) }}">
        </div>
        <div class="form-group">
            <label>Brand</label>
            <input type="text" name="brand" value="{{ old('brand', $product->brand) }}">
        </div>
        <div class="form-group">
            <label>Status</label>
            <input type="checkbox" name="status" value="1" {{ old('status', $product->status) ? 'checked' : '' }}> Available
        </div>
        <button type="submit" class="btn">{{ $product->exists ? 'Update' : 'Add' }} Product</button>
        <a href="{{ route('products.index') }}" class="btn" style="background:#aaa">Cancel</a>
    </form>
@endsection
