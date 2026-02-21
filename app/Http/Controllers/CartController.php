<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);

        $subtotal = 0;
        $giftTotal = 0;

        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
            if (!empty($item['gift'])) {
                $giftTotal += (50 * $item['quantity']);
            }
        }

        $total = $subtotal + $giftTotal;

        return view('cart', compact('cart', 'subtotal', 'giftTotal', 'total'));
    }


    public function add(Request $req)
    {
        $cart = session()->get('cart', []);

        $cart[] = [
            'name' => $req->product_name,
            'price' => $req->product_price,
            'photo' => $req->product_photo,
            'quantity' => 1,
            'gift' => 0
        ];

        session()->put('cart', $cart);

        if ($req->buy_now == 1) {
            return redirect()->route('cart.show');
        }

        return back()->with('success', 'Product added to cart');
    }


    public function update(Request $request)
    {
        $cart = session()->get('cart', []);

        $id = $request->product_id;

        if (!isset($cart[$id])) {
            return response()->json(['error' => true]);
        }

        // UPDATE QUANTITY + GIFT
        $cart[$id]['quantity'] = $request->qty;
        $cart[$id]['gift'] = $request->gift == "1" ? 1 : 0;

        session()->put('cart', $cart);

        // RECALCULATE TOTALS
        $subtotal = 0;
        $giftTotal = 0;

        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
            if (!empty($item['gift'])) {
                $giftTotal += 50 * $item['quantity'];
            }
        }

        return response()->json([
            'line_total' => $cart[$id]['price'] * $cart[$id]['quantity'],
            'gift_charge' => $cart[$id]['gift'] ? 50 * $cart[$id]['quantity'] : 0,
            'subtotal' => $subtotal,
            'gift_total' => $giftTotal,
            'grand_total' => $subtotal + $giftTotal
        ]);
    }


    public function remove(Request $request)
    {
        $cart = session()->get('cart', []);

        unset($cart[$request->product_id]);

        session()->put('cart', $cart);

        return response()->json(['status' => 'removed']);
    }
}
