@extends('layouts.dashboard')

@section('title', 'Products')

@section('breadcrumb')
    @parent
    <li class="breadcrumb-item active">Products</li>
@endsection

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h2>Products</h2>
    <a href="{{ route('dashboard.products.create') }}" class="btn btn-primary">Add Product</a>
</div>

@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<table class="table table-striped">
    <thead>
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>Store</th>
            <th>Category</th>
            <th>Price</th>
            <th>Status</th>
            <th>Created At</th>
            <th style="width: 180px;">Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($products as $product)
            <tr>
                <td>{{ $product->id }}</td>
                <td>{{ $product->name }}</td>
                <td>{{ $product->store->name ?? '-' }}</td>
                <td>{{ $product->category->name ?? '-' }}</td>
                <td>${{ number_format($product->price, 2) }}</td>
                <td>
                    @if ($product->status === 'active')
                        <span class="badge bg-success">Active</span>
                    @elseif ($product->status === 'draft')
                        <span class="badge bg-secondary">Draft</span>
                    @else
                        <span class="badge bg-danger">Archived</span>
                    @endif
                </td>
                <td>{{ $product->created_at->format('Y-m-d') }}</td>
                <td>
                    <a href="{{ route('dashboard.products.edit', $product->id) }}" class="btn btn-sm btn-info">Edit</a>

                    <form action="{{ route('dashboard.products.destroy', $product->id) }}" method="POST"
                          class="d-inline-block"
                          onsubmit="return confirm('Are you sure you want to delete this product?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="8" class="text-center">No products found.</td>
            </tr>
        @endforelse
    </tbody>
</table>

<div class="mt-3">
    {{ $products->links() }}
</div>
@endsection
