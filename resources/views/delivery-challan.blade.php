<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delivery Challan - {{ $shipment->delivery_challan_number }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none !important; }
            body { font-size: 12pt; background: #fff !important; }
            .print-container { box-shadow: none !important; border: none !important; width: 100% !important; margin: 0 !important; }
        }
    </style>
</head>
<body class="bg-slate-100 text-slate-900 py-8 px-4 font-sans antialiased">

    <!-- Action Bar -->
    <div class="max-w-4xl mx-auto mb-4 flex justify-between items-center no-print">
        <a href="{{ route('dashboard', ['tab' => 'shipments']) }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800 flex items-center space-x-1">
            <span>&larr; Back to Dashboard</span>
        </a>
        <button onclick="window.print()" class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium px-4 py-1.5 rounded-lg text-xs shadow-sm flex items-center space-x-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
            <span>Print Challan</span>
        </button>
    </div>

    <!-- Printable Challan Sheet -->
    <div class="max-w-4xl mx-auto bg-white border border-slate-300 shadow-md p-8 rounded-lg print-container">
        
        <!-- Header -->
        <div class="border-b-2 border-slate-900 pb-4 flex justify-between items-start">
            <div>
                <h1 class="text-2xl font-extrabold tracking-tight text-slate-900 uppercase">{{ $shipment->company->name }}</h1>
                <p class="text-xs text-slate-600 mt-1">State: <strong>{{ $shipment->company->state }}</strong> &bull; GSTIN: <strong class="font-mono">{{ $shipment->company->gstin }}</strong></p>
                <p class="text-xs text-slate-600">Dispatched from Warehouse: <strong>{{ $shipment->warehouse->name }} ({{ $shipment->warehouse->code }})</strong></p>
            </div>
            <div class="text-right">
                <span class="inline-block bg-slate-900 text-white px-3 py-1 text-sm font-bold tracking-wider uppercase rounded">
                    DELIVERY CHALLAN
                </span>
                <p class="text-xs font-mono font-bold text-slate-800 mt-2">Challan #: {{ $shipment->delivery_challan_number }}</p>
                <p class="text-xs text-slate-600">Date: <strong>{{ $shipment->shipment_date->format('d/m/Y') }}</strong></p>
            </div>
        </div>

        <!-- Meta Details -->
        <div class="grid grid-cols-2 gap-6 my-6 text-xs">
            <div class="border border-slate-200 p-3 rounded-lg">
                <span class="font-bold text-slate-500 uppercase tracking-wider block mb-1">Consignee (Bill & Ship To):</span>
                <p class="font-bold text-sm text-slate-900">{{ $shipment->salesOrder->customer->name }}</p>
                <p class="text-slate-600 mt-0.5">Customer Code: <strong>{{ $shipment->salesOrder->customer->code }}</strong></p>
                <p class="text-slate-600">State: <strong>{{ $shipment->salesOrder->customer->state }}</strong></p>
                @if($shipment->salesOrder->customer->gstin)
                    <p class="text-slate-600">GSTIN: <span class="font-mono font-medium">{{ $shipment->salesOrder->customer->gstin }}</span></p>
                @endif
            </div>

            <div class="border border-slate-200 p-3 rounded-lg">
                <span class="font-bold text-slate-500 uppercase tracking-wider block mb-1">Shipment & Order Details:</span>
                <p class="text-slate-700">Shipment Ref: <strong class="font-mono">{{ $shipment->shipment_number }}</strong></p>
                <p class="text-slate-700">Order Ref: <strong class="font-mono">{{ $shipment->salesOrder->order_number }}</strong></p>
                <p class="text-slate-700">Order Date: {{ $shipment->salesOrder->order_date->format('d/m/Y') }}</p>
                <p class="text-slate-700">Dispatch Status: <span class="font-semibold text-emerald-700">{{ $shipment->status }}</span></p>
            </div>
        </div>

        <!-- Items Table -->
        <table class="w-full text-xs text-left border border-slate-300 mb-6">
            <thead class="bg-slate-100 uppercase font-bold text-slate-700 border-b border-slate-300">
                <tr>
                    <th class="py-2.5 px-3 border-r border-slate-300 w-12 text-center">#</th>
                    <th class="py-2.5 px-3 border-r border-slate-300">Product SKU & Name</th>
                    <th class="py-2.5 px-3 border-r border-slate-300 text-center">HSN Code</th>
                    <th class="py-2.5 px-3 border-r border-slate-300 text-center">Unit</th>
                    <th class="py-2.5 px-3 text-right">Shipped Qty</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 text-slate-800">
                @foreach($shipment->items as $idx => $item)
                    <tr>
                        <td class="py-2.5 px-3 border-r border-slate-200 text-center font-mono">{{ $idx + 1 }}</td>
                        <td class="py-2.5 px-3 border-r border-slate-200">
                            <span class="font-mono font-bold text-slate-900">{{ $item->product->sku }}</span> - {{ $item->product->name }}
                        </td>
                        <td class="py-2.5 px-3 border-r border-slate-200 text-center font-mono">{{ $item->product->hsn_code }}</td>
                        <td class="py-2.5 px-3 border-r border-slate-200 text-center uppercase">{{ $item->product->unit }}</td>
                        <td class="py-2.5 px-3 text-right font-extrabold text-slate-900 text-sm">
                            {{ number_format($item->shipped_qty, 2) }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot class="bg-slate-50 border-t-2 border-slate-300 font-bold">
                <tr>
                    <td colspan="4" class="py-2 px-3 text-right uppercase text-slate-700 border-r border-slate-300">Total Quantity Dispatched:</td>
                    <td class="py-2 px-3 text-right text-sm text-slate-900">
                        {{ number_format($shipment->items->sum('shipped_qty'), 2) }}
                    </td>
                </tr>
            </tfoot>
        </table>

        <!-- Signatures & Disclaimer -->
        <div class="grid grid-cols-2 gap-8 pt-8 mt-6 border-t border-slate-200 text-xs">
            <div class="space-y-12">
                <p class="text-slate-600">Goods received in good condition and order.</p>
                <div class="border-t border-slate-400 pt-1 text-slate-700 font-semibold w-48 text-center">
                    Receiver's Signature & Stamp
                </div>
            </div>

            <div class="space-y-12 text-right">
                <p class="text-slate-600">For <strong>{{ $shipment->company->name }}</strong></p>
                <div class="border-t border-slate-400 pt-1 text-slate-700 font-semibold w-48 ml-auto text-center">
                    Authorized Signatory
                </div>
            </div>
        </div>

    </div>

</body>
</html>
