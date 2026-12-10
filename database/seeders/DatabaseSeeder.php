<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Company;
use App\Models\Role;
use App\Models\User;
use App\Models\Warehouse;
use App\Models\Product;
use App\Models\PriceList;
use App\Models\PriceListItem;
use App\Models\QuantitySlab;
use App\Models\Promotion;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\FifoCostLayer;
use App\Models\StockMovement;
use App\Models\StockSummary;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Companies
        $gj = Company::updateOrCreate(['code' => 'NOVA-GJ'], [
            'name' => 'Nova Gujarat Pvt Ltd',
            'state' => 'Gujarat',
            'gstin' => '24AAACN1234N1Z8',
            'invoice_prefix' => 'NGJ',
        ]);

        $dl = Company::updateOrCreate(['code' => 'NOVA-DL'], [
            'name' => 'Nova Delhi Pvt Ltd',
            'state' => 'Delhi',
            'gstin' => '07AAACN1234N1Z2',
            'invoice_prefix' => 'NDL',
        ]);

        // 2. Roles
        $adminRole = Role::updateOrCreate(['slug' => 'admin'], ['name' => 'Admin']);
        $salesExecRole = Role::updateOrCreate(['slug' => 'sales_executive'], ['name' => 'Sales Executive']);
        $salesMgrRole = Role::updateOrCreate(['slug' => 'sales_manager'], ['name' => 'Sales Manager']);
        $warehouseRole = Role::updateOrCreate(['slug' => 'warehouse'], ['name' => 'Warehouse']);
        $accountsRole = Role::updateOrCreate(['slug' => 'accounts'], ['name' => 'Accounts']);

        // 3. Users (password for all: password)
        $password = Hash::make('password');

        $usersData = [
            ['email' => 'admin.gj@nova.test', 'name' => 'Admin Gujarat', 'company_id' => $gj->id, 'roles' => [$adminRole->id]],
            ['email' => 'sales.gj@nova.test', 'name' => 'Sales Exec 1 Gujarat', 'company_id' => $gj->id, 'roles' => [$salesExecRole->id]],
            ['email' => 'sales2.gj@nova.test', 'name' => 'Sales Exec 2 Gujarat', 'company_id' => $gj->id, 'roles' => [$salesExecRole->id]],
            ['email' => 'salesmgr.gj@nova.test', 'name' => 'Sales Manager Gujarat', 'company_id' => $gj->id, 'roles' => [$salesMgrRole->id]],
            ['email' => 'wh.gj@nova.test', 'name' => 'Warehouse Gujarat', 'company_id' => $gj->id, 'roles' => [$warehouseRole->id]],
            ['email' => 'accounts.gj@nova.test', 'name' => 'Accounts Gujarat', 'company_id' => $gj->id, 'roles' => [$accountsRole->id]],
            ['email' => 'admin.dl@nova.test', 'name' => 'Admin Delhi', 'company_id' => $dl->id, 'roles' => [$adminRole->id]],
            ['email' => 'sales.dl@nova.test', 'name' => 'Sales Exec Delhi', 'company_id' => $dl->id, 'roles' => [$salesExecRole->id]],
            ['email' => 'wh.dl@nova.test', 'name' => 'Warehouse Delhi', 'company_id' => $dl->id, 'roles' => [$warehouseRole->id]],
        ];

        foreach ($usersData as $u) {
            $user = User::updateOrCreate(['email' => $u['email']], [
                'name' => $u['name'],
                'company_id' => $u['company_id'],
                'password' => $password,
            ]);
            $user->roles()->sync($u['roles']);
        }

        // 4. Warehouses
        $whAmd = Warehouse::updateOrCreate(['code' => 'WH-AMD'], [
            'company_id' => $gj->id,
            'name' => 'Ahmedabad',
            'is_active' => true,
        ]);

        $whSrt = Warehouse::updateOrCreate(['code' => 'WH-SRT'], [
            'company_id' => $gj->id,
            'name' => 'Surat',
            'is_active' => true,
        ]);

        $whDel = Warehouse::updateOrCreate(['code' => 'WH-DEL'], [
            'company_id' => $dl->id,
            'name' => 'Delhi',
            'is_active' => true,
        ]);

        // 5. Products
        $p1 = Product::updateOrCreate(['sku' => 'P001'], ['name' => 'Instant Noodles Carton', 'hsn_code' => '1902', 'gst_rate' => 18.00, 'unit' => 'BOX']);
        $p2 = Product::updateOrCreate(['sku' => 'P002'], ['name' => 'Basmati Rice 5kg', 'hsn_code' => '1006', 'gst_rate' => 5.00, 'unit' => 'PCS']);
        $p3 = Product::updateOrCreate(['sku' => 'P003'], ['name' => 'Detergent Powder 1kg', 'hsn_code' => '3402', 'gst_rate' => 18.00, 'unit' => 'PCS']);
        $p4 = Product::updateOrCreate(['sku' => 'P004'], ['name' => 'Biscuits Family Pack', 'hsn_code' => '1905', 'gst_rate' => 18.00, 'unit' => 'PCS']);
        $p5 = Product::updateOrCreate(['sku' => 'P005'], ['name' => 'Mustard Oil 1L', 'hsn_code' => '1514', 'gst_rate' => 5.00, 'unit' => 'PCS']);

        // 6. Price Lists
        $baseList = PriceList::updateOrCreate(['code' => 'BASE'], ['name' => 'Base Price List', 'is_base' => true]);
        $goldList = PriceList::updateOrCreate(['code' => 'GOLD'], ['name' => 'Gold Customer Price List', 'is_base' => false]);

        PriceListItem::updateOrCreate(['price_list_id' => $baseList->id, 'product_id' => $p1->id], ['price' => 100.0000]);
        PriceListItem::updateOrCreate(['price_list_id' => $baseList->id, 'product_id' => $p2->id], ['price' => 450.0000]);
        PriceListItem::updateOrCreate(['price_list_id' => $baseList->id, 'product_id' => $p3->id], ['price' => 120.0000]);
        PriceListItem::updateOrCreate(['price_list_id' => $baseList->id, 'product_id' => $p4->id], ['price' => 60.0000]);
        PriceListItem::updateOrCreate(['price_list_id' => $baseList->id, 'product_id' => $p5->id], ['price' => 180.0000]);

        PriceListItem::updateOrCreate(['price_list_id' => $goldList->id, 'product_id' => $p1->id], ['price' => 92.0000]);
        PriceListItem::updateOrCreate(['price_list_id' => $goldList->id, 'product_id' => $p3->id], ['price' => 110.0000]);

        // 7. Quantity Slabs
        QuantitySlab::updateOrCreate(['product_id' => $p1->id, 'min_qty' => 50], ['discount_percentage' => 3.00]);
        QuantitySlab::updateOrCreate(['product_id' => $p1->id, 'min_qty' => 100], ['discount_percentage' => 5.00]);
        QuantitySlab::updateOrCreate(['product_id' => $p2->id, 'min_qty' => 20], ['discount_percentage' => 2.00]);

        // 8. Promotions
        Promotion::updateOrCreate(['code' => 'WINTER10'], [
            'type' => 'PERCENT', 'product_id' => $p2->id, 'discount_percentage' => 10.00,
            'valid_from' => '2026-11-01', 'valid_to' => '2027-03-31'
        ]);
        Promotion::updateOrCreate(['code' => 'MONSOON15'], [
            'type' => 'PERCENT', 'product_id' => $p2->id, 'discount_percentage' => 15.00,
            'valid_from' => '2026-07-01', 'valid_to' => '2026-08-31'
        ]);
        Promotion::updateOrCreate(['code' => 'B10G1'], [
            'type' => 'BUY_X_GET_Y', 'product_id' => $p3->id, 'buy_qty' => 10, 'get_free_qty' => 1,
            'valid_from' => '2026-11-01', 'valid_to' => '2027-03-31'
        ]);

        // 9. Customers
        $c1 = Customer::updateOrCreate(['company_id' => $gj->id, 'code' => 'C001'], [
            'name' => 'Patel Kirana Stores', 'state' => 'Gujarat', 'credit_limit' => 500000.00,
            'payment_terms_days' => 30, 'price_list_id' => $goldList->id, 'preferred_warehouse_id' => $whAmd->id
        ]);
        $c2 = Customer::updateOrCreate(['company_id' => $gj->id, 'code' => 'C002'], [
            'name' => 'Shah Supermart', 'state' => 'Gujarat', 'credit_limit' => 100000.00,
            'payment_terms_days' => 15, 'price_list_id' => null, 'preferred_warehouse_id' => $whSrt->id
        ]);
        $c3 = Customer::updateOrCreate(['company_id' => $gj->id, 'code' => 'C003'], [
            'name' => 'Mumbai Fresh Mart', 'state' => 'Maharashtra', 'credit_limit' => 300000.00,
            'payment_terms_days' => 30, 'price_list_id' => $goldList->id, 'preferred_warehouse_id' => $whSrt->id
        ]);
        $c4 = Customer::updateOrCreate(['company_id' => $dl->id, 'code' => 'C004'], [
            'name' => 'Delhi Daily Needs', 'state' => 'Delhi', 'credit_limit' => 200000.00,
            'payment_terms_days' => 30, 'price_list_id' => null, 'preferred_warehouse_id' => $whDel->id
        ]);

        // 10. Opening Invoices
        Invoice::updateOrCreate(['invoice_number' => 'OPEN-C001-1'], [
            'company_id' => $gj->id, 'customer_id' => $c1->id, 'invoice_date' => '2026-08-01',
            'due_date' => '2026-08-31', 'taxable_amount' => 45000.00, 'total_amount' => 45000.00,
            'outstanding_amount' => 45000.00, 'status' => 'UNPAID', 'is_opening' => true
        ]);
        Invoice::updateOrCreate(['invoice_number' => 'OPEN-C002-1'], [
            'company_id' => $gj->id, 'customer_id' => $c2->id, 'invoice_date' => '2026-11-01',
            'due_date' => '2026-11-16', 'taxable_amount' => 70000.00, 'total_amount' => 70000.00,
            'outstanding_amount' => 70000.00, 'status' => 'UNPAID', 'is_opening' => true
        ]);

        // 11. Opening FIFO Cost Layers
        $layers = [
            [$whAmd->id, $p1->id, '2026-10-01', 100, 50.0000],
            [$whAmd->id, $p1->id, '2026-10-15', 100, 55.0000],
            [$whAmd->id, $p2->id, '2026-10-01', 200, 380.0000],
            [$whAmd->id, $p3->id, '2026-10-01', 500, 80.0000],
            [$whSrt->id, $p1->id, '2026-10-10', 50, 52.0000],
            [$whSrt->id, $p3->id, '2026-10-05', 100, 82.0000],
            [$whSrt->id, $p5->id, '2026-10-05', 10, 150.0000],
            [$whDel->id, $p1->id, '2026-10-01', 300, 51.0000],
        ];

        FifoCostLayer::where('reference_type', 'opening_stock')->delete();
        StockMovement::where('reference_type', 'opening_stock')->delete();

        foreach ($layers as [$whId, $prodId, $date, $qty, $cost]) {
            FifoCostLayer::create([
                'warehouse_id' => $whId,
                'product_id' => $prodId,
                'inward_date' => $date,
                'initial_qty' => $qty,
                'remaining_qty' => $qty,
                'unit_cost' => $cost,
                'reference_type' => 'opening_stock',
            ]);

            StockMovement::create([
                'warehouse_id' => $whId,
                'product_id' => $prodId,
                'movement_type' => 'INWARD',
                'qty' => $qty,
                'unit_cost' => $cost,
                'reference_type' => 'opening_stock',
                'notes' => 'Opening stock',
                'created_at' => $date . ' 10:00:00',
            ]);
        }

        // 12. Summaries
        StockSummary::truncate();
        StockSummary::create(['warehouse_id' => $whAmd->id, 'product_id' => $p1->id, 'on_hand_qty' => 200, 'reserved_qty' => 0]);
        StockSummary::create(['warehouse_id' => $whAmd->id, 'product_id' => $p2->id, 'on_hand_qty' => 200, 'reserved_qty' => 0]);
        StockSummary::create(['warehouse_id' => $whAmd->id, 'product_id' => $p3->id, 'on_hand_qty' => 500, 'reserved_qty' => 0]);
        StockSummary::create(['warehouse_id' => $whSrt->id, 'product_id' => $p1->id, 'on_hand_qty' => 50, 'reserved_qty' => 0]);
        StockSummary::create(['warehouse_id' => $whSrt->id, 'product_id' => $p3->id, 'on_hand_qty' => 100, 'reserved_qty' => 0]);
        StockSummary::create(['warehouse_id' => $whSrt->id, 'product_id' => $p5->id, 'on_hand_qty' => 10, 'reserved_qty' => 0]);
        StockSummary::create(['warehouse_id' => $whDel->id, 'product_id' => $p1->id, 'on_hand_qty' => 300, 'reserved_qty' => 0]);
    }
}
