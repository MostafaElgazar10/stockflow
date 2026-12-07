<?php

namespace App\Http\Controllers;


class OrderController extends Controller
{
    // Customer Orders List
    public function index()
    {
        $orders = auth()->user()
            ->orders()
            ->with(['items'])
            ->withCount('items')
            ->latest()
            ->paginate(10);

        return view('store.orders.index', compact('orders'));
    }

    // Single Order Details
    public function show($id)
    {
        $order = auth()->user()
            ->orders()
            ->with('items')
            ->findOrFail($id);

        return view('store.orders.show', compact('order'));
    }
}
