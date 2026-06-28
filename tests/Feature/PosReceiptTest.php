<?php

namespace Tests\Feature;

use App\Models\Payment;
use App\Models\Product;
use App\Models\Role;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PosReceiptTest extends TestCase
{
    use RefreshDatabase;

    public function test_cashier_checkout_uses_server_price_and_creates_an_80mm_receipt(): void
    {
        $cashierRole = Role::create([
            'name' => 'Cashier',
            'slug' => 'cashier',
            'description' => 'POS cashier',
        ]);

        $cashier = User::factory()->create([
            'role_id' => $cashierRole->id,
            'status' => 'active',
        ]);

        $product = Product::create([
            'name' => 'Receipt Test Product',
            'sku' => 'RECEIPT-001',
            'barcode' => '1234567890123',
            'purchase_price' => 150,
            'selling_price' => 250,
            'quantity' => 5,
            'minimum_stock_level' => 1,
            'discount' => 0,
            'tax' => 0,
            'status' => 'active',
        ]);

        $response = $this->actingAs($cashier)->post(route('pos.store'), [
            'payment_method' => 'cash',
            'paid_amount' => 500,
            'items' => [[
                'product_id' => $product->id,
                'quantity' => 1,
                'unit_price' => 1, // A tampered browser price must be ignored.
                'discount' => 0,
                'tax' => 0,
            ]],
        ]);

        $response->assertSessionHasNoErrors();

        $sale = Sale::with('items')->latest('id')->firstOrFail();

        $response->assertRedirect(route('sales.invoice', ['sale' => $sale, 'print' => 1]));
        $this->assertEquals(250, $sale->grand_total);
        $this->assertEquals(250, $sale->items->first()->unit_price);
        $this->assertEquals(250, Payment::where('sale_id', $sale->id)->value('amount'));
        $this->assertSame(4, $product->fresh()->quantity);

        $receipt = $this->actingAs($cashier)->get(route('sales.invoice', $sale));

        $receipt->assertOk();
        $receipt->assertSeeText('Print 80mm Receipt');
        $receipt->assertSeeText('CHANGE');
        $receipt->assertSee('size: 80mm auto;', false);
    }
}
