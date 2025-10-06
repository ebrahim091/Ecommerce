@extends('layouts.dashboard')

@section('title', 'Show Category')

@section('breadcrumb')
    @parent
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard.categories.index') }}">Categories</a>
    </li>
    <li class="breadcrumb-item active">Details</li>
@endsection

@section('content')
<div class="container">
    <div class="card shadow border-0 rounded-3">
        <div class="card-body">
            <h4 class="mb-3">{{ $category->name }}</h4>

            <p><strong>Slug:</strong> {{ $category->slug }}</p>
            <p><strong>Parent:</strong> {{ $category->parent?->name ?? '—' }}</p>
            <p><strong>Status:</strong> {{ ucfirst($category->status) }}</p>

            @if ($category->image)
                <p><strong>Image:</strong></p>
                <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" width="200">
            @endif

            <hr>

            <h5>Products in this category:</h5>
            <ul>
                @forelse ($category->products as $product)
                    <li>{{ $product->name }}</li>
                @empty
                    <li class="text-muted">No products available.</li>
                @endforelse
            </ul>

            <a href="{{ route('dashboard.categories.index') }}" class="btn btn-secondary mt-3">
                Back to Categories
            </a>
        </div>
    </div>
</div>
@endsection
