<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderStatus;
use Illuminate\Http\Request;


class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::where('is_deleted', false);

        if ($request->has('search')) {
            $search = $request->get('search');
            $query->where(function($q) use ($search) {
                $q->where('invoice_number', 'LIKE', "%$search%")
                ->orWhere('customer_name', 'LIKE', "%$search%")
                ->orWhere('customer_number', 'LIKE', "%$search%");
            });
        }

        $orders = $query->latest()->paginate(10);
        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        if (auth()->user()->role_id != 2) {
            return redirect('/dashboard')->with('error', 'There is no permission to create orders.');
        }
        return view('orders.create');
        
    }

    public function store(Request $request)
    {
        if (auth()->user()->role_id != 2) {
            return abort(403, 'Unauthorized access.');
        }
        $request->validate([
            'invoice_number' => 'required|unique:orders',
            'customer_number' => 'required',
            'customer_name' => 'required',
            'fiscal_data' => 'required',
            'delivery_address' => 'required',
        ]);

        Order::create([
            'invoice_number' => $request->invoice_number,
            'customer_number' => $request->customer_number,
            'customer_name' => $request->customer_name,
            'fiscal_data' => $request->fiscal_data,
            'order_datetime' => now(),
            'delivery_address' => $request->delivery_address,
            'notes' => $request->notes,
            'status_id' => 1, // 1 = Ordered
            'is_deleted' => false
        ]);

        return redirect('/orders')->with('success', 'Successfully ordered!');
    }

    public function show($id)
    {
        $order = Order::with('photos', 'status')->findOrFail($id);
        $statuses = OrderStatus::all();
        
        return view('orders.show', compact('order', 'statuses'));
    }

    public function update(Request $request, $id)
    {
        Order::findOrFail($id)->update($request->all());
        return back();
    }

    public function changeStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $order->status_id = $request->status_id;
        $order->save();

        return back();
    }

    public function destroy($id)
    {
        $order = Order::findOrFail($id);
        $order->is_deleted = true;
        $order->save();

        return back();
    }

    public function archived()
    {
        $orders = Order::where('is_deleted', true)->get();
        return view('orders.archived', compact('orders'));
    }

    public function restore($id)
    {
        $order = Order::findOrFail($id);
        $order->is_deleted = false;
        $order->save();

        return back();
    }
}