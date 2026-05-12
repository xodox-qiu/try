<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\transaksi;

class OrderController extends Controller
{
    public function index()
{
    $user = Auth::user();

    // Pastikan $user tidak null (artinya user sudah login)
    if (!$user) {
        return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu');
    }

    // Ambil order berdasarkan user_id
    $orders = Order::with(['service', 'transaksi'])
                    ->where('user_id', $user->id)
                    ->get();

    // Kirim ke view
    return view('order.index', compact('orders'));
}

    public function createOrder()
    {
        $services = Service::all();
        return view('order.create', compact('services'));
    }

    /**
     * Menyimpan order baru ke database.
     */
    public function storeOrder(Request $request)
    {
        // Validasi input
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'phone' => 'required|string|max:15|regex:/^[0-9]+$/',
            'service_id' => 'required|exists:services,id',
            'weight' => 'required|numeric|min:1',
        ]);

        // Ambil layanan yang dipilih
        $service = Service::find($request->service_id);

        if (!$service) {
            return redirect()->back()->withErrors(['service_id' => 'Layanan tidak ditemukan.']);
        }

        // Hitung total harga
        $total_price = $service->price_per_kg * $request->weight;

        // Simpan order baru
        $order = Order::create([
            'user_id' => auth()->id(), // User yang sedang login
            'customer_name' => $request->customer_name,
            'address' => $request->address,
            'phone' => $request->phone,
            'service_id' => $request->service_id,
            'weight' => $request->weight,
            'total_price' => $total_price,
        ]);

        // Buat transaksi otomatis terkait order
        transaksi::create([
            'order_id' => $order->id,
            'status' => 'antrian',
            'payment_status' => 'belum_dibayar',
        ]);

        return redirect()->route('order.index')->with('success', 'Order dan Transaksi berhasil dibuat!');
    }

    /**
     * Menampilkan form edit order.
     */
    public function edit(string $id)
    {
        $order = Order::with('service')->findOrFail($id);
        $services = Service::all();

        return view('order.edit', compact('order', 'services'));
    }

    /**
     * Memperbarui data order.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'phone' => 'required|string|max:15|regex:/^[0-9]+$/',
            'service_id' => 'required|exists:services,id',
            'weight' => 'required|numeric|min:1',
        ]);

        $order = Order::findOrFail($id);
        $service = Service::findOrFail($request->service_id);
        $total_price = $service->price_per_kg * $request->weight;

        $order->update([
            'customer_name' => $request->customer_name,
            'address' => $request->address,
            'phone' => $request->phone,
            'service_id' => $request->service_id,
            'weight' => $request->weight,
            'total_price' => $total_price,
        ]);

        return redirect()->route('order.index')->with('success', 'Data Order berhasil diperbarui!');
    }

    /**
     * Menghapus order dan transaksi terkait.
     */
    public function destroy(string $id)
    {
        $order = Order::findOrFail($id);

        // Hapus transaksi yang terhubung dengan order
        if ($order->transaksi) {
            $order->transaksi->delete();
        }

        $order->delete();

        return redirect()->route('order.index')->with('success', 'Order dan Transaksi berhasil dihapus!');
    }
}
