<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\CheckoutRequest;
use App\Models\Payment;
use App\Models\Shipping;
use App\Services\CartService;
use App\Services\CheckoutService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class CheckoutController extends Controller
{
    public function __construct(
        private readonly CartService $cartService,
        private readonly CheckoutService $checkoutService
    ) {
    }

    public function index(Request $request): View|RedirectResponse
    {
        $user = $request->user();
        $cart = $this->cartService->getOrCreateCart($user);
        $cart->load(['items.product.club', 'items.productSize']);

        if ($cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang belanja Anda masih kosong.');
        }

        $addresses = $user->addresses()->orderByDesc('is_default')->latest()->get();
        $couriers = Shipping::COURIERS;
        $paymentMethods = Payment::METHODS;

        return view('user.checkout', compact('cart', 'addresses', 'couriers', 'paymentMethods'));
    }

    public function store(CheckoutRequest $request): RedirectResponse
    {
        try {
            $order = $this->checkoutService->checkout($request->user(), $request->validated());

            return redirect()->route('orders.payment', $order)
                ->with('success', 'Pesanan berhasil dibuat! Silakan selesaikan pembayaran.');
        } catch (Throwable $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }
    }
}
