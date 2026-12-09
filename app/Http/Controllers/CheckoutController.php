<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CheckoutController extends Controller
{
    public function index()
    {
        $carts = Cart::with('product')
            ->where('user_id', Auth::id())
            ->get();

        if ($carts->isEmpty()) {
            return redirect()->route('catalog.index')->with('error', 'Keranjang Anda masih kosong.');
        }

        $subtotal = $carts->sum(function ($item) {
            return $item->subtotal;
        });

        $user = Auth::user();

        return view('checkout.index', compact('carts', 'subtotal', 'user'));
    }

    public function process(Request $request, MidtransService $midtransService)
    {
        $validated = $request->validate([
            'shipping_name' => 'required|string|max:255',
            'shipping_phone' => 'required|string|max:30',
            'shipping_address' => 'required|string',
            'shipping_city' => 'required|string|max:100',
            'shipping_courier' => 'required|string|max:50',
            'payment_method' => ['required', Rule::in(MidtransService::ALLOWED_METHODS)],
            'notes' => 'nullable|string',
        ], [
            'payment_method.required' => 'Silakan pilih metode pembayaran terlebih dahulu.',
            'payment_method.in' => 'Metode pembayaran yang dipilih tidak tersedia.',
        ]);

        $carts = Cart::with('product')
            ->where('user_id', Auth::id())
            ->get();

        if ($carts->isEmpty()) {
            return redirect()->route('catalog.index')->with('error', 'Keranjang kosong.');
        }

        // Validate stock
        foreach ($carts as $cart) {
            if ($cart->product->stock < $cart->quantity) {
                return back()->withInput()->with('error', "Stok untuk produk '{$cart->product->name}' tidak mencukupi.");
            }
        }

        $subtotal = $carts->sum(function ($item) {
            return $item->subtotal;
        });

        // Simple shipping fee calculation based on courier selection
        $shippingCosts = [
            'JNE Express (Reguler)' => 20000,
            'JNE YES (Overnight)' => 35000,
            'J&T Express' => 22000,
            'SiCepat BEST' => 30000,
        ];

        $courier = $validated['shipping_courier'];
        $shippingCost = $shippingCosts[$courier] ?? 25000;
        $grandTotal = $subtotal + $shippingCost;

        $order = DB::transaction(function () use ($validated, $carts, $subtotal, $shippingCost, $grandTotal) {
            $orderNumber = 'IDF-' . date('Ymd') . '-' . strtoupper(Str::random(5));

            $order = Order::create([
                'user_id' => Auth::id(),
                'order_number' => $orderNumber,
                'total_amount' => $subtotal,
                'shipping_name' => $validated['shipping_name'],
                'shipping_phone' => $validated['shipping_phone'],
                'shipping_address' => $validated['shipping_address'],
                'shipping_city' => $validated['shipping_city'],
                'shipping_courier' => $validated['shipping_courier'],
                'shipping_cost' => $shippingCost,
                'grand_total' => $grandTotal,
                'payment_status' => 'unpaid',
                'order_status' => 'pending',
                'notes' => $validated['notes'] ?? null,
                'payment_expired_at' => now()->addHours(24),
            ]);

            foreach ($carts as $cart) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $cart->product_id,
                    'product_name' => $cart->product->name,
                    'quantity' => $cart->quantity,
                    'price' => $cart->product->price,
                    'subtotal' => $cart->subtotal,
                ]);

                // Reduce stock inside transaction (cart preserved until charge succeeds)
                $cart->product->decrement('stock', $cart->quantity);
            }

            return $order;
        });

        // Call Midtrans Core API /v2/charge directly
        try {
            $midtransService->charge($order, $validated['payment_method']);
        } catch (\Throwable $e) {
            // Cancel order & restore stock cleanly while keeping user's cart intact
            DB::transaction(function () use ($order, $midtransService) {
                $lockedOrder = Order::with('items')->where('id', $order->id)->lockForUpdate()->first();
                if ($lockedOrder && $lockedOrder->order_status !== 'cancelled') {
                    $lockedOrder->update([
                        'payment_status' => 'expired',
                        'order_status' => 'cancelled',
                    ]);
                    $midtransService->restoreStock($lockedOrder);
                }
            });

            return back()
                ->withInput()
                ->with('error', $e->getMessage() . ' Keranjang belanja Anda tetap aman, silakan pilih metode pembayaran lain atau coba kembali.');
        }

        // Clear User Cart only after Core API charge succeeds
        Cart::where('user_id', Auth::id())->delete();

        return redirect()->route('orders.payment', $order->id)
            ->with('success', 'Pesanan berhasil dibuat! Silakan selesaikan pembayaran sesuai instruksi di bawah.');
    }
}
