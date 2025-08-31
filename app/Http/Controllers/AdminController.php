<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order; // si tu as un modèle
use App\Models\Contact; // si tu as un modèle

class AdminController extends Controller
{
    public function index()
    {
        $products = Product::all();
        $categories = Category::all();
        $orders = class_exists('App\Models\Order') ? Order::all() : collect([]);
        $messages = class_exists('App\Models\Contact') ? Contact::all() : collect([]);

        return view('admin.dashboard', compact('products', 'categories', 'orders', 'messages'));
    }
}
