@extends('layouts.dashboard')

@section('title', 'Create Product')

@section('breadcrumb')
    @parent
    <li class="breadcrumb-item"><a href="{{ route('dashboard.products.index') }}">Products</a></li>
    <li class="breadcrumb-item active">Create</li>
@endsection

@section('content')
<div class="container">
    <h2 class="mb-4">Create New Product</h2>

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

    <form action="{{ route('dashboard.products.store') }}" method="POST">
        @csrf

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

        {{-- Tags باستخدام Tagify --}}
        <div class="mb-3">
            <label for="tags" class="form-label">Tags</label>
            <input type="text" name="tags" id="tags"
                   value="{{ old('tags', $tags->pluck('name')->implode(',')) }}"
                   class="form-control">
            <small class="text-muted">Type and press Enter to add tags</small>
        </div>

        <button type="submit" class="btn btn-primary">Save Product</button>
        <a href="{{ route('dashboard.products.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/@yaireo/tagify/dist/tagify.css" rel="stylesheet" type="text/css" />
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/@yaireo/tagify"></script>
<script src="https://cdn.jsdelivr.net/npm/@yaireo/tagify/dist/tagify.polyfills.min.js"></script>
<script>
    var inputElm = document.querySelector('#tags');
    var tagify = new Tagify(inputElm, {
        whitelist: @json($tags->pluck('name')), // عشان يقترح التاجات الموجودة
        dropdown: {
            enabled: 0, // فتح الاقتراحات لما تكتب
            closeOnSelect: false
        }
    });
</script>
@endpush
