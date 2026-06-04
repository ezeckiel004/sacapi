<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ReviewResource;
use App\Models\Review;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use OpenApi\Attributes as OA;

#[OA\Tag(name: "Reviews", description: "Product reviews management")]
class ReviewController extends Controller
{
    #[OA\Get(path: "/api/products/{productId}/reviews", summary: "Get reviews for a product", tags: ["Reviews"], parameters: [new OA\Parameter(name: "productId", in: "path", required: true, schema: new OA\Schema(type: "integer"))], responses: [new OA\Response(response: 200, description: "Product reviews")])]
    public function index($productId)
    {
        $reviews = Review::where('product_id', $productId)->where('is_approved', true)->orderBy('created_at', 'desc')->get();
        return response()->json(['reviews' => ReviewResource::collection($reviews)]);
    }

    #[OA\Post(path: "/api/products/{productId}/reviews", summary: "Add a review to a product", tags: ["Reviews"], security: [["sanctum" => []]], parameters: [new OA\Parameter(name: "productId", in: "path", required: true, schema: new OA\Schema(type: "integer"))], requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(required: ["rating", "comment"], properties: [new OA\Property(property: "user_name", type: "string"), new OA\Property(property: "user_email", type: "string", format: "email"), new OA\Property(property: "rating", type: "integer", minimum: 1, maximum: 5), new OA\Property(property: "comment", type: "string")])), responses: [new OA\Response(response: 201, description: "Review added"), new OA\Response(response: 422, description: "Validation error")])]
    public function store(Request $request, $productId)
    {
        $validator = Validator::make($request->all(), [
            'user_name' => 'required|string|max:255',
            'user_email' => 'required|email|max:255',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|min:10',
        ]);

        if ($validator->fails()) return response()->json(['errors' => $validator->errors()], 422);

        Product::findOrFail($productId);

        $review = Review::create([
            'product_id' => $productId,
            'user_id' => $request->user()?->id,
            'user_name' => $request->user_name,
            'user_email' => $request->user_email,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        $this->updateProductRating($productId);
        return response()->json(['message' => 'Avis publié avec succès', 'review' => new ReviewResource($review)], 201);
    }

    #[OA\Get(path: "/api/reviews", summary: "Get all reviews (Admin)", tags: ["Reviews"], security: [["sanctum" => []]])]
    public function adminIndex(Request $request)
    {
        if (!$request->user() || !$request->user()->is_admin) return response()->json(['message' => 'Non autorisé'], 403);
        $reviews = Review::orderBy('created_at', 'desc')->get();
        return response()->json(['reviews' => ReviewResource::collection($reviews)]);
    }

    #[OA\Put(path: "/api/reviews/{id}", summary: "Update review (Admin)", tags: ["Reviews"], security: [["sanctum" => []]], parameters: [new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))], responses: [new OA\Response(response: 200, description: "Review updated"), new OA\Response(response: 403, description: "Unauthorized")])]
    public function update(Request $request, $id)
    {
        if (!$request->user() || !$request->user()->is_admin) return response()->json(['message' => 'Non autorisé'], 403);

        $review = Review::findOrFail($id);
        $validator = Validator::make($request->all(), [
            'rating' => 'sometimes|integer|min:1|max:5',
            'comment' => 'sometimes|string|min:10',
            'is_approved' => 'boolean',
        ]);

        if ($validator->fails()) return response()->json(['errors' => $validator->errors()], 422);

        $review->update($request->only(['rating', 'comment', 'is_approved']));
        $this->updateProductRating($review->product_id);
        return response()->json(['message' => 'Avis mis à jour', 'review' => new ReviewResource($review)]);
    }

    #[OA\Delete(path: "/api/reviews/{id}", summary: "Delete review (Admin)", tags: ["Reviews"], security: [["sanctum" => []]], parameters: [new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))], responses: [new OA\Response(response: 200, description: "Review deleted"), new OA\Response(response: 403, description: "Unauthorized")])]
    public function destroy(Request $request, $id)
    {
        if (!$request->user() || !$request->user()->is_admin) return response()->json(['message' => 'Non autorisé'], 403);

        $review = Review::findOrFail($id);
        $productId = $review->product_id;
        $review->delete();
        $this->updateProductRating($productId);
        return response()->json(['message' => 'Avis supprimé']);
    }

    private function updateProductRating($productId)
    {
        $avgRating = Review::where('product_id', $productId)->where('is_approved', true)->avg('rating');
        Product::where('id', $productId)->update(['rating' => $avgRating ? round($avgRating, 1) : 0]);
    }
}
