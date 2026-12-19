<?php

namespace App\Services;

use App\Models\Item;
use App\Models\Transaction;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockService
{
    /**
     * Record a stock movement (in or out) atomically inside a database transaction.
     *
     * @throws ValidationException
     */
    public function recordTransaction(
        Item $item,
        User $user,
        string $type,
        int $quantity,
        ?string $note = null,
        ?CarbonInterface $transactedAt = null,
    ): Transaction {
        if (! in_array($type, ['in', 'out'], true)) {
            throw ValidationException::withMessages([
                'type' => 'Jenis transaksi harus berupa barang masuk atau barang keluar.',
            ]);
        }

        if ($quantity <= 0) {
            throw ValidationException::withMessages([
                'quantity' => 'Jumlah barang harus lebih dari nol.',
            ]);
        }

        return DB::transaction(function () use ($item, $user, $type, $quantity, $note, $transactedAt) {
            /** @var Item $lockedItem */
            $lockedItem = Item::query()
                ->whereKey($item->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            $stockBefore = (int) $lockedItem->current_stock;

            if ($type === 'out' && $quantity > $stockBefore) {
                throw ValidationException::withMessages([
                    'quantity' => sprintf(
                        'Jumlah barang keluar (%s %s) melebihi stok tersedia (%s %s).',
                        number_format($quantity, 0, ',', '.'),
                        $lockedItem->unit,
                        number_format($stockBefore, 0, ',', '.'),
                        $lockedItem->unit,
                    ),
                ]);
            }

            $stockAfter = $type === 'in'
                ? $stockBefore + $quantity
                : $stockBefore - $quantity;

            $lockedItem->current_stock = $stockAfter;
            $lockedItem->save();

            return Transaction::query()->create([
                'item_id' => $lockedItem->getKey(),
                'user_id' => $user->getKey(),
                'type' => $type,
                'quantity' => $quantity,
                'stock_before' => $stockBefore,
                'stock_after' => $stockAfter,
                'note' => $note !== null && trim($note) !== '' ? trim($note) : null,
                'transacted_at' => $transactedAt ?? now(),
            ]);
        });
    }
}
