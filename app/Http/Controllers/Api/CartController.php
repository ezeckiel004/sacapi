<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CartResource;
use App\Models\Cart;
use App\Models\Product;
use App\Models\ProductColor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use OpenApi\Attributes as OA;

#[OA\Tag(name: "Cart", description: "Shopping cart management")]
class CartController extends Controller
{
    private function getCartOwnerId(Request $request)
    {
        if ($request->user()) {
            return ['user_id' => $request->user()->id, 'session_id' => null];
        }
        $sessionId = $request->cookie('cart_session_id', $request->header('X-Cart-Session-Id'));
        if (!$sessionId) {
            $sessionId = Str::random(40);
        }
        return ['user_id' => null, 'session_id' => $sessionId];
    }

    private function cartQuery(Request $request)
    {
        $owner = $this->getCartOwnerId($request);
        $query = Cart::with(['product.images', 'color']);
        if ($owner['user_id']) {
            $query->where('user_id', $owner['user_id']);
        } else {
            $query->where('session_id', $owner['session_id']);
        }
        return $query;
    }

    #[OA\Get(path: "/api/cart", summary: "Get user's cart", tags: ["Cart"], security: [["sanctum" => []]], responses: [new OA\Response(response: 200, description: "Cart items")])]
    public function index(Request $request)
    {
        $cartItems = $this->cartQuery($request)->get();
        $subtotal = $cartItems->sum(fn($item) => $item->product->price * $item->quantity);
        return response()->json(['items' => CartResource::collection($cartItems), 'total_items' => $cartItems->sum('quantity'), 'subtotal' => (float) $subtotal]);
    }

    #[OA\Post(path: "/api/cart", summary: "Add item to cart", tags: ["Cart"], security: [["sanctum" => []]], requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(required: ["product_id", "product_color_id"], properties: [new OA\Property(property: "product_id", type: "integer"), new OA\Property(property: "product_color_id", type: "integer"), new OA\Property(property: "quantity", type: "integer", default: 1)])), responses: [new OA\Response(response: 201, description: "Item added to cart"), new OA\Response(response: 422, description: "Validation error")])]
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'product_id' => 'required|exists:products,id',
            'product_color_id' => 'required|exists:product_colors,id',
            'quantity' => 'nullable|integer|min:1',
        ]);

        if ($validator->fails()) return response()->json(['errors' => $validator->errors()], 422);

        $product = Product::findOrFail($request->product_id);
        ProductColor::findOrFail($request->product_color_id);

        if ($product->stock <= 0) return response()->json(['message' => 'Produit en rupture de stock'], 400);

        $quantity = $request->quantity ?? 1;
        if ($quantity > $product->stock) return response()->json(['message' => "Stock limité à {$product->stock} articles"], 400);

        $owner = $this->getCartOwnerId($request);
        $identifier = $owner['user_id'] ? ['user_id' => $owner['user_id']] : ['session_id' => $owner['session_id']];
        $identifier['product_id'] = $request->product_id;
        $identifier['product_color_id'] = $request->product_color_id;

        $cartItem = Cart::updateOrCreate(
            $identifier,
            ['quantity' => $quantity]
        );

        $cartItem->load(['product.images', 'color']);

        $response = response()->json(['message' => 'Article ajouté au panier', 'item' => new CartResource($cartItem)], 201);

        if (!$owner['user_id']) {
            $response->cookie('cart_session_id', $owner['session_id'], 60 * 24 * 30, '/', null, false, false);
        }

        return $response;
    }

    #[OA\Put(path: "/api/cart/{id}", summary: "Update cart item quantity", tags: ["Cart"], security: [["sanctum" => []]], parameters: [new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))], requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(required: ["quantity"], properties: [new OA\Property(property: "quantity", type: "integer")])), responses: [new OA\Response(response: 200, description: "Quantity updated"), new OA\Response(response: 404, description: "Not found")])]
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), ['quantity' => 'required|integer|min:0']);
        if ($validator->fails()) return response()->json(['errors' => $validator->errors()], 422);

        $cartItem = $this->cartQuery($request)->findOrFail($id);

        if ($request->quantity <= 0) {
            $cartItem->delete();
            return response()->json(['message' => 'Article retiré du panier']);
        }

        if ($request->quantity > $cartItem->product->stock) return response()->json(['message' => "Stock limité à {$cartItem->product->stock} articles"], 400);

        $cartItem->update(['quantity' => $request->quantity]);
        $cartItem->load(['product.images', 'color']);
        return response()->json(['message' => 'Quantité mise à jour', 'item' => new CartResource($cartItem)]);
    }

    #[OA\Delete(path: "/api/cart/{id}", summary: "Remove item from cart", tags: ["Cart"], security: [["sanctum" => []]], parameters: [new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))], responses: [new OA\Response(response: 200, description: "Item removed"), new OA\Response(response: 404, description: "Not found")])]
    public function destroy(Request $request, $id)
    {
        $this->cartQuery($request)->findOrFail($id)->delete();
        return response()->json(['message' => 'Article retiré du panier']);
    }

    #[OA\Delete(path: "/api/cart/clear", summary: "Clear entire cart", tags: ["Cart"], security: [["sanctum" => []]], responses: [new OA\Response(response: 200, description: "Cart cleared")])]
    public function clear(Request $request)
    {
        $this->cartQuery($request)->delete();
        return response()->json(['message' => 'Panier vidé']);
    }
}
