<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

#[OA\Tag(name: "Dashboard", description: "Admin dashboard statistics and management")]
class DashboardController extends Controller
{
    #[OA\Get(path: "/api/dashboard/stats", summary: "Get dashboard statistics (Admin)", tags: ["Dashboard"], security: [["sanctum" => []]], responses: [new OA\Response(response: 200, description: "Dashboard statistics"), new OA\Response(response: 403, description: "Unauthorized")])]
    public function stats(Request $request)
    {
        if (!$request->user() || !$request->user()->is_admin) return response()->json(['message' => 'Non autorisé'], 403);

        $paidOrders = Order::where('status', '!=', 'Anulé');
        $totalSales = $paidOrders->sum('total_price');
        $totalOrders = Order::count();
        $lowStockCount = Product::where('stock', '<=', 3)->count();

        $currentMonth = now()->month;
        $currentYear = now()->year;
        $monthlyRevenue = Order::where('status', '!=', 'Anulé')->whereMonth('created_at', $currentMonth)->whereYear('created_at', $currentYear)->sum('total_price');

        $completedOrders = Order::where('status', '!=', 'Anulé')->get();
        $averageBasketValue = $completedOrders->count() > 0 ? round($completedOrders->sum('total_price') / $completedOrders->count(), 2) : 0;

        return response()->json(['stats' => [
            'total_sales' => (float) $totalSales,
            'total_orders' => $totalOrders,
            'low_stock_count' => $lowStockCount,
            'monthly_revenue' => (float) $monthlyRevenue,
            'average_basket_value' => (float) $averageBasketValue,
            'total_products' => Product::count(),
            'total_reviews' => Review::count(),
        ]]);
    }

    #[OA\Get(path: "/api/dashboard/revenue", summary: "Get revenue breakdown (Admin)", tags: ["Dashboard"], security: [["sanctum" => []]], responses: [new OA\Response(response: 200, description: "Revenue data"), new OA\Response(response: 403, description: "Unauthorized")])]
    public function revenue(Request $request)
    {
        if (!$request->user() || !$request->user()->is_admin) return response()->json(['message' => 'Non autorisé'], 403);

        $orders = Order::where('status', '!=', 'Anulé')->orderBy('created_at', 'desc')->get();
        $totalSales = $orders->sum('total_price');
        $taxTotal = round($totalSales * 0.05, 2);
        $netMargin = round($totalSales * 0.85, 2);

        $paymentBreakdown = $orders->groupBy('payment_method')->map(fn($g) => ['count' => $g->count(), 'total' => (float) $g->sum('total_price')]);
        $statusBreakdown = $orders->groupBy('status')->map(fn($g) => ['count' => $g->count(), 'total' => (float) $g->sum('total_price')]);

        return response()->json([
            'total_sales' => (float) $totalSales,
            'tax_total' => (float) $taxTotal,
            'net_margin' => (float) $netMargin,
            'payment_breakdown' => $paymentBreakdown,
            'status_breakdown' => $statusBreakdown,
            'orders' => OrderResource::collection($orders->take(50)),
        ]);
    }

    #[OA\Get(path: "/api/dashboard/low-stock", summary: "Get low stock products (Admin)", tags: ["Dashboard"], security: [["sanctum" => []]], responses: [new OA\Response(response: 200, description: "Low stock products"), new OA\Response(response: 403, description: "Unauthorized")])]
    public function lowStock(Request $request)
    {
        if (!$request->user() || !$request->user()->is_admin) return response()->json(['message' => 'Non autorisé'], 403);

        $products = Product::with(['category', 'images'])->where('stock', '<=', 3)->orderBy('stock', 'asc')->get();

        return response()->json(['low_stock_products' => $products->map(fn($p) => [
            'id' => $p->id, 'name' => $p->name, 'category' => $p->category->name,
            'stock' => $p->stock, 'status' => $p->stock === 0 ? 'Rupture' : ($p->stock <= 3 ? 'Critique' : 'Optimal'),
        ])]);
    }

    #[OA\Get(path: "/api/dashboard/recent-activity", summary: "Get recent orders activity (Admin)", tags: ["Dashboard"], security: [["sanctum" => []]], responses: [new OA\Response(response: 200, description: "Recent activity"), new OA\Response(response: 403, description: "Unauthorized")])]
    public function recentActivity(Request $request)
    {
        if (!$request->user() || !$request->user()->is_admin) return response()->json(['message' => 'Non autorisé'], 403);

        $recentOrders = Order::with('items')->orderBy('created_at', 'desc')->limit(10)->get();
        return response()->json(['recent_orders' => OrderResource::collection($recentOrders)]);
    }
}
