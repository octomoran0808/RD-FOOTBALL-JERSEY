<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\ProductSize;
use App\Models\User;
use RuntimeException;

class CartService
{
    public function getOrCreateCart(User $user): Cart
    {
        return Cart::firstOrCreate(['user_id' => $user->id]);
    }

    public function addItem(
        User $user,
        Product $product,
        ProductSize $size,
        int $quantity,
        ?string $customName = null,
        ?string $customNumber = null
    ): CartItem {
        if ($product->status !== 'active') {
            throw new RuntimeException('Produk sedang tidak tersedia untuk dibeli.');
        }

        if ($size->product_id !== $product->id) {
            throw new RuntimeException('Ukuran tidak valid untuk produk ini.');
        }

        if (! $product->allow_custom_name) {
            $customName = null;
            $customNumber = null;
        } else {
            $customName = $customName ? strtoupper(trim($customName)) : null;
            $customNumber = $customNumber ? trim($customNumber) : null;
        }

        $cart = $this->getOrCreateCart($user);

        $existingItem = CartItem::where('cart_id', $cart->id)
            ->where('product_size_id', $size->id)
            ->where(function ($q) use ($customName) {
                $customName === null
                    ? $q->whereNull('custom_name')
                    : $q->where('custom_name', $customName);
            })
            ->where(function ($q) use ($customNumber) {
                $customNumber === null
                    ? $q->whereNull('custom_number')
                    : $q->where('custom_number', $customNumber);
            })
            ->first();

        $totalInCartForSize = CartItem::where('cart_id', $cart->id)
            ->where('product_size_id', $size->id)
            ->sum('quantity');

        if (($totalInCartForSize + $quantity) > $size->stock) {
            throw new RuntimeException("Stok untuk ukuran {$size->size} tersisa {$size->stock} pcs.");
        }

        if ($existingItem) {
            $existingItem->increment('quantity', $quantity);
            return $existingItem->fresh();
        }

        return CartItem::create([
            'cart_id' => $cart->id,
            'product_id' => $product->id,
            'product_size_id' => $size->id,
            'quantity' => $quantity,
            'custom_name' => $customName,
            'custom_number' => $customNumber,
        ]);
    }

    public function updateQuantity(CartItem $item, int $quantity): void
    {
        if ($quantity < 1) {
            throw new RuntimeException('Jumlah minimal adalah 1.');
        }

        $size = $item->productSize;
        $otherSameSizeQty = CartItem::where('cart_id', $item->cart_id)
            ->where('product_size_id', $item->product_size_id)
            ->where('id', '!=', $item->id)
            ->sum('quantity');

        if (($otherSameSizeQty + $quantity) > $size->stock) {
            throw new RuntimeException("Stok untuk ukuran {$size->size} hanya tersisa {$size->stock} pcs.");
        }

        $item->update(['quantity' => $quantity]);
    }

    public function removeItem(CartItem $item): void
    {
        $item->delete();
    }
}
