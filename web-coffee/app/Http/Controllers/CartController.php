<?php

namespace App\Http\Controllers;

use App\Exceptions\CheckoutException;
use App\Http\Requests\CartItemRequest;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(CartService $cart): View
    {
        $lines = $cart->lines();

        return view('cart.index', [
            'lines' => $lines,
            'total' => $cart->total($lines),
        ]);
    }

    public function store(CartItemRequest $request, Product $product, CartService $cart): RedirectResponse|JsonResponse
    {
        abort_unless($product->is_active, 404);

        try {
            $cart->add($product, $request->integer('quantity'));
        } catch (CheckoutException $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'ok' => false,
                    'message' => $e->getMessage(),
                ], 422);
            }

            return back()->withFragment('menu')->with('error', $e->getMessage());
        }

        $message = "{$product->name} masuk ke keranjang.";

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => $message,
                'cart_count' => $cart->count(),
                'product_id' => $product->id,
            ]);
        }

        return back()->withFragment('menu')->with('success', $message);
    }

    public function update(CartItemRequest $request, Product $product, CartService $cart): RedirectResponse|JsonResponse
    {
        $cart->update($product, $request->integer('quantity'));

        if ($request->expectsJson()) {
            $lines = $cart->lines();
            $line = $lines->first(fn ($item) => $item->product->id === $product->id);

            return response()->json([
                'ok' => true,
                'product_id' => $product->id,
                'quantity' => $line?->quantity ?? 0,
                'subtotal' => $line?->subtotal() ?? 0,
                'total' => $cart->total($lines),
                'total_items' => $cart->count(),
            ]);
        }

        return redirect()->route('cart.index');
    }

    public function destroy(Request $request, Product $product, CartService $cart): RedirectResponse|JsonResponse
    {
        $cart->remove($product);
        $message = "{$product->name} dihapus dari keranjang.";

        if ($request->expectsJson()) {
            $lines = $cart->lines();

            return response()->json([
                'ok' => true,
                'message' => $message,
                'product_id' => $product->id,
                'total' => $cart->total($lines),
                'total_items' => $cart->count(),
            ]);
        }

        return redirect()->route('cart.index')->with('success', $message);
    }

    public function clear(CartService $cart): RedirectResponse
    {
        $cart->clear();

        return redirect()->route('cart.index')->with('success', 'Keranjang berhasil dikosongkan.');
    }

    public function clear(CartService $cart): RedirectResponse
    {
        $cart->clear();

        return redirect()->route('cart.index')->with('success', 'Keranjang berhasil dikosongkan.');
    }
}
