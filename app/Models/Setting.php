<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $guarded = [];

    protected $casts = [
        'tax_percentage' => 'decimal:2',
        'backup_enabled' => 'boolean',
    ];

    public static function current(): self
    {
        return static::query()->firstOrCreate(
            ['id' => 1],
            [
                'shop_name' => 'Enterprise Grocery ERP',
                'shop_address' => 'Main Street, Colombo',
                'shop_phone' => '+94 11 234 5678',
                'shop_email' => 'hello@groceryerp.local',
                'currency' => 'Rs.',
                'tax_percentage' => 0,
                'invoice_footer_message' => 'Thank you for shopping with us!',
                'low_stock_alert_limit' => 5,
                'theme_color' => '#2563eb',
            ]
        );
    }
}
