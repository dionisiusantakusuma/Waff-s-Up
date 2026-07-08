<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use App\Models\Stok;
class MenuController extends Controller
{

    public function index()
    {
        $menu = Stok::all();
        return view('index', compact('menu')); 
    }
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'harga' => 'required|numeric',
            'stok' => 'required|numeric',
            'gambar' => 'image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        $gambar = null;

        if ($request->hasFile('gambar')) {
            $gambar = $request->file('gambar')->store('menu', 'public');
        }

        Stok::create([
            'nama' => $request->nama,
            'deskripsi' => $request->deskripsi,
            'harga' => $request->harga,
            'stok' => $request->stok,
            'gambar' => $gambar
        ]);

        return redirect()->back()->with('success','Menu berhasil ditambahkan!');
    }
public function update(Request $request, $id)
{
    $stok = Stok::findOrFail($id);

    $gambar = $stok->gambar;

    if ($request->hasFile('gambar')) {
        if ($stok->gambar) {
            Storage::disk('public')->delete($stok->gambar);
        }

        $gambar = $request->file('gambar')->store('menu', 'public');
    }

    $stok->update([
        'nama'       => $request->nama,
        'deskripsi'  => $request->deskripsi,
        'harga'      => $request->harga,
        'stok'       => $request->stok,
        'gambar'     => $gambar
    ]);

    return back()->with('success', 'Menu berhasil diupdate');
}
public function destroy($id)
{
    $stok = Stok::findOrFail($id);

    if ($stok->gambar) {
        Storage::disk('public')->delete($stok->gambar);
    }

    $stok->delete();

    return back()->with('success', 'Menu berhasil dihapus!');
}
public function addToCart(Request $request)
    {
        $cart = session()->get('cart', []);

        $id = $request->id;
        $qty = $request->qty;

        if(isset($cart[$id])) {
            $cart[$id] += $qty;
        } else {
            $cart[$id] = $qty;
        }

        session()->put('cart', $cart);

        return response()->json([
            'message' => 'Ditambahkan ke cart',
            'cart' => $cart
        ]);
    }

    public function history()
    {
        $orders = Order::latest()->with('items.stok')->get();
        return view('history', compact('orders'));
    }
 public function order(Request $request)
{
    DB::beginTransaction();

    try {

        if (!$request->has('orders') || !is_array($request->orders)) {
            throw new \Exception('Data pesanan tidak valid');
        }

        if (!Auth::check()) {
            throw new \Exception('User belum login');
        }

        $totalItem = collect($request->orders)->sum('qty');

        $order = Order::create([
            'user_id'     => Auth::id(), 
            'kode_order'  => 'INV-' . time() . Str::upper(Str::random(5)),
            'total_item'  => $totalItem,
            'total_harga' => 0,
            'status'      => 'pending'
        ]);

        $grandTotal = 0;

        foreach ($request->orders as $item) {

            $stok = Stok::lockForUpdate()->find($item['id']);

            if (!$stok) throw new \Exception("Produk tidak ditemukan");
            if ($stok->stok < $item['qty']) throw new \Exception("Stok {$stok->nama} tidak mencukupi");

            $subtotal = $stok->harga * $item['qty'];

            OrderItem::create([
                'order_id' => $order->id,
                'stok_id'  => $stok->id,
                'qty'      => $item['qty'],
                'harga'    => $stok->harga,
                'subtotal' => $subtotal
            ]);

            $stok->update([
                'stok' => $stok->stok - $item['qty']
            ]);

            $grandTotal += $subtotal;
        }

        $order->update([
            'total_harga' => $grandTotal
        ]);

        DB::commit();

        $order = Order::with('items.stok')->find($order->id);

        return response()->json([
            'success' => true,
            'order' => $order
        ]);

    } catch (\Exception $e) {
        DB::rollBack();

        return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}
    public function historyJson()
{
    if (!Auth::check()) {
        return response()->json([]);
    }

    $orders = Order::where('user_id', Auth::id())
        ->with('items.stok')
        ->orderBy('created_at', 'desc')
        ->get();

    return response()->json($orders);
}

public function adminIndex()
{
    $orders = Order::latest()->with('items.stok')->get();
    $menu   = Stok::all();

    return view('admin.index', compact('orders', 'menu'));
}

}