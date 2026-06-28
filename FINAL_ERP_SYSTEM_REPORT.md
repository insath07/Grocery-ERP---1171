# Enterprise Grocery ERP — Final System Report

| Report item | Details |
| --- | --- |
| Report date | 28 June 2026 |
| Project | Enterprise Grocery ERP |
| Business type | Grocery retail / small and medium retail shop |
| Current environment | Local development and UAT |
| Application URL | http://127.0.0.1:8000 |
| Current health | Operational — HTTP 200 |
| Database | MySQL, database `grocery_shop_1171` |
| Overall assessment | Ready for local demonstration and user acceptance testing; production hardening actions remain |

## 1. Executive Summary

Enterprise Grocery ERP is an integrated retail management system covering the main daily operations of a grocery business: product setup, purchasing, stock control, point-of-sale billing, receipt printing, customers, suppliers, finance, reports, notifications, administration, and audit history.

The application is currently running successfully on localhost. The MySQL schema is fully migrated and contains working sample data. The critical application paths have been verified, including login, dashboard, products, POS, finance, reports, sales, and the new standard 80mm thermal receipt.

The current build contains 79 application routes and 26 automated tests with 74 passing assertions. PHP syntax checks and the production frontend build also pass.

### Management summary

- One system connects purchasing, inventory, sales, and finance.
- Admin, Manager, and Cashier users receive different access based on their responsibilities.
- Purchases can automatically increase stock.
- POS sales automatically reduce stock and create payment, receipt, customer loyalty, notification, and audit records.
- The cashier flow supports barcode/SKU/name search and a standard 80mm thermal receipt.
- Management receives dashboard figures and 10 operational report types with PDF, CSV, and Excel export.
- The present installation is suitable for local use and UAT. Security and infrastructure items in Section 14 must be completed before public production deployment.

## 2. Business Objectives Covered

The ERP addresses the following core business needs:

1. Maintain one reliable catalogue for products, prices, barcodes, suppliers, categories, expiry dates, and stock levels.
2. Receive purchases and update inventory without separate manual stock entry.
3. Process cashier sales quickly while preventing sales above available stock.
4. Produce clear customer receipts and downloadable business invoices.
5. Track customers, purchases, sales, payments, supplier balances, operating expenses, and estimated profit.
6. Alert staff to low-stock and out-of-stock situations.
7. Give management searchable and exportable operational reports.
8. Preserve accountability through role restrictions, inventory movement logs, and activity logs.

## 3. Technology and Architecture

| Layer | Technology |
| --- | --- |
| Backend | Laravel 12.62.0 |
| Runtime | PHP 8.5.5 |
| Database | MySQL through XAMPP |
| Frontend | Blade, Tailwind CSS, Alpine.js, JavaScript |
| Asset build | Vite 7 |
| PDF generation | DomPDF |
| Authentication | Laravel session authentication |
| Authorization | Role middleware with Admin, Manager, and Cashier roles |
| Data integrity | Validation, database transactions, row locking, foreign keys, and soft deletes |

The application follows a standard Laravel structure with controllers for business operations, Eloquent models for data access, Blade views for the interface, and middleware for access control.

## 4. User Roles and Access

| System area | Admin | Manager | Cashier |
| --- | :---: | :---: | :---: |
| Dashboard and analytics | Yes | Yes | No |
| User and role administration | Yes | No | No |
| Categories and products | Yes | Yes | Search only |
| Suppliers and purchases | Yes | Yes | No |
| Customers | Yes | Yes | Yes |
| POS billing | Yes | No | Yes |
| Sales, receipts, and invoices | Yes | Yes | Yes |
| Inventory and stock adjustments | Yes | Yes | No |
| Finance and expenses | Yes | Yes | No |
| Reports and exports | Yes | Yes | No |
| Notifications | Yes | Yes | Yes |
| Shop settings and backup | Yes | No | No |
| Activity logs | Yes | No | No |
| Personal profile and password | Yes | Yes | Yes |

Admin acts as the system superuser and can access all protected ERP modules. Inactive users are rejected by role middleware.

## 5. Complete Module Inventory

### 5.1 Authentication and User Management

