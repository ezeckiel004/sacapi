<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ThemeResource;
use App\Models\Theme;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use OpenApi\Attributes as OA;

#[OA\Tag(name: "Themes", description: "Theme management")]
class ThemeController extends Controller
{
    #[OA\Get(path: "/api/themes", summary: "List all themes", tags: ["Themes"], responses: [new OA\Response(response: 200, description: "Themes list")])]
    public function index()
    {
        return response()->json(['themes' => ThemeResource::collection(Theme::all())]);
    }

    #[OA\Get(path: "/api/themes/active", summary: "Get active theme", tags: ["Themes"], responses: [new OA\Response(response: 200, description: "Active theme")])]
    public function active()
    {
        $theme = Theme::where('is_active', true)->first() ?? Theme::first();
        return response()->json(['theme' => new ThemeResource($theme)]);
    }

    #[OA\Post(path: "/api/themes/{id}/activate", summary: "Activate a theme (Admin)", tags: ["Themes"], security: [["sanctum" => []]], parameters: [new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))], responses: [new OA\Response(response: 200, description: "Theme activated"), new OA\Response(response: 403, description: "Unauthorized")])]
    public function activate(Request $request, $id)
    {
        if (!$request->user() || !$request->user()->is_admin) return response()->json(['message' => 'Non autorisé'], 403);

        $theme = Theme::findOrFail($id);
        Theme::where('is_active', true)->where('id', '!=', $id)->update(['is_active' => false]);
        $theme->update(['is_active' => true]);
        return response()->json(['message' => 'Thème activé', 'theme' => new ThemeResource($theme)]);
    }

    #[OA\Put(path: "/api/themes/{id}", summary: "Update theme (Admin)", tags: ["Themes"], security: [["sanctum" => []]], parameters: [new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))], responses: [new OA\Response(response: 200, description: "Theme updated"), new OA\Response(response: 403, description: "Unauthorized")])]
    public function update(Request $request, $id)
    {
        if (!$request->user() || !$request->user()->is_admin) return response()->json(['message' => 'Non autorisé'], 403);

        $theme = Theme::findOrFail($id);
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|max:255',
            'bg_page' => 'sometimes|string',
            'text_primary' => 'sometimes|string',
            'text_muted' => 'sometimes|string',
            'accent' => 'sometimes|string',
            'accent_hover' => 'sometimes|string',
            'card_bg' => 'sometimes|string',
            'border' => 'sometimes|string',
        ]);

        if ($validator->fails()) return response()->json(['errors' => $validator->errors()], 422);

        $theme->update($request->only(['name', 'bg_page', 'text_primary', 'text_muted', 'accent', 'accent_hover', 'card_bg', 'border']));
        return response()->json(['message' => 'Thème mis à jour', 'theme' => new ThemeResource($theme)]);
    }
}
