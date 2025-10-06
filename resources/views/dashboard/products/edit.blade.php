@extends('layouts.dashboard')

@section('title', 'Edit Product')

@section('breadcrumb')
    @parent
    <li class="breadcrumb-item"><a href="{{ route('dashboard.products.index') }}">Products</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
<div class="container">
    <h2 class="mb-4">Edit Product</h2>

    {{-- عرض أي Errors --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('dashboard.products.update', $product->id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- Product Name --}}
        <div class="mb-3">
            <label for="name" class="form-label">Product Name</label>
            <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}"
                   class="form-control" required>
        </div>

        {{-- Description --}}
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea name="description" id="description" class="form-control" rows="3">{{ old('description', $product->description) }}</textarea>
        </div>

        {{-- Price --}}
        <div class="mb-3">
            <label for="price" class="form-label">Price</label>
            <input type="number" step="0.01" name="price" id="price" value="{{ old('price', $product->price) }}"
                   class="form-control" required>
        </div>

        {{-- Category --}}
        <div class="mb-3">
            <label for="category_id" class="form-label">Category</label>
            <select name="category_id" id="category_id" class="form-select" required>
                <option value="">-- Select Category --</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Store --}}
        <div class="mb-3">
            <label for="store_id" class="form-label">Store</label>
            <select name="store_id" id="store_id" class="form-select">
                <option value="">-- Select Store --</option>
                @foreach ($stores as $store)
                    <option value="{{ $store->id }}" @selected(old('store_id', $product->store_id) == $store->id)>
                        {{ $store->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Tags --}}
        <div class="mb-3">
            <label for="tags" class="form-label">Tags</label>
            <select name="tags[]" id="tags" class="form-select" multiple>
                @foreach ($tags as $tag)
                    <option value="{{ $tag->id }}" @selected(collect(old('tags', $product->tags->pluck('id') ?? []))->contains($tag->id))>
                        {{ $tag->name }}
                    </option>
                @endforeach
            </select>
            <small class="text-muted">Hold CTRL (or CMD on Mac) to select multiple tags</small>
        </div>

        {{-- New Tags --}}
        <div class="mb-3">
            <label for="new_tags" class="form-label">Add New Tags</label>
            <input type="text" name="new_tags" id="new_tags" value="{{ old('new_tags') }}"
                   class="form-control" placeholder="Example: new-tag, another-tag">
            <small class="text-muted">Separate new tags with commas</small>
        </div>

        <button type="submit" class="btn btn-primary">Update Product</button>
        <a href="{{ route('dashboard.products.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
