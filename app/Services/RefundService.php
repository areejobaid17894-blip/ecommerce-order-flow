<?php
namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Exception;

class RefundService
{
    public function refund(Order $order): void
    {
        if ($order->status === 'refunded') {
            throw new Exception("Order already refunded.");
        }

        DB::transaction(function () use ($order) {

            foreach ($order->items as $item) {
                $item->product->restoreStock($item->quantity);
            }

            $order->update(['status' => 'refunded']);
        });
    }
}
