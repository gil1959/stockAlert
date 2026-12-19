<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Item;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class StokAlertTest extends TestCase
{
    use RefreshDatabase;

    protected function createOwner(): User
    {
        return User::query()->create([
            'name' => 'Pemilik Usaha',
            'email' => 'owner@test.local',
            'password' => Hash::make('password123'),
            'role' => 'owner',
            'is_active' => true,
        ]);
    }

    protected function createStaff(bool $active = true): User
    {
        return User::query()->create([
            'name' => 'Staf Gudang',
            'email' => $active ? 'staff@test.local' : 'inactive@test.local',
            'password' => Hash::make('password123'),
            'role' => 'staff',
            'is_active' => $active,
        ]);
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/items')->assertRedirect('/login');
        $this->get('/transactions')->assertRedirect('/login');
    }

    public function test_active_user_can_login_and_inactive_user_cannot(): void
    {
        $owner = $this->createOwner();
        $inactive = $this->createStaff(false);

        $this->post('/login', [
            'email' => $inactive->email,
            'password' => 'password123',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();

        $this->post('/login', [
            'email' => $owner->email,
            'password' => 'password123',
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($owner);
    }

    public function test_staff_cannot_access_owner_only_routes(): void
    {
        $staff = $this->createStaff();

        $this->actingAs($staff)->get('/items/create')->assertForbidden();
        $this->actingAs($staff)->get('/categories')->assertForbidden();
        $this->actingAs($staff)->get('/users')->assertForbidden();

        $this->actingAs($staff)->get('/dashboard')->assertOk();
        $this->actingAs($staff)->get('/items')->assertOk();
        $this->actingAs($staff)->get('/items/low-stock')->assertOk();
        $this->actingAs($staff)->get('/transactions/in')->assertOk();
        $this->actingAs($staff)->get('/transactions/out')->assertOk();
    }

    public function test_owner_can_create_item_with_initial_stock_transaction_and_cannot_edit_stock_directly(): void
    {
        $owner = $this->createOwner();
        $category = Category::query()->create(['name' => 'Bahan Pokok']);

        $this->actingAs($owner)->post('/items', [
            'sku' => 'BPK100',
            'name' => 'Beras Uji',
            'category_id' => $category->id,
            'unit' => 'karung',
            'initial_stock' => 25,
            'min_stock' => 10,
        ])->assertRedirect('/items');

        $item = Item::query()->where('sku', 'BPK100')->firstOrFail();
        $this->assertSame(25, $item->current_stock);
        $this->assertSame(1, Transaction::query()->where('item_id', $item->id)->count());

        // Attempt to tamper current_stock via edit form must be ignored
        $this->actingAs($owner)->put('/items/'.$item->id, [
            'sku' => 'BPK100',
            'name' => 'Beras Uji Revisi',
            'category_id' => $category->id,
            'unit' => 'karung',
            'current_stock' => 999,
            'min_stock' => 12,
        ])->assertRedirect('/items/'.$item->id);

        $item->refresh();
        $this->assertSame('Beras Uji Revisi', $item->name);
        $this->assertSame(12, $item->min_stock);
        $this->assertSame(25, $item->current_stock);
    }

    public function test_inbound_and_outbound_transactions_update_stock_atomically_and_trigger_low_stock_alert(): void
    {
        $staff = $this->createStaff();
        $item = Item::query()->create([
            'sku' => 'KOP001',
            'name' => 'Kopi Arabika',
            'unit' => 'pack',
            'current_stock' => 15,
            'min_stock' => 10,
        ]);

        // Reject outbound greater than current_stock
        $this->actingAs($staff)->post('/transactions/out', [
            'item_id' => $item->id,
            'quantity' => 20,
            'transacted_at' => now()->format('Y-m-d H:i:s'),
        ])->assertSessionHasErrors('quantity');

        $this->assertSame(15, $item->fresh()->current_stock);

        // Outbound bringing stock <= min_stock succeeds and flashes low_stock_warning
        $this->actingAs($staff)->post('/transactions/out', [
            'item_id' => $item->id,
            'quantity' => 7,
            'note' => 'Pesanan toko',
            'transacted_at' => now()->format('Y-m-d H:i:s'),
        ])
            ->assertRedirect('/transactions')
            ->assertSessionHas('success')
            ->assertSessionHas('low_stock_warning');

        $this->assertSame(8, $item->fresh()->current_stock);

        $trx = Transaction::query()->latest('id')->firstOrFail();
        $this->assertSame(15, $trx->stock_before);
        $this->assertSame(8, $trx->stock_after);

        // Low-stock page includes item
        $this->actingAs($staff)->get('/items/low-stock')
            ->assertOk()
            ->assertSee('Kopi Arabika');

        // Inbound restores stock above min_stock
        $this->actingAs($staff)->post('/transactions/in', [
            'item_id' => $item->id,
            'quantity' => 10,
            'transacted_at' => now()->format('Y-m-d H:i:s'),
        ])->assertRedirect('/transactions')->assertSessionMissing('low_stock_warning');

        $this->assertSame(18, $item->fresh()->current_stock);
    }

    public function test_soft_deleting_item_keeps_transaction_history_intact(): void
    {
        $owner = $this->createOwner();

        $this->actingAs($owner)->post('/items', [
            'sku' => 'DEL001',
            'name' => 'Barang Arsip',
            'unit' => 'pcs',
            'initial_stock' => 5,
            'min_stock' => 2,
        ])->assertRedirect('/items');

        $item = Item::query()->where('sku', 'DEL001')->firstOrFail();

        $this->actingAs($owner)->delete('/items/'.$item->id)->assertRedirect('/items');

        $this->assertSoftDeleted('items', ['id' => $item->id]);
        $this->assertDatabaseHas('transactions', ['item_id' => $item->id, 'quantity' => 5]);
        $this->actingAs($owner)->get('/transactions')->assertOk()->assertSee('Barang Arsip');
    }

    public function test_owner_can_manage_categories_and_toggle_staff_status(): void
    {
        $owner = $this->createOwner();
        $staff = $this->createStaff();

        $this->actingAs($owner)->post('/categories', ['name' => 'Bumbu Dapur'])
            ->assertRedirect('/categories');

        $this->assertDatabaseHas('categories', ['name' => 'Bumbu Dapur']);

        $this->actingAs($owner)->patch('/users/'.$staff->id.'/toggle')
            ->assertRedirect('/users');

        $this->assertFalse($staff->fresh()->is_active);
    }

    public function test_all_owner_views_render_and_unknown_route_returns_404(): void
    {
        $owner = $this->createOwner();
        $category = Category::query()->create(['name' => 'Minuman']);
        $item = Item::query()->create([
            'category_id' => $category->id,
            'sku' => 'MNM900',
            'name' => 'Teh Uji',
            'unit' => 'kotak',
            'current_stock' => 4,
            'min_stock' => 10,
        ]);

        $this->get('/login')->assertOk()->assertSee('Masuk ke StokAlert');

        foreach ([
            '/dashboard',
            '/items',
            '/items/create',
            '/items/low-stock',
            '/items/'.$item->id,
            '/items/'.$item->id.'/edit',
            '/transactions',
            '/transactions/in',
            '/transactions/out',
            '/categories',
            '/users',
            '/users/create',
        ] as $path) {
            $this->actingAs($owner)->get($path)->assertOk();
        }

        $this->actingAs($owner)->get('/halaman-tidak-ada')->assertNotFound();
    }
}
