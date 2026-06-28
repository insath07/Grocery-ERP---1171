<?php

namespace App\Support;

use App\Models\InventoryLog;
use App\Models\Product;
use App\Models\StockNotification;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use RuntimeException;

class InventoryService
{
    public static function increase(Product $product, int $quantity, string $type, ?Model $reference = null, ?string $note = null): void
    {
        self::move($product, abs($quantity), $type, $reference, $note);
    }

    public static function decrease(Product $product, int $quantity, string $type, ?Model $reference = null, ?string $note = null): void
    {
        if ($quantity > $product->quantity) {
            throw new RuntimeException("Insufficient stock for {$product->name}. Available: {$product->quantity}.");
        }

        self::move($product, -abs($quantity), $type, $reference, $note);
    }

    public static function set(Product $product, int $quantity, string $type, ?string $note = null): void
    {
        if ($quantity < 0) {
            throw new RuntimeException('Stock quantity cannot be negative.');
        }

        self::move($product, $quantity - $product->quantity, $type, null, $note);
    }

    private static function move(Product $product, int $change, string $type, ?Model $reference = null, ?string $note = null): void
    {
        $before = (int) $product->quantity;
        $after = $before + $change;

        if ($after < 0) {
            throw new RuntimeException('Stock quantity cannot be negative.');
        }

        $product->forceFill(['quantity' => $after])->save();

        InventoryLog::create([
            'product_id' => $product->id,
            'user_id' => Auth::id(),
            'type' => $type,
            'quantity_change' => $change,
            'quantity_before' => $before,
            'quantity_after' => $after,
            'reference_type' => $reference ? $reference::class : null,
            'reference_id' => $reference?->getKey(),
            'note' => $note,
        ]);

        self::notifyStockLevel($product);
    }

    private static function notifyStockLevel(Product $product): void
    {
        $product->refresh();

        if ($product->quantity === 0) {
            StockNotification::create([
                'type' => 'out_of_stock',
                'title' => 'Out of stock: '.$product->name,
                'message' => "{$product->name} has no remaining stock.",
                'data' => ['product_id' => $product->id, 'sku' => $product->sku],
            ]);

            return;
        }

        if ($product->quantity <= $product->minimum_stock_level) {
            StockNotification::create([
                'type' => 'low_stock',
                'title' => 'Low stock: '.$product->name,
                'message' => "{$product->name} is at {$product->quantity} units. Minimum level is {$product->minimum_stock_level}.",
                'data' => ['product_id' => $product->id, 'sku' => $product->sku],
            ]);
        }
    }
}
