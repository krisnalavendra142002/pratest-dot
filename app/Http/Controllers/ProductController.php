<?php

namespace App\Http\Controllers;

use App\Helpers\Common;
use App\Http\Requests\ProductRequest;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProductController extends Controller
{
    private string $title = 'label.product';

    private string $dir = 'backend.product';

    private string $icon = 'ti ti-package';

    public function index(): View
    {
        $categories = ProductCategory::select('id', 'name')
            ->orderBy('name')
            ->pluck('name', 'id')
            ->toArray();

        return view($this->dir.'.index', [
            'title' => __($this->title),
            'icon' => $this->icon,
            'categories' => $categories,
        ]);
    }

    public function datatable(Request $request): JsonResponse
    {
        $search = (string) ($request->input('search.value') ?? '');
        $limit = max(1, min(100, (int) $request->input('length', 10)));
        $start = max(0, (int) $request->input('start', 0));
        $orderIndex = (int) $request->input('order.0.column', 2);
        $requestedField = (string) $request->input("columns.{$orderIndex}.data", 'id');
        $orderDir = strtolower((string) $request->input('order.0.dir', 'desc')) === 'asc' ? 'asc' : 'desc';

        $allowedOrderFields = ['id', 'sku', 'name', 'price', 'stock', 'status'];
        $orderField = in_array($requestedField, $allowedOrderFields, true) ? $requestedField : 'id';

        $categoryFilter = $request->input('category_id');
        $statusFilter = $request->input('status');

        $baseQuery = Product::select('id', 'category_id', 'sku', 'name', 'price', 'stock', 'status', 'created_at')
            ->with([
                'category' => function ($query) {
                    $query->select('id', 'name');
                },
            ]);

        $recordsTotal = Product::select('id')->count();

        $filteredQuery = (clone $baseQuery)
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', '%'.$search.'%')
                        ->orWhere('sku', 'like', '%'.$search.'%')
                        ->orWhereHas('category', function ($categoryQuery) use ($search) {
                            $categoryQuery->select('id', 'name')
                                ->where('name', 'like', '%'.$search.'%');
                        });
                });
            })
            ->when($categoryFilter !== null && $categoryFilter !== '', function ($query) use ($categoryFilter) {
                $query->where('category_id', (int) $categoryFilter);
            })
            ->when($statusFilter !== null && $statusFilter !== '', function ($query) use ($statusFilter) {
                $query->where('status', (int) $statusFilter);
            });

        $recordsFiltered = (clone $filteredQuery)->count();

        $products = $filteredQuery
            ->orderBy($orderField, $orderDir)
            ->offset($start)
            ->limit($limit)
            ->get();

        $data = [];

        foreach ($products as $product) {
            $data[] = [
                'id' => $product->id,
                'encrypted_id' => $product->encrypted_id,
                'sku' => $product->sku,
                'name' => $product->name,
                'category_name' => $product->category?->name ?? '-',
                'price' => $product->price,
                'price_formatted' => Common::moneyFormat($product->price),
                'stock' => $product->stock,
                'stock_badge' => $product->stock_badge,
                'status' => $product->status,
                'status_badge' => $product->status_badge,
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
        $categories = ProductCategory::select('id', 'name')
            ->active()
            ->orderBy('name')
            ->pluck('name', 'id')
            ->toArray();

        return view($this->dir.'.create', [
            'title' => __($this->title),
            'icon' => $this->icon,
            'categories' => $categories,
        ]);
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request): void {
            Product::create([
                'category_id' => (int) $request->validated('category_id'),
                'sku' => strtoupper((string) $request->validated('sku')),
                'name' => $request->validated('name'),
                'price' => (int) $request->validated('price'),
                'stock' => (int) $request->validated('stock'),
                'description' => $request->validated('description'),
                'status' => (int) $request->validated('status'),
            ]);
        });

        return Redirect::route('product.index')
            ->with('success', __('message.created', ['name' => __($this->title)]));
    }

    public function edit(Product $product): View
    {
        $product = Product::select('id', 'category_id', 'sku', 'name', 'price', 'stock', 'description', 'status')
            ->findOrFail($product->id);

        $categories = ProductCategory::select('id', 'name')
            ->where(function ($query) use ($product) {
                $query->where('status', 1)
                    ->orWhere('id', $product->category_id);
            })
            ->orderBy('name')
            ->pluck('name', 'id')
            ->toArray();

        return view($this->dir.'.edit', [
            'title' => __($this->title),
            'icon' => $this->icon,
            'product' => $product,
            'categories' => $categories,
        ]);
    }

    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        DB::transaction(function () use ($request, $product): void {
            $product->update([
                'category_id' => (int) $request->validated('category_id'),
                'sku' => strtoupper((string) $request->validated('sku')),
                'name' => $request->validated('name'),
                'price' => (int) $request->validated('price'),
                'stock' => (int) $request->validated('stock'),
                'description' => $request->validated('description'),
                'status' => (int) $request->validated('status'),
            ]);
        });

        return Redirect::route('product.index')
            ->with('success', __('message.updated', ['name' => __($this->title)]));
    }

    public function destroy(Product $product): JsonResponse
    {
        $product = Product::select('id')->findOrFail($product->id);

        DB::transaction(function () use ($product): void {
            $product->delete();
        });

        return response()->json([
            'status' => true,
            'message' => __('message.deleted', ['name' => __($this->title)]),
        ]);
    }
}
