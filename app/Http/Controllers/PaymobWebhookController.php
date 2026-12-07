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
    /**
     * Paymob HMAC fields.
     * The order of these fields is important.
     */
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

    /**
     * Convert Paymob values into the exact HMAC string format.
     */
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

        throw new \RuntimeException(
            'Invalid value inside Paymob HMAC payload.'
        );
    }

    /**
     * Verify Paymob HMAC signature.
     */
    private function verifyHmac(
        array $obj,
        string $receivedHmac
    ): bool {
        $secret = config('services.paymob.hmac_secret');

        if (
            empty($secret) ||
            !preg_match('/^[a-fA-F0-9]{128}$/', $receivedHmac)
        ) {
            return false;
        }

        try {
            $concatenated = '';

            foreach ($this->hmacFields as $field) {
                $value = data_get($obj, $field);

                $concatenated .= $this->hmacValue($value);
            }

            $calculated = hash_hmac(
                'sha512',
                $concatenated,
                $secret
            );

            return hash_equals(
                strtolower($calculated),
                strtolower($receivedHmac)
            );
        } catch (\Throwable $e) {
            Log::warning('Paymob HMAC calculation failed.', [
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }

    /**
     * Convert incoming boolean values safely.
     */
    private function toBool(mixed $value): bool
    {
        return filter_var(
            $value,
            FILTER_VALIDATE_BOOLEAN
        );
    }

    /**
     * Remove only cart items that still match
     * the exact snapshots saved inside the order.
     */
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

        $orderItems = $order->items()->get();

        foreach ($orderItems as $orderItem) {
            // Old orders or incomplete snapshots are ignored.
            if (
                !$orderItem->cart_item_id ||
                $orderItem->cart_quantity === null
            ) {
                continue;
            }

            $cartItemQuery = DB::table('cart_items')
                ->where('id', $orderItem->cart_item_id)
                ->where('cart_id', $cartId)
                ->where('product_id', $orderItem->product_id)
                ->where('quantity', $orderItem->cart_quantity);

            if ($orderItem->cart_color_id === null) {
                $cartItemQuery->whereNull('color_id');
            } else {
                $cartItemQuery->where(
                    'color_id',
                    $orderItem->cart_color_id
                );
            }

            if ($orderItem->cart_size_id === null) {
                $cartItemQuery->whereNull('size_id');
            } else {
                $cartItemQuery->where(
                    'size_id',
                    $orderItem->cart_size_id
                );
            }

            $cartItem = $cartItemQuery
                ->lockForUpdate()
                ->first();

            if ($cartItem) {
                DB::table('cart_items')
                    ->where('id', $cartItem->id)
                    ->delete();
            }
        }
    }

    /**
     * Receive Paymob transaction callback.
     */
    public function handle(Request $request)
    {
        $obj = $request->input('obj');

        $hmac = $request->query('hmac')
            ?? $request->input('hmac');

        if (
            !is_array($obj) ||
            !is_string($hmac)
        ) {
            return response()->json([
                'message' => 'Invalid webhook payload.',
            ], 422);
        }

        // Verify callback authenticity first.
        if (!$this->verifyHmac($obj, $hmac)) {
            Log::warning('Paymob webhook: Invalid HMAC.');

            return response()->json([
                'message' => 'Invalid HMAC.',
            ], 403);
        }

        $transactionId = (string) ($obj['id'] ?? '');

        $paymobOrderId = (string) data_get(
            $obj,
            'order.id',
            ''
        );

        $integrationId = (string) (
            $obj['integration_id'] ?? ''
        );

        $amountCents = (int) (
            $obj['amount_cents'] ?? 0
        );

        $currency = strtoupper(
            (string) ($obj['currency'] ?? '')
        );

        $success = $this->toBool(
            $obj['success'] ?? false
        );

        $pending = $this->toBool(
            $obj['pending'] ?? false
        );

        $errorOccurred = $this->toBool(
            $obj['error_occured'] ?? false
        );

        $isAuth = $this->toBool(
            $obj['is_auth'] ?? false
        );

        $isCapture = $this->toBool(
            $obj['is_capture'] ?? false
        );

        $isStandalone = $this->toBool(
            $obj['is_standalone_payment'] ?? false
        );

        $isVoided = $this->toBool(
            $obj['is_voided'] ?? false
        );

        $isRefunded = $this->toBool(
            $obj['is_refunded'] ?? false
        );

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
                $isAuth,
                $isCapture,
                $isStandalone,
                $isVoided,
                $isRefunded
            ) {
                /*
                 * Find the exact Paymob payment attempt.
                 */
                $payment = Payment::query()
                    ->where('provider', 'paymob')
                    ->where('provider_order_id', $paymobOrderId)
                    ->lockForUpdate()
                    ->first();

                if (!$payment) {
                    return 'payment_not_found';
                }

                /*
                 * Lock the related order.
                 */
                $order = Order::query()
                    ->whereKey($payment->order_id)
                    ->lockForUpdate()
                    ->first();

                if (!$order) {
                    return 'order_not_found';
                }

                /*
                 * Validate integration ID.
                 */
                if (
                    (string) $payment->integration_id
                    !== $integrationId
                ) {
                    return 'integration_mismatch';
                }

                /*
                 * Validate amount and currency.
                 */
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

                /*
                 * Prevent one Paymob transaction from
                 * being attached to another payment attempt.
                 */
                $transactionUsed = Payment::query()
                    ->where('provider', 'paymob')
                    ->where(
                        'provider_transaction_id',
                        $transactionId
                    )
                    ->where('id', '!=', $payment->id)
                    ->exists();

                if ($transactionUsed) {
                    return 'transaction_used_elsewhere';
                }

                /*
                 * Prevent duplicate processing.
                 */
                if ($payment->provider_transaction_id) {
                    if (
                        (string) $payment->provider_transaction_id
                        === $transactionId
                    ) {
                        return 'duplicate';
                    }

                    return 'transaction_mismatch';
                }

                if ($payment->status === 'success') {
                    return 'already_paid';
                }

                /*
                 * Pending callbacks are not final.
                 */
                if ($pending) {
                    return 'pending';
                }

                /*
                 * Refund and void callbacks must never
                 * be treated as new successful payments.
                 */
                if ($isVoided || $isRefunded) {
                    Log::warning(
                        'Paymob sent a void/refund callback.',
                        [
                            'order_id' => $order->id,
                            'payment_id' => $payment->id,
                            'transaction_id' => $transactionId,
                            'is_voided' => $isVoided,
                            'is_refunded' => $isRefunded,
                        ]
                    );

                    return 'void_or_refund';
                }

                /*
                 * Failed payment.
                 */
                if (!$success || $errorOccurred) {
                    $payment->update([
                        'status' => 'failed',
                        'provider_transaction_id' => $transactionId,
                        'failed_at' => now(),
                    ]);

                    Log::info('Paymob payment failed.', [
                        'order_id' => $order->id,
                        'payment_id' => $payment->id,
                        'transaction_id' => $transactionId,
                    ]);

                    return 'failed';
                }

                /*
                 * A successful authorization alone is
                 * not enough to confirm a captured payment.
                 *
                 * Standalone payments and capture transactions
                 * can proceed.
                 */
                $finalPayment = (
                    $success &&
                    !$pending &&
                    !$errorOccurred &&
                    (
                        $isStandalone ||
                        $isCapture
                    )
                );

                if (!$finalPayment) {
                    Log::info(
                        'Paymob payment is not captured yet.',
                        [
                            'order_id' => $order->id,
                            'payment_id' => $payment->id,
                            'transaction_id' => $transactionId,
                            'is_auth' => $isAuth,
                        ]
                    );

                    return 'awaiting_capture';
                }

                if ($payment->status !== 'pending') {
                    return 'invalid_payment_status';
                }

                /*
                 * Record the confirmed payment first.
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

                /*
                 * If the order is not awaiting payment,
                 * do not deduct stock.
                 */
                if (
                    $order->status !== 'pending' ||
                    strtolower((string) $order->payment_method) === 'cod'
                ) {
                    Log::critical(
                        'Paymob payment succeeded for an order '
                        . 'that cannot proceed normally.',
                        [
                            'order_id' => $order->id,
                            'payment_id' => $payment->id,
                            'transaction_id' => $transactionId,
                            'order_status' => $order->status,
                            'payment_method' => $order->payment_method,
                        ]
                    );

                    return 'manual_review';
                }

                /*
                 * Stock deduction protection.
                 */
                if ($order->stock_deducted_at !== null) {
                    Log::info(
                        'Stock was already deducted for this order.',
                        [
                            'order_id' => $order->id,
                        ]
                    );

                    return 'success';
                }

                $orderItems = $order->items()->get();

                if ($orderItems->isEmpty()) {
                    Log::critical(
                        'Paid Paymob order has no items.',
                        [
                            'order_id' => $order->id,
                            'transaction_id' => $transactionId,
                        ]
                    );

                    return 'manual_review';
                }

                /*
                 * Aggregate product quantities.
                 */
                $requiredQuantities = [];

                foreach ($orderItems as $item) {
                    $productId = (int) $item->product_id;
                    $quantity = (int) $item->quantity;

                    if (
                        $productId <= 0 ||
                        $quantity <= 0
                    ) {
                        Log::critical(
                            'Invalid order item in paid order.',
                            [
                                'order_id' => $order->id,
                                'order_item_id' => $item->id,
                            ]
                        );

                        return 'manual_review';
                    }

                    $requiredQuantities[$productId] =
                        ($requiredQuantities[$productId] ?? 0)
                        + $quantity;
                }

                /*
                 * Lock all products in a consistent order.
                 */
                $productIds = array_keys($requiredQuantities);

                sort($productIds);

                $products = Product::query()
                    ->whereIn('id', $productIds)
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                /*
                 * Check every product before deducting
                 * any quantity.
                 */
                foreach ($requiredQuantities as $productId => $quantity) {
                    $product = $products->get($productId);

                    if (
                        !$product ||
                        $product->quantity < $quantity
                    ) {
                        Log::critical(
                            'Paymob payment succeeded but stock '
                            . 'is insufficient. Manual review required.',
                            [
                                'order_id' => $order->id,
                                'payment_id' => $payment->id,
                                'transaction_id' => $transactionId,
                                'product_id' => $productId,
                                'required' => $quantity,
                                'available' => $product?->quantity,
                            ]
                        );

                        return 'stock_insufficient';
                    }
                }

                /*
                 * Deduct stock exactly once.
                 */
                foreach ($requiredQuantities as $productId => $quantity) {
                    $products->get($productId)->decrement(
                        'quantity',
                        $quantity
                    );
                }

                /*
                 * Save the stock deduction timestamp.
                 */
                $order->stock_deducted_at = now();
                $order->save();

                /*
                 * Delete only the original cart items
                 * that still match their saved snapshots.
                 */
                $this->cleanOriginalCartItems($order);

                Log::info('Paymob payment confirmed and stock deducted.', [
                    'order_id' => $order->id,
                    'payment_id' => $payment->id,
                    'transaction_id' => $transactionId,
                ]);

                return 'success';
            });

            /*
             * Successful processing or acknowledged callbacks.
             */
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
                ], 404);
            }

            Log::warning('Paymob webhook rejected.', [
                'result' => $result,
                'transaction_id' => $transactionId,
            ]);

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
