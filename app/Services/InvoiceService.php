<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\InvoiceSequence;
use App\Models\Shipment;
use App\Models\User;
use App\Models\AuditLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Auth\Access\AuthorizationException;

class InvoiceService
{
    public function __construct(
        protected ShipmentService $shipmentService
    ) {}

    /**
     * Generate an Invoice from a dispatched Shipment.
     * Generates a gapless sequential invoice number per company per financial year.
     *
     * @param Shipment $shipment
     * @param User $accountsUser
     * @param string $invoiceDate
     * @return Invoice
     */
    public function generateInvoiceForShipment(
        Shipment $shipment,
        User $accountsUser,
        string $invoiceDate = '2026-11-23'
    ): Invoice {
        if ($shipment->company_id !== $accountsUser->company_id) {
            throw new AuthorizationException("Cannot invoice shipments belonging to another company.");
        }

        if (!$accountsUser->isAccounts() && !$accountsUser->isAdmin()) {
            throw new AuthorizationException("Only Accounts or Admin role can generate invoices.");
        }

        // Verify if invoice already exists for this shipment
        $existing = Invoice::where('shipment_id', $shipment->id)->first();
        if ($existing) {
            throw new \DomainException("Invoice {$existing->invoice_number} has already been generated for Shipment {$shipment->shipment_number}.");
        }

        return DB::transaction(function () use ($shipment, $accountsUser, $invoiceDate) {
            $company = $shipment->company;
            $customer = $shipment->salesOrder->customer;
            $fy = $this->shipmentService->getFinancialYear($invoiceDate);

            // 1. Gapless sequential number generation using atomic row lock
            $sequence = InvoiceSequence::firstOrCreate(
                ['company_id' => $company->id, 'financial_year' => $fy],
                ['last_number' => 0]
            );

            // Re-fetch with row lock for update
            $sequence = InvoiceSequence::where('id', $sequence->id)->lockForUpdate()->first();
            $sequence->last_number++;
            $sequence->save();

            $sequenceNo = $sequence->last_number;
            $invoiceNumber = sprintf('INV/%s/%s/%05d', $company->invoice_prefix, $fy, $sequenceNo);

            // Calculate Due Date based on Customer payment terms
            $termsDays = (int)$customer->payment_terms_days;
            $dueDate = date('Y-m-d', strtotime("{$invoiceDate} +{$termsDays} days"));

            $isInterState = trim(strtolower($customer->state)) !== trim(strtolower($company->state));

            $invoice = Invoice::create([
                'company_id' => $company->id,
                'customer_id' => $customer->id,
                'sales_order_id' => $shipment->sales_order_id,
                'shipment_id' => $shipment->id,
                'invoice_number' => $invoiceNumber,
                'financial_year' => $fy,
                'sequence_number' => $sequenceNo,
                'invoice_date' => $invoiceDate,
                'due_date' => $dueDate,
                'taxable_amount' => 0.00,
                'cgst_amount' => 0.00,
                'sgst_amount' => 0.00,
                'igst_amount' => 0.00,
                'total_amount' => 0.00,
                'paid_amount' => 0.00,
                'credited_amount' => 0.00,
                'outstanding_amount' => 0.00,
                'status' => 'UNPAID',
                'is_opening' => false,
                'created_by' => $accountsUser->id,
            ]);

            $totalTaxable = 0.0;
            $totalCgst = 0.0;
            $totalSgst = 0.0;
            $totalIgst = 0.0;
            $grandTotal = 0.0;

            // 2. Generate Invoice Items
            foreach ($shipment->items as $shipItem) {
                $orderItem = $shipItem->salesOrderItem;
                $qty = (float)$shipItem->shipped_qty;
                $unitPrice = (float)$orderItem->unit_price;

                $taxableAmount = round($qty * $unitPrice, 2);
                $gstRate = (float)$orderItem->gst_rate;

                $cgstAmount = 0.0;
                $sgstAmount = 0.0;
                $igstAmount = 0.0;

                if ($gstRate > 0 && $taxableAmount > 0) {
                    if ($isInterState) {
                        $igstAmount = round($taxableAmount * ($gstRate / 100), 2, PHP_ROUND_HALF_UP);
                    } else {
                        $halfRate = $gstRate / 2;
                        $cgstAmount = round($taxableAmount * ($halfRate / 100), 2, PHP_ROUND_HALF_UP);
                        $sgstAmount = round($taxableAmount * ($halfRate / 100), 2, PHP_ROUND_HALF_UP);
                    }
                }

                $lineTotal = round($taxableAmount + $cgstAmount + $sgstAmount + $igstAmount, 2);

                InvoiceItem::create([
                    'invoice_id' => $invoice->id,
                    'shipment_item_id' => $shipItem->id,
                    'product_id' => $shipItem->product_id,
                    'qty' => $qty,
                    'unit_price' => $unitPrice,
                    'taxable_amount' => $taxableAmount,
                    'gst_rate' => $gstRate,
                    'cgst_amount' => $cgstAmount,
                    'sgst_amount' => $sgstAmount,
                    'igst_amount' => $igstAmount,
                    'total_amount' => $lineTotal,
                    'cogs_amount' => (float)$shipItem->total_cogs,
                    'returned_qty' => 0.0000,
                ]);

                $totalTaxable += $taxableAmount;
                $totalCgst += $cgstAmount;
                $totalSgst += $sgstAmount;
                $totalIgst += $igstAmount;
                $grandTotal += $lineTotal;
            }

            $invoice->taxable_amount = round($totalTaxable, 2);
            $invoice->cgst_amount = round($totalCgst, 2);
            $invoice->sgst_amount = round($totalSgst, 2);
            $invoice->igst_amount = round($totalIgst, 2);
            $invoice->total_amount = round($grandTotal, 2);
            $invoice->outstanding_amount = round($grandTotal, 2);
            $invoice->save();

            AuditLog::log('invoice', $invoice->id, null, 'UNPAID', "Invoice {$invoiceNumber} generated for Shipment {$shipment->shipment_number}. Total: ₹{$invoice->total_amount}", $accountsUser->id);

            return $invoice->fresh(['items.product', 'customer', 'shipment', 'salesOrder']);
        });
    }

    /**
     * Calculate Gross Margin for an Invoice:
     * Revenue (Taxable Value) - COGS
     *
     * @param Invoice $invoice
     * @return array [ 'revenue' => float, 'cogs' => float, 'gross_margin' => float, 'margin_percentage' => float ]
     */
    public function calculateGrossMargin(Invoice $invoice): array
    {
        $revenue = (float)$invoice->taxable_amount;
        $cogs = (float)$invoice->items->sum('cogs_amount');
        $margin = round($revenue - $cogs, 2);
        $percent = $revenue > 0 ? round(($margin / $revenue) * 100, 2) : 0.0;

        return [
            'revenue' => $revenue,
            'cogs' => $cogs,
            'gross_margin' => $margin,
            'margin_percentage' => $percent,
        ];
    }
}
