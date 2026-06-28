# Enterprise Grocery ERP

A premium Laravel 12 grocery shop ERP for small grocery businesses. It includes role-based authentication, dashboard analytics, category/product/supplier/customer management, purchase receiving, POS billing, inventory movement logs, printable/PDF invoices, finance, reports, settings, notifications, and audit logs.

## Requirements

- PHP 8.3+
- Composer
- Node.js and npm
- MySQL through XAMPP/phpMyAdmin
- Laravel 12 compatible environment

## Database

Create this database in phpMyAdmin:

```text
grocery_shop_1171
```

phpMyAdmin URL:

```text
http://localhost/phpmyadmin/index.php?route=/database/structure&db=grocery_shop_1171
```

The project `.env` is configured for:

```env
APP_NAME="Enterprise Grocery ERP"
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=grocery_shop_1171
DB_USERNAME=root
DB_PASSWORD=
```

## Install and run

```bash
composer install
npm install
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve
```

Open:

```text
http://127.0.0.1:8000
```

## Demo users

| Role | Email | Password |
| --- | --- | --- |
| Admin | admin@grocery.com | password |
| Manager | manager@grocery.com | password |
| Cashier | cashier@grocery.com | password |

## Role access

- Admin: dashboard, users, settings, activity logs, and all ERP modules.
- Manager: dashboard, products, categories, suppliers, purchases, inventory, finance, and reports.
- Cashier: POS billing, product search, sales invoices, print/PDF invoices, customers, and today sales.

## Included modules

- Dashboard with sales/revenue/inventory charts
- Category CRUD with search/filter/pagination
- Product CRUD with SKU/barcode search, stock badges, expiry alerts, and image upload
- Supplier CRUD with purchase history
- Customer CRUD with purchase history and loyalty points
- Purchase orders with multiple line items and automatic stock increase
- POS billing with cart, discounts, tax, paid/balance amounts, and stock prevention
- Sales history, invoice print page, and DomPDF invoice download
- Inventory current stock, low/out/expiry filters, manual adjustments, and movement logs
- Finance income, purchases, expenses, daily closing, and profit summary
- Reports with date/search filters plus print, PDF, Excel `.xls`, and CSV export
- Notifications for low stock, out of stock, and purchase receiving
- Audit logs for important ERP actions
- Settings for shop name, logo, address, phone, email, currency, tax, invoice footer, theme color, low stock limit, and backup download

## Verification performed

- `php artisan route:list`
- PHP syntax checks for app/database/routes PHP files
- `php artisan view:cache`
- SQLite migration/seed rehearsal
- `npm run build`
- `php artisan test` — 25 tests passed

If MySQL is not running, start Apache and MySQL from XAMPP before running migrations.
