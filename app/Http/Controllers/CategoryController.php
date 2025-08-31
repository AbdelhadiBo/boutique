<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
    public function index() {
        $categories = Category::all();
        return view('admincateg.indexcateg', compact('categories'));
    }

        public function create() {
            return view('admincateg.createcateg'); // ← bien categories.create
        }
    public function store(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
        ]);

        $imageUrl = null;
     if ($request->hasFile('image')) {
    $path = $request->file('image')->store('public/categories'); // le fichier va dans storage/app/public/categories
    $imageUrl = str_replace('public/', 'storage/', $path); // chemin utilisable dans la vue
}

        Category::create([
            'name' => $request->name,
            'description' => $request->description,
            'image' => $imageUrl,
        ]);

        return redirect()->route('admin.categories.index')->with('success', 'Category added!');
    }

    public function edit($id) {
        $category = Category::findOrFail($id);
        return view('admincateg.editcateg', compact('category'));
    }

    public function update(Request $request, $id) {
        $category = Category::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
        ]);

        $category->update($validated);

        if ($request->hasFile('image')) {
            if ($category->image) {
                Storage::delete(str_replace('storage/', 'public/', $category->image));
            }
            $path = $request->file('image')->store('public/categories');
            $category->image = str_replace('public/', 'storage/', $path);
            $category->save();
        }

        return redirect()->route('admin.categories.index')->with('success', 'Category updated!');
    }

    public function destroy($id) {
        $category = Category::findOrFail($id);
        if ($category->image) {
            Storage::delete(str_replace('storage/', 'public/', $category->image));
        }
        $category->delete();
        return redirect()->route('admin.categories.index')->with('success', 'Category deleted!');
    }
}
