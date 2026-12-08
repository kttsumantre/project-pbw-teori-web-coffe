<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Services\OrderService;
use App\Services\PaymentService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function show(Order $order, PaymentService $payments): View|RedirectResponse
    {
        Gate::authorize('view', $order);

        if (! $order->payment_method->requiresGateway() || $order->status !== OrderStatus::Pending) {
            return redirect()->route('orders.show', $order->order_code);
        }

        return view('payments.show', [
            'order' => $order->load('items'),
            'gateway' => $payments->gatewayPayload($order),
        ]);
    }

    public function confirm(Order $order, PaymentService $payments): RedirectResponse
    {
        Gate::authorize('view', $order);

        try {
            $payments->confirmPayment($order);
        } catch (DomainException $e) {
            return redirect()
                ->route('orders.show', $order->order_code)
                ->with('error', $e->getMessage());
        }

        return redirect()
            ->route('orders.show', $order->order_code)
            ->with('success', 'Pembayaran berhasil dikonfirmasi! Barista kami segera menyiapkan pesananmu.');
    }

    public function cancel(Order $order, OrderService $orders): RedirectResponse
    {
        Gate::authorize('view', $order);

        if ($order->status !== OrderStatus::Pending) {
            return redirect()
                ->route('orders.show', $order->order_code)
                ->with('error', 'Pesanan ini tidak dapat dibatalkan.');
        }

        try {
            $orders->updateStatus($order, OrderStatus::Cancelled);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('orders.show', $order->order_code)
            ->with('success', 'Pesanan dibatalkan dan stok produk telah dikembalikan.');
    }
}
