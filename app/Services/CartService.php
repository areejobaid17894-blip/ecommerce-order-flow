<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class CartService
{
    public function getCartItems(): array
    {
        return Cart::with('product')
            ->where('user_id', Auth::id())
            ->get()
            ->map(fn($item) => [
                'id' => $item->product->id,
                'name' => $item->product->name,
                'price' => $item->product->price,
                'quantity' => $item->quantity,
                'subtotal' => $item->product->price * $item->quantity,
            ])->toArray();
    }

    public function addToCart(Product $product, int $quantity): void
    {
        if ($quantity > $product->stock_quantity) {
            throw ValidationException::withMessages([
                'quantity' => "Only {$product->stock_quantity} units available."
            ]);
        }

        $cartItem = Cart::firstOrNew([
            'user_id' => Auth::id(),
            'product_id' => $product->id,
        ]);

        $cartItem->quantity = ($cartItem->quantity ?? 0) + $quantity;

        if ($cartItem->quantity > $product->stock_quantity) {
            throw ValidationException::withMessages([
                'quantity' => "Total quantity cannot exceed stock."
            ]);
        }

        $cartItem->save();
    }

    public function removeFromCart(int $productId): void
    {
        Cart::where('user_id', Auth::id())
            ->where('product_id', $productId)
            ->delete();
    }

    public function clearCart(): void
    {
        Cart::where('user_id', Auth::id())->delete();
    }

    public function getTotal(): float
    {
        return Cart::with('product')
            ->where('user_id', Auth::id())
            ->get()
            ->sum(fn($item) => $item->quantity * $item->product->price);
    }
}
