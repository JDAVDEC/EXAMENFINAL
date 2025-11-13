<?php

namespace App\Http\Controllers;

use App\Models\Delivery;
use Illuminate\Http\Request;

class DeliveryController extends Controller
{
    public function index()
    {
        $deliveries = Delivery::included()->filter()->sort()->getOrPaginate();
        return response()->json($deliveries);
    }

    public function store(Request $request)
    {
        $request->validate([
            'orders_idorder'  => 'required|integer',
            'address'         => 'required|string|max:255',
            'delivery_date'   => 'required|date',
            'vehicles_idvehicle' => 'required|integer'
        ]);

        $delivery = Delivery::create($request->all());
        return response()->json($delivery);
    }

    public function show($id)
    {
        $delivery = Delivery::included()->findOrFail($id);
        return response()->json($delivery);
    }

    public function update(Request $request, Delivery $delivery)
    {
        $delivery->update($request->all());
        return response()->json($delivery);
    }

    public function destroy(Delivery $delivery)
    {
        $delivery->delete();
        return response()->json($delivery);
    }
}
