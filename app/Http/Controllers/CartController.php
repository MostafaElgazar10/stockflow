<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CartController extends Controller
{
    // Add Product To Cart
    public function add(Request $request, Product $product)
    {
        // Pivot tables are read from the relations, so the exact names don't matter
        $colorRelation = $product->colors();
        $sizeRelation = $product->sizes();

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],

            // Selected color / size must belong to this product
            'color_id' => [
                'nullable',
                'integer',
                Rule::exists(
                    $colorRelation->getTable(),
                    $colorRelation->getRelatedPivotKeyName()
                )->where($colorRelation->getForeignPivotKeyName(), $product->id),
            ],

            'size_id' => [
                'nullable',
                'integer',
                Rule::exists(
                    $sizeRelation->getTable(),
                    $sizeRelation->getRelatedPivotKeyName()
                )->where($sizeRelation->getForeignPivotKeyName(), $product->id),
            ],
        ]);

        $quantity = $validated['quantity'];

        // Default: first color / first size when the customer did not choose.
        // Stays null if the product has no colors / sizes.
        $colorId = $validated['color_id']
            ?? $product->colors()->orderBy('colors.id')->value('colors.id');

        $sizeId = $validated['size_id']
            ?? $product->sizes()->orderBy('sizes.id')->value('sizes.id');

        $result = DB::transaction(function () use ($product, $quantity, $colorId, $sizeId) {

            $product = Product::whereKey($product->id)
                ->lockForUpdate()
                ->firstOrFail();

            $cart = auth()->user()->cart()->firstOrCreate();

            // Stock is shared by all colors/sizes of the product,
            // so count everything of this product already in the cart.
            $alreadyInCart = $cart->items()
                ->where('product_id', $product->id)
                ->sum('quantity');

            if ($alreadyInCart + $quantity > $product->quantity) {
                return false;
            }

            // Same product + same color + same size = same cart line
            $cartItem = $cart->items()
                ->where('product_id', $product->id)
                ->where('color_id', $colorId)
                ->where('size_id', $sizeId)
                ->lockForUpdate()
                ->first();

            if ($cartItem) {

                $cartItem->update([
                    'quantity' => $cartItem->quantity + $quantity,
                ]);

            } else {

                $cart->items()->create([
                    'product_id' => $product->id,
                    'color_id' => $colorId,
                    'size_id' => $sizeId,
                    'quantity' => $quantity,
                ]);
            }

            return true;
        });

        // Stock Error
        if (!$result) {

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Requested quantity is not available.',
                ], 422);
            }

            return back()->withErrors([
                'quantity' => 'Requested quantity is not available.',
            ]);
        }

        // Get Updated Cart Count
        $cart = auth()->user()->cart;

        $cartCount = $cart
            ? $cart->items()->sum('quantity')
            : 0;

        // AJAX Response
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Product added to cart successfully!',
                'cart_count' => $cartCount,
            ]);
        }

        return back()->with(
            'success',
            'Product added to cart successfully!'
        );
    }


    // Display Cart
    public function index()
    {
        $cart = auth()->user()->cart;

        $items = $cart
            ? $cart->items()
                ->with(['product.productImages', 'color', 'size'])
                ->get()
            : collect();

        $total = $items->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });

        return view('store.cart.index', compact(
            'cart',
            'items',
            'total'
        ));
    }


    // Update Cart Item Quantity
    public function update(Request $request, $id)
    {
        // Validate Quantity
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $cart = auth()->user()->cart;

        if (!$cart) {
            return back()->with('error', 'Your cart is empty.');
        }

        $result = DB::transaction(function () use ($cart, $id, $validated) {

            // Find Item Only Inside Current User Cart
            $item = $cart->items()
                ->whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            // Lock Related Product
            $product = Product::whereKey($item->product_id)
                ->lockForUpdate()
                ->firstOrFail();

            // Quantity of the same product in other cart lines
            // (other colors / sizes share the same stock)
            $otherLines = $cart->items()
                ->where('product_id', $item->product_id)
                ->where('id', '!=', $item->id)
                ->sum('quantity');

            // Check Available Stock
            if ($otherLines + $validated['quantity'] > $product->quantity) {
                return false;
            }

            // Update Quantity
            $item->update([
                'quantity' => $validated['quantity'],
            ]);

            return true;
        });

        if (!$result) {
            return back()->with('error', 'Requested quantity is not available.');
        }

        return back()->with('success', 'Cart updated successfully!');
    }


    // Remove Product From Cart
    public function remove($id)
    {
        $cart = auth()->user()->cart;

        if (!$cart) {
            return back()->with('error', 'Your cart is empty.');
        }

        // Find Item Only Inside Current User Cart
        $item = $cart->items()->findOrFail($id);

        $item->delete();

        return back()->with('success', 'Product removed from cart!');
    }


    // Show Order Confirmation
    public function show($id)
    {
        $order = auth()->user()
            ->orders()
            ->with('items')
            ->findOrFail($id);

        return view('store.checkout.success', compact('order'));
    }

}