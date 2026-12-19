<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTransactionRequest;
use App\Models\Item;
use App\Models\Transaction;
use App\Services\AlertService;
use App\Services\StockService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function index(Request $request): View
    {
        $itemId = $request->query('item_id');
        $type = $request->query('type');
        $dateFrom = $request->query('date_from');
        $dateTo = $request->query('date_to');

        $query = Transaction::query()->with(['item', 'user']);

        if ($itemId !== null && $itemId !== '') {
            $query->where('item_id', $itemId);
        }

        if (in_array($type, ['in', 'out'], true)) {
            $query->where('type', $type);
        }

        if ($dateFrom !== null && $dateFrom !== '') {
            $query->whereDate('transacted_at', '>=', $dateFrom);
        }

        if ($dateTo !== null && $dateTo !== '') {
            $query->whereDate('transacted_at', '<=', $dateTo);
        }

        $transactions = $query
            ->orderByDesc('transacted_at')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $items = Item::withTrashed()->orderBy('name')->get();

        $inTotal = (int) Transaction::query()->where('type', 'in')->sum('quantity');
        $outTotal = (int) Transaction::query()->where('type', 'out')->sum('quantity');

        return view('transactions.index', compact(
            'transactions',
            'items',
            'itemId',
            'type',
            'dateFrom',
            'dateTo',
            'inTotal',
            'outTotal',
        ));
    }

    public function createIn(Request $request): View
    {
        return $this->renderForm('in', $request->query('item_id'));
    }

    public function createOut(Request $request): View
    {
        return $this->renderForm('out', $request->query('item_id'));
    }

    public function storeIn(
        StoreTransactionRequest $request,
        StockService $stockService,
        AlertService $alertService,
    ): RedirectResponse {
        return $this->storeByType($request, 'in', $stockService, $alertService);
    }

    public function storeOut(
        StoreTransactionRequest $request,
        StockService $stockService,
        AlertService $alertService,
    ): RedirectResponse {
        return $this->storeByType($request, 'out', $stockService, $alertService);
    }

    protected function renderForm(string $type, mixed $selectedItemId): View
    {
        $items = Item::query()
            ->with('category')
            ->orderBy('name')
            ->get();

        return view('transactions.form', [
            'type' => $type,
            'items' => $items,
            'selectedItemId' => $selectedItemId,
        ]);
    }

    protected function storeByType(
        StoreTransactionRequest $request,
        string $type,
        StockService $stockService,
        AlertService $alertService,
    ): RedirectResponse {
        $validated = $request->validated();
        $item = Item::query()->findOrFail($validated['item_id']);

        $transaction = $stockService->recordTransaction(
            item: $item,
            user: $request->user(),
            type: $type,
            quantity: (int) $validated['quantity'],
            note: $validated['note'] ?? null,
            transactedAt: Carbon::parse($validated['transacted_at']),
        );

        $item->refresh();

        $typeLabel = $type === 'in' ? 'Barang masuk' : 'Barang keluar';
        $redirect = redirect()
            ->route('transactions.index')
            ->with('success', sprintf(
                '%s untuk %s sejumlah %s %s berhasil dicatat. Stok sekarang %s %s.',
                $typeLabel,
                $item->name,
                number_format($transaction->quantity, 0, ',', '.'),
                $item->unit,
                number_format($transaction->stock_after, 0, ',', '.'),
                $item->unit,
            ));

        if ($warning = $alertService->getLowStockNotice($item)) {
            $redirect->with('low_stock_warning', $warning);
        }

        return $redirect;
    }
}
