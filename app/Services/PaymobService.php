<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\ConnectionException;
use RuntimeException;

class PaymobService
{
    private function toCents($amount): int
    {
        return (int) round((float) $amount * 100);
    }

    public function createIntention(
        Order $order,
        string $paymentMethod = 'card'
    ): array {
        $cfg = config('services.paymob');

        foreach ([
            'secret_key',
            'public_key',
            'base_url',
            'notification_url',
        ] as $key) {
            if (empty($cfg[$key])) {
                throw new RuntimeException(
                    "Paymob config missing: {$key}"
                );
            }
        }

        $paymentMethod = strtolower(trim($paymentMethod));

        if (!in_array($paymentMethod, ['card', 'wallet'], true)) {
            throw new RuntimeException('Invalid payment method.');
        }

        $integrationId = $cfg['integration_ids'][$paymentMethod] ?? null;

        if (!$integrationId) {
            throw new RuntimeException(
                "Paymob {$paymentMethod} integration ID is missing."
            );
        }

        $order->loadMissing('user', 'items');

        if ($order->status !== 'pending') {
            throw new RuntimeException(
                'Only pending orders can be paid.'
            );
        }

        if ($order->payment_status !== 'unpaid') {
            throw new RuntimeException(
                'This order is not awaiting payment.'
            );
        }

        if (strtolower((string) $order->payment_method) === 'cod') {
            throw new RuntimeException(
                'COD orders cannot use Paymob.'
            );
        }

        if ($order->items->isEmpty()) {
            throw new RuntimeException(
                'Cannot pay for an order without items.'
            );
        }

        $orderTotal = $this->toCents($order->total);

        if ($orderTotal <= 0) {
            throw new RuntimeException(
                'Order total must be greater than zero.'
            );
        }

        $items = [];
        $itemsTotal = 0;

        foreach ($order->items as $item) {
            $quantity = (int) $item->quantity;

            if (
                $quantity <= 0 ||
                $item->price === null ||
                $item->subtotal === null
            ) {
                throw new RuntimeException(
                    'Invalid order item data.'
                );
            }

            $unitAmount = $this->toCents($item->price);
            $lineSubtotal = $this->toCents($item->subtotal);

            if (
                $unitAmount <= 0 ||
                $lineSubtotal <= 0 ||
                ($unitAmount * $quantity) !== $lineSubtotal
            ) {
                throw new RuntimeException(
                    'Invalid order item amount or subtotal.'
                );
            }

            $itemsTotal += $lineSubtotal;

            $items[] = [
                'name' => $item->product_name ?: 'Product',
                'amount' => $unitAmount,
                'description' => $item->product_name ?: 'Product',
                'quantity' => $quantity,
            ];
        }

        if ($itemsTotal !== $orderTotal) {
            throw new RuntimeException(
                'Order total does not match item subtotals.'
            );
        }

        $customerName = trim((string) $order->customer_name);

        if ($customerName === '') {
            throw new RuntimeException('Customer name is missing.');
        }

        $parts = preg_split('/\s+/', $customerName, 2);

        $firstName = $parts[0] ?: 'Customer';
        $lastName = $parts[1] ?? 'Customer';

        $phone = preg_replace(
            '/[^0-9+]/',
            '',
            (string) $order->phone
        );

        if (preg_match('/^01[0-9]{9}$/', $phone)) {
            $phone = '+2' . $phone;
        }

        if (!$phone) {
            throw new RuntimeException(
                'Customer phone number is missing.'
            );
        }

        $base = rtrim($cfg['base_url'], '/');

        $payload = [
            'amount' => $orderTotal,
            'currency' => 'EGP',
            'payment_methods' => [(int) $integrationId],
            'items' => $items,

            'billing_data' => [
                'first_name' => $firstName,
                'last_name' => $lastName,
                'phone_number' => $phone,
                'email' => $order->user?->email
                    ?? 'customer@example.com',
                'street' => $order->address ?: 'NA',
                'building' => 'NA',
                'floor' => 'NA',
                'apartment' => 'NA',
                'city' => 'NA',
                'country' => 'EG',
                'state' => 'NA',
            ],

            'special_reference' => 'stockflow-order-' . $order->id,
            'notification_url' => $cfg['notification_url'],
            // Include our own order ID; redirect query values are display-only.
            'redirection_url' => route('checkout.payment-result', [
                'order_id' => $order->id,
            ]),
        ];

        /*
         * Create a separate payment attempt.
         */
        $payment = DB::transaction(function () use (
            $order,
            $paymentMethod,
            $orderTotal,
            $integrationId
        ) {
            $lockedOrder = Order::query()
                ->lockForUpdate()
                ->findOrFail($order->id);

            if (
                $lockedOrder->status !== 'pending' ||
                $lockedOrder->payment_status !== 'unpaid' ||
                strtolower((string) $lockedOrder->payment_method) === 'cod'
            ) {
                throw new RuntimeException(
                    'This order cannot be paid.'
                );
            }

            $existingPending = Payment::query()
                ->where('order_id', $lockedOrder->id)
                ->where('provider', 'paymob')
                ->where('status', 'pending')
                ->exists();

            if ($existingPending) {
                throw new RuntimeException(
                    'A payment attempt is already pending.'
                );
            }

            $alreadyPaid = Payment::query()
                ->where('order_id', $lockedOrder->id)
                ->where('provider', 'paymob')
                ->where('status', 'success')
                ->exists();

            if ($alreadyPaid) {
                throw new RuntimeException(
                    'This order has already been paid.'
                );
            }

            return Payment::create([
                'order_id' => $lockedOrder->id,
                'provider' => 'paymob',
                'payment_method' => $paymentMethod,
                'amount' => $orderTotal / 100,
                'currency' => 'EGP',
                'status' => 'pending',
                'integration_id' => $integrationId,
            ]);
        });

        /*
         * Tracks an explicit HTTP 4xx rejection.
         */
        $definitiveRejection = false;

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Token ' . $cfg['secret_key'],
            ])
                ->acceptJson()
                ->timeout(30)
                ->post($base . '/v1/intention/', $payload);

            /*
             * Handle unsuccessful HTTP responses.
             */
            if (!$response->successful()) {
                $statusCode = $response->status();

                /*
                 * An explicit 4xx response means
                 * the request was rejected.
                 */
                if (
                    $statusCode >= 400 &&
                    $statusCode < 500
                ) {
                    $payment->update([
                        'status' => 'failed',
                        'failed_at' => now(),
                    ]);

                    $definitiveRejection = true;
                }

                /*
                 * 5xx and other uncertain responses
                 * must remain pending.
                 */
                throw new RuntimeException(
                    'Paymob API request failed. HTTP status: '
                    . $statusCode
                );
            }

            /*
             * Read Paymob response.
             */
            $data = $response->json();

            if (
                !is_array($data) ||
                empty($data['client_secret']) ||
                empty($data['intention_order_id'])
            ) {
                throw new RuntimeException(
                    'Paymob returned an incomplete response. '
                    . 'Payment status must be verified.'
                );
            }

            /*
             * Save Paymob intention information locally.
             *
             * If this transaction fails, the payment attempt
             * remains pending instead of being marked failed.
             */
            DB::transaction(function () use (
                $payment,
                $order,
                $data
            ) {
                $lockedPayment = Payment::query()
                    ->lockForUpdate()
                    ->findOrFail($payment->id);

                $lockedOrder = Order::query()
                    ->lockForUpdate()
                    ->findOrFail($order->id);

                $lockedPayment->update([
                    'provider_order_id' =>
                        (string) $data['intention_order_id'],
                ]);

                $lockedOrder->forceFill([
                    'paymob_order_id' =>
                        $data['intention_order_id'],
                ])->save();
            });

            return [
                'checkout_url' => $base . '/unifiedcheckout/?'
                    . http_build_query([
                        'publicKey' => $cfg['public_key'],
                        'clientSecret' => $data['client_secret'],
                    ]),

                'paymob_order_id' => $data['intention_order_id'],
                'payment_id' => $payment->id,
                'payment_method' => $paymentMethod,
            ];

        } catch (ConnectionException $e) {

            /*
             * Paymob may have received and processed
             * the request before the connection failed.
             *
             * Never mark this attempt as failed automatically.
             */
            report($e);

            throw new RuntimeException(
                'Paymob connection status is unknown. '
                . 'Do not retry this attempt until it is checked.',
                0,
                $e
            );

        } catch (\Throwable $e) {

            report($e);

            /*
             * Preserve an explicit 4xx rejection.
             */
            if ($definitiveRejection) {
                throw $e;
            }

            /*
             * Any other error may have happened after
             * Paymob successfully created the intention.
             *
             * Keep the payment pending for verification.
             */
            throw new RuntimeException(
                'Payment status is uncertain. '
                . 'Please verify the Paymob attempt before retrying.',
                0,
                $e
            );
        }
    }
}
