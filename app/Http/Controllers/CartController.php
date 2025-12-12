<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Food;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function addToCart(Request $request)
    {
        $request->validate([
            'food_id' => 'required|exists:foods,id',
            'quantity' => 'required|integer|min:1',
            'size' => 'nullable|string',
            'price' => 'required|numeric|min:0'
        ]);

        $cartItem = Cart::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'food_id' => $request->food_id,
                'size' => $request->size
            ],
            [
                'quantity' => $request->quantity,
                'price' => $request->price
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Item added to cart successfully',
            'cart_count' => Cart::where('user_id', Auth::id())->sum('quantity')
        ]);
    }

    public function index()
    {
        $cartItems = Cart::with('food')
            ->where('user_id', Auth::id())
            ->get();

        $totalItems = $cartItems->sum('quantity');
        $totalPrice = $cartItems->sum(function ($item) {
            return $item->quantity * $item->price;
        });

        return view('cart.index', compact('cartItems', 'totalItems', 'totalPrice'));
    }

    public function removeFromCart(Request $request)
    {
        $request->validate([
            'cart_item_id' => 'required|exists:carts,id'
        ]);

        Cart::where('id', $request->cart_item_id)
            ->where('user_id', Auth::id())
            ->delete();

        // Recalculate totals after removal
        $cartItems = Cart::where('user_id', Auth::id())->get();
        $totalItems = $cartItems->sum('quantity');
        $totalPrice = $cartItems->sum(function ($item) {
            return $item->quantity * $item->price;
        });

        return response()->json([
            'success' => true,
            'message' => 'Item removed from cart successfully',
            'cart_count' => $totalItems,
            'total_price' => $totalPrice
        ]);
    }

    public function getCartCount()
    {
        $count = Cart::where('user_id', Auth::id())->sum('quantity');
        return response()->json(['count' => $count]);
    }
}