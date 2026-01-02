@extends('dashboard.layout')

@section('title', 'Products')

@section('content')
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.5rem">
        <h1>Products</h1>
        <a href="{{ route('products.create') }}" class="btn btn-primary" style="background:#3c0cec">Add Product</a>
    </div>
    @if(session('success'))
        <div class="success-message">{{ session('success') }}</div>
    @endif
    @if($products->isEmpty())
        <div class="empty">No products found.</div>
    @else
        <div class="grid">
            @foreach($products as $product)
                <div class="card">
                    <div class="name">{{ $product->name }}</div>
                    <div class="desc">{{ Str::limit($product->description, 100) }}</div>
                    <div style="margin-top:.6rem">
                        <span class="price">${{ number_format($product->price ?? 0, 2) }}</span>
                    </div>
                    <div style="margin-top:.8rem; display:flex; gap:.5rem;">
                        <a href="{{ route('products.show', $product) }}" class="btn btn-primary" style="background:#20bae9">View</a>
                        <a href="{{ route('products.edit', $product) }}" class="btn btn-primary" style="background:#8ce715">Edit</a>
                        <form action="{{ route('products.destroy', $product) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-primary" style="background:#530202" onclick="return confirm('Delete this product?')">Delete</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection