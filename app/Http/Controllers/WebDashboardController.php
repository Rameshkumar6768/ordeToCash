<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Company;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Warehouse;
use App\Models\PriceList;
use App\Models\QuantitySlab;
use App\Models\Promotion;
use App\Models\SalesOrder;
use App\Models\StockSummary;
use App\Models\StockMovement;
use App\Models\FifoCostLayer;
use App\Models\AuditLog;
use App\Models\Invoice;
use App\Models\Shipment;
use App\Models\ShipmentItem;
use App\Models\CustomerReturn;
use App\Models\CreditNote;
use App\Models\CustomerPayment;
use App\Models\CustomerLedgerEntry;
use App\Services\SalesOrderService;
use App\Services\InventoryService;
use App\Services\CreditControlService;
use App\Services\ShipmentService;
use App\Services\InvoiceService;
use App\Services\ReturnService;
use App\Services\PaymentService;
use App\Services\CustomerLedgerService;
use App\Services\ReportingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WebDashboardController extends Controller
{
    public function __construct(
        protected SalesOrderService $salesOrderService,
        protected InventoryService $inventoryService,
        protected CreditControlService $creditControlService,
        protected ShipmentService $shipmentService,
        protected InvoiceService $invoiceService,
        protected ReturnService $returnService,
        protected PaymentService $paymentService,
        protected CustomerLedgerService $ledgerService,
        protected ReportingService $reportingService
    ) {}

    /**
     * Main O2C Web Dashboard with full Sidebar Navigation.
     */
    public function index(Request $request)
    {
        try {
            $user = Auth::user();
            $company = $user ? $user->company : null;
            $companyId = $company ? $company->id : 0;

            // Active Tab (defaults to 'dashboard')
            $activeTab = $request->query('tab', 'dashboard');

            // 1. Masters
            $customers = Customer::where('company_id', $companyId)->where('is_active', true)->with(['priceList', 'preferredWarehouse'])->get();
            $warehouses = Warehouse::where('company_id', $companyId)->where('is_active', true)->get();
            $products = Product::where('is_active', true)->with('quantitySlabs')->get();
            $priceLists = PriceList::with('items.product')->get();
            $quantitySlabs = QuantitySlab::with('product')->get();
            $promotions = Promotion::with('product')->get();

            // 2. Sales Orders, Shipments & Invoices
            $orders = SalesOrder::where('company_id', $companyId)
                ->with(['customer', 'items.product', 'reservations.warehouse', 'creator', 'releaser'])
                ->orderBy('id', 'desc')
                ->take(50)
                ->get();

            $shipments = Shipment::where('company_id', $companyId)
                ->with(['salesOrder.customer', 'warehouse', 'items.product', 'creator'])
                ->orderBy('id', 'desc')
                ->get();

            $invoices = Invoice::where('company_id', $companyId)
                ->with(['customer', 'shipment', 'items.product'])
                ->orderBy('id', 'desc')
                ->get();

            // 3. Inventory & FIFO
            $stockSummaries = StockSummary::whereHas('warehouse', function ($q) use ($companyId) {
                    $q->where('company_id', $companyId);
                })
                ->with(['warehouse', 'product'])
                ->get();

            $stockMovements = StockMovement::whereHas('warehouse', function ($q) use ($companyId) {
                    $q->where('company_id', $companyId);
                })
                ->with(['warehouse', 'product', 'user'])
                ->orderBy('id', 'desc')
                ->take(50)
                ->get();

            $fifoCostLayers = FifoCostLayer::whereHas('warehouse', function ($q) use ($companyId) {
                    $q->where('company_id', $companyId);
                })
                ->with(['warehouse', 'product'])
                ->orderBy('id', 'desc')
                ->take(50)
                ->get();

            // 4. Audit Logs
            $auditLogs = AuditLog::with('user')->orderBy('id', 'desc')->take(50)->get();

            // Next customer code for Add modal (e.g. C005)
            $lastCustomer = \App\Models\Customer::where('company_id', $companyId)
                ->orderByDesc('id')->first();
            $nextCustomerCode = 'C001';
            if ($lastCustomer && preg_match('/^C(\d+)$/', $lastCustomer->code, $m)) {
                $nextCustomerCode = 'C' . str_pad((int)$m[1] + 1, 3, '0', STR_PAD_LEFT);
            }

            // 5. Stage 3: Returns, Credit Notes, Payments, Ledger
            $customerReturns = CustomerReturn::where('company_id', $companyId)
                ->with(['customer', 'invoice', 'warehouse', 'items.product', 'creditNote'])
                ->orderBy('id', 'desc')
                ->get();

            $creditNotes = CreditNote::where('company_id', $companyId)
                ->with(['customer', 'invoice', 'customerReturn'])
                ->orderBy('id', 'desc')
                ->get();

            $payments = CustomerPayment::where('company_id', $companyId)
                ->with(['customer', 'allocations.invoice'])
                ->orderBy('id', 'desc')
                ->get();

            $ledgerEntries = CustomerLedgerEntry::where('company_id', $companyId)
                ->with('customer')
                ->orderBy('customer_id')
                ->orderBy('entry_date', 'asc')
                ->orderBy('id', 'asc')
                ->get();

            // Reports data
            $stockValuationReport = $this->reportingService->getStockValuationReport($companyId);
            $grossMarginReport    = $this->reportingService->getGrossMarginReport($companyId);
            $backorderReport      = $this->reportingService->getBackorderList($companyId);
            $ageingReport         = $this->ledgerService->getAgeingReport($companyId, '2026-11-23');

            // All demo users for role switcher
            $allDemoUsers = User::with(['company', 'roles'])->get();

            // Role slugs for the current user (used for permission-gating in the view)
            $userRoleSlugs = $user ? $user->roles->pluck('slug')->toArray() : [];

        } catch (\Throwable $e) {
            $user = null; $company = null; $activeTab = 'dashboard';
            $customers = collect(); $warehouses = collect(); $products = collect();
            $priceLists = collect(); $quantitySlabs = collect(); $promotions = collect();
            $orders = collect(); $shipments = collect(); $invoices = collect();
            $stockSummaries = collect(); $stockMovements = collect(); $fifoCostLayers = collect();
            $auditLogs = collect(); $allDemoUsers = collect();
            $userRoleSlugs = [];
            $customerReturns = collect(); $creditNotes = collect();
            $payments = collect(); $ledgerEntries = collect();
            $nextCustomerCode = 'C001';
            $stockValuationReport = ['rows' => [], 'grand_total_qty' => 0, 'grand_total_value' => 0];
            $grossMarginReport = ['rows' => [], 'total_revenue' => 0, 'total_cogs' => 0, 'total_margin' => 0, 'total_margin_pct' => 0];
            $backorderReport = ['rows' => [], 'count' => 0];
            $ageingReport = ['as_of_date' => '2026-11-23', 'rows' => [], 'totals' => []];
        }

        return view('dashboard', compact(
            'user',
            'company',
            'activeTab',
            'customers',
            'warehouses',
            'products',
            'priceLists',
            'quantitySlabs',
            'promotions',
            'orders',
            'shipments',
            'invoices',
            'stockSummaries',
            'stockMovements',
            'fifoCostLayers',
            'auditLogs',
            'allDemoUsers',
            'customerReturns',
            'creditNotes',
            'payments',
            'ledgerEntries',
            'stockValuationReport',
            'grossMarginReport',
            'backorderReport',
            'ageingReport',
            'nextCustomerCode',
            'userRoleSlugs'
        ));
    }

    /**
     * Show login page.
     */
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('login');
    }

    /**
     * Handle login form submission.
     */
    public function login(\Illuminate\Http\Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors([
            'email' => 'Invalid email or password.',
        ])->withInput($request->only('email'));
    }

    /**
     * Logout.
     */
    public function logout(\Illuminate\Http\Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'Logged out successfully.');
    }
    public function switchUser(Request $request)
    {
        $request->validate(['email' => 'required|email|exists:users,email']);
        $user = User::where('email', $request->email)->firstOrFail();
        Auth::login($user);

        return redirect()->route('dashboard', ['tab' => $request->query('tab', 'dashboard')])
            ->with('success', "Switched user to {$user->name} ({$user->company->name}).");
    }

    /**
     * Logout.
     */
    /**
     * Create Order from web form.
     */
    public function createOrder(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'order_date' => 'required|date',
            'product_id' => 'required|exists:products,id',
            'qty' => 'required|numeric|min:1',
            'confirm_now' => 'nullable|boolean',
        ]);

        try {
            $order = $this->salesOrderService->createOrder($user, [
                'customer_id' => $validated['customer_id'],
                'order_date' => $validated['order_date'],
                'confirm' => !empty($validated['confirm_now']),
                'items' => [
                    [
                        'product_id' => $validated['product_id'],
                        'ordered_qty' => (float)$validated['qty'],
                    ]
                ]
            ]);

            $msg = $order->status === 'CREDIT_HOLD'
                ? "Order {$order->order_number} created on CREDIT_HOLD: {$order->hold_reason}"
                : "Order {$order->order_number} created with status {$order->status}.";

            return redirect()->route('dashboard', ['tab' => 'sales-orders'])->with('success', $msg);
        } catch (\Exception $e) {
            return redirect()->route('dashboard', ['tab' => 'sales-orders'])->with('error', $e->getMessage());
        }
    }

    /**
     * Release Credit Hold.
     */
    public function releaseHold(Request $request, int $id)
    {
        $user = Auth::user();
        $order = SalesOrder::findOrFail($id);

        $validated = $request->validate([
            'comment' => 'required|string|min:3',
        ]);

        try {
            $this->salesOrderService->releaseHeldOrder($order, $user, $validated['comment']);
            return redirect()->route('dashboard', ['tab' => 'sales-orders'])->with('success', "Order {$order->order_number} released and stock reserved!");
        } catch (\Exception $e) {
            return redirect()->route('dashboard', ['tab' => 'sales-orders'])->with('error', $e->getMessage());
        }
    }

    /**
     * Cancel an order.
     */
    public function cancelOrder(Request $request, int $id)
    {
        $user = Auth::user();
        $order = SalesOrder::findOrFail($id);

        $validated = $request->validate([
            'reason' => 'required|string|min:3',
        ]);

        try {
            $this->salesOrderService->cancelOrder($order, $user, $validated['reason']);
            return redirect()->route('dashboard', ['tab' => 'sales-orders'])->with('success', "Order {$order->order_number} cancelled and reservations released.");
        } catch (\Exception $e) {
            return redirect()->route('dashboard', ['tab' => 'sales-orders'])->with('error', $e->getMessage());
        }
    }

    /**
     * Record Inward Stock.
     */
    public function recordInward(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'warehouse_id' => 'required|exists:warehouses,id',
            'product_id' => 'required|exists:products,id',
            'qty' => 'required|numeric|min:0.01',
            'unit_cost' => 'required|numeric|min:0',
            'inward_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        try {
            $warehouse = Warehouse::findOrFail($validated['warehouse_id']);
            $product = Product::findOrFail($validated['product_id']);

            $this->inventoryService->recordInward(
                $warehouse,
                $product,
                (float)$validated['qty'],
                (float)$validated['unit_cost'],
                $validated['inward_date'],
                $user,
                $validated['notes'] ?? 'Web inward'
            );

            return redirect()->route('dashboard', ['tab' => 'stock-overview'])->with('success', "Inward of {$validated['qty']} units recorded. Any backorders auto-allocated!");
        } catch (\Exception $e) {
            return redirect()->route('dashboard', ['tab' => 'stock-overview'])->with('error', $e->getMessage());
        }
    }

    /**
     * Dispatch Shipment (Warehouse role).
     */
    public function createShipment(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'sales_order_id' => 'required|exists:sales_orders,id',
            'warehouse_id' => 'required|exists:warehouses,id',
            'sales_order_item_id' => 'required|exists:sales_order_items,id',
            'ship_qty' => 'required|numeric|min:0.0001',
            'shipment_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        try {
            $order = SalesOrder::findOrFail($validated['sales_order_id']);
            $warehouse = Warehouse::findOrFail($validated['warehouse_id']);

            $shipment = $this->shipmentService->createShipment(
                $order,
                $warehouse,
                $user,
                [
                    [
                        'sales_order_item_id' => $validated['sales_order_item_id'],
                        'ship_qty' => (float)$validated['ship_qty'],
                    ]
                ],
                $validated['shipment_date'] ?? '2026-11-23',
                $validated['notes'] ?? null
            );

            return redirect()->route('dashboard', ['tab' => 'shipments'])
                ->with('success', "Shipment {$shipment->shipment_number} dispatched (DC: {$shipment->delivery_challan_number}). Total COGS: ₹" . number_format($shipment->total_cogs, 2));
        } catch (\Exception $e) {
            return redirect()->route('dashboard', ['tab' => 'shipments'])->with('error', $e->getMessage());
        }
    }

    /**
     * Generate Invoice for a Shipment (Accounts role).
     */
    public function generateInvoice(Request $request, int $shipmentId)
    {
        $user = Auth::user();

        try {
            $shipment = Shipment::findOrFail($shipmentId);
            $invoice = $this->invoiceService->generateInvoiceForShipment($shipment, $user, '2026-11-23');

            return redirect()->route('dashboard', ['tab' => 'invoices'])
                ->with('success', "Invoice {$invoice->invoice_number} generated successfully! Total: ₹" . number_format($invoice->total_amount, 2));
        } catch (\Exception $e) {
            return redirect()->route('dashboard', ['tab' => 'invoices'])->with('error', $e->getMessage());
        }
    }

    /**
     * Process a Customer Return & auto-generate Credit Note (Stage 3).
     */
    public function processReturn(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'invoice_id'      => 'required|exists:invoices,id',
            'warehouse_id'    => 'required|exists:warehouses,id',
            'return_date'     => 'required|date',
            'invoice_item_id' => 'required|exists:invoice_items,id',
            'return_qty'      => 'required|numeric|min:0.0001',
            'notes'           => 'nullable|string',
        ]);

        try {
            $invoice = Invoice::findOrFail($validated['invoice_id']);

            $return = $this->returnService->processReturn(
                $invoice,
                $user,
                (int)$validated['warehouse_id'],
                [
                    [
                        'invoice_item_id' => (int)$validated['invoice_item_id'],
                        'return_qty'      => (float)$validated['return_qty'],
                    ]
                ],
                $validated['return_date'],
                $validated['notes'] ?? null
            );

            $cn = $return->creditNote;
            return redirect()->route('dashboard', ['tab' => 'sales-returns'])
                ->with('success', "Return {$return->return_number} processed. Credit Note {$cn->credit_note_number} issued for ₹" . number_format($cn->total_amount, 2));
        } catch (\Exception $e) {
            return redirect()->route('dashboard', ['tab' => 'sales-returns'])->with('error', $e->getMessage());
        }
    }

    /**
     * Record a Customer Payment with FIFO auto-allocation (Stage 3).
     */
    public function recordPayment(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'customer_id'      => 'required|exists:customers,id',
            'amount'           => 'required|numeric|min:0.01',
            'payment_date'     => 'required|date',
            'payment_mode'     => 'required|string|max:50',
            'reference_number' => 'nullable|string|max:100',
            'notes'            => 'nullable|string',
        ]);

        try {
            $payment = $this->paymentService->recordPayment(
                $user,
                (int)$validated['customer_id'],
                (float)$validated['amount'],
                $validated['payment_date'],
                $validated['payment_mode'],
                $validated['reference_number'] ?? null,
                $validated['notes'] ?? null,
                null  // auto-allocate
            );

            return redirect()->route('dashboard', ['tab' => 'payments'])
                ->with('success', "Payment {$payment->payment_number} recorded ₹" . number_format($payment->total_amount, 2) . ". Allocated: ₹" . number_format($payment->allocated_amount, 2) . ". Advance: ₹" . number_format($payment->unallocated_amount, 2));
        } catch (\Exception $e) {
            return redirect()->route('dashboard', ['tab' => 'payments'])->with('error', $e->getMessage());
        }
    }

    /**
     * Quick Pay a specific Invoice directly from invoice listing.
     */
    public function quickPayInvoice(Request $request, int $id)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'payment_mode'     => 'required|in:CASH,GPAY,NEFT,RTGS,IMPS,CHEQUE,UPI',
            'payment_date'     => 'required|date',
            'amount'           => 'required|numeric|min:0.01',
            'reference_number' => 'nullable|string|max:100',
        ]);

        try {
            $invoice = Invoice::where('id', $id)
                ->where('company_id', $user->company_id)
                ->firstOrFail();

            if ($invoice->status === 'PAID') {
                return redirect()->route('dashboard', ['tab' => 'invoices'])
                    ->with('error', "Invoice {$invoice->invoice_number} is already paid.");
            }

            $payment = $this->paymentService->recordPayment(
                $user,
                (int)$invoice->customer_id,
                (float)$validated['amount'],
                $validated['payment_date'],
                $validated['payment_mode'],
                $validated['reference_number'] ?? null,
                "Quick payment for invoice {$invoice->invoice_number}",
                [['invoice_id' => $invoice->id, 'amount' => (float)$validated['amount']]]
            );

            return redirect()->route('dashboard', ['tab' => 'invoices'])
                ->with('success', "Payment {$payment->payment_number} recorded for {$invoice->invoice_number}. Status: " . $invoice->fresh()->status);
        } catch (\Exception $e) {
            return redirect()->route('dashboard', ['tab' => 'invoices'])->with('error', $e->getMessage());
        }
    }

    // =========================================================================
    // CUSTOMERS CRUD
    // =========================================================================

    public function storeCustomer(Request $request)
    {
        $validated = $request->validate([
            'code'                  => 'required|string|max:50',
            'name'                  => 'required|string|max:150',
            'gstin'                 => 'nullable|string|max:20',
            'state'                 => 'required|string|max:100',
            'credit_limit'          => 'required|numeric|min:0',
            'payment_terms_days'    => 'required|integer|min:0',
            'price_list_id'         => 'nullable|exists:price_lists,id',
            'preferred_warehouse_id'=> 'nullable|exists:warehouses,id',
        ]);

        try {
            $companyId = Auth::user()->company_id;
            Customer::create(array_merge($validated, ['company_id' => $companyId, 'is_active' => true]));
            return redirect()->route('dashboard', ['tab' => 'customers'])->with('success', "Customer '{$validated['name']}' created.");
        } catch (\Exception $e) {
            return redirect()->route('dashboard', ['tab' => 'customers'])->with('error', $e->getMessage());
        }
    }

    public function updateCustomer(Request $request, int $id)
    {
        $validated = $request->validate([
            'name'                  => 'required|string|max:150',
            'gstin'                 => 'nullable|string|max:20',
            'state'                 => 'required|string|max:100',
            'credit_limit'          => 'required|numeric|min:0',
            'payment_terms_days'    => 'required|integer|min:0',
            'price_list_id'         => 'nullable|exists:price_lists,id',
            'preferred_warehouse_id'=> 'nullable|exists:warehouses,id',
            'is_active'             => 'nullable|boolean',
        ]);

        try {
            $customer = Customer::where('id', $id)->where('company_id', Auth::user()->company_id)->firstOrFail();
            $validated['is_active'] = isset($validated['is_active']) ? (bool)$validated['is_active'] : $customer->is_active;
            $customer->update($validated);
            return redirect()->route('dashboard', ['tab' => 'customers'])->with('success', "Customer '{$customer->name}' updated.");
        } catch (\Exception $e) {
            return redirect()->route('dashboard', ['tab' => 'customers'])->with('error', $e->getMessage());
        }
    }

    public function destroyCustomer(int $id)
    {
        try {
            $customer = Customer::where('id', $id)->where('company_id', Auth::user()->company_id)->firstOrFail();
            $name = $customer->name;
            $customer->delete();
            return redirect()->route('dashboard', ['tab' => 'customers'])->with('success', "Customer '{$name}' deleted.");
        } catch (\Exception $e) {
            return redirect()->route('dashboard', ['tab' => 'customers'])->with('error', $e->getMessage());
        }
    }

    // =========================================================================
    // PRODUCTS CRUD
    // =========================================================================

    public function storeProduct(Request $request)
    {
        $validated = $request->validate([
            'sku'            => 'required|string|max:50|unique:products,sku',
            'name'           => 'required|string|max:255',
            'hsn_code'       => 'required|string|max:20',
            'gst_rate'       => 'required|numeric|min:0|max:100',
            'base_price'     => 'required|numeric|min:0',
            'has_gold_price' => 'nullable|boolean',
            'gold_price'     => 'nullable|numeric|min:0',
            'unit'           => 'required|string|max:20',
        ]);

        try {
            $hasGold   = !empty($validated['has_gold_price']);
            $goldPrice = $hasGold ? (float)($validated['gold_price'] ?? 0) : null;

            $product = Product::create(array_merge($validated, [
                'is_active'      => true,
                'has_gold_price' => $hasGold,
                'gold_price'     => $goldPrice,
            ]));

            // Sync GOLD price list item
            $goldList = \App\Models\PriceList::where('code', 'GOLD')->first();
            if ($goldList) {
                if ($hasGold && $goldPrice > 0) {
                    \App\Models\PriceListItem::updateOrCreate(
                        ['price_list_id' => $goldList->id, 'product_id' => $product->id],
                        ['price' => $goldPrice]
                    );
                } else {
                    \App\Models\PriceListItem::where('price_list_id', $goldList->id)
                        ->where('product_id', $product->id)->delete();
                }
            }

            return redirect()->route('dashboard', ['tab' => 'products'])->with('success', "Product '{$product->name}' created.");
        } catch (\Exception $e) {
            return redirect()->route('dashboard', ['tab' => 'products'])->with('error', $e->getMessage());
        }
    }

    public function updateProduct(Request $request, int $id)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'hsn_code'       => 'required|string|max:20',
            'gst_rate'       => 'required|numeric|min:0|max:100',
            'base_price'     => 'required|numeric|min:0',
            'has_gold_price' => 'nullable|boolean',
            'gold_price'     => 'nullable|numeric|min:0',
            'unit'           => 'required|string|max:20',
            'is_active'      => 'nullable|boolean',
        ]);

        try {
            $product   = Product::findOrFail($id);
            $hasGold   = !empty($validated['has_gold_price']);
            $goldPrice = $hasGold ? (float)($validated['gold_price'] ?? 0) : null;

            $validated['is_active']      = isset($validated['is_active']) ? (bool)$validated['is_active'] : $product->is_active;
            $validated['has_gold_price'] = $hasGold;
            $validated['gold_price']     = $goldPrice;

            $product->update($validated);

            // Sync GOLD price list item
            $goldList = \App\Models\PriceList::where('code', 'GOLD')->first();
            if ($goldList) {
                if ($hasGold && $goldPrice > 0) {
                    \App\Models\PriceListItem::updateOrCreate(
                        ['price_list_id' => $goldList->id, 'product_id' => $product->id],
                        ['price' => $goldPrice]
                    );
                } else {
                    \App\Models\PriceListItem::where('price_list_id', $goldList->id)
                        ->where('product_id', $product->id)->delete();
                }
            }

            return redirect()->route('dashboard', ['tab' => 'products'])->with('success', "Product '{$product->name}' updated.");
        } catch (\Exception $e) {
            return redirect()->route('dashboard', ['tab' => 'products'])->with('error', $e->getMessage());
        }
    }

    public function destroyProduct(int $id)
    {
        try {
            $product = Product::findOrFail($id);
            $name = $product->name;
            $product->delete();
            return redirect()->route('dashboard', ['tab' => 'products'])->with('success', "Product '{$name}' deleted.");
        } catch (\Exception $e) {
            return redirect()->route('dashboard', ['tab' => 'products'])->with('error', $e->getMessage());
        }
    }

    // =========================================================================
    // WAREHOUSES CRUD
    // =========================================================================

    public function storeWarehouse(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:20|unique:warehouses,code',
            'name' => 'required|string|max:100',
        ]);

        try {
            $companyId = Auth::user()->company_id;
            Warehouse::create(array_merge($validated, ['company_id' => $companyId, 'is_active' => true]));
            return redirect()->route('dashboard', ['tab' => 'warehouses'])->with('success', "Warehouse '{$validated['name']}' created.");
        } catch (\Exception $e) {
            return redirect()->route('dashboard', ['tab' => 'warehouses'])->with('error', $e->getMessage());
        }
    }

    public function updateWarehouse(Request $request, int $id)
    {
        $validated = $request->validate([
            'name'      => 'required|string|max:100',
            'is_active' => 'nullable|boolean',
        ]);

        try {
            $warehouse = Warehouse::where('id', $id)->where('company_id', Auth::user()->company_id)->firstOrFail();
            $validated['is_active'] = isset($validated['is_active']) ? (bool)$validated['is_active'] : $warehouse->is_active;
            $warehouse->update($validated);
            return redirect()->route('dashboard', ['tab' => 'warehouses'])->with('success', "Warehouse '{$warehouse->name}' updated.");
        } catch (\Exception $e) {
            return redirect()->route('dashboard', ['tab' => 'warehouses'])->with('error', $e->getMessage());
        }
    }

    public function destroyWarehouse(int $id)
    {
        try {
            $warehouse = Warehouse::where('id', $id)->where('company_id', Auth::user()->company_id)->firstOrFail();
            $name = $warehouse->name;
            $warehouse->delete();
            return redirect()->route('dashboard', ['tab' => 'warehouses'])->with('success', "Warehouse '{$name}' deleted.");
        } catch (\Exception $e) {
            return redirect()->route('dashboard', ['tab' => 'warehouses'])->with('error', $e->getMessage());
        }
    }
}
