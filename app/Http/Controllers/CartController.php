<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = Session::get('cart', []);
        $subtotal = 0;

        foreach ($cartItems as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        // Shipping: free over 100, else 10
        $shipping = $subtotal > 100 ? 0 : 10;

        // Tax: 8.5%
        $tax = $subtotal * 0.085;

        // Final total
        $total = $subtotal + $shipping + $tax;

        return view('cart.index', compact('cartItems', 'subtotal', 'shipping', 'tax', 'total'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id'    => 'required',
            'product_name'  => 'required',
            'product_price' => 'required|numeric',
            'product_image' => 'required',
            'quantity'      => 'sometimes|integer|min:1'
        ]);

        $productId = $request->input('product_id');
        $quantity  = $request->input('quantity', 1);
        $price     = $this->extractPrice($request->input('product_price'));

        $cart = Session::get('cart', []);

        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] += $quantity;
        } else {
            $cart[$productId] = [
                'id'       => $productId,
                'name'     => $request->input('product_name'),
                'price'    => $price,
                'image'    => $request->input('product_image'),
                'quantity' => $quantity
            ];
        }

        Session::put('cart', $cart);

        if ($request->ajax()) {
            return response()->json([
                'success'    => true,
                'message'    => 'Product added to cart!',
                'cart_count' => $this->computeCartCount(),
                'cart_total' => $this->getCartTotal()
            ]);
        }

        return back()->with('success', 'Product added to cart!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $cart = Session::get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] = $request->input('quantity');
            Session::put('cart', $cart);
        }

        if ($request->ajax()) {
            return response()->json([
                'success'    => true,
                'message'    => 'Cart updated!',
                'cart_count' => $this->computeCartCount(),
                'cart_total' => $this->getCartTotal(),
                'item_total' => $cart[$id]['price'] * $cart[$id]['quantity']
            ]);
        }

        return back()->with('success', 'Cart updated!');
    }

    public function remove($id)
    {
        $cart = Session::get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            Session::put('cart', $cart);
        }

        if (request()->ajax()) {
            return response()->json([
                'success'    => true,
                'message'    => 'Item removed!',
                'cart_count' => $this->computeCartCount(),
                'cart_total' => $this->getCartTotal()
            ]);
        }

        return back()->with('success', 'Item removed!');
    }

    public function clear()
    {
        Session::forget('cart');

        if (request()->ajax()) {
            return response()->json([
                'success'    => true,
                'message'    => 'Cart cleared!',
                'cart_count' => 0,
                'cart_total' => 0
            ]);
        }

        return back()->with('success', 'Cart cleared!');
    }

    public function getCartData()
    {
        return response()->json([
            'cart_count' => $this->computeCartCount(),
            'cart_total' => $this->getCartTotal(),
            'cart_items' => Session::get('cart', [])
        ]);
    }

    // ======== Helpers ========

    private function computeCartCount()
    {
        $cart = Session::get('cart', []);
        $count = 0;

        foreach ($cart as $item) {
            $count += $item['quantity'];
        }

        return $count;
    }

    private function getCartTotal()
    {
        $cart = Session::get('cart', []);
        $total = 0;

        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return $total;
    }

    private function extractPrice($priceString)
    {
        if (is_numeric($priceString)) {
            return (float) $priceString;
        }

        // Remove symbols like ₱ or $ and commas
        $clean = preg_replace('/[^\d.]/', '', $priceString);

        return $clean !== '' ? (float) $clean : 0;
    }
}
