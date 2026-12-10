<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Roles & User Roles
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name', 50)->unique();
            $table->string('slug', 50)->unique();
            $table->timestamps();
        });

        Schema::create('user_roles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('role_id')->constrained('roles')->cascadeOnDelete();
            $table->timestamp('created_at')->nullable();
            $table->unique(['user_id', 'role_id']);
        });

        // 2. Warehouses & Products
        Schema::create('warehouses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies');
            $table->string('code', 20)->unique();
            $table->string('name', 100);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('sku', 50)->unique();
            $table->string('name', 255);
            $table->string('hsn_code', 20);
            $table->decimal('gst_rate', 5, 2)->default(0.00);
            $table->string('unit', 20)->default('PCS');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 3. Pricing & Promotions
        Schema::create('price_lists', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique();
            $table->string('name', 100);
            $table->boolean('is_base')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('price_list_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('price_list_id')->constrained('price_lists')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->decimal('price', 15, 4);
            $table->timestamps();
            $table->unique(['price_list_id', 'product_id']);
        });

        Schema::create('quantity_slabs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->unsignedInteger('min_qty');
            $table->decimal('discount_percentage', 5, 2);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->index(['product_id', 'min_qty', 'is_active']);
        });

        Schema::create('promotions', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique();
            $table->string('type', 20); // 'PERCENT', 'BUY_X_GET_Y'
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->decimal('discount_percentage', 5, 2)->nullable();
            $table->unsignedInteger('buy_qty')->nullable();
            $table->unsignedInteger('get_free_qty')->nullable();
            $table->date('valid_from');
            $table->date('valid_to');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->index(['product_id', 'valid_from', 'valid_to', 'is_active']);
        });

        // 4. Customers
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies');
            $table->string('code', 50);
            $table->string('name', 150);
            $table->string('gstin', 20)->nullable();
            $table->string('state', 100);
            $table->decimal('credit_limit', 15, 2)->default(0.00);
            $table->unsignedInteger('payment_terms_days')->default(30);
            $table->foreignId('price_list_id')->nullable()->constrained('price_lists')->nullOnDelete();
            $table->foreignId('preferred_warehouse_id')->nullable()->constrained('warehouses')->nullOnDelete();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->unique(['company_id', 'code']);
        });

        // 5. Stock Ledger & Summaries & FIFO Layers
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('warehouse_id')->constrained('warehouses');
            $table->foreignId('product_id')->constrained('products');
            $table->string('movement_type', 20); // INWARD, RESERVE, UNRESERVE, SHIP, RETURN, ADJUST
            $table->decimal('qty', 12, 4);
            $table->decimal('unit_cost', 15, 4)->nullable();
            $table->string('reference_type', 50)->nullable();
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('created_at')->useCurrent();
            $table->index(['warehouse_id', 'product_id', 'movement_type']);
        });

        Schema::create('stock_summaries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('warehouse_id')->constrained('warehouses');
            $table->foreignId('product_id')->constrained('products');
            $table->decimal('on_hand_qty', 12, 4)->default(0.0000);
            $table->decimal('reserved_qty', 12, 4)->default(0.0000);
            $table->timestamps();
            $table->unique(['warehouse_id', 'product_id']);
        });

        Schema::create('fifo_cost_layers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('warehouse_id')->constrained('warehouses');
            $table->foreignId('product_id')->constrained('products');
            $table->date('inward_date');
            $table->decimal('initial_qty', 12, 4);
            $table->decimal('remaining_qty', 12, 4);
            $table->decimal('unit_cost', 15, 4);
            $table->string('reference_type', 50)->nullable();
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->timestamps();
            $table->index(['warehouse_id', 'product_id', 'remaining_qty', 'inward_date'], 'idx_fifo_avail');
        });

        // 6. Sales Orders & Items & Reservations
        Schema::create('sales_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies');
            $table->foreignId('customer_id')->constrained('customers');
            $table->string('order_number', 50)->unique();
            $table->date('order_date');
            $table->string('status', 30)->default('DRAFT');
            $table->decimal('subtotal_amount', 15, 2)->default(0.00);
            $table->decimal('tax_amount', 15, 2)->default(0.00);
            $table->decimal('total_amount', 15, 2)->default(0.00);
            $table->string('hold_reason', 255)->nullable();
            $table->dateTime('held_at')->nullable();
            $table->foreignId('released_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('release_comment')->nullable();
            $table->dateTime('released_at')->nullable();
            $table->foreignId('rejected_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('reject_reason')->nullable();
            $table->dateTime('rejected_at')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
            $table->index(['company_id', 'status']);
            $table->index(['customer_id', 'status']);
        });

        Schema::create('sales_order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sales_order_id')->constrained('sales_orders')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products');
            $table->decimal('ordered_qty', 12, 4);
            $table->decimal('reserved_qty', 12, 4)->default(0.0000);
            $table->decimal('shipped_qty', 12, 4)->default(0.0000);
            $table->decimal('backordered_qty', 12, 4)->default(0.0000);
            $table->boolean('is_free_item')->default(false);
            $table->string('promo_code', 50)->nullable();
            $table->decimal('base_price', 15, 4)->default(0.0000);
            $table->decimal('slab_discount_percent', 5, 2)->default(0.00);
            $table->decimal('promo_discount_percent', 5, 2)->default(0.00);
            $table->decimal('unit_price', 15, 4)->default(0.0000);
            $table->decimal('taxable_amount', 15, 2)->default(0.00);
            $table->decimal('gst_rate', 5, 2)->default(0.00);
            $table->decimal('cgst_amount', 15, 2)->default(0.00);
            $table->decimal('sgst_amount', 15, 2)->default(0.00);
            $table->decimal('igst_amount', 15, 2)->default(0.00);
            $table->decimal('total_amount', 15, 2)->default(0.00);
            $table->timestamps();
        });

        Schema::create('order_stock_reservations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sales_order_id')->constrained('sales_orders')->cascadeOnDelete();
            $table->foreignId('sales_order_item_id')->constrained('sales_order_items')->cascadeOnDelete();
            $table->foreignId('warehouse_id')->constrained('warehouses');
            $table->decimal('reserved_qty', 12, 4);
            $table->decimal('shipped_qty', 12, 4)->default(0.0000);
            $table->string('status', 30)->default('RESERVED');
            $table->timestamps();
        });

        // 7. Shipments & Invoices
        Schema::create('shipments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies');
            $table->foreignId('sales_order_id')->constrained('sales_orders');
            $table->foreignId('warehouse_id')->constrained('warehouses');
            $table->string('shipment_number', 50)->unique();
            $table->string('delivery_challan_number', 50)->unique();
            $table->date('shipment_date');
            $table->string('status', 30)->default('DISPATCHED');
            $table->decimal('total_cogs', 15, 2)->default(0.00);
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
        });

        Schema::create('shipment_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shipment_id')->constrained('shipments')->cascadeOnDelete();
            $table->foreignId('sales_order_item_id')->constrained('sales_order_items');
            $table->foreignId('product_id')->constrained('products');
            $table->decimal('shipped_qty', 12, 4);
            $table->decimal('total_cogs', 15, 2)->default(0.00);
            $table->decimal('returned_qty', 12, 4)->default(0.0000);
            $table->timestamps();
        });

        Schema::create('fifo_layer_consumptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shipment_item_id')->constrained('shipment_items')->cascadeOnDelete();
            $table->foreignId('fifo_cost_layer_id')->constrained('fifo_cost_layers');
            $table->decimal('qty', 12, 4);
            $table->decimal('unit_cost', 15, 4);
            $table->decimal('total_cost', 15, 2);
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('invoice_sequences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies');
            $table->string('financial_year', 20);
            $table->unsignedInteger('last_number')->default(0);
            $table->timestamps();
            $table->unique(['company_id', 'financial_year']);
        });

        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies');
            $table->foreignId('customer_id')->constrained('customers');
            $table->foreignId('sales_order_id')->nullable()->constrained('sales_orders')->nullOnDelete();
            $table->foreignId('shipment_id')->nullable()->constrained('shipments')->nullOnDelete();
            $table->string('invoice_number', 50)->unique();
            $table->string('financial_year', 20)->nullable();
            $table->unsignedInteger('sequence_number')->nullable();
            $table->date('invoice_date');
            $table->date('due_date');
            $table->decimal('taxable_amount', 15, 2)->default(0.00);
            $table->decimal('cgst_amount', 15, 2)->default(0.00);
            $table->decimal('sgst_amount', 15, 2)->default(0.00);
            $table->decimal('igst_amount', 15, 2)->default(0.00);
            $table->decimal('total_amount', 15, 2)->default(0.00);
            $table->decimal('paid_amount', 15, 2)->default(0.00);
            $table->decimal('credited_amount', 15, 2)->default(0.00);
            $table->decimal('outstanding_amount', 15, 2)->default(0.00);
            $table->string('status', 30)->default('UNPAID');
            $table->boolean('is_opening')->default(false);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['customer_id', 'status']);
            $table->index(['due_date']);
        });

        Schema::create('invoice_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained('invoices')->cascadeOnDelete();
            $table->foreignId('shipment_item_id')->nullable()->constrained('shipment_items')->nullOnDelete();
            $table->foreignId('product_id')->constrained('products');
            $table->decimal('qty', 12, 4);
            $table->decimal('unit_price', 15, 4);
            $table->decimal('taxable_amount', 15, 2);
            $table->decimal('gst_rate', 5, 2);
            $table->decimal('cgst_amount', 15, 2)->default(0.00);
            $table->decimal('sgst_amount', 15, 2)->default(0.00);
            $table->decimal('igst_amount', 15, 2)->default(0.00);
            $table->decimal('total_amount', 15, 2);
            $table->decimal('cogs_amount', 15, 2)->default(0.00);
            $table->decimal('returned_qty', 12, 4)->default(0.0000);
            $table->timestamps();
        });

        // 8. Returns, Credit Notes, Payments, Customer Ledger & Audit
        Schema::create('customer_returns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies');
            $table->foreignId('customer_id')->constrained('customers');
            $table->foreignId('invoice_id')->constrained('invoices');
            $table->foreignId('warehouse_id')->constrained('warehouses');
            $table->string('return_number', 50)->unique();
            $table->date('return_date');
            $table->string('status', 30)->default('PROCESSED');
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
        });

        Schema::create('customer_return_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_return_id')->constrained('customer_returns')->cascadeOnDelete();
            $table->foreignId('invoice_item_id')->constrained('invoice_items');
            $table->foreignId('product_id')->constrained('products');
            $table->decimal('returned_qty', 12, 4);
            $table->decimal('unit_price', 15, 4);
            $table->decimal('taxable_amount', 15, 2);
            $table->decimal('cgst_amount', 15, 2)->default(0.00);
            $table->decimal('sgst_amount', 15, 2)->default(0.00);
            $table->decimal('igst_amount', 15, 2)->default(0.00);
            $table->decimal('total_amount', 15, 2);
            $table->decimal('restored_cogs', 15, 2)->default(0.00);
            $table->timestamps();
        });

        Schema::create('credit_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies');
            $table->foreignId('customer_id')->constrained('customers');
            $table->foreignId('invoice_id')->constrained('invoices');
            $table->foreignId('customer_return_id')->nullable()->constrained('customer_returns')->nullOnDelete();
            $table->string('credit_note_number', 50)->unique();
            $table->date('credit_note_date');
            $table->decimal('taxable_amount', 15, 2)->default(0.00);
            $table->decimal('cgst_amount', 15, 2)->default(0.00);
            $table->decimal('sgst_amount', 15, 2)->default(0.00);
            $table->decimal('igst_amount', 15, 2)->default(0.00);
            $table->decimal('total_amount', 15, 2)->default(0.00);
            $table->text('reason')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
        });

        Schema::create('customer_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies');
            $table->foreignId('customer_id')->constrained('customers');
            $table->string('payment_number', 50)->unique();
            $table->date('payment_date');
            $table->string('payment_mode', 50);
            $table->string('reference_number', 100)->nullable();
            $table->decimal('total_amount', 15, 2);
            $table->decimal('allocated_amount', 15, 2)->default(0.00);
            $table->decimal('unallocated_amount', 15, 2)->default(0.00);
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
            $table->index(['customer_id']);
        });

        Schema::create('payment_allocations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_payment_id')->constrained('customer_payments')->cascadeOnDelete();
            $table->foreignId('invoice_id')->constrained('invoices');
            $table->decimal('allocated_amount', 15, 2);
            $table->date('allocation_date');
            $table->timestamps();
        });

        Schema::create('customer_ledger_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies');
            $table->foreignId('customer_id')->constrained('customers');
            $table->date('entry_date');
            $table->string('transaction_type', 30);
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->string('reference_number', 50);
            $table->decimal('debit_amount', 15, 2)->default(0.00);
            $table->decimal('credit_amount', 15, 2)->default(0.00);
            $table->decimal('running_balance', 15, 2)->default(0.00);
            $table->text('notes')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->index(['customer_id', 'entry_date']);
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->string('auditable_type', 50);
            $table->unsignedBigInteger('auditable_id');
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('from_status', 50)->nullable();
            $table->string('to_status', 50);
            $table->text('comment')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->index(['auditable_type', 'auditable_id']);
        });

        Schema::create('webhook_configs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies');
            $table->string('url', 255);
            $table->string('secret', 255);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('webhook_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies');
            $table->string('event_id', 100)->unique();
            $table->string('event_type', 50);
            $table->json('payload');
            $table->unsignedInteger('attempt')->default(1);
            $table->integer('status_code')->nullable();
            $table->text('response_body')->nullable();
            $table->string('status', 30)->default('PENDING');
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('webhook_logs');
        Schema::dropIfExists('webhook_configs');
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('customer_ledger_entries');
        Schema::dropIfExists('payment_allocations');
        Schema::dropIfExists('customer_payments');
        Schema::dropIfExists('credit_notes');
        Schema::dropIfExists('customer_return_items');
        Schema::dropIfExists('customer_returns');
        Schema::dropIfExists('invoice_items');
        Schema::dropIfExists('invoices');
        Schema::dropIfExists('invoice_sequences');
        Schema::dropIfExists('fifo_layer_consumptions');
        Schema::dropIfExists('shipment_items');
        Schema::dropIfExists('shipments');
        Schema::dropIfExists('order_stock_reservations');
        Schema::dropIfExists('sales_order_items');
        Schema::dropIfExists('sales_orders');
        Schema::dropIfExists('fifo_cost_layers');
        Schema::dropIfExists('stock_summaries');
        Schema::dropIfExists('stock_movements');
        Schema::dropIfExists('customers');
        Schema::dropIfExists('promotions');
        Schema::dropIfExists('quantity_slabs');
        Schema::dropIfExists('price_list_items');
        Schema::dropIfExists('price_lists');
        Schema::dropIfExists('products');
        Schema::dropIfExists('warehouses');
        Schema::dropIfExists('user_roles');
        Schema::dropIfExists('roles');
    }
};
