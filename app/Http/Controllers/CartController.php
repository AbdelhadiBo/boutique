<?php

namespace App\Http\Controllers;

class CartController extends Controller
{
    public function index()
    {
        // Retrieve the cart from the session
        $cart = session()->get('cart', []);


        // Pass the cart to the view
        return view('Products.panier', compact('cart'));
    }

    public function remove($id)
    {
        // Retrieve the cart from the session
        $cart = session()->get('cart', []);

        // Check if the product exists in the cart and remove it
        if (isset($cart[$id])) {
            unset($cart[$id]);
        }

        // Update the session with the modified cart
        session()->put('cart', $cart);

        // Return back to the cart page or you could send a success message in response
        return redirect()->route('cart.index')->with('message', 'Product removed from cart');
    }
public function add($id, Request $request)
{
    // Find the product by ID
    $product = Product::findOrFail($id);

    // Retrieve the cart from the session
    $cart = session()->get('cart', []);

    // Check if the product is already in the cart
    if (isset($cart[$id])) {
        // Increase the quantity by 1
        $cart[$id]['quantity'] += $request->quantity;
    } else {
        // Add the product to the cart with quantity 1
        $cart[$id] = [
            'name' => $product->name,
            'price' => $product->price,
            'quantity' => $request->quantity,
            'image' => $product->image,
        ];
    }

    // Update the session with the new cart
    session()->put('cart', $cart);

    // Return a JSON response (this is where you can send back the cart count or other data)
    return response()->json(['message' => 'Product added to cart!', 'cart_count' => count($cart)]);
}
}


?>

