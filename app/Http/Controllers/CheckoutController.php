<?php

namespace App\Http\Controllers;

use App\Http\Requests\Checkout\CheckoutRequest;
use App\Models\Order;
use App\Services\CartService;
use App\Services\CheckoutService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function index(Request $request, CartService $cartService): View|RedirectResponse
    {
        $cart = $cartService->getCurrentCart($request);
        if (! $cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index')
                ->withErrors(['cart' => 'Add at least one textile to your bag before checking out.']);
        }

        $summary = $cartService->calculateSummary($cart);
        $user = $request->user();
        $addresses = $user->addresses()->orderByDesc('is_default')->latest()->get();
        $defaultAddress = $addresses->first();

        $checkoutToken = Str::uuid()->toString();
        $request->session()->put('checkout_token', $checkoutToken);

        return view('storefront.checkout', compact(
            'cart',
            'summary',
            'user',
            'addresses',
            'defaultAddress',
            'checkoutToken'
        ));
    }

    public function store(
        CheckoutRequest $request,
        CartService $cartService,
        CheckoutService $checkoutService
    ): RedirectResponse {
        $user = $request->user();
        $cart = $cartService->getCurrentCart($request);

        if (! $cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index')
                ->withErrors(['cart' => 'Your shopping bag is empty.']);
        }

        $expectedToken = (string) $request->session()->get('checkout_token', '');
        $submittedToken = (string) $request->validated('checkout_token');

        if ($expectedToken === '' || ! hash_equals($expectedToken, $submittedToken)) {
            return redirect()->route('checkout.index')
                ->withErrors(['checkout_token' => 'This order was already submitted or the checkout session expired.']);
        }

        $lock = Cache::lock("checkout:user:{$user->id}", 10);
        if (! $lock->get()) {
            return redirect()->route('checkout.index')
                ->withErrors(['checkout_token' => 'Your order is already being processed. Please wait a moment.']);
        }

        try {
            // Consume token immediately before transaction so double-submits cannot replay it.
            $request->session()->forget('checkout_token');

            $order = $checkoutService->placeOrder($user, $cart, $request->validated());

            return redirect()->route('checkout.confirmation', $order)
                ->with('status', "Order {$order->order_number} placed successfully with Cash on Delivery.");
        } catch (ValidationException $e) {
            // Re-issue a fresh checkout token so the customer can fix stock/quantity and retry.
            $request->session()->put('checkout_token', Str::uuid()->toString());

            throw $e;
        } finally {
            $lock->release();
        }
    }

    public function confirmation(Request $request, Order $order): View
    {
        abort_if($order->user_id !== $request->user()->id, 403);

        $order->load(['items.product.primaryImage', 'address']);

        return view('storefront.checkout-confirmation', compact('order'));
    }
}
