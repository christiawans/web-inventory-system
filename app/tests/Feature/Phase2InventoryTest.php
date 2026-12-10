<?php

namespace Tests\Feature;

use App\Models\Item;
use App\Models\ItemBatch;
use App\Models\Location;
use App\Models\Notification;
use App\Models\StockOpname;
use App\Models\StockOut;
use App\Models\Supplier;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Phase2InventoryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_stock_in_validates_capacity_and_creates_batch_and_movement(): void
    {
        $gudang = User::where('username', 'gudang')->first();
        $supplier = Supplier::where('is_active', true)->first();
        $item = Item::first();
        $location = Location::find($item->default_location_id);

        // Melebihi kapasitas harus gagal validasi
        $this->actingAs($gudang)->post('/stock-ins', [
            'transaction_date' => now()->toDateString(),
            'supplier_id' => $supplier->id,
            'items' => [[
                'item_id' => $item->id,
                'location_id' => $location->id,
                'batch_code' => 'B-OVER',
                'expired_date' => now()->addDays(30)->toDateString(),
                'qty' => $location->capacity + 50,
            ]],
        ])->assertSessionHasErrors('items.0.location_id');

        // Barang masuk valid
        $this->actingAs($gudang)->post('/stock-ins', [
            'transaction_date' => now()->toDateString(),
            'supplier_id' => $supplier->id,
            'items' => [[
                'item_id' => $item->id,
                'location_id' => $location->id,
                'batch_code' => 'B-VALID-01',
                'expired_date' => now()->addDays(30)->toDateString(),
                'qty' => 20,
            ]],
        ])->assertRedirect();

        $this->assertEquals(20, (float) $item->fresh()->current_stock);
        $this->assertEquals(20, (float) $location->fresh()->current_usage);
        $this->assertDatabaseHas('item_batches', ['batch_code' => 'B-VALID-01', 'remaining_qty' => 20]);
        $this->assertDatabaseHas('stock_movements', ['item_id' => $item->id, 'movement_type' => 'in', 'qty_change' => 20]);
    }

    public function test_stock_out_approval_deducts_batches_in_fefo_order_and_reject_keeps_stock(): void
    {
        $gudang = User::where('username', 'gudang')->first();
        $staff = User::where('username', 'staff')->first();
        $supplier = Supplier::where('is_active', true)->first();
        $item = Item::first();
        $location = Location::find($item->default_location_id);

        // Masuk 2 batch: batch kedua kedaluwarsa lebih cepat (harus terpotong lebih dulu!)
        $this->actingAs($gudang)->post('/stock-ins', [
            'transaction_date' => now()->toDateString(),
            'supplier_id' => $supplier->id,
            'items' => [
                [
                    'item_id' => $item->id,
                    'location_id' => $location->id,
                    'batch_code' => 'B-LATER',
                    'expired_date' => now()->addDays(60)->toDateString(),
                    'qty' => 15,
                ],
                [
                    'item_id' => $item->id,
                    'location_id' => $location->id,
                    'batch_code' => 'B-SOONER',
                    'expired_date' => now()->addDays(5)->toDateString(),
                    'qty' => 10,
                ],
            ],
        ]);

        // Staff ajukan barang keluar 12 unit -> disetujui gudang (FEFO: habiskan 10 dari B-SOONER, ambil 2 dari B-LATER)
        $this->actingAs($staff)->post('/stock-outs', [
            'request_date' => now()->toDateString(),
            'destination' => 'Dapur Utama',
            'items' => [['item_id' => $item->id, 'qty' => 12]],
        ])->assertRedirect();

        $stockOut = StockOut::latest('id')->first();
        $this->actingAs($gudang)->post("/stock-outs/{$stockOut->id}/approve")->assertRedirect();

        $this->assertEquals('approved', $stockOut->fresh()->status);
        $this->assertEquals(13, (float) $item->fresh()->current_stock);
        $this->assertEquals(0, (float) ItemBatch::where('batch_code', 'B-SOONER')->first()->remaining_qty);
        $this->assertEquals(13, (float) ItemBatch::where('batch_code', 'B-LATER')->first()->remaining_qty);

        // Pengajuan kedua ditolak -> stok tidak berubah
        $this->actingAs($staff)->post('/stock-outs', [
            'request_date' => now()->toDateString(),
            'destination' => 'Bar',
            'items' => [['item_id' => $item->id, 'qty' => 5]],
        ]);
        $stockOut2 = StockOut::latest('id')->first();
        $this->actingAs($gudang)->post("/stock-outs/{$stockOut2->id}/reject", [
            'rejection_reason' => 'Stok disiapkan untuk event besok',
        ])->assertRedirect();

        $this->assertEquals('rejected', $stockOut2->fresh()->status);
        $this->assertEquals(13, (float) $item->fresh()->current_stock);
    }

    public function test_stock_transfer_and_stock_opname_workflow(): void
    {
        $gudang = User::where('username', 'gudang')->first();
        $admin = User::where('username', 'admin')->first();
        $supplier = Supplier::where('is_active', true)->first();
        $item = Item::first();
        $locA = Location::find($item->default_location_id);
        $locB = Location::where('id', '!=', $locA->id)->first();

        $this->actingAs($gudang)->post('/stock-ins', [
            'transaction_date' => now()->toDateString(),
            'supplier_id' => $supplier->id,
            'items' => [[
                'item_id' => $item->id,
                'location_id' => $locA->id,
                'batch_code' => 'B-TRF-01',
                'expired_date' => now()->addDays(40)->toDateString(),
                'qty' => 30,
            ]],
        ]);

        $batch = ItemBatch::where('batch_code', 'B-TRF-01')->first();

        // Transfer 10 unit dari locA ke locB
        $this->actingAs($gudang)->post('/stock-movements/transfer', [
            'batch_id' => $batch->id,
            'to_location_id' => $locB->id,
            'qty' => 10,
            'notes' => 'Pindah rak',
        ])->assertRedirect('/stock-movements');

        $this->assertEquals(20, (float) $locA->fresh()->current_usage);
        $this->assertEquals(10, (float) $locB->fresh()->current_usage);
        $this->assertDatabaseHas('stock_movements', ['movement_type' => 'transfer', 'qty_change' => 10]);

        // Stock Opname di locB: sistem 10, fisik 8 (selisih -2)
        $this->actingAs($gudang)->post('/stock-opnames', [
            'location_id' => $locB->id,
            'opname_date' => now()->toDateString(),
        ])->assertRedirect();

        $opname = StockOpname::latest('id')->first();
        $opnameItem = $opname->items()->where('item_id', $item->id)->first();

        $this->actingAs($gudang)->post("/stock-opnames/{$opname->id}/counts", [
            'counts' => [
                $opnameItem->id => ['physical_stock' => 8, 'reason' => 'Susut timbang'],
            ],
        ])->assertRedirect();

        $this->assertEquals(-2, (float) $opnameItem->fresh()->difference);

        $this->actingAs($admin)->post("/stock-opnames/{$opname->id}/approve")->assertRedirect();

        $this->assertEquals('approved', $opname->fresh()->status);
        $this->assertEquals(28, (float) $item->fresh()->current_stock);
        $this->assertEquals(8, (float) $locB->fresh()->current_usage);
        $this->assertDatabaseHas('stock_movements', ['movement_type' => 'opname_adjustment', 'qty_change' => -2]);
    }

    public function test_dashboard_reports_notifications_settings_and_audit_logs_pages_and_exports(): void
    {
        $admin = User::where('username', 'admin')->first();

        foreach ([
            '/dashboard',
            '/dashboard?period=week',
            '/stock-ins',
            '/stock-outs',
            '/stock-movements',
            '/stock-opnames',
            '/reports',
            '/reports?type=movements',
            '/reports?type=expiring',
            '/notifications',
            '/settings',
            '/audit-logs',
        ] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }

        // Export CSV laporan & audit log
        $this->actingAs($admin)->get('/reports/export?type=stock')->assertOk();
        $this->actingAs($admin)->get('/audit-logs/export')->assertOk();

        // Update pengaturan sistem & backup
        $this->actingAs($admin)->put('/settings', [
            'org_name' => 'Gudang F&B Test',
            'expired_warning_days' => 10,
            'session_timeout_minutes' => 90,
            'low_stock_alert_enabled' => '1',
        ])->assertRedirect('/settings');

        $this->assertDatabaseHas('system_settings', ['org_name' => 'Gudang F&B Test', 'expired_warning_days' => 10]);

        $this->actingAs($admin)->post('/settings/backup')->assertOk();

        // Notifikasi mark all read
        Notification::create([
            'role_target' => 'admin',
            'type' => 'transaction',
            'title' => 'Test Notif',
            'message' => 'Pesan uji',
            'is_read' => false,
        ]);

        $this->actingAs($admin)->post('/notifications/read-all')->assertRedirect();
        $this->assertEquals(0, Notification::where('is_read', false)->count());
    }
}
