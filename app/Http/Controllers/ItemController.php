<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreItemRequest;
use App\Http\Requests\UpdateItemRequest;
use App\Models\Category;
use App\Models\Item;
use App\Services\AlertService;
use App\Services\StockService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ItemController extends Controller
{
    public function index(Request $request, AlertService $alertService): View
    {
        $search = trim((string) $request->query('search', ''));
        $categoryId = $request->query('category_id');
        $status = $request->query('status');

        $query = Item::query()->with('category');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%'.$search.'%')
                    ->orWhere('sku', 'like', '%'.$search.'%');
            });
        }

        if ($categoryId !== null && $categoryId !== '') {
            $query->where('category_id', $categoryId);
        }

        if ($status === 'empty') {
            $query->where('current_stock', 0);
        } elseif ($status === 'low') {
            $query->whereColumn('current_stock', '<=', 'min_stock');
        } elseif ($status === 'safe') {
            $query->whereColumn('current_stock', '>', 'min_stock');
        }

        $items = $query
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        $categories = Category::query()->orderBy('name')->get();
        $lowStockCount = $alertService->countLowStock();

        return view('items.index', compact(
            'items',
            'categories',
            'search',
            'categoryId',
            'status',
            'lowStockCount',
        ));
    }

    public function lowStock(AlertService $alertService): View
    {
        $items = $alertService
            ->lowStockQuery()
            ->paginate(12)
            ->withQueryString();

        $lowStockCount = $alertService->countLowStock();

        return view('items.low-stock', compact('items', 'lowStockCount'));
    }

    public function create(): View
    {
        $categories = Category::query()->orderBy('name')->get();

        return view('items.create', compact('categories'));
    }

    public function store(
        StoreItemRequest $request,
        StockService $stockService,
        AlertService $alertService,
    ): RedirectResponse {
        $validated = $request->validated();
        $initialStock = (int) $validated['initial_stock'];

        $item = DB::transaction(function () use ($validated, $initialStock, $request, $stockService) {
            $item = Item::query()->create([
                'category_id' => ($validated['category_id'] ?? null) ?: null,
                'sku' => strtoupper(trim($validated['sku'])),
                'name' => trim($validated['name']),
                'unit' => trim($validated['unit']),
                'current_stock' => 0,
                'min_stock' => (int) $validated['min_stock'],
            ]);

            if ($initialStock > 0) {
                $stockService->recordTransaction(
                    item: $item,
                    user: $request->user(),
                    type: 'in',
                    quantity: $initialStock,
                    note: 'Stok awal saat pendaftaran barang',
                    transactedAt: now(),
                );
            }

            return $item->fresh();
        });

        $redirect = redirect()
            ->route('items.index')
            ->with('success', sprintf('Barang %s (%s) berhasil ditambahkan.', $item->name, $item->sku));

        if ($warning = $alertService->getLowStockNotice($item)) {
            $redirect->with('low_stock_warning', $warning);
        }

        return $redirect;
    }

    public function show(Item $item): View
    {
        $item->load('category');

        $transactions = $item->transactions()
            ->with('user')
            ->orderByDesc('transacted_at')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        return view('items.show', compact('item', 'transactions'));
    }

    public function edit(Item $item): View
    {
        $categories = Category::query()->orderBy('name')->get();

        return view('items.edit', compact('item', 'categories'));
    }

    public function update(UpdateItemRequest $request, Item $item, AlertService $alertService): RedirectResponse
    {
        $validated = $request->validated();

        $item->update([
            'category_id' => $validated['category_id'] ?: null,
            'sku' => strtoupper(trim($validated['sku'])),
            'name' => trim($validated['name']),
            'unit' => trim($validated['unit']),
            'min_stock' => (int) $validated['min_stock'],
        ]);

        $redirect = redirect()
            ->route('items.show', $item)
            ->with('success', sprintf('Data barang %s berhasil diperbarui.', $item->name));

        if ($warning = $alertService->getLowStockNotice($item)) {
            $redirect->with('low_stock_warning', $warning);
        }

        return $redirect;
    }

    public function destroy(Item $item): RedirectResponse
    {
        $name = $item->name;
        $item->delete();

        return redirect()
            ->route('items.index')
            ->with('success', sprintf('Barang %s telah dihapus dari daftar aktif. Riwayat transaksi tetap tersimpan.', $name));
    }
}
