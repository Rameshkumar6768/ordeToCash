<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tax Invoice - {{ $invoice->invoice_number }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none !important; }
            body { font-size: 11pt; background: #fff !important; }
            .print-container { box-shadow: none !important; border: none !important; width: 100% !important; margin: 0 !important; }
        }
    </style>
</head>
<body class="bg-slate-100 text-slate-900 py-8 px-4 font-sans antialiased">

    <!-- Action Bar -->
    <div class="max-w-4xl mx-auto mb-4 flex justify-between items-center no-print">
        <a href="{{ route('dashboard', ['tab' => 'invoices']) }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800 flex items-center space-x-1">
            <span>&larr; Back to Invoices</span>
        </a>
        <button onclick="window.print()" class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium px-4 py-1.5 rounded-lg text-xs shadow-sm flex items-center space-x-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
            <span>Print Invoice</span>
        </button>
    </div>

    <!-- Printable Invoice Sheet -->
    <div class="max-w-4xl mx-auto bg-white border border-slate-300 shadow-md p-8 rounded-lg print-container">
        
        <!-- Header -->
        <div class="border-b-2 border-slate-900 pb-4 flex justify-between items-start">
            <div>
                <h1 class="text-2xl font-extrabold tracking-tight text-slate-900 uppercase">{{ $invoice->company->name }}</h1>
                <p class="text-xs text-slate-600 mt-1">State: <strong>{{ $invoice->company->state }}</strong> &bull; GSTIN: <strong class="font-mono">{{ $invoice->company->gstin }}</strong></p>
                <p class="text-xs text-slate-600">Prefix: <strong class="font-mono">{{ $invoice->company->invoice_prefix }}</strong></p>
            </div>
            <div class="text-right">
                <span class="inline-block bg-slate-900 text-white px-3 py-1 text-sm font-bold tracking-wider uppercase rounded">
                    TAX INVOICE
                </span>
                <p class="text-xs font-mono font-bold text-slate-800 mt-2">Invoice #: {{ $invoice->invoice_number }}</p>
                <p class="text-xs text-slate-600">Date: <strong>{{ $invoice->invoice_date->format('d/m/Y') }}</strong></p>
                <p class="text-xs text-slate-600">Payment Due: <strong class="text-rose-700">{{ $invoice->due_date->format('d/m/Y') }}</strong></p>
            </div>
        </div>

        <!-- Customer & Order Details -->
        <div class="grid grid-cols-2 gap-6 my-6 text-xs">
            <div class="border border-slate-200 p-3 rounded-lg">
                <span class="font-bold text-slate-500 uppercase tracking-wider block mb-1">Customer / Buyer Details:</span>
                <p class="font-bold text-sm text-slate-900">{{ $invoice->customer->name }}</p>
                <p class="text-slate-600 mt-0.5">Customer Code: <strong>{{ $invoice->customer->code }}</strong></p>
                <p class="text-slate-600">State: <strong>{{ $invoice->customer->state }}</strong></p>
                @if($invoice->customer->gstin)
                    <p class="text-slate-600">GSTIN: <span class="font-mono font-medium">{{ $invoice->customer->gstin }}</span></p>
                @endif
                <p class="text-slate-600">Payment Terms: <strong>{{ $invoice->customer->payment_terms_days }} Days</strong></p>
            </div>

            <div class="border border-slate-200 p-3 rounded-lg">
                <span class="font-bold text-slate-500 uppercase tracking-wider block mb-1">References & Dispatch:</span>
                @if($invoice->shipment)
                    <p class="text-slate-700">Shipment Ref: <strong class="font-mono">{{ $invoice->shipment->shipment_number }}</strong></p>
                    <p class="text-slate-700">Delivery Challan: <strong class="font-mono">{{ $invoice->shipment->delivery_challan_number }}</strong></p>
                    <p class="text-slate-700">Warehouse: {{ $invoice->shipment->warehouse->name }}</p>
                @endif
                @if($invoice->salesOrder)
                    <p class="text-slate-700">Order Ref: <strong class="font-mono">{{ $invoice->salesOrder->order_number }}</strong></p>
                @endif
                <p class="text-slate-700">Supply Type: 
                    <strong class="{{ $invoice->igst_amount > 0 ? 'text-indigo-700' : 'text-emerald-700' }}">
                        {{ $invoice->igst_amount > 0 ? 'Inter-State Supply (IGST)' : 'Intra-State Supply (CGST + SGST)' }}
                    </strong>
                </p>
            </div>
        </div>

        <!-- Line Items Table -->
        <table class="w-full text-xs text-left border border-slate-300 mb-6">
            <thead class="bg-slate-100 uppercase font-bold text-slate-700 border-b border-slate-300">
                <tr>
                    <th class="py-2.5 px-2 border-r border-slate-300 w-8 text-center">#</th>
                    <th class="py-2.5 px-3 border-r border-slate-300">Product</th>
                    <th class="py-2.5 px-2 border-r border-slate-300 text-center">HSN</th>
                    <th class="py-2.5 px-2 border-r border-slate-300 text-right">Qty</th>
                    <th class="py-2.5 px-2 border-r border-slate-300 text-right">Rate (₹)</th>
                    <th class="py-2.5 px-2 border-r border-slate-300 text-right">Taxable (₹)</th>
                    @if($invoice->igst_amount > 0)
                        <th class="py-2.5 px-2 border-r border-slate-300 text-right">IGST (₹)</th>
                    @else
                        <th class="py-2.5 px-2 border-r border-slate-300 text-right">CGST (₹)</th>
                        <th class="py-2.5 px-2 border-r border-slate-300 text-right">SGST (₹)</th>
                    @endif
                    <th class="py-2.5 px-3 text-right">Total (₹)</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 text-slate-800">
                @foreach($invoice->items as $idx => $it)
                    <tr>
                        <td class="py-2 px-2 border-r border-slate-200 text-center font-mono">{{ $idx + 1 }}</td>
                        <td class="py-2 px-3 border-r border-slate-200 font-medium">
                            <span class="font-mono font-bold">{{ $it->product->sku }}</span> - {{ $it->product->name }}
                        </td>
                        <td class="py-2 px-2 border-r border-slate-200 text-center font-mono">{{ $it->product->hsn_code }}</td>
                        <td class="py-2 px-2 border-r border-slate-200 text-right font-bold">{{ number_format($it->qty, 2) }}</td>
                        <td class="py-2 px-2 border-r border-slate-200 text-right font-mono">₹{{ number_format($it->unit_price, 2) }}</td>
                        <td class="py-2 px-2 border-r border-slate-200 text-right font-mono">₹{{ number_format($it->taxable_amount, 2) }}</td>
                        @if($invoice->igst_amount > 0)
                            <td class="py-2 px-2 border-r border-slate-200 text-right font-mono">
                                ₹{{ number_format($it->igst_amount, 2) }}
                                <span class="text-[10px] text-slate-500">({{ (float)$it->gst_rate }}%)</span>
                            </td>
                        @else
                            <td class="py-2 px-2 border-r border-slate-200 text-right font-mono">
                                ₹{{ number_format($it->cgst_amount, 2) }}
                                <span class="text-[10px] text-slate-500">({{ (float)$it->gst_rate/2 }}%)</span>
                            </td>
                            <td class="py-2 px-2 border-r border-slate-200 text-right font-mono">
                                ₹{{ number_format($it->sgst_amount, 2) }}
                                <span class="text-[10px] text-slate-500">({{ (float)$it->gst_rate/2 }}%)</span>
                            </td>
                        @endif
                        <td class="py-2 px-3 text-right font-bold font-mono text-slate-900">₹{{ number_format($it->total_amount, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Summary Totals -->
        <div class="flex justify-end mb-6">
            <div class="w-72 bg-slate-50 border border-slate-200 rounded-lg p-4 space-y-2 text-xs">
                <div class="flex justify-between">
                    <span class="text-slate-600">Taxable Value:</span>
                    <span class="font-mono font-semibold">₹{{ number_format($invoice->taxable_amount, 2) }}</span>
                </div>
                @if($invoice->igst_amount > 0)
                    <div class="flex justify-between">
                        <span class="text-slate-600">IGST:</span>
                        <span class="font-mono font-semibold">₹{{ number_format($invoice->igst_amount, 2) }}</span>
                    </div>
                @else
                    <div class="flex justify-between">
                        <span class="text-slate-600">CGST:</span>
                        <span class="font-mono font-semibold">₹{{ number_format($invoice->cgst_amount, 2) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-600">SGST:</span>
                        <span class="font-mono font-semibold">₹{{ number_format($invoice->sgst_amount, 2) }}</span>
                    </div>
                @endif
                <div class="border-t border-slate-300 pt-2 flex justify-between text-sm font-extrabold text-slate-900">
                    <span>Grand Total:</span>
                    <span class="font-mono text-indigo-700">₹{{ number_format($invoice->total_amount, 2) }}</span>
                </div>
            </div>
        </div>

        <!-- Bank & Signatures -->
        <div class="grid grid-cols-2 gap-8 pt-6 border-t border-slate-200 text-xs">
            <div class="space-y-1 text-slate-600">
                <p class="font-bold text-slate-800">Payment Instructions:</p>
                <p>Please transfer via NEFT/RTGS to:</p>
                <p>Account Name: <strong>{{ $invoice->company->name }}</strong></p>
                <p>Bank: HDFC Bank &bull; A/C: 50200012345678 &bull; IFSC: HDFC0001234</p>
            </div>

            <div class="space-y-12 text-right">
                <p class="text-slate-600">For <strong>{{ $invoice->company->name }}</strong></p>
                <div class="border-t border-slate-400 pt-1 text-slate-700 font-semibold w-48 ml-auto text-center">
                    Authorized Signatory
                </div>
            </div>
        </div>

    </div>

</body>
</html>
