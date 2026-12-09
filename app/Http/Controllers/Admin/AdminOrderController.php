<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with('user');

        if ($request->filled('status')) {
            $query->where('order_status', $request->status);
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhere('shipping_name', 'like', "%{$search}%")
                  ->orWhere('shipping_phone', 'like', "%{$search}%")
                  ->orWhere('va_number', 'like', "%{$search}%")
                  ->orWhere('payment_code', 'like', "%{$search}%");
            });
        }

        $orders = $query->latest()->paginate(10)->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load(['user', 'items.product']);
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'order_status' => 'required|in:pending,processing,shipped,completed,cancelled',
            'tracking_number' => 'nullable|string|max:100',
        ]);

        // Aturan: pesanan baru boleh diproses jika payment_status = paid
        if (in_array($request->order_status, ['processing', 'shipped', 'completed']) && !$order->isPaid()) {
            return back()->with('error', 'Pesanan belum dapat diproses karena status pembayaran belum lunas (paid) via Midtrans.');
        }

        // Restock jika pesanan dibatalkan oleh admin dan sebelumnya belum batal/expired
        if ($request->order_status === 'cancelled' && $order->order_status !== 'cancelled' && $order->payment_status !== 'expired') {
            app(\App\Services\MidtransService::class)->restoreStock($order);
        }

        $order->update([
            'order_status' => $request->order_status,
            'tracking_number' => $request->tracking_number,
        ]);

        return back()->with('success', 'Status pesanan dan nomor resi berhasil diperbarui.');
    }
}
