<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Session;




class FirstController extends Controller
{


   public function MainPage () {
        $result = Category::all();

        return view('welcome', ['categories' => $result]);
    }


public function CatgProduct($catid = null) {
    if ($catid) {
        $result = Product::where('category_id', $catid)->get();
    } else {
        $result = Product::all();
    }

    $categories = Category::all(); // ✅ On récupère les catégories

    return view('product', [
        'products' => $result,
        'categories' => $categories
    ]);
}


public function GetAllCateg() {
        $categories = Category::all();
        $Product = Product::all();

        return view('category', ['Product' => $Product, 'categories' => $categories]);
    }





    public function cart()
    {
        $cart = Session::get('cart', []);
        return view('cart', compact('cart'));
    }












}


