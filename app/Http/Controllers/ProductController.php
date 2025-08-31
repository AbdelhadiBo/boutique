<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // Display all products (admin)
    public function index()
    {
        $products = Product::with('category')->get();
        return view('admin.index', compact('products'));
    }

    // Show create form
    public function create()
    {
        $categories = Category::all();
        return view('admin.createproduct', compact('categories'));
    }

    // Store new product
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'quantity' => 'required|numeric',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|max:2048',
        ]);

        $imageUrl = null;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('public/products');
            $imageUrl = str_replace('public/', 'storage/', $path);
        }

        Product::create([
            'name' => $request->name,
            'price' => $request->price,
            'quantity' => $request->quantity,
            'description' => $request->description,
            'category_id' => $request->category_id,
            'image' => $imageUrl,
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Product added!');
    }

    // Show edit form
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $allcategories = Category::all();
        return view('admin.edit', compact('product', 'allcategories'));
    }

    // Update product
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'quantity' => 'required|numeric',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|max:2048',
        ]);

        $product->update($validated);

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::delete(str_replace('storage/', 'public/', $product->image));
            }
            $path = $request->file('image')->store('public/products');
            $product->image = str_replace('public/', 'storage/', $path);
            $product->save();
        }

        return redirect()->route('admin.products.index')->with('success', 'Product updated!');
    }

    // Delete product
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        if ($product->image) {
            Storage::delete(str_replace('storage/', 'public/', $product->image));
        }
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Product deleted!');
    }

    // Show single product
    public function show($id)
    {
        $product = Product::with('category')->findOrFail($id);
        $categories = Category::all();
        return view('products.singleproduct', compact('product', 'categories'));
    }

    // Add to cart
    public function addToCart(Request $request, $productId)
    {
        $product = Product::findOrFail($productId);
        $cart = Session::get('cart', []);

        $cart[$productId] = [
            'name' => $product->name,
            'price' => $product->price,
            'quantity' => $request->quantity,
            'image' => $product->image,
        ];

        Session::put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Product added to cart!');
    }

    // Search products
    public function search(Request $request)
    {
        $products = Product::where('name', 'LIKE', '%' . $request->searchkey . '%')->get();
        $categories = Category::all();
        return view('product', compact('products', 'categories'));
    }
}
