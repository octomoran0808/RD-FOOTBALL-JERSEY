<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\AddToCartRequest;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\ProductSize;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class CartController extends Controller
{
    public function __construct(private readonly CartService $cartService)
    {
    }

    public function index(Request $request): View
    {
        $cart = $this->cartService->getOrCreateCart($request->user());
        $cart->load(['items.product.club', 'items.productSize']);

        return view('user.cart', compact('cart'));
    }

    public function store(AddToCartRequest $request): RedirectResponse
    {
        try {
            $product = Product::findOrFail($request->integer('product_id'));
            $size = ProductSize::findOrFail($request->integer('product_size_id'));

            $this->cartService->addItem(
                $request->user(),
                $product,
                $size,
                $request->integer('quantity'),
                $request->input('custom_name'),
                $request->input('custom_number')
            );

            return redirect()->route('cart.index')->with('success', 'Jersey berhasil ditambahkan ke keranjang belanja.');
        } catch (Throwable $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function update(Request $request, CartItem $cartItem): RedirectResponse
    {
        abort_unless($cartItem->cart->user_id === $request->user()->id, 403);

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:20'],
        ]);

        try {
            $this->cartService->updateQuantity($cartItem, (int) $validated['quantity']);

            return back()->with('success', 'Jumlah item keranjang diperbarui.');
        } catch (Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function destroy(Request $request, CartItem $cartItem): RedirectResponse
    {
        abort_unless($cartItem->cart->user_id === $request->user()->id, 403);

        $this->cartService->removeItem($cartItem);

        return back()->with('success', 'Item dihapus dari keranjang.');
    }
}
