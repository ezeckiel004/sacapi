<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CouponResource;
use App\Models\Coupon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use OpenApi\Attributes as OA;

#[OA\Tag(name: "Coupons", description: "Coupon management")]
class CouponController extends Controller
{
    #[OA\Post(path: "/api/coupons/validate", summary: "Validate a coupon code", tags: ["Coupons"], requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(required: ["code"], properties: [new OA\Property(property: "code", type: "string"), new OA\Property(property: "subtotal", type: "number")])), responses: [new OA\Response(response: 200, description: "Coupon validation result")])]
    public function validate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'code' => 'required|string',
            'subtotal' => 'nullable|numeric|min:0',
        ]);

        if ($validator->fails()) return response()->json(['errors' => $validator->errors()], 422);

        $coupon = Coupon::where('code', strtoupper($request->code))->first();
        if (!$coupon) return response()->json(['valid' => false, 'message' => 'Code promo invalide'], 404);
        if (!$coupon->isValid()) return response()->json(['valid' => false, 'message' => 'Code promo expiré ou utilisé'], 400);

        if ($request->filled('subtotal') && $request->subtotal < $coupon->min_purchase) {
            return response()->json(['valid' => false, 'message' => "Minimum d'achat de {$coupon->min_purchase}€ requis"], 400);
        }

        return response()->json(['valid' => true, 'coupon' => new CouponResource($coupon), 'message' => 'Code promo valide']);
    }

    #[OA\Get(path: "/api/coupons", summary: "List all coupons (Admin)", tags: ["Coupons"], security: [["sanctum" => []]], responses: [new OA\Response(response: 200, description: "Coupons list"), new OA\Response(response: 403, description: "Unauthorized")])]
    public function index(Request $request)
    {
        if (!$request->user() || !$request->user()->is_admin) return response()->json(['message' => 'Non autorisé'], 403);
        return response()->json(['coupons' => CouponResource::collection(Coupon::orderBy('created_at', 'desc')->get())]);
    }

    #[OA\Post(path: "/api/coupons", summary: "Create a coupon (Admin)", tags: ["Coupons"], security: [["sanctum" => []]], requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(required: ["code", "type", "value"], properties: [new OA\Property(property: "code", type: "string"), new OA\Property(property: "type", type: "string", enum: ["percentage", "fixed"]), new OA\Property(property: "value", type: "number"), new OA\Property(property: "min_purchase", type: "number"), new OA\Property(property: "max_uses", type: "integer"), new OA\Property(property: "valid_from", type: "string", format: "date"), new OA\Property(property: "valid_until", type: "string", format: "date")])), responses: [new OA\Response(response: 201, description: "Coupon created"), new OA\Response(response: 403, description: "Unauthorized")])]
    public function store(Request $request)
    {
        if (!$request->user() || !$request->user()->is_admin) return response()->json(['message' => 'Non autorisé'], 403);

        $validator = Validator::make($request->all(), [
            'code' => 'required|string|unique:coupons',
            'type' => 'required|in:percentage,fixed',
            'value' => 'required|numeric|min:0',
            'min_purchase' => 'nullable|numeric|min:0',
            'max_uses' => 'nullable|integer|min:1',
            'valid_from' => 'nullable|date',
            'valid_until' => 'nullable|date|after:valid_from',
        ]);

        if ($validator->fails()) return response()->json(['errors' => $validator->errors()], 422);

        $coupon = Coupon::create([
            'code' => strtoupper($request->code),
            'type' => $request->type,
            'value' => $request->value,
            'min_purchase' => $request->min_purchase ?? 0,
            'max_uses' => $request->max_uses,
            'valid_from' => $request->valid_from,
            'valid_until' => $request->valid_until,
        ]);

        return response()->json(['message' => 'Coupon créé', 'coupon' => new CouponResource($coupon)], 201);
    }

    #[OA\Put(path: "/api/coupons/{id}", summary: "Update coupon (Admin)", tags: ["Coupons"], security: [["sanctum" => []]], parameters: [new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))], responses: [new OA\Response(response: 200, description: "Coupon updated"), new OA\Response(response: 403, description: "Unauthorized")])]
    public function update(Request $request, $id)
    {
        if (!$request->user() || !$request->user()->is_admin) return response()->json(['message' => 'Non autorisé'], 403);

        $coupon = Coupon::findOrFail($id);
        $validator = Validator::make($request->all(), [
            'type' => 'sometimes|in:percentage,fixed',
            'value' => 'sometimes|numeric|min:0',
            'min_purchase' => 'nullable|numeric|min:0',
            'max_uses' => 'nullable|integer|min:1',
            'is_active' => 'boolean',
            'valid_from' => 'nullable|date',
            'valid_until' => 'nullable|date',
        ]);

        if ($validator->fails()) return response()->json(['errors' => $validator->errors()], 422);

        $coupon->update($request->only(['type', 'value', 'min_purchase', 'max_uses', 'is_active', 'valid_from', 'valid_until']));
        return response()->json(['message' => 'Coupon mis à jour', 'coupon' => new CouponResource($coupon)]);
    }

    #[OA\Delete(path: "/api/coupons/{id}", summary: "Delete coupon (Admin)", tags: ["Coupons"], security: [["sanctum" => []]], parameters: [new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))], responses: [new OA\Response(response: 200, description: "Coupon deleted"), new OA\Response(response: 403, description: "Unauthorized")])]
    public function destroy(Request $request, $id)
    {
        if (!$request->user() || !$request->user()->is_admin) return response()->json(['message' => 'Non autorisé'], 403);
        Coupon::findOrFail($id)->delete();
        return response()->json(['message' => 'Coupon supprimé']);
    }
}
