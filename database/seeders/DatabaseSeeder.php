<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Expense;
use App\Models\Payment;
use App\Models\Permission;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Role;
use App\Models\Sale;
use App\Models\Setting;
use App\Models\StockNotification;
use App\Models\Supplier;
use App\Models\User;
use App\Support\InventoryService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $permissions = collect([
                'manage-dashboard',
                'manage-users',
                'manage-categories',
                'manage-products',
                'manage-suppliers',
                'manage-purchases',
                'manage-sales',
                'manage-inventory',
                'manage-reports',
                'manage-settings',
                'view-activity-logs',
                'use-pos',
            ])->mapWithKeys(fn ($slug) => [$slug => Permission::create([
                'name' => Str::headline($slug),
                'slug' => $slug,
            ])]);

            $adminRole = Role::create(['name' => 'Admin', 'slug' => 'admin', 'description' => 'Full control over the ERP.']);
            $managerRole = Role::create(['name' => 'Manager', 'slug' => 'manager', 'description' => 'Inventory, purchase, supplier, and report management.']);
            $cashierRole = Role::create(['name' => 'Cashier', 'slug' => 'cashier', 'description' => 'Fast POS billing, invoice printing, and today sales.']);

            $adminRole->permissions()->attach($permissions->pluck('id'));
            $managerRole->permissions()->attach($permissions->only([
                'manage-dashboard',
                'manage-products',
                'manage-suppliers',
                'manage-purchases',
                'manage-inventory',
                'manage-reports',
            ])->pluck('id'));
            $cashierRole->permissions()->attach($permissions->only(['use-pos', 'manage-sales'])->pluck('id'));

            $admin = User::create([
                'name' => 'Admin User',
                'email' => 'admin@grocery.com',
                'phone' => '+94 77 100 1001',
                'role_id' => $adminRole->id,
                'status' => 'active',
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
            ]);

            $manager = User::create([
                'name' => 'Manager User',
                'email' => 'manager@grocery.com',
                'phone' => '+94 77 100 1002',
                'role_id' => $managerRole->id,
                'status' => 'active',
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
            ]);

            $cashier = User::create([
                'name' => 'Cashier User',
                'email' => 'cashier@grocery.com',
                'phone' => '+94 77 100 1003',
                'role_id' => $cashierRole->id,
                'status' => 'active',
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
            ]);

            Setting::create([
                'shop_name' => 'Enterprise Grocery ERP',
                'shop_address' => '1171 Market Street, Colombo',
                'shop_phone' => '+94 11 234 5678',
                'shop_email' => 'sales@enterprise-grocery.local',
                'currency' => 'Rs.',
                'tax_percentage' => 2.50,
                'invoice_footer_message' => 'Fresh groceries, fair prices. Thank you for shopping with us!',
                'low_stock_alert_limit' => 5,
                'theme_color' => '#2563eb',
                'backup_enabled' => true,
            ]);

            $categories = collect([
                ['Fresh Produce', 'Fruits, vegetables, and herbs.'],
                ['Dairy & Eggs', 'Milk, cheese, yogurt, butter, and eggs.'],
                ['Bakery', 'Bread, buns, cakes, and pastries.'],
                ['Pantry Staples', 'Rice, flour, grains, oils, and spices.'],
                ['Beverages', 'Juice, soda, tea, coffee, and bottled water.'],
                ['Snacks', 'Biscuits, chips, nuts, and sweets.'],
                ['Frozen Foods', 'Frozen meat, seafood, vegetables, and desserts.'],
                ['Household', 'Cleaning supplies and home essentials.'],
                ['Personal Care', 'Soap, shampoo, hygiene, and wellness.'],
                ['Baby Care', 'Diapers, wipes, formula, and baby snacks.'],
            ])->map(fn ($item) => Category::create([
                'name' => $item[0],
                'slug' => Str::slug($item[0]),
                'description' => $item[1],
                'status' => 'active',
            ]));

            $suppliers = collect([
                ['name' => 'Green Valley Farms', 'company_name' => 'Green Valley (Pvt) Ltd', 'phone' => '+94 77 210 1000', 'email' => 'orders@greenvalley.local', 'payment_terms' => 'Net 14'],
                ['name' => 'Lanka Dairy Supply', 'company_name' => 'Lanka Dairy Distributors', 'phone' => '+94 77 210 1001', 'email' => 'supply@lankadairy.local', 'payment_terms' => 'Cash on delivery'],
                ['name' => 'Metro Wholesale', 'company_name' => 'Metro Wholesale Trading', 'phone' => '+94 77 210 1002', 'email' => 'metro@wholesale.local', 'payment_terms' => 'Net 30'],
                ['name' => 'Ocean Fresh Imports', 'company_name' => 'Ocean Fresh Imports', 'phone' => '+94 77 210 1003', 'email' => 'sales@oceanfresh.local', 'payment_terms' => 'Net 7'],
                ['name' => 'Daily Needs Distribution', 'company_name' => 'Daily Needs Distribution', 'phone' => '+94 77 210 1004', 'email' => 'hello@dailyneeds.local', 'payment_terms' => 'Net 21'],
            ])->map(fn ($supplier) => Supplier::create($supplier + [
                'address' => 'Colombo Distribution Zone',
                'outstanding_balance' => 0,
                'status' => 'active',
            ]));

            $customers = collect([
                'Nimal Perera', 'Amali Silva', 'Kumar Fernando', 'Tharushi Jayasinghe', 'Saman Wijesinghe',
                'Fathima Noor', 'Ravi Kumar', 'Maya Senanayake', 'Dilan Costa', 'Ishara De Mel',
            ])->map(fn ($name, $index) => Customer::create([
                'name' => $name,
                'phone' => '+94 71 555 '.str_pad((string) ($index + 1000), 4, '0', STR_PAD_LEFT),
                'email' => Str::slug($name).'@example.com',
                'address' => ($index + 10).' Lotus Road, Colombo',
                'loyalty_points' => rand(0, 80),
                'status' => 'active',
            ]));

            $productNames = [
                ['Red Apple 1kg', 0, 0, 540, 680, 12],
                ['Banana Ambun 1kg', 0, 0, 260, 340, 20],
                ['Carrot 1kg', 0, 0, 310, 420, 15],
                ['Fresh Milk 1L', 1, 1, 380, 480, 22],
                ['Curd 500g', 1, 1, 240, 320, 9],
                ['Large Eggs 10 Pack', 1, 1, 480, 590, 18],
                ['Sandwich Bread', 2, 2, 180, 260, 14],
                ['Butter Cake 400g', 2, 2, 420, 560, 6],
                ['White Rice 5kg', 3, 2, 1450, 1690, 24],
                ['Red Rice 5kg', 3, 2, 1320, 1560, 19],
                ['Wheat Flour 1kg', 3, 2, 190, 260, 30],
                ['Coconut Oil 1L', 3, 2, 780, 930, 16],
                ['Black Tea 200g', 4, 4, 420, 560, 18],
                ['Instant Coffee 100g', 4, 4, 690, 850, 10],
                ['Bottled Water 1.5L', 4, 4, 85, 130, 36],
                ['Orange Juice 1L', 4, 4, 360, 480, 12],
                ['Potato Chips 80g', 5, 4, 180, 250, 28],
                ['Chocolate Biscuits', 5, 4, 210, 290, 22],
                ['Roasted Cashews 200g', 5, 4, 720, 910, 8],
                ['Frozen Chicken 1kg', 6, 3, 1350, 1580, 11],
                ['Frozen Prawns 500g', 6, 3, 1450, 1780, 7],
                ['Frozen Green Peas 500g', 6, 3, 360, 470, 13],
                ['Dishwash Liquid 500ml', 7, 4, 280, 390, 17],
                ['Laundry Powder 1kg', 7, 4, 520, 650, 14],
                ['Floor Cleaner 1L', 7, 4, 390, 520, 9],
                ['Bath Soap 100g', 8, 4, 115, 170, 30],
                ['Herbal Shampoo 180ml', 8, 4, 430, 590, 15],
                ['Toothpaste 120g', 8, 4, 260, 360, 21],
                ['Baby Diapers Small 20s', 9, 4, 1280, 1560, 8],
                ['Baby Wipes 80s', 9, 4, 420, 560, 12],
            ];

            $products = collect($productNames)->map(function ($item, $index) use ($categories, $suppliers) {
                $product = Product::create([
                    'name' => $item[0],
                    'sku' => 'SKU-'.str_pad((string) ($index + 1), 4, '0', STR_PAD_LEFT),
                    'barcode' => '479'.str_pad((string) (117100 + $index), 9, '0', STR_PAD_LEFT),
                    'category_id' => $categories[$item[1]]->id,
                    'supplier_id' => $suppliers[$item[2]]->id,
                    'purchase_price' => $item[3],
                    'selling_price' => $item[4],
                    'quantity' => 0,
                    'minimum_stock_level' => 5,
                    'discount' => $index % 5 === 0 ? 3 : 0,
                    'tax' => $index % 4 === 0 ? 2.5 : 0,
                    'expiry_date' => now()->addDays(20 + ($index * 4))->toDateString(),
                    'status' => 'active',
                    'description' => 'Premium grocery item managed by Enterprise Grocery ERP.',
                ]);

                InventoryService::increase($product, $item[5], 'opening_stock', $product, 'Seeder opening stock.');

                return $product->refresh();
            });

            for ($i = 0; $i < 4; $i++) {
                $supplier = $suppliers[$i % $suppliers->count()];
                $purchase = Purchase::create([
                    'purchase_number' => 'PO-'.now()->subDays(5 - $i)->format('Ymd').'-'.str_pad((string) ($i + 1), 4, '0', STR_PAD_LEFT),
                    'supplier_id' => $supplier->id,
                    'user_id' => $manager->id,
                    'supplier_invoice_number' => 'SUP-INV-'.($i + 101),
                    'purchase_date' => now()->subDays(5 - $i)->toDateString(),
                    'subtotal' => 0,
                    'tax_amount' => 0,
                    'discount_amount' => 0,
                    'total_cost' => 0,
                    'payment_status' => $i % 2 === 0 ? 'paid' : 'partial',
                    'status' => 'received',
                    'notes' => 'Seed purchase order with received stock.',
                ]);

                $total = 0;
                foreach ($products->slice($i * 5, 5) as $product) {
                    $qty = 4 + $i;
                    $line = $qty * (float) $product->purchase_price;
                    $purchase->items()->create([
                        'product_id' => $product->id,
                        'quantity' => $qty,
                        'purchase_price' => $product->purchase_price,
                        'line_total' => $line,
                    ]);
                    InventoryService::increase($product, $qty, 'purchase_received', $purchase, 'Sample purchase received.');
                    $total += $line;
                }

                $purchase->update(['subtotal' => $total, 'total_cost' => $total]);
                $paid = $purchase->payment_status === 'paid' ? $total : round($total * 0.45, 2);

                Payment::create([
                    'purchase_id' => $purchase->id,
                    'user_id' => $manager->id,
                    'type' => 'expense',
                    'method' => 'cash',
                    'amount' => $paid,
                    'status' => 'completed',
                    'reference' => $purchase->purchase_number,
                    'paid_at' => now()->subDays(5 - $i),
                ]);

                if ($paid < $total) {
                    $supplier->increment('outstanding_balance', $total - $paid);
                }

                StockNotification::create([
                    'type' => 'purchase_received',
                    'title' => 'Purchase received',
                    'message' => "Stock received for {$purchase->purchase_number}.",
                    'data' => ['purchase_id' => $purchase->id],
                ]);
            }

            for ($i = 0; $i < 8; $i++) {
                $customer = $customers[$i % $customers->count()];
                $sale = Sale::create([
                    'invoice_number' => 'INV-'.now()->subDays(3 - min($i, 3))->format('Ymd').'-'.str_pad((string) ($i + 1), 4, '0', STR_PAD_LEFT),
                    'customer_id' => $i % 3 === 0 ? null : $customer->id,
                    'user_id' => $cashier->id,
                    'sale_date' => now()->subDays(3 - min($i, 3))->addHours($i + 9),
                    'subtotal' => 0,
                    'discount_amount' => 0,
                    'tax_amount' => 0,
                    'grand_total' => 0,
                    'payment_method' => ['cash', 'card', 'qr'][$i % 3],
                    'paid_amount' => 0,
                    'balance_amount' => 0,
                    'payment_status' => 'paid',
                    'notes' => 'Seed POS sale.',
                ]);

                $subtotal = $discount = $tax = 0;
                foreach ($products->slice($i * 2, 3) as $product) {
                    $product->refresh();
                    if ($product->quantity < 2) {
                        continue;
                    }

                    $qty = 1 + ($i % 2);
                    $lineSubtotal = $qty * (float) $product->selling_price;
                    $lineDiscount = $lineSubtotal * ((float) $product->discount / 100);
                    $lineTax = ($lineSubtotal - $lineDiscount) * ((float) $product->tax / 100);
                    $lineTotal = $lineSubtotal - $lineDiscount + $lineTax;

                    $sale->items()->create([
                        'product_id' => $product->id,
                        'quantity' => $qty,
                        'unit_price' => $product->selling_price,
                        'discount_amount' => $lineDiscount,
                        'tax_amount' => $lineTax,
                        'line_total' => $lineTotal,
                    ]);

                    InventoryService::decrease($product, $qty, 'sale_created', $sale, 'Sample POS sale.');

                    $subtotal += $lineSubtotal;
                    $discount += $lineDiscount;
                    $tax += $lineTax;
                }

                $grand = $subtotal - $discount + $tax;
                $sale->update([
                    'subtotal' => $subtotal,
                    'discount_amount' => $discount,
                    'tax_amount' => $tax,
                    'grand_total' => $grand,
                    'paid_amount' => $grand,
                    'balance_amount' => 0,
                ]);

                Payment::create([
                    'sale_id' => $sale->id,
                    'user_id' => $cashier->id,
                    'type' => 'income',
                    'method' => $sale->payment_method,
                    'amount' => $grand,
                    'status' => 'completed',
                    'reference' => $sale->invoice_number,
                    'paid_at' => $sale->sale_date,
                ]);

                if ($sale->customer) {
                    $sale->customer->increment('loyalty_points', (int) floor($grand / 100));
                }
            }

            collect([
                ['Electricity Bill', 'utilities', 8500],
                ['Shop Cleaning', 'operations', 2500],
                ['Local Delivery Fuel', 'logistics', 3200],
            ])->each(fn ($expense) => Expense::create([
                'user_id' => $manager->id,
                'title' => $expense[0],
                'category' => $expense[1],
                'amount' => $expense[2],
                'expense_date' => now()->subDays(rand(0, 10))->toDateString(),
                'notes' => 'Seed finance expense.',
            ]));

            ActivityLog::insert([
                [
                    'user_id' => $admin->id,
                    'action' => 'create',
                    'module' => 'System',
                    'description' => 'ERP seed data installed.',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'user_id' => $manager->id,
                    'action' => 'create',
                    'module' => 'Purchases',
                    'description' => 'Sample purchases received and stock updated.',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'user_id' => $cashier->id,
                    'action' => 'create',
                    'module' => 'Sales',
                    'description' => 'Sample POS invoices generated.',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        });
    }
}
