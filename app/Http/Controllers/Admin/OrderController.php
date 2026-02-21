<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function refund(Request $request, Order $order)
    {
        if ($order->status === 'refunded') {
            return $request->expectsJson()
                ? response()->json(['message' => 'Order already refunded'], 400)
                : back()->withErrors(['refund' => 'Order already refunded']);
        }

        foreach ($order->items as $item) {
            $item->product->restoreStock($item->quantity);
        }

        $order->status = 'refunded';
        $order->save();

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Order refunded successfully']);
        }

        return back()->with('success', 'Order refunded successfully!');
    }
}
