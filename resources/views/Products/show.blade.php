@extends('dashboard.layout')

@section('title', $product->name)

@section('content')
    <a href="{{ route('products.index') }}" class="btn btn-primary" style="background:#20bae9">Back</a>
    <div style="margin-top:1rem" class="card">
        <div class="name">{{ $product->name }}</div>
        <div class="price">${{ number_format($product->price ?? 0, 2) }}</div>
        <div style="margin-top:.8rem">{{ $product->description }}</div>
        <ul style="margin-top:1rem; color:#555">
            @if($product->size)<li><strong>Size:</strong> {{ $product->size }}</li>@endif
            @if($product->color)<li><strong>Color:</strong> {{ $product->color }}</li>@endif
            @if($product->material)<li><strong>Material:</strong> {{ $product->material }}</li>@endif
            @if($product->category)<li><strong>Category:</strong> {{ $product->category }}</li>@endif
            @if($product->brand)<li><strong>Brand:</strong> {{ $product->brand }}</li>@endif
            <li><strong>Status:</strong> {{ $product->status ? 'Available' : 'Unavailable' }}</li>
        </ul>
        <div style="margin-top:1.2rem; display:flex; gap:.5rem;">
            <a href="{{ route('products.edit', $product) }}" class="btn btn-primary" style="background:#eab308">Edit</a>
            <form action="{{ route('products.destroy', $product) }}" method="POST" style="display:inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" style="background:#e3342f" onclick="return confirm('Delete this product?')">Delete</button>
            </form>
        </div>
    </div>
@endsection