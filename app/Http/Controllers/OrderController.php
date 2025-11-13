<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::included()->filter()->sort()->getOrPaginate();
        return response()->json($orders);
    }

    public function store(Request $request)
    {
        $request->validate([
            'users_iduser' => 'required|integer',
            'total'        => 'required|numeric',
            'status'       => 'required|string'
        ]);

        $order = Order::create($request->all());
        return response()->json($order);
    }

    public function show($id)
    {
        $order = Order::included()->findOrFail($id);
        return response()->json($order);
    }

    public function update(Request $request, Order $order)
    {
        $order->update($request->all());
        return response()->json($order);
    }

    public function destroy(Order $order)
    {
        $order->delete();
        return response()->json($order);
    }
}
