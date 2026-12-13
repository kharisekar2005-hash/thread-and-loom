<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $query = Order::with(['user', 'items']);

        if ($status = $request->string('status')->trim()->toString()) {
            $query->where('status', $status);
        }

        if ($paymentStatus = $request->string('payment_status')->trim()->toString()) {
            $query->where('payment_status', $paymentStatus);
        }

        if ($search = $request->string('q')->trim()->toString()) {
            $query->where(function ($q) use ($search): void {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhere('shipping_name', 'like', "%{$search}%")
                    ->orWhere('shipping_email', 'like', "%{$search}%")
                    ->orWhere('shipping_phone', 'like', "%{$search}%");
            });
        }

        $orders = $query->latest('placed_at')->latest()->paginate(15)->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order): View
    {
        $order->load(['user', 'items.product.primaryImage', 'items.variant']);

        return view('admin.orders.show', compact('order'));
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(Order::STATUSES)],
            'payment_status' => ['required', 'string', Rule::in(Order::PAYMENT_STATUSES)],
        ]);

        DB::transaction(function () use ($order, $validated): void {
            $lockedOrder = Order::with(['items.product', 'items.variant'])
                ->whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            $wasCancelled = $lockedOrder->status === Order::STATUS_CANCELLED;
            $willCancel = $validated['status'] === Order::STATUS_CANCELLED;

            if (! $wasCancelled && $willCancel) {
                $productsToSync = [];
                foreach ($lockedOrder->items as $item) {
                    if ($item->variant) {
                        $item->variant->increment('stock_quantity', $item->quantity);
                        if ($item->product) {
                            $productsToSync[$item->product->id] = $item->product;
                        }
                    } elseif ($item->product) {
                        $item->product->increment('stock_quantity', $item->quantity);
                    }
                }

                foreach ($productsToSync as $product) {
                    $product->update([
                        'stock_quantity' => (int) $product->variants()->where('is_active', true)->sum('stock_quantity'),
                    ]);
                }
            }

            $lockedOrder->update([
                'status' => $validated['status'],
                'payment_status' => $validated['payment_status'],
            ]);
        });

        return redirect()->route('admin.orders.show', $order)
            ->with('status', "Order {$order->order_number} updated.");
    }
}
