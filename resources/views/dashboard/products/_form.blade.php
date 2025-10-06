@csrf

<div class="mb-3">
    <label for="Product_name" class="form-label">Product Name</label>
    <input type="text" name="Product_name" id="Product_name" 
           class="form-control" 
           value="{{ old('Product_name', $product->Product_name) }}" required>
</div>

<div class="mb-3">
    <label for="description" class="form-label">Description</label>
    <textarea name="description" id="description" class="form-control" rows="4">{{ old('description', $product->description) }}</textarea>
</div>

<div class="mb-3">
    <label for="price" class="form-label">Price</label>
    <input type="number" step="0.01" name="price" id="price" 
           class="form-control" 
           value="{{ old('price', $product->price) }}" required>
</div>

<div class="mb-3">
    <label for="category_id" class="form-label">Category</label>
    <select name="category_id" id="category_id" class="form-control" required>
        <option value="">Select a category</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" 
                {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label for="store_id" class="form-label">Store</label>
    <select name="store_id" id="store_id" class="form-control">
        <option value="">Select a store</option>
        @foreach ($stores as $store)
            <option value="{{ $store->id }}" 
                {{ old('store_id', $product->store_id) == $store->id ? 'selected' : '' }}>
                {{ $store->name }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label for="tags" class="form-label">Tags</label>
    <select name="tags[]" id="tags" class="form-control" multiple>
        @foreach ($tags as $tag)
            <option value="{{ $tag->id }}" 
                {{ in_array($tag->id, old('tags', $product->tags->pluck('id')->toArray() ?? [])) ? 'selected' : '' }}>
                {{ $tag->name }}
            </option>
        @endforeach
    </select>
</div>

<button type="submit" class="btn btn-primary">
    Save Product
</button>
