<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class CheckoutService
{
    protected CartService $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    /**
     * Place an order (Cash on Delivery)
     *
     * @return Order
     * @throws ValidationException
     */
    public function placeOrder($userId = null): Order
    {
        $userId = $userId ?? Auth::id();
        if (!$userId) {
            throw ValidationException::withMessages(['auth' => 'User not authenticated']);
        }

        $items = $this->cartService->getCartItems();

        if (empty($items)) {
            throw ValidationException::withMessages(['cart' => 'Cart is empty']);
        }

        // Validate stock
        foreach ($items as $item) {
            $product = Product::find($item['id']);
            if ($item['quantity'] > $product->stock_quantity) {
                throw ValidationException::withMessages([
                    'stock' => "Insufficient stock for {$product->name}"
                ]);
            }
        }
        $order = new Order();
        $order->user_id = $userId; // Manual assignment bypasses $fillable
        $order->total_amount = $this->cartService->getTotal();
        $order->status = "completed";
        $order->save();

        foreach ($items as $item) {
            $product = Product::find($item['id']);

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'quantity' => $item['quantity'],
                'price' => $product->price,
            ]);

            $product->reduceStock($item['quantity']);
        }

        $this->cartService->clearCart();

        return $order;
    }
}