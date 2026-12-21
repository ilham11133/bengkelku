<?php

namespace Tests\Feature\Inventory;

use App\Models\PartPurchase;
use App\Models\Sparepart;
use App\Models\Supplier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PartPurchaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_displays_critical_stock_parts(): void
    {
        $supplier = Supplier::create([
            'name' => 'CV Sumber Oli',
            'phone' => '08123456789',
            'email' => 'oli@example.com',
            'address' => 'Medan',
        ]);

        $critical = Sparepart::create([
            'code' => 'SPR-REM-01',
            'name' => 'Kampas Rem Depan',
            'supplier_id' => $supplier->id,
            'stock' => 2,
            'min_stock' => 5,
            'price' => 120000,
        ]);

        $safe = Sparepart::create([
            'code' => 'SPR-OLI-01',
            'name' => 'Oli Mesin 10W-40',
            'supplier_id' => $supplier->id,
            'stock' => 20,
            'min_stock' => 5,
            'price' => 85000,
        ]);

        $response = $this->get(route('inventory.purchases.index'));

        $response->assertOk();
        $response->assertSee($critical->name);
        $response->assertDontSee($safe->name);
    }

    public function test_store_creates_purchase_details_total_and_increments_stock(): void
    {
        $supplier = Supplier::create([
            'name' => 'PT Mitra Suku Cadang',
            'phone' => '08120000000',
            'email' => 'mitra@example.com',
            'address' => 'Medan',
        ]);

        $partA = Sparepart::create([
            'code' => 'SPR-A',
            'name' => 'Busi Iridium',
            'supplier_id' => $supplier->id,
            'stock' => 5,
            'min_stock' => 8,
            'price' => 60000,
        ]);

        $partB = Sparepart::create([
            'code' => 'SPR-B',
            'name' => 'Filter Udara',
            'supplier_id' => $supplier->id,
            'stock' => 10,
            'min_stock' => 5,
            'price' => 50000,
        ]);

        $payload = [
            'supplier_id' => $supplier->id,
            'po_number' => 'PO-2026-001',
            'purchase_date' => '2026-12-21',
            'notes' => 'Restock akhir tahun',
            'items' => [
                [
                    'sparepart_id' => $partA->id,
                    'qty' => 4,
                    'unit_price' => 65000,
                ],
                [
                    'sparepart_id' => $partB->id,
                    'qty' => 2,
                    'unit_price' => 52500,
                ],
            ],
        ];

        $response = $this->post(route('inventory.purchases.store'), $payload);

        $purchase = PartPurchase::where('po_number', 'PO-2026-001')->firstOrFail();

        $response->assertRedirect(route('inventory.purchases.show', $purchase));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('part_purchases', [
            'id' => $purchase->id,
            'po_number' => 'PO-2026-001',
            'status' => 'completed',
            'total_amount' => 365000,
        ]);

        $this->assertDatabaseHas('part_purchase_details', [
            'part_purchase_id' => $purchase->id,
            'sparepart_id' => $partA->id,
            'qty' => 4,
            'subtotal' => 260000,
        ]);

        $this->assertDatabaseHas('part_purchase_details', [
            'part_purchase_id' => $purchase->id,
            'sparepart_id' => $partB->id,
            'qty' => 2,
            'subtotal' => 105000,
        ]);

        $this->assertSame(9, $partA->fresh()->stock);
        $this->assertSame(12, $partB->fresh()->stock);
    }

    public function test_store_rejects_duplicate_sparepart_items(): void
    {
        $supplier = Supplier::create([
            'name' => 'CV Sumber Oli',
            'phone' => '08123456789',
            'email' => 'oli@example.com',
            'address' => 'Medan',
        ]);

        $part = Sparepart::create([
            'code' => 'SPR-DUP',
            'name' => 'Kampas Rem',
            'supplier_id' => $supplier->id,
            'stock' => 3,
            'min_stock' => 5,
            'price' => 100000,
        ]);

        $response = $this->from(route('inventory.purchases.create'))
            ->post(route('inventory.purchases.store'), [
                'supplier_id' => $supplier->id,
                'po_number' => 'PO-DUP-001',
                'purchase_date' => '2026-12-21',
                'items' => [
                    ['sparepart_id' => $part->id, 'qty' => 1, 'unit_price' => 100000],
                    ['sparepart_id' => $part->id, 'qty' => 2, 'unit_price' => 100000],
                ],
            ]);

        $response->assertRedirect(route('inventory.purchases.create'));
        $response->assertSessionHasErrors('items.1.sparepart_id');
        $this->assertDatabaseCount('part_purchases', 0);
        $this->assertSame(3, $part->fresh()->stock);
    }
}
