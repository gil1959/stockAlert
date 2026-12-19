<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Transaction;
use App\Services\AlertService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(AlertService $alertService): View
    {
        $totalItems = Item::query()->count();
        $totalStockUnits = (int) Item::query()->sum('current_stock');
        $lowStockCount = $alertService->countLowStock();
        $todayTransactions = Transaction::query()
            ->whereDate('transacted_at', today())
            ->count();

        $todayInQty = (int) Transaction::query()
            ->where('type', 'in')
            ->whereDate('transacted_at', today())
            ->sum('quantity');

        $todayOutQty = (int) Transaction::query()
            ->where('type', 'out')
            ->whereDate('transacted_at', today())
            ->sum('quantity');

        $lowStockItems = $alertService->getLowStockItems(6);

        $recentTransactions = Transaction::query()
            ->with(['item', 'user'])
            ->orderByDesc('transacted_at')
            ->orderByDesc('id')
            ->limit(8)
            ->get();

        return view('dashboard', compact(
            'totalItems',
            'totalStockUnits',
            'lowStockCount',
            'todayTransactions',
            'todayInQty',
            'todayOutQty',
            'lowStockItems',
            'recentTransactions',
        ));
    }
}