- Login and logout.
- Password reset, password confirmation, and password update.
- Email verification routes.
- User creation, editing, status control, role assignment, and deletion by Admin.
- Protection against an Admin deleting their own active account.
- Last-login timestamp and authentication activity logging.
- Profile editing and account deletion.

### 5.2 Dashboard and Analytics

- Today’s sales.
- Monthly sales.
- Total revenue.
- Today’s purchases.
- Estimated product profit.
- Total product, category, supplier, and customer counts.
- Low-stock and out-of-stock figures.
- Recent sales, purchases, and activity.
- Seven-day sales and purchase charts.
- Top-selling products and inventory status chart.

### 5.3 Category Management

- Create, view list, edit, and soft-delete categories.
- Category name, slug, description, image, and active/inactive status.
- Search and pagination.

### 5.4 Product Management

- Product name, SKU, unique barcode, category, and supplier.
- Purchase price, selling price, quantity, discount, and tax.
- Minimum stock level and active/inactive status.
- Expiry date, image, and description.
- Search by name, SKU, or barcode.
- Filters for category, supplier, stock status, price range, and expiry date.
- Product detail page with inventory movement history.
- Opening stock and later quantity edits are written through the inventory service so movement history is preserved.

### 5.5 Supplier Management

- Supplier identity, company, contact details, address, and payment terms.
- Active/inactive supplier status.
- Supplier purchase history.
- Outstanding supplier balance tracking.
- Search, pagination, create, edit, and soft-delete.

### 5.6 Customer Management

- Customer name, phone, email, address, status, and loyalty points.
- Customer purchase history and total relationship visibility.
- Walk-in customer sales are supported.
- Search, create, edit, view, and soft-delete.

### 5.7 Purchase Management

- Multi-item purchase entry.
- Supplier invoice number and purchase date.
- Paid, partial, and unpaid payment status.
- Purchase payment recording.
- Received or ordered purchase status.
- Automatic product cost update from the latest purchase entry.
- Automatic stock increase when a purchase is received.
- Supplier outstanding balance update for unpaid amounts.
- Purchase detail view with items and payments.
- Purchase receiving operations are executed within a database transaction.

### 5.8 Point of Sale

- Product search by barcode, SKU, or name.
- Barcode scanner-friendly Enter-key workflow.
- Only active, in-stock products are offered.
- Cart quantity, item discount, item tax, customer, and payment method.
- Cash, card, and QR payment methods.
- Exact-payment shortcut and clear change/amount-due display.
- Cashier stock validation and overselling prevention.
- Double-submit protection while a sale is being saved.
- Automatic invoice number generation.
- Automatic stock deduction, payment entry, loyalty-point update, and activity log.
- Sale completion redirects to the receipt and opens the print dialog automatically.

### 5.9 Sales, Receipt, and Invoice Management

- Searchable sales history with customer and date filters.
- Sale detail page with items and payment records.
- Standard 80mm thermal receipt for normal grocery/POS printers.
- Receipt displays shop identity, receipt number, date, cashier, customer, products, quantity, unit price, discounts, tax, total, payment, paid amount, change, or amount due.
- Automatic print prompt after successful checkout.
- One-click receipt reprint.
- A4 PDF invoice download remains available for office and customer records.
- Today’s sales view for cashier operations.

### 5.10 Inventory Management

- Current stock listing with product, category, and supplier context.
- Filters for low stock, out of stock, and products expiring within 30 days.
- Manual increase, decrease, or exact stock setting.
- Stock cannot become negative.
- Row locking is used during stock-changing transactions.
- Every stock movement records quantity before, change, quantity after, user, type, reference, note, and timestamp.

### 5.11 Finance and Expense Management

- Total sales income.
- Total purchase expense.
- Other operating expenses.
- Estimated profit after product cost and other expenses.
- Daily closing figures for sales, purchases, and expenses.
- Recent payment history.
- Expense entry with title, category, amount, date, and notes.
- Cash tendered above the bill value is treated as customer change and is not recorded as business income.

### 5.12 Reports and Exports

The ERP includes 10 report types:

1. Daily Sales Report.
2. Monthly Sales Report.
3. Stock Report.
4. Low Stock Alert Report.
5. Purchase Report.
6. Supplier Report.
7. Product Report.
8. Profit Report.
9. Customer Report.
10. Inventory Movement Report.

