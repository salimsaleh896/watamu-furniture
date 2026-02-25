<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class CartController extends Controller
{
    /**
     * Show the checkout page
     */
    public function index()
    {
        $cart = session()->get('cart', []);
        return view('cart.index', compact('cart'));
    }

    /**
     * Add a product to the cart
     */
    public function add(Request $request)
    {
        // 1. Find the product
        $product = Product::findOrFail($request->product_id);

        // 2. Get current cart from session
        $cart = session()->get('cart', []);

        // 3. Check if product is already in cart
        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity']++;
        } else {
            // Add new item to cart
            $cart[$product->id] = [
                "name" => $product->name,
                "quantity" => 1,
                "price" => $product->price,
                "image" => $product->image
            ];
        }

        // 4. Save back to session
        session()->put('cart', $cart);

        return redirect()->back()->with('success', $product->name . ' added to basket!');
    }

    /**
     * Remove an item from the cart
     */
    public function remove(Request $request)
    {
        if ($request->id) {
            $cart = session()->get('cart');
            if (isset($cart[$request->id])) {
                unset($cart[$request->id]);
                session()->put('cart', $cart);
            }
            return redirect()->back()->with('success', 'Item removed from basket.');
        }
    }
}
