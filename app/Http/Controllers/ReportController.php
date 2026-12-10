<?php

namespace App\Http\Controllers;

use App\Services\CustomerLedgerService;
use App\Services\ReportingService;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function __construct(
        protected CustomerLedgerService $customerLedgerService,
        protected ReportingService $reportingService
    ) {}

    /**
     * Customer Ledger - all entries for a customer.
     */
    public function customerLedger(Request $request, int $customerId)
    {
        $companyId = $request->user()->company_id;
        $entries = $this->customerLedgerService->getCustomerLedger($companyId, $customerId);

        return response()->json($entries);
    }

    /**
     * Ageing Report.
     */
    public function ageingReport(Request $request)
    {
        $companyId = $request->user()->company_id;
        $asOfDate = $request->query('as_of_date', date('Y-m-d'));

        $report = $this->customerLedgerService->getAgeingReport($companyId, $asOfDate);

        return response()->json($report);
    }

    /**
     * Stock Valuation Report.
     */
    public function stockValuation(Request $request)
    {
        $companyId = $request->user()->company_id;
        $report = $this->reportingService->getStockValuationReport($companyId);

        return response()->json($report);
    }

    /**
     * Gross Margin Report.
     */
    public function grossMargin(Request $request)
    {
        $companyId = $request->user()->company_id;
        $report = $this->reportingService->getGrossMarginReport($companyId);

        return response()->json($report);
    }

    /**
     * Backorder List.
     */
    public function backorders(Request $request)
    {
        $companyId = $request->user()->company_id;
        $report = $this->reportingService->getBackorderList($companyId);

        return response()->json($report);
    }
}
