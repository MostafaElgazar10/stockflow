<?php

namespace App\Http\Controllers;


use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PaymobWebhookController extends Controller
{
    private array $hmacFields = [
        'amount_cents',
        'created_at',
        'currency',
        'error_occured',
        'has_parent_transaction',
        'id',
        'integration_id',
        'is_3d_secure',
        'is_auth',
        'is_capture',
        'is_refunded',
        'is_standalone_payment',
        'is_voided',
        'order.id',
        'owner',
        'pending',
        'source_data.pan',
        'source_data.sub_type',
        'source_data.type',
        'success',
    ];

    private function hmacValue(mixed $value): string
    {
        if (is_bool($value)) {
            return $value ? 'true' : 'false';
        }

        if ($value === null) {
            return '';
        }

        if (is_scalar($value)) {
            return (string) $value;
        }

        throw new \RuntimeException('Invalid HMAC value.');
    }

    private function verifyHmac(array $obj, string $receivedHmac): bool
    {
        $secret = config('services.paymob.hmac_secret');

        if (
            empty($secret) ||
            !preg_match('/^[a-f0-9]{128}$/i', $receivedHmac)
        ) {
            return false;
        }

        try {
            $data = '';

            foreach ($this->hmacFields as $field) {
                $data .= $this->hmacValue(data_get($obj, $field));
            }

            $calculated = hash_hmac('sha512', $data, $secret);

            return hash_equals(
                strtolower($calculated),
                strtolower($receivedHmac)
            );
        } catch (\Throwable $e) {
            Log::error('Paymob HMAC error', [
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }

    private function toBool(mixed $value): bool
    {
        return filter_var($value, FILTER_VALIDATE_BOOLEAN);
    }

    private function cleanOriginalCartItems(Order $order): void
    {
        if (!$order->user_id) {
            return;
        }

        $cartId = DB::table('carts')
            ->where('user_id', $order->user_id)
            ->value('id');

        if (!$cartId) {
            return;
        }

        foreach ($order->items as $item) {
            if (!$item->cart_item_id || $item->cart_quantity === null) {
                continue;
            }

            $query = DB::table('cart_items')
                ->where('id', $item->cart_item_id)
                ->where('cart_id', $cartId)
                ->where('product_id', $item->product_id)
                ->where('quantity', $item->cart_quantity);

            $item->cart_color_id === null
                ? $query->whereNull('color_id')
                : $query->where('color_id', $item->cart_color_id);

            $item->cart_size_id === null
                ? $query->whereNull('size_id')
                : $query->where('size_id', $item->cart_size_id);

            $query->delete();
        }
    }

    public function handle(Request $request)
    {
        $obj = $request->input('obj');

        $hmac = $request->query('hmac')
            ?? $request->input('hmac');

        if (!is_array($obj) || !is_string($hmac)) {
            return response()->json([
                'message' => 'Invalid webhook payload.',
            ], 422);
        }

        if (!$this->verifyHmac($obj, $hmac)) {
            Log::warning('Paymob webhook: Invalid HMAC.');

            return response()->json([
                'message' => 'Invalid HMAC.',
            ], 403);
        }

        $transactionId = (string) ($obj['id'] ?? '');
        $paymobOrderId = (string) data_get($obj, 'order.id', '');
        $integrationId = (string) ($obj['integration_id'] ?? '');
        $amountCents = (int) ($obj['amount_cents'] ?? 0);
        $currency = strtoupper((string) ($obj['currency'] ?? ''));

        $success = $this->toBool($obj['success'] ?? false);
        $pending = $this->toBool($obj['pending'] ?? false);
        $errorOccurred = $this->toBool($obj['error_occured'] ?? false);

        $isCapture = $this->toBool($obj['is_capture'] ?? false);
        $isStandalone = $this->toBool($obj['is_standalone_payment'] ?? false);
        $isVoided = $this->toBool($obj['is_voided'] ?? false);
        $isRefunded = $this->toBool($obj['is_refunded'] ?? false);

        Log::info('Paymob webhook received.', [
            'transaction_id' => $transactionId,
            'paymob_order_id' => $paymobOrderId,
            'success' => $success,
            'pending' => $pending,
            'is_capture' => $isCapture,
            'is_standalone_payment' => $isStandalone,
        ]);

        if (
            $transactionId === '' ||
            $paymobOrderId === '' ||
            $integrationId === '' ||
            $amountCents <= 0 ||
            $currency === ''
        ) {
            return response()->json([
                'message' => 'Missing transaction information.',
            ], 422);
        }

        try {
            $result = DB::transaction(function () use (
                $transactionId,
                $paymobOrderId,
                $integrationId,
                $amountCents,
                $currency,
                $success,
                $pending,
                $errorOccurred,
                $isCapture,
                $isStandalone,
                $isVoided,
                $isRefunded
            ) {
                $payment = Payment::query()
                    ->where('provider', 'paymob')
                    ->where('provider_order_id', $paymobOrderId)
                    ->lockForUpdate()
                    ->first();

                if (!$payment) {
                    return 'payment_not_found';
                }

                $order = Order::query()
                    ->whereKey($payment->order_id)
                    ->lockForUpdate()
                    ->first();

                if (!$order) {
                    return 'order_not_found';
                }

                if ((string) $payment->integration_id !== $integrationId) {
                    return 'integration_mismatch';
                }

                $expectedAmount = (int) round(
                    (float) $payment->amount * 100
                );

                $paymentCurrency = strtoupper(
                    (string) ($payment->currency ?: 'EGP')
                );

                if (
                    $expectedAmount !== $amountCents ||
                    $paymentCurrency !== $currency ||
                    $currency !== 'EGP'
                ) {
                    return 'amount_mismatch';
                }

                $transactionUsed = Payment::query()
                    ->where('provider', 'paymob')
                    ->where('provider_transaction_id', $transactionId)
                    ->where('id', '!=', $payment->id)
                    ->exists();

                if ($transactionUsed) {
                    return 'transaction_used_elsewhere';
                }

                if ($payment->provider_transaction_id) {
                    if (
                        (string) $payment->provider_transaction_id === $transactionId
                    ) {
                        return 'duplicate';
                    }

                    return 'transaction_mismatch';
                }

                if ($payment->status === 'success') {
                    return 'already_paid';
                }

                if ($pending) {
                    return 'pending';
                }

                if ($isVoided || $isRefunded) {
                    Log::warning('Paymob void/refund notification.', [
                        'order_id' => $order->id,
                        'transaction_id' => $transactionId,
                    ]);

                    return 'void_or_refund';
                }

                if (!$success || $errorOccurred) {
                    $payment->update([
                        'status' => 'failed',
                        'provider_transaction_id' => $transactionId,
                        'failed_at' => now(),
                    ]);

                    return 'failed';
                }

                /*
                 * Only captured or standalone transactions
                 * are considered completed payments.
                 */
                if (!$isStandalone && !$isCapture) {
                    return 'awaiting_capture';
                }

                if ($payment->status !== 'pending') {
                    return 'invalid_payment_status';
                }

                if (
                    $order->status !== 'pending' ||
                    strtolower((string) $order->payment_method) === 'cod'
                ) {
                    Log::critical('Payment succeeded for invalid order state.', [
                        'order_id' => $order->id,
                        'status' => $order->status,
                    ]);

                    return 'manual_review';
                }

                if ($order->stock_deducted_at !== null) {
                    $payment->update([
                        'status' => 'success',
                        'provider_transaction_id' => $transactionId,
                        'paid_at' => now(),
                    ]);

                    $order->update([
                        'payment_status' => 'paid',
                        'paymob_transaction_id' => $transactionId,
                    ]);

                    return 'success';
                }

                $orderItems = $order->items()->get();

                if ($orderItems->isEmpty()) {
                    return 'manual_review';
                }

                $requiredQuantities = [];

                foreach ($orderItems as $item) {
                    $productId = (int) $item->product_id;
                    $quantity = (int) $item->quantity;

                    if ($productId <= 0 || $quantity <= 0) {
                        return 'manual_review';
                    }

                    $requiredQuantities[$productId] =
                        ($requiredQuantities[$productId] ?? 0) + $quantity;
                }

                $productIds = array_keys($requiredQuantities);
                sort($productIds);

                $products = Product::query()
                    ->whereIn('id', $productIds)
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                /*
                 * Check all products before changing any stock.
                 */
                foreach ($requiredQuantities as $productId => $quantity) {
                    $product = $products->get($productId);

                    if (!$product || $product->quantity < $quantity) {
                        Log::critical('Insufficient stock after successful payment.', [
                            'order_id' => $order->id,
                            'product_id' => $productId,
                            'required' => $quantity,
                            'available' => $product?->quantity,
                        ]);

                        return 'stock_insufficient';
                    }
                }

                /*
                 * Confirm payment and deduct stock atomically.
                 */
                $payment->update([
                    'status' => 'success',
                    'provider_transaction_id' => $transactionId,
                    'paid_at' => now(),
                ]);

                $order->update([
                    'payment_status' => 'paid',
                    'paymob_transaction_id' => $transactionId,
                ]);

                foreach ($requiredQuantities as $productId => $quantity) {
                    $products->get($productId)->decrement('quantity', $quantity);
                }

                $order->stock_deducted_at = now();
                $order->save();

                $this->cleanOriginalCartItems($order);

                Log::info('Paymob payment confirmed and stock deducted.', [
                    'order_id' => $order->id,
                    'payment_id' => $payment->id,
                    'transaction_id' => $transactionId,
                    'quantities' => $requiredQuantities,
                ]);

                return 'success';
            });

            Log::info('Paymob webhook processing result.', [
                'transaction_id' => $transactionId,
                'result' => $result,
            ]);

            if (in_array($result, [
                'success',
                'failed',
                'duplicate',
                'already_paid',
                'pending',
                'awaiting_capture',
                'void_or_refund',
                'manual_review',
                'stock_insufficient',
            ], true)) {
                return response()->json([
                    'message' => 'Webhook received.',
                    'result' => $result,
                ], 200);
            }

            if (in_array($result, [
                'payment_not_found',
                'order_not_found',
            ], true)) {
                return response()->json([
                    'message' => 'Payment or order not found.',
                    'result' => $result,
                ], 404);
            }

            return response()->json([
                'message' => 'Webhook validation failed.',
                'result' => $result,
            ], 422);

        } catch (\Throwable $e) {
            Log::error('Paymob webhook processing error.', [
                'transaction_id' => $transactionId,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'message' => 'Webhook processing failed.',
            ], 500);
        }
    }
}
