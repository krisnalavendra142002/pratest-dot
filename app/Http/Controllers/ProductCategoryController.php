<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductCategoryRequest;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProductCategoryController extends Controller
{
    private string $title = 'label.product_category';

    private string $dir = 'backend.product-category';

    private string $icon = 'ti ti-category';

    public function index(): View
    {
        return view($this->dir.'.index', [
            'title' => __($this->title),
            'icon' => $this->icon,
        ]);
    }

    public function datatable(Request $request): JsonResponse
    {
        $search = (string) ($request->input('search.value') ?? '');
        $limit = max(1, min(100, (int) $request->input('length', 10)));
        $start = max(0, (int) $request->input('start', 0));
        $orderIndex = (int) $request->input('order.0.column', 1);
        $requestedField = (string) $request->input("columns.{$orderIndex}.data", 'id');
        $orderDir = strtolower((string) $request->input('order.0.dir', 'asc')) === 'desc' ? 'desc' : 'asc';

        $allowedOrderFields = ['id', 'name', 'products_count', 'status'];
        $orderField = in_array($requestedField, $allowedOrderFields, true) ? $requestedField : 'id';

        $statusFilter = $request->input('status');

        $baseQuery = ProductCategory::select('id', 'name', 'description', 'status', 'created_at')
            ->withCount('products');

        $recordsTotal = ProductCategory::select('id')->count();

        $filteredQuery = (clone $baseQuery)
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', '%'.$search.'%')
                        ->orWhere('description', 'like', '%'.$search.'%');
                });
            })
            ->when($statusFilter !== null && $statusFilter !== '', function ($query) use ($statusFilter) {
                $query->where('status', (int) $statusFilter);
            });

        $recordsFiltered = (clone $filteredQuery)->count();

        $categories = $filteredQuery
            ->orderBy($orderField, $orderDir)
            ->offset($start)
            ->limit($limit)
            ->get();

        $data = [];

        foreach ($categories as $category) {
            $data[] = [
                'id' => $category->id,
                'encrypted_id' => $category->encrypted_id,
                'name' => $category->name,
                'description' => $category->description ?? '-',
                'products_count' => (int) $category->products_count,
                'status' => $category->status,
                'status_badge' => $category->status_badge,
            ];
        }

        return response()->json([
            'draw' => (int) $request->input('draw', 1),
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data,
        ]);
    }

    public function create(): View
    {
        return view($this->dir.'.create', [
            'title' => __($this->title),
            'icon' => $this->icon,
        ]);
    }

    public function store(ProductCategoryRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request): void {
            ProductCategory::create([
                'name' => $request->validated('name'),
                'description' => $request->validated('description'),
                'status' => (int) $request->validated('status'),
            ]);
        });

        return Redirect::route('product-category.index')
            ->with('success', __('message.created', ['name' => __($this->title)]));
    }

    public function edit(ProductCategory $productCategory): View
    {
        $category = ProductCategory::select('id', 'name', 'description', 'status')
            ->findOrFail($productCategory->id);

        return view($this->dir.'.edit', [
            'title' => __($this->title),
            'icon' => $this->icon,
            'category' => $category,
        ]);
    }

    public function update(ProductCategoryRequest $request, ProductCategory $productCategory): RedirectResponse
    {
        DB::transaction(function () use ($request, $productCategory): void {
            $productCategory->update([
                'name' => $request->validated('name'),
                'description' => $request->validated('description'),
                'status' => (int) $request->validated('status'),
            ]);
        });

        return Redirect::route('product-category.index')
            ->with('success', __('message.updated', ['name' => __($this->title)]));
    }

    public function destroy(ProductCategory $productCategory): JsonResponse
    {
        $category = ProductCategory::select('id', 'name')->findOrFail($productCategory->id);

        $productCount = Product::select('id')
            ->where('category_id', $category->id)
            ->count();

        if ($productCount > 0) {
            return response()->json([
                'status' => false,
                'message' => __('message.category_has_products', [
                    'name' => $category->name,
                    'count' => $productCount,
                ]),
            ]);
        }

        DB::transaction(function () use ($category): void {
            $category->delete();
        });

        return response()->json([
            'status' => true,
            'message' => __('message.deleted', ['name' => __($this->title)]),
        ]);
    }
}
