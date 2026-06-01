<?php

namespace App\Http\Controllers;

use App\Models\Food;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $cartItems = [];
        $total = 0;

        foreach ($cart as $foodId => $quantity) {
            $food = Food::find($foodId);
            if ($food) {
                $cartItems[] = [
                    'food' => $food,
                    'quantity' => $quantity,
                    'subtotal' => $food->price * $quantity,
                ];
                $total += $food->price * $quantity;
            }
        }

        return view('cart.index', compact('cartItems', 'total'));
    }

    public function add(Request $request, Food $food)
    {
        $quantity = $request->input('quantity', 1);
        $cart = session()->get('cart', []);

        if (isset($cart[$food->id])) {
            $cart[$food->id] += $quantity;
        } else {
            $cart[$food->id] = $quantity;
        }

        session()->put('cart', $cart);

        return back()->with('success', 'Added to cart');
    }

    public function update(Request $request, $foodId)
    {
        $quantity = $request->input('quantity', 1);
        $cart = session()->get('cart', []);

        if ($quantity <= 0) {
            unset($cart[$foodId]);
        } else {
            $cart[$foodId] = $quantity;
        }

        session()->put('cart', $cart);

        return back()->with('success', 'Cart updated');
    }

    public function remove($foodId)
    {
        $cart = session()->get('cart', []);
        unset($cart[$foodId]);
        session()->put('cart', $cart);

        return back()->with('success', 'Item removed from cart');
    }

    public function clear()
    {
        session()->forget('cart');
        return back()->with('success', 'Cart cleared');
    }
}
