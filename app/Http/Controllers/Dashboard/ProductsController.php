<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Store;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductsController extends Controller
{
    public function index()
    {
        $products = Product::with(['category', 'store', 'tags'])->paginate();

        return view('dashboard.products.index', compact('products'));
    }

    public function create()
    {
        $product = new Product();
        $categories = Category::all();
        $stores = Store::all();
        $tags = Tag::all();

        return view('dashboard.products.create', compact('product', 'categories', 'stores', 'tags'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'store_id'    => 'nullable|exists:stores,id',
            'tags'        => 'nullable|array',
            'tags.*'      => 'exists:tags,id',
            'new_tags'    => 'nullable|string',
        ]);

        $product = Product::create($data);

        // Attach tags (old + new)
        $tagsToAttach = $data['tags'] ?? [];

        if (!empty($data['new_tags'])) {
            $newTags = array_map('trim', explode(',', $data['new_tags']));
            foreach ($newTags as $tagName) {
                if (!empty($tagName)) {
                    $tag = Tag::firstOrCreate(
                        ['slug' => Str::slug($tagName)],
                        ['name' => $tagName]
                    );
                    $tagsToAttach[] = $tag->id;
                }
            }
        }

        $product->tags()->attach($tagsToAttach);

        return redirect()->route('dashboard.products.index')
            ->with('success', 'تم إنشاء المنتج بنجاح');
    }

    public function edit($id)
    {
        $product = Product::with('tags')->findOrFail($id);
        $categories = Category::all();
        $stores = Store::all();
        $tags = Tag::all();

        return view('dashboard.products.edit', compact('product', 'categories', 'stores', 'tags'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'store_id'    => 'nullable|exists:stores,id',
            'tags'        => 'nullable|array',
            'tags.*'      => 'exists:tags,id',
            'new_tags'    => 'nullable|string',
        ]);

        $product->update($data);

        // Sync tags (old + new)
        $tagsToAttach = $data['tags'] ?? [];

        if (!empty($data['new_tags'])) {
            $newTags = array_map('trim', explode(',', $data['new_tags']));
            foreach ($newTags as $tagName) {
                if (!empty($tagName)) {
                    $tag = Tag::firstOrCreate(
                        ['slug' => Str::slug($tagName)],
                        ['name' => $tagName]
                    );
                    $tagsToAttach[] = $tag->id;
                }
            }
        }

        $product->tags()->sync($tagsToAttach);

        return redirect()->route('dashboard.products.index')
            ->with('success', 'تم تحديث المنتج بنجاح');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->route('dashboard.products.index')
            ->with('success', 'تم حذف المنتج بنجاح');
    }
}
