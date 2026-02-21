<?php

namespace App\Http\Controllers;

use App\Services\CheckoutService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    protected CheckoutService $checkoutService;

    public function __construct(CheckoutService $checkoutService)
    {
        $this->checkoutService = $checkoutService;
    }

    /**
     * @OA\Post(
     *     path="/checkout",
     *     summary="Checkout cart (Cash on Delivery)",
     *     tags={"Checkout"},
     *     security={{"sanctum":{}}},
     *     @OA\Response(response=200, description="Order placed successfully"),
     *     @OA\Response(response=400, description="Validation or stock error"),
     *     @OA\Response(response=401, description="Unauthorized")
     * )
     */
    public function checkout(Request $request)
    {
        try {
            $order = $this->checkoutService->placeOrder( Auth::id());

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Order placed successfully',
                    'order_id' => $order->id
                ]);
            }

            return redirect()->route('dashboard')
                ->with('success', 'Order placed successfully!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->expectsJson()) {
                return response()->json(['errors' => $e->errors()], 400);
            }

            return back()->withErrors($e->errors());
        }
    }
}