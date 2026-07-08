<?php

namespace App\Http\Controllers;

use Illuminate\Support\Carbon;
use App\Models\Order;
use App\Models\Stok;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    public function index()
    {
        $orders = Order::latest()->get();
        $menu   = Stok::all(); 

        return view('admin.index', compact('orders', 'menu'));
    }

    public function adminConfirm(Request $request, $orderId)
    {
        $order = Order::findOrFail($orderId);
        $order->update([
            'status' => 'confirmed',
            'confirmed_at' => Carbon::now()
        ]);

        return redirect()
            ->route('admin.orders.index')
            ->with('success', 'Order berhasil dikonfirmasi');
    }

    public function uploadPayment(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'order_id' => 'required'
        ]);

        $order = \App\Models\Order::findOrFail($request->order_id);

        $path = $request->file('image')->store('payment', 'public');

        $order->payment = $path;
        $order->save();

        return response()->json([
            'message' => 'Bukti pembayaran berhasil disimpan!'
        ]);
    }
}