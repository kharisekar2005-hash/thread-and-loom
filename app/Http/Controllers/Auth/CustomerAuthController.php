<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CustomerAuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request, CartService $cartService): RedirectResponse
    {
        $throttleKey = Str::transliterate(Str::lower($request->string('email')).'|'.$request->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            throw ValidationException::withMessages([
                'email' => "Too many login attempts. Please try again in {$seconds} seconds.",
            ]);
        }

        $previousSessionId = $request->session()->getId();
        $guestCartId = $request->session()->pull('cart_id');

        if (! Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            if ($guestCartId) {
                $request->session()->put('cart_id', $guestCartId);
            }
            RateLimiter::hit($throttleKey, 60);

            throw ValidationException::withMessages([
                'email' => 'The provided credentials do not match our records.',
            ]);
        }

        RateLimiter::clear($throttleKey);

        $request->session()->regenerate();
        $unmergedQuantity = $cartService->mergeSessionCartIntoUser($previousSessionId, $request->user(), $guestCartId);
        $status = 'Welcome back, '.$request->user()->name.'!';

        if ($unmergedQuantity > 0) {
            $status .= " {$unmergedQuantity} item(s) were adjusted to current stock.";
        }

        return redirect()->intended(route('account.profile'))
            ->with('status', $status);
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(RegisterRequest $request, CartService $cartService): RedirectResponse
    {
        $previousSessionId = $request->session()->getId();
        $guestCartId = $request->session()->pull('cart_id');

        $user = new User($request->safe()->only(['name', 'email', 'phone', 'password']));
        $user->role = User::ROLE_CUSTOMER;
        $user->save();

        Auth::login($user);
        $request->session()->regenerate();
        $unmergedQuantity = $cartService->mergeSessionCartIntoUser($previousSessionId, $user, $guestCartId);
        $status = 'Your VastraLoom account has been created.';

        if ($unmergedQuantity > 0) {
            $status .= " {$unmergedQuantity} item(s) were adjusted to current stock.";
        }

        return redirect()->route('account.profile')
            ->with('status', $status);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('status', 'You have been signed out.');
    }
}
