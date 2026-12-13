<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use App\Services\PaymobService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = auth()->user()->cart;

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'Your cart is empty.');
        }

        $items = $cart->items()
            ->with(['product.media', 'color', 'size'])
            ->get();

        $total = $items->sum(
            fn ($item) => $item->product->price * $item->quantity
        );

        return view(
            'store.checkout.index',
            compact('cart', 'items', 'total')
        );
    }

    /**
     * Create a COD order.
     * Stock is not deducted here.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:1000'],
        ]);

        $order = DB::transaction(function () use ($validated) {

            $cart = Cart::where('user_id', auth()->id())
                ->lockForUpdate()
                ->first();

            if (!$cart) {
                throw ValidationException::withMessages([
                    'cart' => 'Your cart is empty.',
                ]);
            }

            $cartItems = $cart->items()
                ->with(['color', 'size'])
                ->lockForUpdate()
                ->get();

            if ($cartItems->isEmpty()) {
                throw ValidationException::withMessages([
                    'cart' => 'Your cart is empty.',
                ]);
            }

            $prepared = [];
            $total = 0;

            foreach ($cartItems as $cartItem) {

                $product = Product::whereKey($cartItem->product_id)
                    ->lockForUpdate()
                    ->first();

                if (!$product || !$product->is_active) {
                    throw ValidationException::withMessages([
                        'cart' => 'One of the products is unavailable.',
                    ]);
                }

                if ($cartItem->quantity > $product->quantity) {
                    throw ValidationException::withMessages([
                        'cart' => 'Insufficient stock for ' . $product->name,
                    ]);
                }

                $price = (float) $product->price;

                $subtotal = round(
                    $price * $cartItem->quantity,
                    2
                );

                $total += $subtotal;

                $prepared[] = [
                    'cart_item_id' => $cartItem->id,
                    'cart_color_id' => $cartItem->color_id,
                    'cart_size_id' => $cartItem->size_id,
                    'cart_quantity' => (int) $cartItem->quantity,

                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'quantity' => (int) $cartItem->quantity,
                    'price' => $price,
                    'subtotal' => $subtotal,
                    'color_name' => $cartItem->color?->name,
                    'size_name' => $cartItem->size?->name,
                ];
            }

            $order = Order::create([
                'user_id' => auth()->id(),
                'customer_name' => $validated['customer_name'],
                'phone' => $validated['phone'],
                'address' => $validated['address'],
                'total' => round($total, 2),
                'payment_method' => 'cod',
                'payment_status' => 'unpaid',
                'status' => 'pending',
            ]);

            foreach ($prepared as $item) {
                $order->items()->create($item);
            }

            // COD: Clear the cart after order creation.
            $cart->items()->delete();

            return $order;
        });

        return redirect()->route('checkout.success', $order->id);
    }

    /**
     * Show order success/details page.
     */
    public function show($id)
    {
        $order = auth()->user()
            ->orders()
            ->with('items')
            ->findOrFail($id);

        return view('store.checkout.success', compact('order'));
    }

    /**
     * Handle the customer's browser return from Paymob.
     *
<<<<<<< HEAD
     * The browser redirect is NOT proof of payment.
     * The signed webhook is responsible for confirming payment
     * and deducting stock.
     */
    public function paymentResult(Request $request)
    {
        // First, try our own order ID.
        $orderId = $request->query('order_id');

        // Paymob may return merchant_order_id instead.
        if (!$orderId) {
            $merchantOrderId = $request->query('merchant_order_id');

            if (
                is_string($merchantOrderId) &&
                preg_match(
                    '/^stockflow-order-(\d+)$/',
                    $merchantOrderId,
                    $matches
                )
            ) {
                $orderId = $matches[1];
            }
        }

        if (
            !is_scalar($orderId) ||
            !ctype_digit((string) $orderId)
        ) {
            return redirect()
                ->route('store.orders.index')
                ->with(
                    'error',
                    'We could not identify your payment order.'
                );
        }

        // Only allow the owner of the order to see its result.
=======
     * The redirect parameters are NOT trusted as proof of payment.
     * The signed Paymob webhook is responsible for updating payment
     * and stock. This action only displays the latest local state.
     */
    public function paymentResult(Request $request)
    {
        $orderId = $request->query('order_id');

        if (!is_scalar($orderId) || !ctype_digit((string) $orderId)) {
            return redirect()
                ->route('store.orders.index')
                ->with('error', 'We could not identify your payment order.');
        }

>>>>>>> origin/main
        $order = auth()->user()
            ->orders()
            ->with('items')
            ->findOrFail((int) $orderId);

        $latestPayment = $order->payments()
            ->where('provider', 'paymob')
            ->latest('id')
            ->first();

<<<<<<< HEAD
        // Payment confirmed and stock already deducted by webhook.
=======
>>>>>>> origin/main
        if (
            $order->payment_status === 'paid' &&
            $order->stock_deducted_at !== null
        ) {
            return redirect()
                ->route('checkout.success', $order->id)
<<<<<<< HEAD
                ->with(
                    'success',
                    'Payment confirmed successfully.'
                );
        }

        // Payment marked paid, but stock processing is not complete.
        if ($order->payment_status === 'paid') {
            return redirect()
                ->route('checkout.success', $order->id)
                ->with(
                    'info',
                    'Payment was received. Your order is being reviewed before fulfillment.'
                );
        }

        // Latest payment attempt failed.
        if ($latestPayment && $latestPayment->status === 'failed') {
            return redirect()
                ->route('checkout.success', $order->id)
                ->with(
                    'error',
                    'Payment was not completed. You can retry payment from your order.'
                );
        }

        // Pending or webhook has not arrived yet.
        return redirect()
            ->route('checkout.success', $order->id)
            ->with(
                'info',
                'We returned from Paymob. Payment confirmation is still processing. Please refresh this page shortly.'
            );
=======
                ->with('success', 'Payment confirmed successfully.');
        }

        if ($order->payment_status === 'paid') {
            return redirect()
                ->route('checkout.success', $order->id)
                ->with('info', 'Payment was received. Your order is being reviewed before fulfillment.');
        }

        if ($latestPayment && $latestPayment->status === 'failed') {
            return redirect()
                ->route('checkout.success', $order->id)
                ->with('error', 'Payment was not completed. You can retry payment from your order.');
        }

        return redirect()
            ->route('checkout.success', $order->id)
            ->with('info', 'We returned from Paymob. Payment confirmation is still processing; please refresh this page shortly.');
>>>>>>> origin/main
    }

    /**
     * Create an online payment order.
     * Stock is NOT deducted here.
     * Cart is NOT cleared here.
     */
    public function storeOnline(
        Request $request,
        PaymobService $paymob
    ) {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:1000'],
            'payment_method' => ['required', 'in:card,wallet'],
        ]);

        $order = DB::transaction(function () use ($validated) {

            $cart = Cart::where('user_id', auth()->id())
                ->lockForUpdate()
                ->first();

            if (!$cart) {
                throw ValidationException::withMessages([
                    'cart' => 'Your cart is empty.',
                ]);
            }

            $cartItems = $cart->items()
                ->with(['color', 'size'])
                ->lockForUpdate()
                ->get();

            if ($cartItems->isEmpty()) {
                throw ValidationException::withMessages([
                    'cart' => 'Your cart is empty.',
                ]);
            }

            $prepared = [];
            $total = 0;

            foreach ($cartItems as $cartItem) {

                $product = Product::whereKey($cartItem->product_id)
                    ->lockForUpdate()
                    ->first();

                if (!$product || !$product->is_active) {
                    throw ValidationException::withMessages([
                        'cart' => 'One of the products is unavailable.',
                    ]);
                }

                if ($cartItem->quantity > $product->quantity) {
                    throw ValidationException::withMessages([
                        'cart' => 'Insufficient stock for ' . $product->name,
                    ]);
                }

                $price = (float) $product->price;

                $subtotal = round(
                    $price * $cartItem->quantity,
                    2
                );

                $total += $subtotal;

                $prepared[] = [
                    'cart_item_id' => $cartItem->id,
                    'cart_color_id' => $cartItem->color_id,
                    'cart_size_id' => $cartItem->size_id,

                    'cart_quantity' => (int) $cartItem->quantity,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'quantity' => (int) $cartItem->quantity,
                    'price' => $price,
                    'subtotal' => $subtotal,
                    'color_name' => $cartItem->color?->name,
                    'size_name' => $cartItem->size?->name,
                ];
            }

            $order = Order::create([
                'user_id' => auth()->id(),
                'customer_name' => $validated['customer_name'],
                'phone' => $validated['phone'],
                'address' => $validated['address'],
                'total' => round($total, 2),
                'payment_method' => $validated['payment_method'],
                'payment_status' => 'unpaid',
                'status' => 'pending',
            ]);

            foreach ($prepared as $item) {
                $order->items()->create($item);
            }

            // Keep cart until Paymob confirms successful payment.

            return $order;
        });

        try {

            $result = $paymob->createIntention(
                $order,
                $validated['payment_method']
            );

            return redirect()->away($result['checkout_url']);

        } catch (\Throwable $e) {

            report($e);

            return redirect()
                ->route('checkout.success', $order->id)
                ->with(
                    'error',
                    'Payment could not be started. Please check your order before retrying.'
                );
        }
    }

    /**
     * Retry payment for an existing unpaid order.
     */
    public function retryPayment(
        Request $request,
        $id,
        PaymobService $paymob
    ) {
        $validated = $request->validate([
            'payment_method' => ['required', 'in:card,wallet'],
        ]);

        $order = auth()->user()
            ->orders()
            ->findOrFail($id);

        if (
            $order->status !== 'pending' ||
            $order->payment_status !== 'unpaid' ||
            strtolower((string) $order->payment_method) === 'cod'
        ) {
            return back()->with(
                'error',
                'This order cannot be paid again.'
            );
        }

        try {

            $result = $paymob->createIntention(
                $order,
                $validated['payment_method']
            );

            return redirect()->away($result['checkout_url']);

        } catch (\Throwable $e) {

            report($e);

            return back()->with(
                'error',
                'Payment could not be started. Please try again later.'
            );
        }
    }
}
