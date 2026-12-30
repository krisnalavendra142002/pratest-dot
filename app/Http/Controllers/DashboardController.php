<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\View\View;

class DashboardController extends Controller
{
    private string $title = 'label.dashboard';

    private string $dir = 'backend.dashboard';

    private string $icon = 'ti ti-chart-donut-filled';

    public function index(): View
    {
        $totalCategories = ProductCategory::select('id')->count();
        $activeCategories = ProductCategory::select('id')->active()->count();

        $productStats = Product::selectRaw(
            'COUNT(id) as total_products,
             SUM(CASE WHEN status = 1 THEN 1 ELSE 0 END) as active_products,
             SUM(CASE WHEN stock <= 10 THEN 1 ELSE 0 END) as low_stock_products,
             COALESCE(SUM(price * stock), 0) as inventory_value'
        )->first();

        $latestProducts = Product::select('id', 'category_id', 'sku', 'name', 'price', 'stock', 'status', 'created_at')
            ->with([
                'category' => function ($query) {
                    $query->select('id', 'name');
                },
            ])
            ->latest('id')
            ->limit(5)
            ->get();

        $categorySummary = ProductCategory::select('id', 'name', 'status')
            ->withCount('products')
            ->orderByDesc('products_count')
            ->orderBy('name')
            ->limit(6)
            ->get();

        return view($this->dir.'.index', [
            'title' => __($this->title),
            'icon' => $this->icon,
            'totalCategories' => $totalCategories,
            'activeCategories' => $activeCategories,
            'totalProducts' => (int) ($productStats?->total_products ?? 0),
            'activeProducts' => (int) ($productStats?->active_products ?? 0),
            'lowStockProducts' => (int) ($productStats?->low_stock_products ?? 0),
            'inventoryValue' => (int) ($productStats?->inventory_value ?? 0),
            'latestProducts' => $latestProducts,
            'categorySummary' => $categorySummary,
        ]);
    }
}
