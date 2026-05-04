<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class HomeController extends Controller
{
    // Mostrar pantalla inicial
    public function index()
    {
        return view('home');
    }

    // Buscar orden
    public function search(Request $request)
    {
        $request->validate([
            'invoice' => 'required',
            'customer_number' => 'required'
        ]);

        $order = Order::with('status', 'photos')
            ->where('invoice_number', $request->invoice)
            ->where('customer_number', $request->customer_number)
            ->first();

        if (!$order) {
            return view('home')->with('error', 'No order found with those credentials.');
        }

        return view('home', compact('order'));
    }
}