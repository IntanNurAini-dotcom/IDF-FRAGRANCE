<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\MidtransService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CustomerOrderController extends Controller
{
    public function index(MidtransService $midtransService)
    {
        $orders = Order::with('items.product')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        // Sync payment status for unpaid orders with payment data when page is opened (throttled to at most once per 30s per order)
        foreach ($orders as $order) {
            if (!$order->isPaid() && !$order->isExpired() && $order->hasPaymentData()) {
                $cacheKey = "midtrans_sync_order_{$order->id}";
                if (Cache::add($cacheKey, true, 30)) {
                    $status = $midtransService->getTransactionStatus($order->order_number);
                    if ($status) {
                        $midtransService->updateOrderFromPaymentStatus($order, $status);
                        $order->refresh();
                    }
                }
            }
        }

        return view('orders.index', compact('orders'));
    }

    public function show(Order $order, MidtransService $midtransService)
    {
        $this->authorizeOrderAccess($order);

        // Sync payment status when page is opened (throttled to at most once per 30s per order)
        if (!$order->isPaid() && !$order->isExpired() && $order->hasPaymentData()) {
            $cacheKey = "midtrans_sync_order_{$order->id}";
            if (Cache::add($cacheKey, true, 30)) {
                $status = $midtransService->getTransactionStatus($order->order_number);
                if ($status) {
                    $midtransService->updateOrderFromPaymentStatus($order, $status);
                    $order->refresh();
                }
            }
        }

        $order->load('items.product');

        return view('orders.show', compact('order'));
    }

    public function payment(Order $order, MidtransService $midtransService)
    {
        $this->authorizeOrderAccess($order);

        $order->load('items.product');

        // Check if payment has expired
        if ($order->isExpired()) {
            DB::transaction(function () use ($order, $midtransService) {
                $lockedOrder = Order::with('items')->where('id', $order->id)->lockForUpdate()->first();
                if ($lockedOrder && $lockedOrder->payment_status !== 'expired') {
                    $wasCancelled = $lockedOrder->order_status === 'cancelled';
                    $lockedOrder->update([
                        'payment_status' => 'expired',
                        'order_status' => 'cancelled',
                    ]);
                    if (!$wasCancelled) {
                        $midtransService->restoreStock($lockedOrder);
                    }
                }
            });
            $order->refresh();
        } elseif ($order->hasPaymentData()) {
            // Fetch live status from Midtrans API if order already has a charge
            $status = $midtransService->getTransactionStatus($order->order_number);
            if ($status) {
                $midtransService->updateOrderFromPaymentStatus($order, $status);
                $order->refresh();
            }
        }

        return view('orders.payment', compact('order'));
    }

    /**
     * Charge an older unpaid order that does not yet have Core API payment details.
     * Route: POST /pesanan/{order}/charge
     */
    public function charge(Request $request, Order $order, MidtransService $midtransService)
    {
        $this->authorizeOrderAccess($order);

        if ($order->isPaid()) {
            return redirect()->route('orders.payment', $order->id)
                ->with('info', 'Pesanan ini sudah lunas.');
        }

        if ($order->isExpired()) {
            return redirect()->route('orders.payment', $order->id)
                ->with('error', 'Pesanan ini telah kedaluwarsa atau dibatalkan.');
        }

        if ($order->hasPaymentData()) {
            return redirect()->route('orders.payment', $order->id);
        }

        $validated = $request->validate([
            'payment_method' => ['required', Rule::in(MidtransService::ALLOWED_METHODS)],
        ], [
            'payment_method.required' => 'Silakan pilih metode pembayaran terlebih dahulu.',
            'payment_method.in' => 'Metode pembayaran yang dipilih tidak tersedia.',
        ]);

        try {
            $midtransService->charge($order, $validated['payment_method']);
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('orders.payment', $order->id)
            ->with('success', 'Detail pembayaran berhasil dibuat. Silakan selesaikan transaksi Anda.');
    }

    /**
     * Cancel an unpaid order locally (restoring stock once in a DB transaction)
     * and attempt cancellation at Midtrans (ignoring remote errors).
     * Route: POST /pesanan/{order}/batalkan
     */
    public function cancel(Order $order, MidtransService $midtransService)
    {
        $this->authorizeOrderAccess($order);

        if ($order->isPaid()) {
            return back()->with('error', 'Pesanan yang sudah dibayar tidak dapat dibatalkan.');
        }

        $didCancel = DB::transaction(function () use ($order, $midtransService) {
            $lockedOrder = Order::with('items')->where('id', $order->id)->lockForUpdate()->first();
            if (!$lockedOrder) {
                return false;
            }

            if ($lockedOrder->isPaid()) {
                return false;
            }

            if ($lockedOrder->order_status === 'cancelled' || $lockedOrder->payment_status === 'expired') {
                return false;
            }

            $lockedOrder->update([
                'payment_status' => 'expired',
                'order_status' => 'cancelled',
            ]);

            $midtransService->restoreStock($lockedOrder);

            return true;
        });

        if (!$didCancel) {
            return redirect()->route('orders.show', $order->id)
                ->with('info', 'Pesanan sudah berstatus dibatalkan atau tidak dapat dibatalkan.');
        }

        // Best-effort cancellation on Midtrans side; errors are ignored
        $midtransService->cancelTransaction($order->order_number);

        return redirect()->route('orders.show', $order->id)
            ->with('success', 'Pesanan berhasil dibatalkan dan stok produk telah dikembalikan.');
    }

    /**
     * Active Sync Endpoint for Midtrans Payment Status.
     * Route: POST /pesanan/{order}/sinkron-pembayaran
     */
    public function syncPayment(Order $order, MidtransService $midtransService): JsonResponse
    {
        $this->authorizeOrderAccess($order);

        $status = $midtransService->getTransactionStatus($order->order_number);
        if ($status) {
            $midtransService->updateOrderFromPaymentStatus($order, $status);
            $order->refresh();
        }

        return response()->json([
            'status' => 'success',
            'order_number' => $order->order_number,
            'payment_status' => $order->payment_status,
            'order_status' => $order->order_status,
            'is_paid' => $order->isPaid(),
            'is_expired' => $order->isExpired(),
            'payment_type' => $order->payment_type,
            'formatted_payment_type' => $order->formatted_payment_type,
            'payment_bank' => $order->payment_bank,
            'va_number' => $order->va_number,
            'payment_code' => $order->payment_code,
            'payment_qr_url' => $order->payment_qr_url,
            'payment_deeplink_url' => $order->payment_deeplink_url,
            'paid_at' => $order->paid_at ? $order->paid_at->toIso8601String() : null,
            'paid_at_formatted' => $order->paid_at ? $order->paid_at->format('d M Y, H:i') : null,
            'formatted_total' => $order->formatted_grand_total,
            'raw_status' => $status,
        ]);
    }

    public function checkStatus(Order $order, MidtransService $midtransService): JsonResponse
    {
        return $this->syncPayment($order, $midtransService);
    }

    protected function authorizeOrderAccess(Order $order): void
    {
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses untuk melihat detail pembayaran pesanan ini.');
        }
    }
}
