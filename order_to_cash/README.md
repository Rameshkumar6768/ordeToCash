# Order-to-Cash ERP — B2B Selling Module

A full-stack Order-to-Cash (O2C) ERP built with **Laravel 11** and a single-page Blade dashboard. It covers the complete selling cycle: customer and product master data, sales order creation with credit control, multi-warehouse stock reservation, shipment dispatch with FIFO costing, GST-compliant tax invoicing, customer returns, credit notes, payment collection, and financial reporting.

---

## Table of Contents

1. [Tech Stack](#tech-stack)
2. [Features](#features)
3. [Project Structure](#project-structure)
4. [Database Schema](#database-schema)
5. [Installation](#installation)
6. [Demo Login Credentials](#demo-login-credentials)
7. [Module Walkthrough](#module-walkthrough)
8. [Role-Based Access Control](#role-based-access-control)
9. [Pricing Engine](#pricing-engine)
10. [Inventory & FIFO Costing](#inventory--fifo-costing)
11. [GST Compliance](#gst-compliance)

---

## Tech Stack

| Layer | Technology |
|---|---|
| Backend | PHP 8.2 · Laravel 11.31 |
| Frontend | Blade templates · Tailwind CSS (CDN) · Font Awesome 6 |
| Database | MySQL 8 (XAMPP) |
| Auth | Laravel `Auth::attempt()` with session |
| No build step | Tailwind loaded via CDN — no Node/Vite required |

---

## Features

### Master Management
- **Customers** — multi-tenant scoped, credit limits, payment terms, state (GST zone), preferred warehouse, price list assignment, auto-generated customer codes (C001, C002 …)
- **Products** — SKU, HSN code, GST rate, base price, unit, gold customer price toggle
- **Warehouses** — multi-location stock management
- **Price Lists** — base list + customer-specific lists (e.g. GOLD); all products shown with custom or base-price fallback
- **Quantity Slabs** — tiered volume discounts per product
- **Promotions** — percentage discounts and Buy-X-Get-Y free-goods rules, date-bounded

### Sales Order Management
- Create and confirm orders with real-time order-summary preview (price → slab → promo → GST → grand total)
- **Credit control** — automatic CREDIT_HOLD when order value exceeds customer credit limit
- Sales Manager release workflow with mandatory comment
- Multi-warehouse stock reservation (preferred warehouse first, then others)
- Backorder tracking for insufficient stock
- Cancel order with stock release
- Role-based Cancel/Release visibility

### Shipment & Dispatch
- Pick & dispatch from warehouse with auto-bound order lines and quantities
- FIFO cost layer consumption on dispatch
- Printable Delivery Challan (PDF-ready)
- Ship quantity auto-filled, read-only (prevents input errors)

### Invoicing
- Gapless sequential invoice numbers per financial year per company
- GST-compliant: CGST+SGST (intra-state) or IGST (inter-state) auto-selected by customer state vs company state
- Quick-pay button directly from invoice listing

### Returns & Credit Notes
- Sales return with dynamic invoice → item → max-qty binding
- Reverse FIFO costing on stock restoration
- Auto-generated GST credit note on every return

### Payments
- Record payment (Cash, GPay, NEFT, RTGS, UPI, Cheque)
- FIFO auto-allocation: oldest due-date invoice paid first
- Excess stored as advance credit
- Quick Pay modal on invoice listing

### Customer Ledger & Reports
- Running balance ledger (DR/CR entries per invoice, payment, credit note)
- Ageing report: Not Due / 0–30 / 31–60 / 61–90 / 90+ days
- Stock valuation report (FIFO)
- Gross margin report
- Backorder list

### Other
- Immutable audit trail (every status change logged)
- Role-permission-gated Add / Edit / Delete buttons
- Toast notifications (auto-dismiss 2 s)
- Dark header bar, responsive layout

---

## Project Structure

```
order_to_cash/
├── app/
│   ├── Console/Commands/
│   │   └── ExpireHeldOrdersCommand.php   # Scheduled: auto-expire stale CREDIT_HOLDs
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── WebDashboardController.php # Main controller (all web actions)
│   │   │   ├── InvoiceController.php      # Print invoice
│   │   │   ├── ShipmentController.php     # Print delivery challan
│   │   │   ├── PaymentController.php      # (stub)
│   │   │   ├── ReportController.php       # (stub)
│   │   │   └── ReturnController.php       # (stub)
│   │   └── Middleware/
│   │       └── EnsureCompanyAccess.php
│   ├── Models/                            # 25+ Eloquent models
│   ├── Policies/
│   │   └── SalesOrderPolicy.php
│   ├── Providers/
│   │   └── AppServiceProvider.php
│   └── Services/
│       ├── CreditControlService.php       # Credit limit check & hold logic
│       ├── CustomerLedgerService.php      # Ledger entries & ageing
│       ├── InventoryService.php           # Inward, reservation, backorder
│       ├── InvoiceService.php             # Sequential invoice generation
│       ├── PaymentService.php             # FIFO payment allocation
│       ├── PricingService.php             # Price list → slab → promo → GST
│       ├── ReportingService.php           # Valuation, margin, backorder reports
│       ├── ReturnService.php              # Reverse FIFO return & credit note
│       ├── SalesOrderService.php          # Order create, confirm, hold, release
│       └── ShipmentService.php            # Dispatch & FIFO consumption
├── database/
│   ├── migrations/
│   │   └── 2026_11_23_000001_create_o2c_tables.php  # All O2C tables
│   ├── seeders/
│   │   └── DatabaseSeeder.php             # Demo companies, users, products, orders
│   ├── order_to_cash_complete_schema.sql  # Raw SQL schema (reference)
│   └── order_to_cash_seed_data.sql        # Raw SQL seed data (reference)
├── resources/views/
│   ├── login.blade.php                    # Login page with demo credential table
│   ├── dashboard.blade.php                # Full single-page ERP dashboard
│   └── invoices/
│       └── print.blade.php                # Printable tax invoice
├── routes/
│   └── web.php
└── README.md
```

---

## Database Schema

Core tables created by `2026_11_23_000001_create_o2c_tables.php`:

| Table | Purpose |
|---|---|
| `companies` | Multi-tenant company records |
| `roles` / `user_roles` | RBAC |
| `users` | Staff accounts with company assignment |
| `products` | SKU, HSN, GST rate, base price, gold price |
| `price_lists` / `price_list_items` | Base and customer-specific pricing |
| `quantity_slabs` | Volume discount tiers |
| `promotions` | % discount and BUY-X-GET-Y rules |
| `customers` | Master with credit limit, state, price list |
| `warehouses` | Storage locations |
| `stock_summaries` | Current on-hand and reserved qty per product/warehouse |
| `fifo_cost_layers` | Purchase cost layers for FIFO valuation |
| `fifo_layer_consumptions` | Consumption audit trail |
| `stock_movements` | Append-only inventory ledger |
| `sales_orders` / `sales_order_items` | Orders with status machine |
| `order_stock_reservations` | Per-warehouse reservations |
| `shipments` / `shipment_items` | Dispatches with COGS |
| `invoice_sequences` | Gapless per-company per-year counter |
| `invoices` / `invoice_items` | Tax invoices with GST breakdown |
| `customer_returns` / `customer_return_items` | Returns with reverse FIFO |
| `credit_notes` | Auto-generated from returns |
| `customer_payments` / `payment_allocations` | Receipts with FIFO allocation |
| `customer_ledger_entries` | Running DR/CR balance |
| `audit_logs` | Immutable status change history |

---

## Installation

### Requirements
- PHP 8.2+
- MySQL 8+ (XAMPP recommended)
- Composer

### Steps

```bash
# 1. Clone / place in XAMPP htdocs
cd C:/xampp/htdocs
# project is at: C:/xampp/htdocs/order_to_cash

# 2. Install PHP dependencies
composer install

# 3. Copy environment file
cp .env.example .env

# 4. Generate application key
php artisan key:generate
```

**Configure `.env`:**
```env
APP_URL=http://localhost/order_to_cash/public

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=order_to_cash
DB_USERNAME=root
DB_PASSWORD=
```

```bash
# 5. Create the database in MySQL (via phpMyAdmin or CLI)
# CREATE DATABASE order_to_cash;

# 6. Run migrations
php artisan migrate

# 7. Seed demo data
php artisan db:seed

# 8. Add base_price and gold price columns (if not in migration)
# Run in phpMyAdmin:
# ALTER TABLE products
#   ADD COLUMN base_price DECIMAL(12,2) NOT NULL DEFAULT 0.00 AFTER gst_rate,
#   ADD COLUMN has_gold_price TINYINT(1) NOT NULL DEFAULT 0 AFTER base_price,
#   ADD COLUMN gold_price DECIMAL(12,2) NULL DEFAULT NULL AFTER has_gold_price;

# 9. Serve the application
php artisan serve
# → http://127.0.0.1:8000
```

> **XAMPP users:** Start Apache + MySQL in XAMPP Control Panel and open `http://localhost/order_to_cash/public`

---

## Demo Login Credentials

> All accounts share the password: **`password`**

### 🏢 Nova Gujarat Pvt Ltd

| Role | Email |
|---|---|
| Admin | `admin.gj@nova.test` |
| Sales Executive | `sales.gj@nova.test` |
| Sales Manager | `salesmgr.gj@nova.test` |
| Warehouse | `wh.gj@nova.test` |
| Accounts | `accounts.gj@nova.test` |

### 🏢 Nova Delhi Pvt Ltd

| Role | Email |
|---|---|
| Admin | `admin.dl@nova.test` |
| Sales Executive | `sales.dl@nova.test` |
| Warehouse | `wh.dl@nova.test` |

The login page includes a **click-to-fill** credentials table — clicking any row auto-fills the email and password into the form.

---

## Module Walkthrough

A typical end-to-end flow:

```
Login (Sales Executive)
  └─ Create Sales Order
       ├─ Credit check passes  → CONFIRMED → stock reserved
       └─ Credit limit breached → CREDIT_HOLD

Login (Sales Manager)
  └─ Release credit hold (mandatory comment)

Login (Warehouse)
  └─ Shipments → select confirmed order → auto-fills items & qty → Dispatch
       └─ FIFO layers consumed, delivery challan generated

Login (Accounts)
  └─ Shipments → Generate Invoice
       └─ Sequential invoice number, CGST/SGST or IGST applied
  └─ Invoices → Pay (Cash / GPay / NEFT …)
       └─ Payment allocated to oldest invoice first
       └─ Invoice status → PAID
  └─ Sales Returns → select invoice → select item → enter return qty
       └─ Reverse FIFO restores stock
       └─ Credit note auto-generated
```

---

## Role-Based Access Control

| Role | Key Permissions |
|---|---|
| **Admin** | Full access — all modules, Add/Edit/Delete masters |
| **Sales Manager** | Create/confirm/release orders, Add/Edit/Delete masters |
| **Sales Executive** | Create orders, view-only masters |
| **Warehouse** | Record inward, dispatch shipments |
| **Accounts** | Generate invoices, record payments, process returns |

Add New / Edit / Delete buttons on Customers, Products, and Warehouses are only visible to Admin and Sales Manager roles. The header role-switcher lets you switch between demo users without logging out.

---

## Pricing Engine

`PricingService::calculateLineItemPrice()` applies discounts in this order:

```
1. Base price          → from price_list_items (base list) or products.base_price
2. Customer price list → override if customer has an assigned list (e.g. GOLD)
3. Quantity slab       → percentage off for reaching volume thresholds
4. Percentage promo    → further % off if a valid PERCENT promotion exists
5. BUY-X-GET-Y         → free units added as separate zero-price line items
6. GST                 → applied on final taxable amount (CGST+SGST or IGST)
```

The sales order form previews this entire chain live in the browser before submission — the JS price map mirrors the backend calculation exactly, including slab triggers and promo badges.

---

## Inventory & FIFO Costing

- **Inward** creates a `FifoCostLayer` row (qty + unit cost).
- **Dispatch** consumes layers oldest-first via `FifoLayerConsumption`, recording COGS per shipment line.
- **Returns** restore stock at the average cost of the shipped goods (reverse FIFO).
- `StockSummary` maintains a live `on_hand_qty` / `reserved_qty` per product per warehouse.
- `StockMovement` is an append-only ledger — never updated, only inserted.

---

## GST Compliance

| Scenario | Tax Applied |
|---|---|
| Customer state = Company state | CGST 50% + SGST 50% of GST rate |
| Customer state ≠ Company state | IGST 100% of GST rate |

GST rates supported: 0%, 5%, 12%, 18%, 28%.  
Invoice numbers are gapless per company per financial year (e.g. `INV-NGJ-2026-27-0001`).  
Credit note numbers follow the same sequence pattern.
