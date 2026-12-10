<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\CustomerReturn;
use App\Models\CustomerReturnItem;
use App\Models\CreditNote;
use App\Models\StockSummary;
use App\Models\StockMovement;
use App\Models\FifoCostLayer;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ReturnService
{
    public function __construct(
        protected CustomerLedgerService $ledgerService
    ) {}

    /**
     * Process a customer return against an invoice.
     *
     * For each returned item:
     *   1. Validates return qty does not exceed shippable qty on the invoice item.
     *   2. Restores stock via a new FIFO cost layer (reverse FIFO: re-add at avg cost of original shipment).
     *   3. Increments stock_summaries on_hand_qty.
     *   4. Records a RETURN stock movement.
     *   5. Updates invoice_items.returned_qty.
     * Then:
     *   6. Creates CustomerReturn + CustomerReturnItems.
     *   7. Creates CreditNote with GST reversal.
     *   8. Updates invoice.credited_amount and outstanding_amount; re-evaluates status.
     *   9. Posts ledger entries: credit the customer for the credit note amount.
     *
     * @param Invoice $invoice
     * @param User $user
     * @param int $warehouseId
     * @param array $items  [['invoice_item_id' => int, 'return_qty' => float], ...]
     * @param string $returnDate
     * @param string|null $notes
     * @return CustomerReturn
     */
    public function processReturn(
        Invoice $invoice,
        User $user,
        int $warehouseId,
        array $items,
        string $returnDate,
        ?string $notes = null
    ): CustomerReturn {
        return DB::transaction(function () use ($invoice, $user, $warehouseId, $items, $returnDate, $notes) {
            $company = $invoice->company;

            if ($invoice->company_id !== $user->company_id) {
                throw new \DomainException("Cannot process returns for invoices belonging to another company.");
            }

            // Lock the invoice row
            $invoice = Invoice::where('id', $invoice->id)->lockForUpdate()->first();

            $warehouse = \App\Models\Warehouse::where('id', $warehouseId)
                ->where('company_id', $company->id)
                ->firstOrFail();

            $customer = $invoice->customer;

            // Determine inter-state flag for GST reversal
            $isInterState = trim(strtolower($customer->state)) !== trim(strtolower($company->state));

            // Build return number
            $returnCount = CustomerReturn::where('company_id', $company->id)->count() + 1;
            $fy = $this->getFinancialYear($returnDate);
            $returnNumber = sprintf('RET/%s/%s/%05d', $company->invoice_prefix, $fy, $returnCount);

            $customerReturn = CustomerReturn::create([
                'company_id'  => $company->id,
                'customer_id' => $customer->id,
                'invoice_id'  => $invoice->id,
                'warehouse_id' => $warehouseId,
                'return_number' => $returnNumber,
                'return_date'  => $returnDate,
                'status'       => 'PROCESSED',
                'notes'        => $notes,
                'created_by'   => $user->id,
            ]);

            $totalTaxable = 0.0;
            $totalCgst    = 0.0;
            $totalSgst    = 0.0;
            $totalIgst    = 0.0;
            $totalAmount  = 0.0;
            $totalRestoredCogs = 0.0;

            foreach ($items as $itemData) {
                $invoiceItem = InvoiceItem::where('id', $itemData['invoice_item_id'])
                    ->where('invoice_id', $invoice->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $returnQty = (float)$itemData['return_qty'];
                $alreadyReturned = (float)$invoiceItem->returned_qty;
                $invoicedQty = (float)$invoiceItem->qty;
                $maxReturnable = $invoicedQty - $alreadyReturned;

                if ($returnQty > $maxReturnable + 0.0001) {
                    throw new \DomainException(
                        "Cannot return {$returnQty} units of product #{$invoiceItem->product_id}. " .
                        "Max returnable: {$maxReturnable} (invoiced: {$invoicedQty}, already returned: {$alreadyReturned})."
                    );
                }

                $unitPrice   = (float)$invoiceItem->unit_price;
                $gstRate     = (float)$invoiceItem->gst_rate;
                $taxable     = round($returnQty * $unitPrice, 2);

                $cgst = $sgst = $igst = 0.0;
                if ($gstRate > 0 && $taxable > 0) {
                    if ($isInterState) {
                        $igst = round($taxable * ($gstRate / 100), 2, PHP_ROUND_HALF_UP);
                    } else {
                        $half = $gstRate / 2;
                        $cgst = round($taxable * ($half / 100), 2, PHP_ROUND_HALF_UP);
                        $sgst = round($taxable * ($half / 100), 2, PHP_ROUND_HALF_UP);
                    }
                }

                $lineTotal = round($taxable + $cgst + $sgst + $igst, 2);

                // Restore stock: use avg COGS per unit from the original invoice item
                $originalCogs = (float)$invoiceItem->cogs_amount;
                $originalQty  = (float)$invoiceItem->qty;
                $avgUnitCost  = $originalQty > 0 ? round($originalCogs / $originalQty, 4) : 0.0;
                $restoredCogs = round($returnQty * $avgUnitCost, 2);

                // 1. Create new FIFO cost layer for returned stock (re-enters at avg cost)
                FifoCostLayer::create([
                    'warehouse_id'   => $warehouseId,
                    'product_id'     => $invoiceItem->product_id,
                    'inward_date'    => $returnDate,
                    'initial_qty'    => $returnQty,
                    'remaining_qty'  => $returnQty,
                    'unit_cost'      => $avgUnitCost,
                    'reference_type' => 'customer_return',
                    'reference_id'   => $customerReturn->id,
                ]);

                // 2. Update stock summary
                $summary = StockSummary::where('warehouse_id', $warehouseId)
                    ->where('product_id', $invoiceItem->product_id)
                    ->lockForUpdate()
                    ->first();

                if ($summary) {
                    $summary->on_hand_qty = (float)$summary->on_hand_qty + $returnQty;
                    $summary->save();
                } else {
                    StockSummary::create([
                        'warehouse_id' => $warehouseId,
                        'product_id'   => $invoiceItem->product_id,
                        'on_hand_qty'  => $returnQty,
                        'reserved_qty' => 0.0,
                    ]);
                }

                // 3. Record RETURN stock movement
                StockMovement::create([
                    'warehouse_id'   => $warehouseId,
                    'product_id'     => $invoiceItem->product_id,
                    'movement_type'  => 'RETURN',
                    'qty'            => $returnQty,
                    'unit_cost'      => $avgUnitCost,
                    'reference_type' => 'customer_return',
                    'reference_id'   => $customerReturn->id,
                    'notes'          => "Return {$returnNumber} against Invoice {$invoice->invoice_number}",
                    'created_by'     => $user->id,
                    'created_at'     => now(),
                ]);

                // 4. Update invoice item returned qty
                $invoiceItem->returned_qty = $alreadyReturned + $returnQty;
                $invoiceItem->save();

                // 5. Create return item record
                CustomerReturnItem::create([
                    'customer_return_id' => $customerReturn->id,
                    'invoice_item_id'    => $invoiceItem->id,
                    'product_id'         => $invoiceItem->product_id,
                    'returned_qty'       => $returnQty,
                    'unit_price'         => $unitPrice,
                    'taxable_amount'     => $taxable,
                    'cgst_amount'        => $cgst,
                    'sgst_amount'        => $sgst,
                    'igst_amount'        => $igst,
                    'total_amount'       => $lineTotal,
                    'restored_cogs'      => $restoredCogs,
                ]);

                $totalTaxable      += $taxable;
                $totalCgst         += $cgst;
                $totalSgst         += $sgst;
                $totalIgst         += $igst;
                $totalAmount       += $lineTotal;
                $totalRestoredCogs += $restoredCogs;
            }

            $totalTaxable = round($totalTaxable, 2);
            $totalCgst    = round($totalCgst, 2);
            $totalSgst    = round($totalSgst, 2);
            $totalIgst    = round($totalIgst, 2);
            $totalAmount  = round($totalAmount, 2);

            // 6. Create Credit Note
            $cnCount  = CreditNote::where('company_id', $company->id)->count() + 1;
            $cnNumber = sprintf('CN/%s/%s/%05d', $company->invoice_prefix, $fy, $cnCount);

            $creditNote = CreditNote::create([
                'company_id'         => $company->id,
                'customer_id'        => $customer->id,
                'invoice_id'         => $invoice->id,
                'customer_return_id' => $customerReturn->id,
                'credit_note_number' => $cnNumber,
                'credit_note_date'   => $returnDate,
                'taxable_amount'     => $totalTaxable,
                'cgst_amount'        => $totalCgst,
                'sgst_amount'        => $totalSgst,
                'igst_amount'        => $totalIgst,
                'total_amount'       => $totalAmount,
                'reason'             => $notes ?? "Return against {$returnNumber}",
                'created_by'         => $user->id,
            ]);

            // 7. Update invoice credited_amount and outstanding_amount
            $invoice->credited_amount   = round((float)$invoice->credited_amount + $totalAmount, 2);
            $invoice->outstanding_amount = max(
                0.0,
                round((float)$invoice->total_amount - (float)$invoice->paid_amount - (float)$invoice->credited_amount, 2)
            );

            if ($invoice->outstanding_amount <= 0.0) {
                $invoice->status = 'PAID';
            } elseif ((float)$invoice->paid_amount > 0 || (float)$invoice->credited_amount > 0) {
                $invoice->status = 'PARTIAL';
            }
            $invoice->save();

            // 8. Customer ledger entry — credit note reduces the customer's balance
            $this->ledgerService->postEntry(
                $company->id,
                $customer->id,
                $returnDate,
                'CREDIT_NOTE',
                $creditNote->id,
                $cnNumber,
                0.0,
                $totalAmount,
                "Credit note {$cnNumber} for return {$returnNumber}"
            );

            AuditLog::log('customer_return', $customerReturn->id, null, 'PROCESSED',
                "Return {$returnNumber} processed. Credit Note {$cnNumber} issued for ₹{$totalAmount}.",
                $user->id);

            return $customerReturn->fresh(['items.product', 'creditNote', 'customer', 'invoice', 'warehouse']);
        });
    }

    private function getFinancialYear(string $date): string
    {
        $year  = (int)date('Y', strtotime($date));
        $month = (int)date('n', strtotime($date));
        if ($month >= 4) {
            return sprintf('%d-%02d', $year, ($year + 1) % 100);
        }
        return sprintf('%d-%02d', $year - 1, $year % 100);
    }
}
