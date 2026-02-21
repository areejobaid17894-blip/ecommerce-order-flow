<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

/**
 * @OA\Info(
 *     title="E-Commerce API",
 *     version="1.0.0",
 *     description="Simplified E-Commerce API"
 * )
 */
class ProductController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/products",
     *     summary="List all products",
     *     tags={"Products"},
     *     @OA\Response(
     *         response=200,
     *         description="List of products"
     *     )
     * )
     */
    public function index(Request $request)
    {
        $products = Product::all();

        // If API request → return JSON
        if ($request->is('api/*')) {
            return response()->json($products);
        }

        // Otherwise → return web view
        return view('products.index', compact('products'));
    }
}
