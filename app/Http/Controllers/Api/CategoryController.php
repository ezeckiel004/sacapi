<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use OpenApi\Attributes as OA;

#[OA\Tag(name: "Categories", description: "Category management endpoints")]
class CategoryController extends Controller
{
    #[OA\Get(path: "/api/categories", summary: "List all categories", tags: ["Categories"], responses: [new OA\Response(response: 200, description: "Categories list")])]
    public function index()
    {
        $categories = Category::where('is_active', true)->withCount('products')->orderBy('sort_order')->get();
        return response()->json(['categories' => CategoryResource::collection($categories)]);
    }

    #[OA\Get(path: "/api/categories/{id}", summary: "Get category details", tags: ["Categories"], parameters: [new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))], responses: [new OA\Response(response: 200, description: "Category details"), new OA\Response(response: 404, description: "Not found")])]
    public function show($id)
    {
        $category = Category::withCount('products')->findOrFail($id);
        return response()->json(['category' => new CategoryResource($category)]);
    }

    #[OA\Post(path: "/api/categories", summary: "Create category (Admin)", tags: ["Categories"], security: [["sanctum" => []]], requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(required: ["name"], properties: [new OA\Property(property: "name", type: "string"), new OA\Property(property: "tagline", type: "string"), new OA\Property(property: "image_url", type: "string"), new OA\Property(property: "sort_order", type: "integer")])), responses: [new OA\Response(response: 201, description: "Category created"), new OA\Response(response: 403, description: "Unauthorized")])]
    public function store(Request $request)
    {
        if (!$request->user() || !$request->user()->is_admin) return response()->json(['message' => 'Non autorisé'], 403);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:categories',
            'tagline' => 'nullable|string',
            'image_url' => 'nullable|url',
            'sort_order' => 'nullable|integer',
        ]);

        if ($validator->fails()) return response()->json(['errors' => $validator->errors()], 422);

        $category = Category::create(['name' => $request->name, 'slug' => Str::slug($request->name), 'tagline' => $request->tagline, 'image_url' => $request->image_url, 'sort_order' => $request->sort_order ?? 0]);
        return response()->json(['message' => 'Catégorie créée', 'category' => new CategoryResource($category)], 201);
    }

    #[OA\Put(path: "/api/categories/{id}", summary: "Update category (Admin)", tags: ["Categories"], security: [["sanctum" => []]], parameters: [new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))], responses: [new OA\Response(response: 200, description: "Category updated"), new OA\Response(response: 403, description: "Unauthorized")])]
    public function update(Request $request, $id)
    {
        if (!$request->user() || !$request->user()->is_admin) return response()->json(['message' => 'Non autorisé'], 403);

        $category = Category::findOrFail($id);
        $validator = Validator::make($request->all(), [
            'name' => "sometimes|string|max:255|unique:categories,name,{$id}",
            'tagline' => 'nullable|string',
            'image_url' => 'nullable|url',
            'sort_order' => 'nullable|integer',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) return response()->json(['errors' => $validator->errors()], 422);

        $updateData = $request->only(['name', 'tagline', 'image_url', 'sort_order', 'is_active']);
        if (isset($updateData['name'])) $updateData['slug'] = Str::slug($updateData['name']);

        $category->update($updateData);
        return response()->json(['message' => 'Catégorie mise à jour', 'category' => new CategoryResource($category)]);
    }

    #[OA\Delete(path: "/api/categories/{id}", summary: "Delete category (Admin)", tags: ["Categories"], security: [["sanctum" => []]], parameters: [new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))], responses: [new OA\Response(response: 200, description: "Category deleted"), new OA\Response(response: 403, description: "Unauthorized")])]
    public function destroy(Request $request, $id)
    {
        if (!$request->user() || !$request->user()->is_admin) return response()->json(['message' => 'Non autorisé'], 403);
        Category::findOrFail($id)->delete();
        return response()->json(['message' => 'Catégorie supprimée']);
    }
}
