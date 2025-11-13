<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use Illuminate\Http\Request;

class CartController extends Controller {
    public function index() {
        return response()->json(Cart::with(['user', 'product', 'service'])->get(), 200);
    }

    public function store(Request $request) {
        $cart = Cart::create($request->all());
        return response()->json($cart, 201);
    }

    public function show($id) {
        $cart = Cart::with(['user', 'product', 'service'])->findOrFail($id);
        return response()->json($cart, 200);
    }

    public function update(Request $request, $id) {
        $cart = Cart::findOrFail($id);
        $cart->update($request->all());
        return response()->json($cart, 200);
    }

    public function destroy($id) {
        Cart::destroy($id);
        return response()->json(null, 204);
    }
}
