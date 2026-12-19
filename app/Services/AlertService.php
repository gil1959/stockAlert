<?php

namespace App\Services;

use App\Models\Item;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class AlertService
{
    public function lowStockQuery(): Builder
    {
        return Item::query()
            ->with('category')
            ->whereColumn('current_stock', '<=', 'min_stock')
            ->orderByRaw('(CAST(current_stock AS SIGNED) - CAST(min_stock AS SIGNED)) ASC')
            ->orderBy('name');
    }

    public function getLowStockItems(?int $limit = null): Collection
    {
        $query = $this->lowStockQuery();

        if ($limit !== null) {
            $query->limit($limit);
        }

        return $query->get();
    }

    public function countLowStock(): int
    {
        return Item::query()
            ->whereColumn('current_stock', '<=', 'min_stock')
            ->count();
    }

    public function isLowStock(Item $item): bool
    {
        return (int) $item->current_stock <= (int) $item->min_stock;
    }

    public function getLowStockNotice(Item $item): ?string
    {
        $freshItem = $item->fresh() ?? $item;

        if (! $this->isLowStock($freshItem)) {
            return null;
        }

        if ((int) $freshItem->current_stock === 0) {
            return sprintf(
                'Peringatan: Stok %s (%s) saat ini habis (0 %s), batas minimum %s %s.',
                $freshItem->name,
                $freshItem->sku,
                $freshItem->unit,
                number_format($freshItem->min_stock, 0, ',', '.'),
                $freshItem->unit,
            );
        }

        return sprintf(
            'Peringatan: Stok %s (%s) menipis (%s %s tersisa dari batas minimum %s %s).',
            $freshItem->name,
            $freshItem->sku,
            number_format($freshItem->current_stock, 0, ',', '.'),
            $freshItem->unit,
            number_format($freshItem->min_stock, 0, ',', '.'),
            $freshItem->unit,
        );
    }
}
