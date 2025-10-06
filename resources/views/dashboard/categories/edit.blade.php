@extends('layouts.dashboard')

@section('title', 'Edit Category')

@section('breadcrumb')
    @parent
    <li class="breadcrumb-item"><a href="{{ route('dashboard.categories.index') }}">Categories</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow-lg border-0 rounded-3">
                <div class="card-header bg-warning text-dark">
                    <h4 class="mb-0">Edit Category</h4>
                </div>

                <div class="card-body">
                    <form action="{{ route('dashboard.categories.update', $category->id) }}" 
                          method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        {{-- Name --}}
                        <x-label for="name">Category Name</x-label>
                        <input type="text" name="name" id="name" 
                               value="{{ old('name', $category->name) }}"
                               class="form-control mb-3 @error('name') is-invalid @enderror">
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror

                        {{-- Image --}}
                        <x-label for="image">Category Image</x-label>
                        <input type="file" name="image" id="image" 
                               class="form-control mb-3 @error('image') is-invalid @enderror">
                        @if($category->image)
                            <div class="mt-2">
                                <img src="{{ asset('storage/' . $category->image) }}" width="100" alt="">
                            </div>
                        @endif
                        @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror

                        {{-- Parent --}}
                        <x-label for="parent_id">Parent Category</x-label>
                        <select name="parent_id" id="parent_id" class="form-control mb-3">
                            <option value="">-- Primary Category --</option>
                            @foreach ($parents as $parent)
                                <option value="{{ $parent->id }}" 
                                    @selected(old('parent_id', $category->parent_id) == $parent->id)>
                                    {{ $parent->name }}
                                </option>
                            @endforeach
                        </select>

                        {{-- Status (Radio) --}}
                        <x-label>Status</x-label>
                        <x-radio name="status" value="active" 
                                 :checked="old('status', $category->status) == 'active'">Active</x-radio>
                        <x-radio name="status" value="inactive" 
                                 :checked="old('status', $category->status) == 'inactive'">Inactive</x-radio>

                        {{-- Buttons --}}
                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('dashboard.categories.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Back
                            </a>
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save"></i> Update
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
