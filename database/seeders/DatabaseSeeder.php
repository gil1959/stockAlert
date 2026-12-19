<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use App\Services\StockService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $owner = User::query()->create([
            'name' => 'Tasya Triani',
            'email' => 'owner@stokalert.test',
            'password' => Hash::make('password123'),
            'role' => 'owner',
            'is_active' => true,
        ]);

        $staffRagil = User::query()->create([
            'name' => 'Ragil Kurniawan',
            'email' => 'staff@stokalert.test',
            'password' => Hash::make('password123'),
            'role' => 'staff',
            'is_active' => true,
        ]);

        $staffNathan = User::query()->create([
            'name' => 'M. Nathan Algibran',
            'email' => 'nathan@stokalert.test',
            'password' => Hash::make('password123'),
            'role' => 'staff',
            'is_active' => true,
        ]);

        $categories = [
            'Bahan Pokok' => Category::query()->create(['name' => 'Bahan Pokok']),
            'Minuman Kemasan' => Category::query()->create(['name' => 'Minuman Kemasan']),
            'Kopi & Teh' => Category::query()->create(['name' => 'Kopi & Teh']),
            'Kemasan & Perlengkapan' => Category::query()->create(['name' => 'Kemasan & Perlengkapan']),
            'Makanan Ringan' => Category::query()->create(['name' => 'Makanan Ringan']),
        ];

        $itemsSpec = [
            [
                'category' => 'Bahan Pokok',
                'sku' => 'BPK001',
                'name' => 'Beras Pandan Wangi 5 kg',
                'unit' => 'karung',
                'min_stock' => 15,
                'movements' => [
                    ['type' => 'in', 'qty' => 45, 'user' => $owner, 'note' => 'Stok awal gudang utama', 'days_ago' => 6],
                    ['type' => 'out', 'qty' => 12, 'user' => $staffRagil, 'note' => 'Pengiriman toko cabang pagi', 'days_ago' => 2],
                ],
            ],
            [
                'category' => 'Bahan Pokok',
                'sku' => 'BPK002',
                'name' => 'Minyak Goreng Kelapa Sawit 2 L',
                'unit' => 'botol',
                'min_stock' => 20,
                'movements' => [
                    ['type' => 'in', 'qty' => 50, 'user' => $owner, 'note' => 'Pengadaan mingguan distributor', 'days_ago' => 5],
                    ['type' => 'out', 'qty' => 36, 'user' => $staffNathan, 'note' => 'Penjualan grosir akhir pekan', 'days_ago' => 1],
                ],
            ],
            [
                'category' => 'Bahan Pokok',
                'sku' => 'BPK003',
                'name' => 'Gula Pasir Kristal Putih 1 kg',
                'unit' => 'bungkus',
                'min_stock' => 25,
                'movements' => [
                    ['type' => 'in', 'qty' => 60, 'user' => $owner, 'note' => 'Stok awal rak bahan pokok', 'days_ago' => 5],
                    ['type' => 'out', 'qty' => 35, 'user' => $staffRagil, 'note' => 'Penjualan etalase harian', 'days_ago' => 1],
                ],
            ],
            [
                'category' => 'Kopi & Teh',
                'sku' => 'KPT004',
                'name' => 'Biji Kopi Arabika Gayo 500 g',
                'unit' => 'pack',
                'min_stock' => 10,
                'movements' => [
                    ['type' => 'in', 'qty' => 28, 'user' => $owner, 'note' => 'Pasokan roastery lokal', 'days_ago' => 4],
                    ['type' => 'out', 'qty' => 22, 'user' => $staffRagil, 'note' => 'Permintaan kedai mitra', 'days_ago' => 1],
                ],
            ],
            [
                'category' => 'Kopi & Teh',
                'sku' => 'KPT005',
                'name' => 'Teh Melati Celup Isi 50',
                'unit' => 'kotak',
                'min_stock' => 12,
                'movements' => [
                    ['type' => 'in', 'qty' => 30, 'user' => $owner, 'note' => 'Stok awal kategori minuman', 'days_ago' => 4],
                    ['type' => 'out', 'qty' => 30, 'user' => $staffNathan, 'note' => 'Borongan katering acara warga', 'days_ago' => 0],
                ],
            ],
            [
                'category' => 'Minuman Kemasan',
                'sku' => 'MNM006',
                'name' => 'Air Mineral Gelas 220 ml',
                'unit' => 'dus',
                'min_stock' => 18,
                'movements' => [
                    ['type' => 'in', 'qty' => 80, 'user' => $staffRagil, 'note' => 'Datang armada pagi', 'days_ago' => 3],
                    ['type' => 'out', 'qty' => 32, 'user' => $staffNathan, 'note' => 'Penjualan tunai konter depan', 'days_ago' => 0],
                ],
            ],
            [
                'category' => 'Minuman Kemasan',
                'sku' => 'MNM007',
                'name' => 'Susu UHT Full Cream 1 L',
                'unit' => 'kotak',
                'min_stock' => 16,
                'movements' => [
                    ['type' => 'in', 'qty' => 40, 'user' => $owner, 'note' => 'Restock kulkas utama', 'days_ago' => 3],
                    ['type' => 'out', 'qty' => 10, 'user' => $staffRagil, 'note' => 'Order kedai minuman sore', 'days_ago' => 1],
                ],
            ],
            [
                'category' => 'Kemasan & Perlengkapan',
                'sku' => 'KMS008',
                'name' => 'Cup Plastik Datar 16 oz Isi 50',
                'unit' => 'slop',
                'min_stock' => 14,
                'movements' => [
                    ['type' => 'in', 'qty' => 24, 'user' => $owner, 'note' => 'Stok kemasan harian', 'days_ago' => 2],
                    ['type' => 'out', 'qty' => 15, 'user' => $staffNathan, 'note' => 'Ambil bagian produksi', 'days_ago' => 0],
                ],
            ],
            [
                'category' => 'Makanan Ringan',
                'sku' => 'MKN009',
                'name' => 'Keripik Singkong Balado 250 g',
                'unit' => 'bungkus',
                'min_stock' => 15,
                'movements' => [
                    ['type' => 'in', 'qty' => 48, 'user' => $owner, 'note' => 'Titipan produksi UMKM mitra', 'days_ago' => 2],
                    ['type' => 'out', 'qty' => 14, 'user' => $staffRagil, 'note' => 'Penjualan paket oleh oleh', 'days_ago' => 0],
                ],
            ],
        ];

        $stockService = app(StockService::class);

        foreach ($itemsSpec as $spec) {
            $item = Item::query()->create([
                'category_id' => $categories[$spec['category']]->id,
                'sku' => $spec['sku'],
                'name' => $spec['name'],
                'unit' => $spec['unit'],
                'current_stock' => 0,
                'min_stock' => $spec['min_stock'],
            ]);

            foreach ($spec['movements'] as $movement) {
                $stockService->recordTransaction(
                    item: $item,
                    user: $movement['user'],
                    type: $movement['type'],
                    quantity: $movement['qty'],
                    note: $movement['note'],
                    transactedAt: now()->subDays($movement['days_ago'])->subHours(rand(1, 5)),
                );
            }
        }
    }
}
