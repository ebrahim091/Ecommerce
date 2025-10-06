<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CategoriesController extends Controller
{
public function index(Request $request)
{
    $query = Category::with('parent') // ✅ عشان يجيب اسم البارنت
                     ->withCount('products'); // ✅ عشان يعد المنتجات في كل كاتيجوري

    // لو فيه كلمة بحث
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('slug', 'like', "%{$search}%");
        });
    }

    // لو عندك Local Scope اسمه active() هيشتغل هنا
    $categories = $query->active()->paginate(4);

    return view('dashboard.categories.index', compact('categories'));
}


    public function create()
    {
        $parents = Category::all();
        $category = new Category(); // عشان الـ form يشتغل من غير مشاكل
        return view('dashboard.categories.create', compact('parents', 'category'));
    }

    public function show(string $id)
{
    $category = Category::with('parent', 'products')->findOrFail($id);

    return view('dashboard.categories.show', compact('category'));
}


    public function store(Request $request)
    {
       $request->validate([
        'name' => 'required|string|max:255|unique:categories,name',
        'parent_id' => 'nullable|exists:categories,id',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        'status' => 'required|in:active,inactive',
    ]);

    $data = $request->only(['name', 'parent_id', 'status']);

    if ($request->hasFile('image')) {
        $data['image'] = $request->file('image')->store('categories', 'public');
    }

    $data['slug'] = Str::slug($request->name);

    Category::create($data);

    return redirect()->route('dashboard.categories.index')
                     ->with('success', 'تمت إضافة القسم ✅');
    }

    public function edit(string $id)
    {
        $category = Category::findOrFail($id);
        $parents = Category::where('id', '!=', $id)->get();

        return view('dashboard.categories.edit', compact('category', 'parents'));
    }

    public function update(Request $request, string $id)
    {
       
    $category = Category::findOrFail($id);

    $request->validate([
        'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
        'parent_id' => 'nullable|exists:categories,id',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        'status' => 'required|in:active,inactive',
    ]);

    $data = $request->only(['name', 'parent_id', 'status']);

    if ($request->hasFile('image')) {
        if ($category->image && Storage::disk('public')->exists($category->image)) {
            Storage::disk('public')->delete($category->image);
        }
        $data['image'] = $request->file('image')->store('categories', 'public');
    }

    $data['slug'] = Str::slug($request->name);

    $category->update($data);

    return redirect()->route('dashboard.categories.index')
                     ->with('success', 'تم تعديل القسم ✅');
    }

    public function destroy(string $id)
    {
        $category = Category::findOrFail($id);

        if ($category->image && Storage::disk('public')->exists($category->image)) {
            Storage::disk('public')->delete($category->image);
        }

        $category->delete();

        return redirect()
            ->route('dashboard.categories.index')
            ->with('success', 'تم حذف القسم 🗑️');
    }

//  soft delete عرض العناصر المحذوفة
public function trash()
{
    $categories = Category::onlyTrashed()->paginate(10);
    return view('dashboard.categories.trash', compact('categories'));
}

// استرجاع عنصر
public function restore($id)
{
    $category = Category::onlyTrashed()->findOrFail($id);
    $category->restore();

    return redirect()
        ->route('dashboard.categories.trash')
        ->with('success', 'تم استرجاع القسم ✅');
}

// حذف نهائي
public function forceDelete($id)
{
    $category = Category::onlyTrashed()->findOrFail($id);
    $category->forceDelete();

    return redirect()
        ->route('dashboard.categories.trash')
        ->with('success', 'تم حذف القسم نهائيًا 🗑️');
}

}