Reports support relevant date and search filters. Every report can be viewed in the application and exported as PDF, CSV, or Excel-compatible `.xls`.

### 5.13 Notifications

- Low-stock notifications.
- Out-of-stock notifications.
- Purchase-received notifications.
- Filter by notification type and unread status.
- Mark individual notifications as read.
- Unread count displayed in the navigation.

### 5.14 Settings and Backup

- Shop name, logo, address, phone, and email.
- Currency and default tax percentage.
- Invoice footer message.
- Low-stock alert limit.
- Theme colour and backup-enabled setting.
- Dark/light interface theme for users.
- Admin can download a timestamped JSON backup containing every database table and its records.

### 5.15 Activity and Audit Logs

- Important create, update, delete, login, logout, backup, sale, purchase, inventory, finance, and settings activities are recorded.
- Records can include user, module, action, subject, IP address, user agent, and timestamp.
- Admin-only activity log interface with filtering and pagination.

## 6. Main End-to-End Workflows

### Purchase-to-stock workflow

1. Manager selects a supplier and adds one or more products.
2. Purchase values and payment information are validated.
3. The purchase and its line items are stored in one transaction.
4. Product purchase prices are updated.
5. Received quantities increase stock automatically.
6. Inventory movement records are created.
7. Supplier outstanding balance is updated when necessary.
8. Payment, notification, and activity records are produced.

### Sale-to-receipt workflow

1. Cashier scans or searches for products.
2. The cart calculates subtotal, discount, tax, total, paid value, change, or due value.
3. The server reloads and locks product records before sale completion.
4. Prices are taken from the server database, preventing browser price tampering.
5. Available stock is checked and the complete operation runs in a transaction.
6. Sale, line items, payment, inventory movements, loyalty points, and audit records are created.
7. Stock reduces automatically.
8. The standard 80mm receipt opens with an automatic print prompt.

### Stock-adjustment workflow

1. Manager selects a product and increase, decrease, or set action.
2. The product row is locked.
3. Negative stock is prevented.
4. The new quantity and full movement history are saved together.

## 7. Receipt and Printer Standard

The default customer receipt is designed for the commonly used 80mm thermal POS printer.

Recommended printer settings:

| Setting | Value |
| --- | --- |
| Paper width | 80mm |
| Margins | None |
| Scale | 100% |
| Orientation | Portrait |
| Headers and footers | Off |

The receipt uses a high-contrast monochrome print layout with approximately 72mm usable content width after padding. An A4 PDF invoice is retained separately so a thermal receipt and formal document are both available.

## 8. Current Database Snapshot

The following local dataset was present when this report was generated:

| Data area | Records |
| --- | ---: |
| Users | 3 |
| Roles | 3 |
| Products | 30 |
| Categories | 10 |
| Suppliers | 5 |
| Customers | 10 |
| Purchases | 4 |
| Sales | 11 |
| Inventory movement logs | 77 |
| Payments | 15 |
| Expenses | 3 |
| Notifications | 6 |
| Activity logs | 12 |

This is sample/UAT data and should be reviewed or replaced before live business opening balances are entered.

## 9. Data and Financial Controls

- Unique SKU, barcode, invoice number, purchase number, and user email constraints.
- Foreign keys protect relationships between users, products, sales, purchases, payments, customers, and suppliers.
- Soft deletes preserve business history for major master and transaction records.
- Server-side validation is applied to financial and inventory input.
- Sales, purchases, and manual inventory changes use transactions.
- Product rows are locked during critical stock changes.
- POS uses the database selling price rather than a client-supplied price.
- Sale quantity cannot exceed available stock.
- Customer change is separated from collected revenue.
- Passwords are hashed.
- Important business actions are audited.

## 10. Verification Results

| Verification | Result |
| --- | --- |
| Local health endpoint | Passed — HTTP 200 |
| Login and role-protected access | Passed |
| POS page | Passed — HTTP 200 |
| 80mm receipt page | Passed — HTTP 200 |
| Application routes | 79 routes registered |
| Automated tests | 26 passed |
| Test assertions | 74 passed |
| PHP syntax check | Passed for application, database, and route files |
| Frontend production build | Passed — Vite build completed |
| Database migrations | All 5 migrations applied |

