<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddToCartRequest;
use App\Http\Resources\CartResource;
use App\Models\CartItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CartController extends Controller
{
    /**
     * Add a product to the authenticated user's cart.
     */
    public function addToCart(AddToCartRequest $request): JsonResponse
    {
        $user = $request->user();
        $productId = $request->product_id;
        $quantity = $request->quantity ?? 1;

        $cartItem = CartItem::where('user_id', $user->id)
            ->where('product_id', $productId)
            ->first();

        if ($cartItem) {
            $cartItem->quantity += $quantity;
            $cartItem->save();
        } else {
            $cartItem = CartItem::create([
                'user_id' => $user->id,
                'product_id' => $productId,
                'quantity' => $quantity,
            ]);
        }

        $cartItem->load('product');

        return response()->json([
            'message' => 'Product added to cart successfully',
            'data' => new CartResource($cartItem),
        ], 201);
    }

    /**
     * View all items in the authenticated user's cart.
     */
    public function viewCart(Request $request): AnonymousResourceCollection
    {
        $user = $request->user();

        $cartItems = CartItem::where('user_id', $user->id)
            ->with('product')
            ->get();

        return CartResource::collection($cartItems);
    }
}
