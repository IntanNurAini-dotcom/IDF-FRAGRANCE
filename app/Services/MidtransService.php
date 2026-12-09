<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MidtransService
{
    public const ALLOWED_METHODS = [
        'qris',
        'gopay',
        'shopeepay',
        'bca',
        'bni',
        'bri',
        'mandiri',
        'permata',
        'alfamart',
        'indomaret',
    ];

    protected string $serverKey;
    protected string $clientKey;
    protected bool $isProduction;
    protected string $apiBaseUrl;
    protected string $chargeUrl;

    public function __construct()
    {
        $this->serverKey = (string) (config('services.midtrans.server_key') ?: env('MIDTRANS_SERVER_KEY', ''));
        $this->clientKey = (string) (config('services.midtrans.client_key') ?: env('MIDTRANS_CLIENT_KEY', ''));
        $this->isProduction = filter_var(
            config('services.midtrans.is_production', env('MIDTRANS_IS_PRODUCTION', false)),
            FILTER_VALIDATE_BOOLEAN
        );

        $this->apiBaseUrl = $this->isProduction
            ? 'https://api.midtrans.com/v2'
            : 'https://api.sandbox.midtrans.com/v2';

        $this->chargeUrl = $this->apiBaseUrl . '/charge';
    }

    /**
     * Charge an Order directly via Midtrans Core API v2 (/v2/charge).
     *
     * @throws \InvalidArgumentException|\RuntimeException
     */
    public function charge(Order $order, string $method): array
    {
        if (!in_array($method, self::ALLOWED_METHODS, true)) {
            throw new \InvalidArgumentException('Metode pembayaran yang dipilih tidak valid.');
        }

        if ($this->serverKey === '') {
            throw new \RuntimeException(
                'Kunci Midtrans belum diatur. Isi MIDTRANS_SERVER_KEY di file .env, lalu jalankan php artisan config:clear.'
            );
        }

        $order->loadMissing(['items.product', 'user']);

        // 1. Build Item Details
        $items = [];
        foreach ($order->items as $item) {
            $items[] = [
                'id' => 'PROD-' . $item->product_id,
                'price' => (int) $item->price,
                'quantity' => (int) $item->quantity,
                'name' => mb_substr(($item->product->name ?? $item->product_name ?? 'Produk') . ' (' . ($item->product->size ?? '50ml') . ')', 0, 50),
            ];
        }

        if ($order->shipping_cost > 0) {
            $items[] = [
                'id' => 'SHIPPING',
                'price' => (int) $order->shipping_cost,
                'quantity' => 1,
                'name' => mb_substr('Ongkos Kirim (' . ($order->shipping_courier ?? 'Ekspedisi') . ')', 0, 50),
            ];
        }

        // 2. Base Core API Payload
        $payload = [
            'transaction_details' => [
                'order_id' => $order->order_number,
                'gross_amount' => (int) $order->grand_total,
            ],
            'item_details' => $items,
            'customer_details' => [
                'first_name' => $order->shipping_name,
                'email' => $order->user->email ?? 'pembeli@gmail.com',
                'phone' => $order->shipping_phone,
                'shipping_address' => [
                    'first_name' => $order->shipping_name,
                    'phone' => $order->shipping_phone,
                    'address' => $order->shipping_address,
                    'city' => $order->shipping_city,
                ],
            ],
            'custom_expiry' => [
                'order_time' => Carbon::now()->format('Y-m-d H:i:s O'),
                'expiry_duration' => 24,
                'unit' => 'hour',
            ],
        ];

        // 3. Payment Method Specific Mapping
        switch ($method) {
            case 'qris':
                $payload['payment_type'] = 'qris';
                $payload['qris'] = [
                    'acquirer' => 'gopay',
                ];
                break;

            case 'gopay':
                $payload['payment_type'] = 'gopay';
                $payload['gopay'] = [
                    'enable_callback' => true,
                    'callback_url' => route('orders.payment', $order->id),
                ];
                break;

            case 'shopeepay':
                $payload['payment_type'] = 'shopeepay';
                $payload['shopeepay'] = [
                    'callback_url' => route('orders.payment', $order->id),
                ];
                break;

            case 'bca':
            case 'bni':
            case 'bri':
                $payload['payment_type'] = 'bank_transfer';
                $payload['bank_transfer'] = [
                    'bank' => $method,
                ];
                break;

            case 'permata':
                $payload['payment_type'] = 'permata';
                $payload['bank_transfer'] = [
                    'permata' => [
                        'recipient_name' => mb_substr(preg_replace('/[^A-Za-z0-9 ]/', '', $order->shipping_name) ?: 'Parfum IDF', 0, 20),
                    ],
                ];
                break;

            case 'mandiri':
                $payload['payment_type'] = 'echannel';
                $payload['echannel'] = [
                    'bill_info1' => 'Payment:',
                    'bill_info2' => mb_substr($order->order_number, 0, 30),
                ];
                break;

            case 'alfamart':
            case 'indomaret':
                $payload['payment_type'] = 'cstore';
                $payload['cstore'] = [
                    'store' => $method,
                    'message' => mb_substr('Pembayaran ' . $order->order_number, 0, 50),
                ];
                break;
        }

        // 4. Send Charge Request to Midtrans Core API
        try {
            $response = Http::withBasicAuth($this->serverKey, '')
                ->acceptJson()
                ->asJson()
                ->timeout(20)
                ->post($this->chargeUrl, $payload);
        } catch (\Exception $e) {
            Log::error('Midtrans Core API Charge Error: ' . $e->getMessage());
            throw new \RuntimeException('Tidak dapat terhubung ke layanan pembayaran Midtrans: ' . $e->getMessage());
        }

        $data = $response->json() ?? [];
        $statusCode = (string) ($data['status_code'] ?? $response->status());

        if (!$response->successful() || !in_array($statusCode, ['200', '201', '202'], true)) {
            Log::warning('Midtrans Core API menolak charge: ' . $response->body());
            $message = $data['status_message']
                ?? ($data['error_messages'][0] ?? ('HTTP ' . $response->status()));

            throw new \RuntimeException('Pembayaran Midtrans gagal diproses: ' . $message);
        }

        // Persist returned payment details & expiry
        $this->updateOrderFromPaymentStatus($order, $data);

        // Ensure chosen bank/store name is preserved if Midtrans omits it in charge response
        if (empty($order->payment_bank) && in_array($method, ['bca', 'bni', 'bri', 'mandiri', 'permata', 'alfamart', 'indomaret'], true)) {
            $order->update(['payment_bank' => $method]);
        }

        return $data;
    }

    /**
     * Try to cancel a pending transaction at Midtrans Core API.
     * Errors are logged and ignored so local cancellation always succeeds.
     */
    public function cancelTransaction(string $orderNumber): bool
    {
        if ($this->serverKey === '') {
            return false;
        }

        try {
            $url = $this->apiBaseUrl . '/' . $orderNumber . '/cancel';
            $response = Http::withBasicAuth($this->serverKey, '')
                ->acceptJson()
                ->timeout(10)
                ->post($url);

            return $response->successful();
        } catch (\Exception $e) {
            Log::warning("Midtrans Cancel API ignored error for {$orderNumber}: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Get Transaction Status from Midtrans API.
     */
    public function getTransactionStatus(string $orderNumber): ?array
    {
        if ($this->serverKey === '') {
            return null;
        }

        try {
            $url = $this->apiBaseUrl . '/' . $orderNumber . '/status';
            $response = Http::withBasicAuth($this->serverKey, '')
                ->acceptJson()
                ->get($url);

            if ($response->successful()) {
                return $response->json();
            }
        } catch (\Exception $e) {
            Log::error("Midtrans Status API Error for {$orderNumber}: " . $e->getMessage());
        }

        return null;
    }

    /**
     * Process & sync Order state from Midtrans Status response array or Notification webhook.
     */
    public function updateOrderFromPaymentStatus(Order $order, array $status): void
    {
        $transactionStatus = $status['transaction_status'] ?? '';
        $paymentType = $status['payment_type'] ?? $order->payment_type;
        $fraudStatus = $status['fraud_status'] ?? '';

        $updateData = [
            'payment_type' => $paymentType,
        ];

        // Extract VA Details
        if (isset($status['va_numbers']) && is_array($status['va_numbers']) && count($status['va_numbers']) > 0) {
            $firstVa = $status['va_numbers'][0];
            $updateData['payment_bank'] = $firstVa['bank'] ?? 'bank';
            $updateData['va_number'] = $firstVa['va_number'] ?? null;
        } elseif (isset($status['permata_va_number'])) {
            $updateData['payment_bank'] = 'permata';
            $updateData['va_number'] = $status['permata_va_number'];
        } elseif (isset($status['bill_key']) && isset($status['biller_code'])) {
            $updateData['payment_bank'] = 'mandiri';
            $updateData['va_number'] = $status['biller_code'] . ' ' . $status['bill_key'];
        }

        // Extract QR Code Details (QRIS / GoPay)
        if (isset($status['qr_code_url'])) {
            $updateData['payment_qr_url'] = $status['qr_code_url'];
        }
        if (isset($status['actions']) && is_array($status['actions'])) {
            foreach ($status['actions'] as $action) {
                $actionName = $action['name'] ?? '';
                if (in_array($actionName, ['generate-qr-code', 'generate-qr-code-v2'], true)) {
                    $updateData['payment_qr_url'] = $action['url'] ?? null;
                }
                if ($actionName === 'deeplink-redirect') {
                    $updateData['payment_deeplink_url'] = $action['url'] ?? null;
                }
            }
        }

        // Extract Store / Cashier Code (Alfamart / Indomaret)
        if (isset($status['payment_code'])) {
            $updateData['payment_code'] = $status['payment_code'];
            $updateData['payment_bank'] = $status['store'] ?? $paymentType;
        }

        // Extract Expiry Time
        if (isset($status['expiry_time'])) {
            try {
                $updateData['payment_expired_at'] = Carbon::parse($status['expiry_time']);
            } catch (\Exception $e) {
                // Keep default if unparseable
            }
        }

        // Update Payment Status & Restock logic
        if ($transactionStatus === 'settlement' || ($transactionStatus === 'capture' && $fraudStatus === 'accept')) {
            $updateData['payment_status'] = 'paid';
            $updateData['order_status'] = $order->order_status === 'pending' ? 'processing' : $order->order_status;
            if (!$order->paid_at) {
                if (!empty($status['settlement_time'])) {
                    try {
                        $updateData['paid_at'] = Carbon::parse($status['settlement_time']);
                    } catch (\Exception $e) {
                        $updateData['paid_at'] = now();
                    }
                } else {
                    $updateData['paid_at'] = now();
                }
            }
        } elseif ($transactionStatus === 'pending') {
            $updateData['payment_status'] = 'unpaid';
        } elseif (in_array($transactionStatus, ['deny', 'cancel', 'expire'])) {
            $isAlreadyCancelled = ($order->payment_status === 'expired' || $order->order_status === 'cancelled');

            $updateData['payment_status'] = 'expired';
            $updateData['order_status'] = 'cancelled';

            // Restore Stock if not already cancelled
            if (!$isAlreadyCancelled) {
                $this->restoreStock($order);
            }
        }

        $order->update($updateData);
    }

    /**
     * Verify Midtrans Signature Key for webhook notifications.
     * Selalu menolak jika kunci atau signature kosong (tidak ada lagi jalur "mock").
     */
    public function verifyNotificationSignature(array $payload): bool
    {
        $orderId = $payload['order_id'] ?? '';
        $statusCode = $payload['status_code'] ?? '';
        $grossAmount = $payload['gross_amount'] ?? '';
        $signatureKey = $payload['signature_key'] ?? '';

        if ($this->serverKey === '' || $signatureKey === '') {
            return false;
        }

        $expectedSignature = hash('sha512', $orderId . $statusCode . $grossAmount . $this->serverKey);

        return hash_equals($expectedSignature, $signatureKey);
    }

    /**
     * Restore stock for items in cancelled/expired order.
     */
    public function restoreStock(Order $order): void
    {
        foreach ($order->items as $item) {
            Product::where('id', $item->product_id)->increment('stock', $item->quantity);
        }
    }
}