The automated POS test specifically verifies server-controlled pricing, stock deduction, correct income when change is returned, redirect to automatic receipt printing, and the 80mm receipt print rule.

## 11. Local Operation Guide

### Start the system

1. Start MySQL from XAMPP.
2. Open a terminal in `D:\1171_erp`.
3. Run `php artisan serve`.
4. Open http://127.0.0.1:8000.

### Local demo accounts

| Role | Email | Initial local password |
| --- | --- | --- |
| Admin | `admin@grocery.com` | `password` |
| Manager | `manager@grocery.com` | `password` |
| Cashier | `cashier@grocery.com` | `password` |

These are demonstration credentials only. All passwords must be changed before real business use.

### Standard daily operating order

1. Admin verifies shop settings, users, roles, and backup availability.
2. Manager verifies categories, suppliers, products, prices, opening stock, and expiry dates.
3. Manager enters received purchases before sales begin.
4. Cashier processes sales from POS and prints 80mm receipts.
5. Manager reviews low-stock notifications, inventory movements, daily closing, expenses, and reports.
6. Admin downloads and securely stores a database backup.

## 12. Backup and Recovery

The current Settings backup exports all database tables into a downloadable timestamped JSON file. This is useful for local snapshots and data recovery preparation.

Recommended backup procedure:

- Download a backup at the end of each business day.
- Store a second copy outside the ERP computer.
- Protect backup files because they contain business and customer data.
- Periodically test restoration into a separate database.
- For production, add automated encrypted MySQL backups and off-site retention in addition to the built-in JSON download.

## 13. Current Readiness Assessment

### Ready now for local/UAT use

- Master data setup.
- Purchasing and automatic stock receipt.
- Barcode/SKU/name POS billing.
- Stock deduction and movement tracking.
- 80mm receipt and A4 invoice.
- Customer, supplier, finance, expense, dashboard, notification, and reporting workflows.
- Role-based local operations.
- Manual JSON backup.

### Not yet approved for public production without hardening

The application is running in a local environment with debug mode enabled and demonstration credentials. Public production deployment requires the actions below.

## 14. Important Production Actions and Known Boundaries

### Priority 1 — required before production

1. Set `APP_ENV=production` and `APP_DEBUG=false`.
2. Change every demonstration password and enforce strong individual passwords.
3. Use a dedicated MySQL account with a strong password instead of a development/root account.
4. Configure HTTPS, a production web server, firewall rules, and secure session cookies.
5. Set the application timezone to `Asia/Colombo`; the current runtime reports UTC, which can affect daily sales boundaries and displayed transaction time.
6. Disable public cashier self-registration unless the business explicitly requires it; staff accounts should normally be created by Admin.
7. Configure and test email delivery for password reset and verification.
8. Schedule encrypted automatic database backups and test restoration.

### Priority 2 — recommended business enhancements

1. Add sale return, refund, void, and manager-approval workflows.
2. Add a later “Receive Purchase” action for purchase orders initially saved as ordered.
3. Store historical item cost at the time of sale. Current profit reports estimate cost using the product’s current purchase price, not lot-level historical costing.
4. Add formal cash-register opening, cash-in/cash-out, cashier shift, and closing reconciliation.
5. Add purchase returns and supplier payment settlement history.
6. Add stock-take sessions, variance approval, and batch/lot expiry management.
7. Add automated notification deduplication and optional email/SMS alerts.
8. Add tax-compliance fields and fiscal rules required by the target country and business registration.
9. Add production monitoring, error alerting, and scheduled health checks.

## 15. Final Conclusion

Enterprise Grocery ERP currently provides a strong, connected foundation for grocery retail operations. The implemented system covers the complete everyday path from supplier purchase to stock receipt, customer sale, payment, receipt, inventory movement, financial summary, management reporting, and audit review.

The local system is operational and verified. It is suitable for demonstration, staff training, and user acceptance testing. After completing the Priority 1 production actions—and confirming opening data, printer setup, tax requirements, and backup recovery—the ERP can progress to controlled live deployment.

---

**Final verified local link:** http://127.0.0.1:8000  
**Project directory:** `D:\1171_erp`
