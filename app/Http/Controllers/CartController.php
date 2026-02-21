<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

/**
 * @OA\Tag(
 *     name="Cart",
 *     description="Operations related to shopping cart"
 * )
 */
class CartController extends Controller
{
    protected CartService $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    // -------------------
    // Web: Products Page
    // -------------------
    public function viewProducts()
    {
        $products = Product::all();
        return view('products.index', compact('products'));
    }

    // -------------------
    // Web: Cart Page
    // -------------------
    public function viewCart()
    {
        $cart = session()->get('cart', []);
    
        $items = [];
        $total = 0;
    
        foreach ($cart as $productId => $item) {
            $subtotal = $item['price'] * $item['quantity'];
            $total += $subtotal;
    
            $items[] = [
                'id' => $productId,       // <-- always use the key as id
                'name' => $item['name'],
                'price' => $item['price'],
                'quantity' => $item['quantity'],
                'subtotal' => $subtotal,
            ];
        }
    
        return view('cart.index', compact('items', 'total'));
    }   

    // -------------------
    // Web: Add to Cart
    // -------------------
    public function addToCart(Request $request)
    {
        $product = Product::findOrFail($request->product_id);
        $quantity = (int) $request->quantity;
    
        $cart = session()->get('cart', []);
    
        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] += $quantity;
        } else {
            $cart[$product->id] = [
                "id" => $product->id, // IMPORTANT
                "name" => $product->name,
                "price" => $product->price,
                "quantity" => $quantity,
            ];
        }
    
        session()->put('cart', $cart);
    
        return redirect()->back()->with('success', 'Product added to cart!');
    }
    
    

    // -------------------
    // Web: Remove from Cart
    // -------------------
    public function removeFromCart(Request $request)
    {
        $cart = session()->get('cart', []);
    
        if (isset($cart[$request->product_id])) {
            unset($cart[$request->product_id]);
        }
    
        session()->put('cart', $cart);
    
        return redirect()->back()->with('success', 'Item removed!');
    }    

    // -------------------
    // API: Add to Cart
    // -------------------
    /**
     * @OA\Post(
     *     path="/api/cart/add",
     *     summary="Add product to cart",
     *     tags={"Cart"},
     *     security={{"sanctum":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"product_id","quantity"},
     *             @OA\Property(property="product_id", type="integer"),
     *             @OA\Property(property="quantity", type="integer")
     *         )
     *     ),
     *     @OA\Response(response=200, description="Product added to cart"),
     *     @OA\Response(response=422, description="Validation or stock error")
     * )
     */
    public function addApi(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1'
        ]);

        $product = Product::findOrFail($validated['product_id']);

        $this->cartService->addToCart($product, $validated['quantity']);
        return response()->json(['message' => 'Product added to cart']);
    }

    // -------------------
    // API: View Cart
    // -------------------
    /**
     * @OA\Get(
     *     path="/api/cart",
     *     summary="View current cart",
     *     tags={"Cart"},
     *     security={{"sanctum":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="Cart contents",
     *         @OA\JsonContent(
     *             @OA\Property(property="items", type="array",
     *                 @OA\Items(
     *                     @OA\Property(property="id", type="integer"),
     *                     @OA\Property(property="name", type="string"),
     *                     @OA\Property(property="price", type="number", format="float"),
     *                     @OA\Property(property="quantity", type="integer"),
     *                     @OA\Property(property="subtotal", type="number", format="float")
     *                 )
     *             ),
     *             @OA\Property(property="total", type="number", format="float")
     *         )
     *     )
     * )
     */
    public function viewApi(): JsonResponse
    {
        $items = $this->cartService->getCartItems();
        $total = $this->cartService->getTotal();
        return response()->json(['items' => $items, 'total' => $total]);
    }

    // -------------------
    // API: Remove from Cart
    // -------------------
    /**
     * @OA\Post(
     *     path="/api/cart/remove",
     *     summary="Remove product from cart",
     *     tags={"Cart"},
     *     security={{"sanctum":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"product_id"},
     *             @OA\Property(property="product_id", type="integer")
     *         )
     *     ),
     *     @OA\Response(response=200, description="Product removed from cart")
     * )
     */
    public function removeApi(Request $request): JsonResponse
    {
        $this->cartService->removeFromCart($request->product_id);
        return response()->json(['message' => 'Product removed from cart']);
    }
}
