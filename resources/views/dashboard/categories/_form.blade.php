@csrf
{{-- في حالة الـ edit بس نضيف PUT --}}
@isset($category->id)
    @method('PUT')
@endisset

{{-- Category Name --}}
<div class="form-group mb-3">
    <label for="name" class="form-label">Category Name</label>
    <input type="text" 
           name="name" 
           id="name" 
           class="form-control @error('name') is-invalid @enderror"
           value="{{ old('name', $category->name ?? '') }}"
           placeholder="Enter category name"
           required>
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

{{-- Category Image --}}
<div class="form-group mb-3">
    <label for="image" class="form-label">Category Image</label>
    <input type="file" 
           name="image" 
           id="image" 
           class="form-control @error('image') is-invalid @enderror">
    @error('image')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

    {{-- عرض الصورة في حالة الـ edit فقط --}}
    @isset($category->image)
        <div class="mt-2">
            <img src="{{ asset('storage/' . $category->image) }}" alt="Category Image" width="100">
        </div>
    @endisset
</div>

{{-- Parent Category --}}
<div class="form-group mb-3">
    <label for="parent_id" class="form-label">Parent Category</label>
    <select name="parent_id" 
            id="parent_id" 
            class="form-control @error('parent_id') is-invalid @enderror">
        <option value="">-- Primary Category --</option>
        @foreach ($parents as $parent)
            <option value="{{ $parent->id }}"
                @selected(old('parent_id', $category->parent_id ?? null) == $parent->id)>
                {{ $parent->name }}
            </option>
        @endforeach
    </select>
    @error('parent_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

{{-- Buttons --}}
<div class="d-flex justify-content-between">
    <a href="{{ route('dashboard.categories.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Back
    </a>
    <button type="submit" class="btn btn-success">
        <i class="fas fa-save"></i> Save
    </button>
</div>
