<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductColor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use OpenApi\Attributes as OA;

#[OA\Tag(name: "Products", description: "Product management endpoints")]
class ProductController extends Controller
{
    #[OA\Get(
        path: "/api/products",
        summary: "List all products with filtering",
        tags: ["Products"],
        parameters: [
            new OA\Parameter(name: "search", in: "query", schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "category", in: "query", schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "category_id", in: "query", schema: new OA\Schema(type: "integer")),
            new OA\Parameter(name: "min_price", in: "query", schema: new OA\Schema(type: "number")),
            new OA\Parameter(name: "max_price", in: "query", schema: new OA\Schema(type: "number")),
            new OA\Parameter(name: "is_new", in: "query", schema: new OA\Schema(type: "boolean")),
            new OA\Parameter(name: "is_promo", in: "query", schema: new OA\Schema(type: "boolean")),
            new OA\Parameter(name: "sort", in: "query", schema: new OA\Schema(type: "string", enum: ["price_asc", "price_desc", "rating", "new", "popular"])),
            new OA\Parameter(name: "per_page", in: "query", schema: new OA\Schema(type: "integer", default: 12)),
        ],
        responses: [new OA\Response(response: 200, description: "Products list")]
    )]
    public function index(Request $request)
    {
        $query = Product::with(['category', 'images', 'colors'])->where('is_active', true);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereHas('category', fn($q) => $q->where('name', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('category')) {
            $query->whereHas('category', fn($q) => $q->where('name', $request->category));
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('min_price')) $query->where('price', '>=', $request->min_price);
        if ($request->filled('max_price')) $query->where('price', '<=', $request->max_price);
        if ($request->filled('is_new')) $query->where('is_new', filter_var($request->is_new, FILTER_VALIDATE_BOOLEAN));
        if ($request->filled('is_promo')) $query->where('is_promo', filter_var($request->is_promo, FILTER_VALIDATE_BOOLEAN));

        switch ($request->sort) {
            case 'price_asc': $query->orderBy('price', 'asc'); break;
            case 'price_desc': $query->orderBy('price', 'desc'); break;
            case 'rating': $query->orderBy('rating', 'desc'); break;
            case 'new': $query->orderBy('is_new', 'desc')->orderBy('created_at', 'desc'); break;
            default: $query->orderBy('rating', 'desc');
        }

        $perPage = $request->per_page ?? 12;
        $products = $query->paginate($perPage);

        return response()->json([
            'products' => ProductResource::collection($products),
            'total' => $products->total(),
            'current_page' => $products->currentPage(),
            'last_page' => $products->lastPage(),
            'per_page' => $products->perPage(),
        ]);
    }

    #[OA\Get(
        path: "/api/products/{id}",
        summary: "Get product details",
        tags: ["Products"],
        parameters: [new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))],
        responses: [
            new OA\Response(response: 200, description: "Product details"),
            new OA\Response(response: 404, description: "Product not found"),
        ]
    )]
    public function show($id)
    {
        $product = Product::with(['category', 'images', 'colors', 'reviews'])->where('is_active', true)->findOrFail($id);
        return response()->json(['product' => new ProductResource($product)]);
    }

    #[OA\Post(
        path: "/api/products",
        summary: "Create a new product (Admin)",
        tags: ["Products"],
        security: [["sanctum" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["name", "category_id", "description", "price", "stock"],
                properties: [
                    new OA\Property(property: "name", type: "string"),
                    new OA\Property(property: "category_id", type: "integer"),
                    new OA\Property(property: "description", type: "string"),
                    new OA\Property(property: "price", type: "number"),
                    new OA\Property(property: "old_price", type: "number"),
                    new OA\Property(property: "stock", type: "integer"),
                    new OA\Property(property: "is_new", type: "boolean"),
                    new OA\Property(property: "is_promo", type: "boolean"),
                    new OA\Property(property: "sku", type: "string"),
                    new OA\Property(property: "features", type: "array", items: new OA\Items(type: "string")),
                    new OA\Property(property: "specifications", type: "object"),
                    new OA\Property(property: "images", type: "array", items: new OA\Items(type: "string")),
                    new OA\Property(property: "colors", type: "array", items: new OA\Items(type: "object", properties: [new OA\Property(property: "hex_code", type: "string"), new OA\Property(property: "name", type: "string")])),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: "Product created"),
            new OA\Response(response: 403, description: "Unauthorized"),
        ]
    )]
    public function store(Request $request)
    {
        if (!$request->user() || !$request->user()->is_admin) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'old_price' => 'nullable|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'is_new' => 'boolean',
            'is_promo' => 'boolean',
            'sku' => 'nullable|string|unique:products,sku',
            'features' => 'nullable|array',
            'specifications' => 'nullable|array',
            'images' => 'nullable|array',
            'colors' => 'nullable|array',
            'tva' => 'nullable|numeric|min:0',
            'free_delivery' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $product = Product::create([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'price' => $request->price,
            'old_price' => $request->old_price,
            'stock' => $request->stock,
            'is_new' => $request->is_new ?? false,
            'is_promo' => $request->is_promo ?? false,
            'sku' => $request->sku,
            'features' => $request->features,
            'specifications' => $request->specifications,
            'tva' => $request->tva ?? 0,
            'free_delivery' => $request->free_delivery ?? false,
        ]);

        if ($request->has('images')) {
            foreach ($request->images as $idx => $imageUrl) {
                ProductImage::create(['product_id' => $product->id, 'url' => $imageUrl, 'sort_order' => $idx]);
            }
        }

        if ($request->has('colors')) {
            foreach ($request->colors as $idx => $color) {
                ProductColor::create(['product_id' => $product->id, 'hex_code' => $color['hex_code'], 'name' => $color['name'] ?? null, 'sort_order' => $idx]);
            }
        }

        $product->load(['category', 'images', 'colors']);

        return response()->json(['message' => 'Produit créé avec succès', 'product' => new ProductResource($product)], 201);
    }

    #[OA\Put(
        path: "/api/products/{id}",
        summary: "Update a product (Admin)",
        tags: ["Products"],
        security: [["sanctum" => []]],
        parameters: [new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))],
        responses: [
            new OA\Response(response: 200, description: "Product updated"),
            new OA\Response(response: 403, description: "Unauthorized"),
            new OA\Response(response: 404, description: "Product not found"),
        ]
    )]
    public function update(Request $request, $id)
    {
        if (!$request->user() || !$request->user()->is_admin) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        $product = Product::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|max:255',
            'category_id' => 'sometimes|exists:categories,id',
            'description' => 'sometimes|string',
            'price' => 'sometimes|numeric|min:0',
            'old_price' => 'nullable|numeric|min:0',
            'stock' => 'sometimes|integer|min:0',
            'is_new' => 'boolean',
            'is_promo' => 'boolean',
            'is_active' => 'boolean',
            'features' => 'nullable|array',
            'specifications' => 'nullable|array',
            'tva' => 'nullable|numeric|min:0',
            'free_delivery' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $updateData = $request->only(['category_id', 'name', 'description', 'price', 'old_price', 'stock', 'is_new', 'is_promo', 'is_active', 'features', 'specifications', 'tva', 'free_delivery']);
        if (isset($updateData['name'])) $updateData['slug'] = Str::slug($updateData['name']);

        $product->update($updateData);
        $product->load(['category', 'images', 'colors']);

        return response()->json(['message' => 'Produit mis à jour', 'product' => new ProductResource($product)]);
    }

    #[OA\Delete(
        path: "/api/products/{id}",
        summary: "Delete a product (Admin)",
        tags: ["Products"],
        security: [["sanctum" => []]],
        parameters: [new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))],
        responses: [
            new OA\Response(response: 200, description: "Product deleted"),
            new OA\Response(response: 403, description: "Unauthorized"),
        ]
    )]
    public function destroy(Request $request, $id)
    {
        if (!$request->user() || !$request->user()->is_admin) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        Product::findOrFail($id)->delete();
        return response()->json(['message' => 'Produit supprimé']);
    }

    #[OA\Post(
        path: "/api/products/{id}/stock",
        summary: "Quick stock adjustment (Admin)",
        tags: ["Products"],
        security: [["sanctum" => []]],
        parameters: [new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(required: ["amount"], properties: [new OA\Property(property: "amount", type: "integer")])),
        responses: [new OA\Response(response: 200, description: "Stock updated")]
    )]
    public function updateStock(Request $request, $id)
    {
        if (!$request->user() || !$request->user()->is_admin) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        $validator = Validator::make($request->all(), ['amount' => 'required|integer']);
        if ($validator->fails()) return response()->json(['errors' => $validator->errors()], 422);

        $product = Product::findOrFail($id);
        $newStock = max(0, $product->stock + $request->amount);
        $product->update(['stock' => $newStock]);

        return response()->json(['message' => 'Stock mis à jour', 'product' => new ProductResource($product)]);
    }

    #[OA\Post(
        path: "/api/upload",
        summary: "Upload an image",
        tags: ["Products"],
        security: [["sanctum" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: "multipart/form-data",
                schema: new OA\Schema(
                    required: ["image"],
                    properties: [new OA\Property(property: "image", type: "string", format: "binary")]
                )
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Image uploaded successfully"),
            new OA\Response(response: 400, description: "Invalid image"),
        ]
    )]
    public function uploadImage(Request $request)
    {
        if (!$request->user() || !$request->user()->is_admin) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        if ($request->file('image')) {
            $path = $request->file('image')->store('products', 'public');
            $url = asset('storage/' . $path);
            return response()->json(['url' => $url], 200);
        }

        return response()->json(['message' => 'Aucune image trouvée'], 400);
    }
}
