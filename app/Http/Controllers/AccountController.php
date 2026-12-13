<?php

namespace App\Http\Controllers;

use App\Http\Requests\Account\StoreAddressRequest;
use App\Http\Requests\Account\UpdatePasswordRequest;
use App\Http\Requests\Account\UpdateProfileRequest;
use App\Models\Address;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function profile(Request $request): View
    {
        $user = $request->user();
        $addresses = $user->addresses()->orderByDesc('is_default')->latest()->get();
        $recentOrders = $user->orders()->withCount('items')->latest('placed_at')->latest()->take(3)->get();

        return view('account.profile', compact('user', 'addresses', 'recentOrders'));
    }

    public function updateProfile(UpdateProfileRequest $request): RedirectResponse
    {
        $request->user()->update($request->validated());

        return redirect()->route('account.profile')
            ->with('status', 'Profile details updated.');
    }

    public function updatePassword(UpdatePasswordRequest $request): RedirectResponse
    {
        $request->user()->update([
            'password' => $request->validated('password'),
        ]);

        return redirect()->route('account.profile')
            ->with('status', 'Password updated successfully.');
    }

    public function storeAddress(StoreAddressRequest $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validated();
        $isDefault = (bool) ($data['is_default'] ?? false);

        DB::transaction(function () use ($user, $data, $isDefault): void {
            if ($isDefault) {
                $user->addresses()->update(['is_default' => false]);
            }

            $user->addresses()->create([
                ...$data,
                'is_default' => $isDefault || $user->addresses()->doesntExist(),
            ]);
        });

        return redirect()->route('account.profile')
            ->with('status', 'Shipping address saved.');
    }

    public function destroyAddress(Request $request, Address $address): RedirectResponse
    {
        abort_if($address->user_id !== $request->user()->id, 403);

        $address->delete();

        return redirect()->route('account.profile')
            ->with('status', 'Address removed.');
    }

    public function orders(Request $request): View
    {
        $orders = $request->user()
            ->orders()
            ->with('items')
            ->latest('placed_at')
            ->latest()
            ->paginate(10);

        return view('account.orders', compact('orders'));
    }

    public function showOrder(Request $request, Order $order): View
    {
        abort_if($order->user_id !== $request->user()->id, 403);

        $order->load(['items.product.primaryImage', 'address']);

        return view('account.order-show', compact('order'));
    }
}
