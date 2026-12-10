<?php

namespace App\Services;

use App\Models\FifoCostLayer;
use App\Models\StockSummary;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\SalesOrderItem;
use App\Models\SalesOrder;
use App\Models\Warehouse;
use Illuminate\Support\Facades\DB;

class ReportingService
{
    /**
     * Stock Valuation Report — FIFO remaining layers per warehouse per product.
     *
     * Returns: for each (warehouse, product) pair, the total remaining qty and
     * weighted avg FIFO cost value.
     */
    public function getStockValuationReport(int $companyId): array
    {
        $rows = DB::table('fifo_cost_layers as f')
            ->join('warehouses as w', 'f.warehouse_id', '=', 'w.id')
            ->join('products as p', 'f.product_id', '=', 'p.id')
            ->where('w.company_id', $companyId)
            ->where('f.remaining_qty', '>', 0)
            ->select(
                'w.code as warehouse_code',
                'w.name as warehouse_name',
                'p.sku',
                'p.name as product_name',
                'p.unit',
                DB::raw('SUM(f.remaining_qty) as total_qty'),
                DB::raw('SUM(f.remaining_qty * f.unit_cost) as total_value')
            )
            ->groupBy('w.id', 'w.code', 'w.name', 'p.id', 'p.sku', 'p.name', 'p.unit')
            ->orderBy('w.code')
            ->orderBy('p.sku')
            ->get();

        $result = [];
        $grandTotalQty   = 0.0;
        $grandTotalValue = 0.0;

        foreach ($rows as $row) {
            $qty   = (float)$row->total_qty;
            $value = round((float)$row->total_value, 2);
            $avgCost = $qty > 0 ? round($value / $qty, 4) : 0.0;

            $result[] = [
                'warehouse_code' => $row->warehouse_code,
                'warehouse_name' => $row->warehouse_name,
                'sku'            => $row->sku,
                'product_name'   => $row->product_name,
                'unit'           => $row->unit,
                'total_qty'      => $qty,
                'avg_unit_cost'  => $avgCost,
                'total_value'    => $value,
            ];

            $grandTotalQty   += $qty;
            $grandTotalValue += $value;
        }

        return [
            'rows'        => $result,
            'grand_total_qty'   => round($grandTotalQty, 4),
            'grand_total_value' => round($grandTotalValue, 2),
        ];
    }

    /**
     * Gross Margin Report — per invoice, revenue vs COGS.
     */
    public function getGrossMarginReport(int $companyId): array
    {
        $invoices = Invoice::where('company_id', $companyId)
            ->where('is_opening', false)
            ->with(['customer', 'items'])
            ->orderBy('invoice_date', 'asc')
            ->get();

        $rows = [];
        $totalRevenue = 0.0;
        $totalCogs    = 0.0;

        foreach ($invoices as $inv) {
            $revenue  = (float)$inv->taxable_amount;
            $cogs     = (float)$inv->items->sum('cogs_amount');
            $margin   = round($revenue - $cogs, 2);
            $pct      = $revenue > 0 ? round(($margin / $revenue) * 100, 2) : 0.0;

            $rows[] = [
                'invoice_number'   => $inv->invoice_number,
                'invoice_date'     => $inv->invoice_date->format('Y-m-d'),
                'customer_code'    => $inv->customer->code,
                'customer_name'    => $inv->customer->name,
                'revenue'          => $revenue,
                'cogs'             => $cogs,
                'gross_margin'     => $margin,
                'margin_pct'       => $pct,
            ];

            $totalRevenue += $revenue;
            $totalCogs    += $cogs;
        }

        $totalMargin = round($totalRevenue - $totalCogs, 2);
        $totalPct    = $totalRevenue > 0 ? round(($totalMargin / $totalRevenue) * 100, 2) : 0.0;

        return [
            'rows'          => $rows,
            'total_revenue' => round($totalRevenue, 2),
            'total_cogs'    => round($totalCogs, 2),
            'total_margin'  => $totalMargin,
            'total_margin_pct' => $totalPct,
        ];
    }

    /**
     * Backorder List — all order items with backordered_qty > 0.
     */
    public function getBackorderList(int $companyId): array
    {
        $items = SalesOrderItem::where('backordered_qty', '>', 0)
            ->whereHas('salesOrder', function ($q) use ($companyId) {
                $q->where('company_id', $companyId)
                  ->whereIn('status', ['CONFIRMED', 'PARTIALLY_SHIPPED']);
            })
            ->with(['salesOrder.customer', 'product'])
            ->get();

        $rows = [];
        foreach ($items as $item) {
            $rows[] = [
                'order_number'    => $item->salesOrder->order_number,
                'order_date'      => $item->salesOrder->order_date,
                'customer_code'   => $item->salesOrder->customer->code,
                'customer_name'   => $item->salesOrder->customer->name,
                'sku'             => $item->product->sku,
                'product_name'    => $item->product->name,
                'ordered_qty'     => (float)$item->ordered_qty,
                'shipped_qty'     => (float)$item->shipped_qty,
                'backordered_qty' => (float)$item->backordered_qty,
            ];
        }

        return [
            'rows'  => $rows,
            'count' => count($rows),
        ];
    }
}
