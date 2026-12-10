<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nova Distributors - Order to Cash ERP</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Custom scrollbar for sidebar */
        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: #0f172a; }
        ::-webkit-scrollbar-thumb { background: #334155; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #475569; }

        /* Main content scrollbar */
        main::-webkit-scrollbar { width: 5px; }
        main::-webkit-scrollbar-track { background: #f1f5f9; }
        main::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }

        /* Table improvements */
        table tbody tr { transition: background-color .12s; }
        table thead th { letter-spacing: .04em; }

        /* Card elevation on hover */
        .card-hover { transition: box-shadow .15s, border-color .15s; }
        .card-hover:hover { box-shadow: 0 4px 16px 0 rgba(99,102,241,.08); border-color: #c7d2fe; }

        /* Smooth sidebar links */
        aside a { transition: background .15s, color .15s; }

        /* Focus ring */
        input:focus, select:focus, textarea:focus { outline: none; }

        /* Search highlight */
        tr.search-hidden { display: none; }
    </style>
</head>
<body class="bg-slate-100 text-slate-800 antialiased min-h-screen flex">

    <!-- ===================================================================== -->
    <!-- LEFT SIDEBAR NAVIGATION                                                -->
    <!-- ===================================================================== -->
    <aside class="w-64 bg-slate-900 text-slate-300 flex flex-col shrink-0 min-h-screen border-r border-slate-800 shadow-xl sticky top-0 h-screen overflow-y-auto">
        <!-- Logo / Title -->
        <div class="px-6 py-5 border-b border-slate-800 flex items-center space-x-3 bg-slate-950/40">
            <div class="bg-indigo-600 text-white w-9 h-9 rounded-lg flex items-center justify-center font-bold text-lg shadow">
                <i class="fa-solid fa-boxes-packing"></i>
            </div>
            <div>
                <h1 class="font-extrabold text-white text-base tracking-wide leading-tight">ORDER TO CASH</h1>
                <p class="text-[11px] text-indigo-400 font-medium">B2B ERP Selling Module</p>
            </div>
        </div>

        <!-- Navigation Menu -->
        <nav class="flex-1 px-3 py-4 space-y-6 text-xs font-medium">

            <!-- DASHBOARD -->
            <div>
                <a href="{{ route('dashboard', ['tab' => 'dashboard']) }}" 
                   class="flex items-center space-x-3 px-3 py-2.5 rounded-lg transition-all {{ $activeTab === 'dashboard' ? 'bg-indigo-600 text-white font-semibold shadow' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <i class="fa-solid fa-gauge-high text-sm w-4 text-center"></i>
                    <span>Dashboard</span>
                </a>
            </div>

            <!-- MASTER MANAGEMENT -->
            <div>
                <div class="px-3 text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-2">Master Management</div>
                <div class="space-y-1">
                    <a href="{{ route('dashboard', ['tab' => 'customers']) }}" 
                       class="flex items-center space-x-3 px-3 py-2 rounded-lg transition-all {{ $activeTab === 'customers' ? 'bg-indigo-600 text-white font-semibold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                        <i class="fa-solid fa-users text-sm w-4 text-center"></i>
                        <span>Customers</span>
                    </a>
                    <a href="{{ route('dashboard', ['tab' => 'products']) }}" 
                       class="flex items-center space-x-3 px-3 py-2 rounded-lg transition-all {{ $activeTab === 'products' ? 'bg-indigo-600 text-white font-semibold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                        <i class="fa-solid fa-box-open text-sm w-4 text-center"></i>
                        <span>Products</span>
                    </a>
                    <a href="{{ route('dashboard', ['tab' => 'warehouses']) }}" 
                       class="flex items-center space-x-3 px-3 py-2 rounded-lg transition-all {{ $activeTab === 'warehouses' ? 'bg-indigo-600 text-white font-semibold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                        <i class="fa-solid fa-warehouse text-sm w-4 text-center"></i>
                        <span>Warehouses</span>
                    </a>
                    <a href="{{ route('dashboard', ['tab' => 'price-lists']) }}" 
                       class="flex items-center space-x-3 px-3 py-2 rounded-lg transition-all {{ $activeTab === 'price-lists' ? 'bg-indigo-600 text-white font-semibold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                        <i class="fa-solid fa-tags text-sm w-4 text-center"></i>
                        <span>Price Lists</span>
                    </a>
                    {{-- <a href="{{ route('dashboard', ['tab' => 'user-management']) }}" 
                       class="flex items-center space-x-3 px-3 py-2 rounded-lg transition-all {{ $activeTab === 'user-management' ? 'bg-indigo-600 text-white font-semibold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                        <i class="fa-solid fa-id-card-clip text-sm w-4 text-center"></i>
                        <span>User Management</span>
                    </a> --}}
                    <a href="{{ route('dashboard', ['tab' => 'roles-permissions']) }}" 
                       class="flex items-center space-x-3 px-3 py-2 rounded-lg transition-all {{ $activeTab === 'roles-permissions' ? 'bg-indigo-600 text-white font-semibold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                        <i class="fa-solid fa-user-shield text-sm w-4 text-center"></i>
                        <span>Roles & Permissions</span>
                    </a>
                </div>
            </div>

            <!-- SALES MANAGEMENT -->
            <div>
                <div class="px-3 text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-2">Sales Management</div>
                <div class="space-y-1">
                    <a href="{{ route('dashboard', ['tab' => 'sales-orders']) }}" 
                       class="flex items-center space-x-3 px-3 py-2 rounded-lg transition-all {{ $activeTab === 'sales-orders' ? 'bg-indigo-600 text-white font-semibold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                        <i class="fa-solid fa-file-invoice text-sm w-4 text-center"></i>
                        <span>Sales Orders</span>
                        @if($orders->count() > 0)
                            <span class="ml-auto bg-slate-800 text-[10px] px-1.5 py-0.5 rounded-full text-indigo-300 font-bold">{{ $orders->count() }}</span>
                        @endif
                    </a>
                    <a href="{{ route('dashboard', ['tab' => 'shipments']) }}" 
                       class="flex items-center space-x-3 px-3 py-2 rounded-lg transition-all {{ $activeTab === 'shipments' ? 'bg-indigo-600 text-white font-semibold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                        <i class="fa-solid fa-truck-fast text-sm w-4 text-center"></i>
                        <span>Shipments</span>
                    </a>
                    <a href="{{ route('dashboard', ['tab' => 'invoices']) }}" 
                       class="flex items-center space-x-3 px-3 py-2 rounded-lg transition-all {{ $activeTab === 'invoices' ? 'bg-indigo-600 text-white font-semibold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                        <i class="fa-solid fa-receipt text-sm w-4 text-center"></i>
                        <span>Invoices</span>
                    </a>
                    {{-- <a href="{{ route('dashboard', ['tab' => 'payments']) }}" 
                       class="flex items-center space-x-3 px-3 py-2 rounded-lg transition-all {{ $activeTab === 'payments' ? 'bg-indigo-600 text-white font-semibold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                        <i class="fa-solid fa-money-bill-wave text-sm w-4 text-center"></i>
                        <span>Payments</span>
                    </a>
                    <a href="{{ route('dashboard', ['tab' => 'payment-allocations']) }}" 
                       class="flex items-center space-x-3 px-3 py-2 rounded-lg transition-all {{ $activeTab === 'payment-allocations' ? 'bg-indigo-600 text-white font-semibold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                        <i class="fa-solid fa-arrows-split-up-and-left text-sm w-4 text-center"></i>
                        <span>Payment Allocations</span>
                    </a> --}}
                </div>
            </div>

            <!-- INVENTORY MANAGEMENT -->
            <div>
                <div class="px-3 text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-2">Inventory Management</div>
                <div class="space-y-1">
                    <a href="{{ route('dashboard', ['tab' => 'stock-overview']) }}" 
                       class="flex items-center space-x-3 px-3 py-2 rounded-lg transition-all {{ $activeTab === 'stock-overview' ? 'bg-indigo-600 text-white font-semibold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                        <i class="fa-solid fa-cubes-stacked text-sm w-4 text-center"></i>
                        <span>Stock Overview</span>
                    </a>
                    <a href="{{ route('dashboard', ['tab' => 'stock-movements']) }}" 
                       class="flex items-center space-x-3 px-3 py-2 rounded-lg transition-all {{ $activeTab === 'stock-movements' ? 'bg-indigo-600 text-white font-semibold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                        <i class="fa-solid fa-timeline text-sm w-4 text-center"></i>
                        <span>Stock Movements</span>
                    </a>
                    <a href="{{ route('dashboard', ['tab' => 'fifo-layers']) }}" 
                       class="flex items-center space-x-3 px-3 py-2 rounded-lg transition-all {{ $activeTab === 'fifo-layers' ? 'bg-indigo-600 text-white font-semibold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                        <i class="fa-solid fa-layer-group text-sm w-4 text-center"></i>
                        <span>FIFO Cost Layers</span>
                    </a>
                    {{-- <a href="{{ route('dashboard', ['tab' => 'stock-adjustments']) }}" 
                       class="flex items-center space-x-3 px-3 py-2 rounded-lg transition-all {{ $activeTab === 'stock-adjustments' ? 'bg-indigo-600 text-white font-semibold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                        <i class="fa-solid fa-sliders text-sm w-4 text-center"></i>
                        <span>Stock Adjustments</span>
                    </a> --}}
                </div>
            </div>

            <!-- RETURNS & FINANCE -->
            <div>
                <div class="px-3 text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-2">Returns & Finance</div>
                <div class="space-y-1">
                    <a href="{{ route('dashboard', ['tab' => 'sales-returns']) }}" 
                       class="flex items-center space-x-3 px-3 py-2 rounded-lg transition-all {{ $activeTab === 'sales-returns' ? 'bg-indigo-600 text-white font-semibold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                        <i class="fa-solid fa-rotate-left text-sm w-4 text-center"></i>
                        <span>Sales Returns</span>
                    </a>
                    <a href="{{ route('dashboard', ['tab' => 'credit-notes']) }}" 
                       class="flex items-center space-x-3 px-3 py-2 rounded-lg transition-all {{ $activeTab === 'credit-notes' ? 'bg-indigo-600 text-white font-semibold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                        <i class="fa-solid fa-file-invoice-dollar text-sm w-4 text-center"></i>
                        <span>Credit Notes</span>
                    </a>
                    {{-- <a href="{{ route('dashboard', ['tab' => 'customer-balances']) }}" 
                       class="flex items-center space-x-3 px-3 py-2 rounded-lg transition-all {{ $activeTab === 'customer-balances' ? 'bg-indigo-600 text-white font-semibold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                        <i class="fa-solid fa-scale-balanced text-sm w-4 text-center"></i>
                        <span>Customer Balances</span>
                    </a> --}}
                </div>
            </div>

            <!-- REPORTS & SETTINGS -->
            <div>
                <div class="px-3 text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-2">Reports & Settings</div>
                <div class="space-y-1">
                    <a href="{{ route('dashboard', ['tab' => 'reports-analytics']) }}" 
                       class="flex items-center space-x-3 px-3 py-2 rounded-lg transition-all {{ $activeTab === 'reports-analytics' ? 'bg-indigo-600 text-white font-semibold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                        <i class="fa-solid fa-chart-pie text-sm w-4 text-center"></i>
                        <span>Reports & Analytics</span>
                    </a>
                    <a href="{{ route('dashboard', ['tab' => 'audit-logs']) }}" 
                       class="flex items-center space-x-3 px-3 py-2 rounded-lg transition-all {{ $activeTab === 'audit-logs' ? 'bg-indigo-600 text-white font-semibold' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                        <i class="fa-solid fa-clipboard-check text-sm w-4 text-center"></i>
                        <span>Audit Logs</span>
                    </a>
                    
                </div>
            </div>

            <!-- LOGOUT -->
            <div class="pt-4 border-t border-slate-800">
                <form action="{{ route('web.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full flex items-center space-x-3 px-3 py-2 rounded-lg text-rose-400 hover:bg-rose-950/40 hover:text-rose-300 transition-colors">
                        <i class="fa-solid fa-arrow-right-from-bracket text-sm w-4 text-center"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </nav>
    </aside>

    <!-- ===================================================================== -->
    <!-- MAIN CONTENT AREA                                                      -->
    <!-- ===================================================================== -->
    <div class="flex-1 flex flex-col min-w-0 min-h-screen">

        <!-- Top Header Bar -->
        <header class="bg-slate-950 border-b border-slate-800 px-6 py-0 sticky top-0 z-40 shadow-md">
            <div class="flex flex-wrap justify-between items-center gap-3 h-14">

                <!-- Left: Company pill + name + meta -->
                <div class="flex items-center space-x-3 min-w-0">
                    <!-- Company badge -->
                    <div class="shrink-0 flex items-center space-x-1.5 px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider border
                        {{ $company && $company->code === 'NOVA-GJ'
                            ? 'bg-emerald-900/60 text-emerald-400 border-emerald-700'
                            : 'bg-blue-900/60 text-blue-400 border-blue-700' }}">
                        <i class="fa-solid fa-building text-[10px]"></i>
                        <span>{{ $company ? $company->code : 'NOVA' }}</span>
                    </div>

                    <!-- Divider -->
                    <div class="h-5 w-px bg-slate-700 shrink-0"></div>

                    <!-- Company name + meta -->
                    <div class="min-w-0">
                        <div class="flex items-center space-x-2">
                            <span class="text-sm font-bold text-white truncate">{{ $company ? $company->name : 'Nova Distributors' }}</span>
                            @if($company)
                                <span class="hidden sm:inline-flex items-center space-x-1 text-[11px] text-slate-500">
                                    <span class="text-slate-700">|</span>
                                    <i class="fa-solid fa-location-dot text-slate-500 text-[10px]"></i>
                                    <span class="text-slate-400 font-medium">{{ $company->state }}</span>
                                </span>
                                <span class="hidden md:inline-flex items-center space-x-1 text-[11px] text-slate-500">
                                    <span class="text-slate-700">|</span>
                                    <span class="font-mono text-slate-400 tracking-wide">{{ $company->gstin }}</span>
                                </span>
                            @endif
                        </div>
                        <div class="text-[11px] text-slate-500 mt-0.5 sm:hidden">
                            {{ $company ? $company->state : '' }}
                        </div>
                    </div>
                </div>

                <!-- Right: User info + switcher -->
                <div class="flex items-center space-x-2 shrink-0">

                    <!-- Current user chip -->
                    <div class="flex items-center space-x-2 bg-slate-800 border border-slate-700 rounded-lg px-3 py-1.5">
                        <!-- Avatar circle -->
                        <div class="w-6 h-6 rounded-full bg-indigo-600 text-white flex items-center justify-center text-[10px] font-bold shrink-0">
                            {{ $user ? strtoupper(substr($user->name, 0, 1)) : 'G' }}
                        </div>
                        <div class="leading-tight">
                            <div class="text-xs font-semibold text-slate-200">{{ $user ? $user->name : 'Guest' }}</div>
                            <div class="text-[10px] font-bold text-indigo-400 uppercase tracking-wide">
                                {{ $user ? $user->roles->pluck('name')->join(', ') : 'No Role' }}
                            </div>
                        </div>
                    </div>

                    <!-- Divider -->
                    <div class="h-5 w-px bg-slate-700"></div>

                    <!-- Role switcher -->
                    <form action="{{ route('web.switch-user') }}" method="POST" class="flex items-center space-x-1.5">
                        @csrf
                        <input type="hidden" name="tab" value="{{ $activeTab }}">
                        <label class="text-[10px] font-semibold text-slate-500 uppercase tracking-wider hidden sm:block">Switch</label>
                        <select name="email" onchange="this.form.submit()"
                            class="bg-slate-800 text-slate-100 text-[11px] rounded-lg pl-2.5 pr-7 py-1.5 focus:ring-2 focus:ring-indigo-500 outline-none cursor-pointer border border-slate-700 shadow-sm appearance-none"
                            style="background-image:url(\"data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3E%3Cpath stroke='%2394a3b8' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3E%3C/svg%3E\");background-repeat:no-repeat;background-position:right 6px center;background-size:14px;">
                            <optgroup label="🏢 Nova Gujarat Pvt Ltd">
                                @foreach($allDemoUsers->where('company.code', 'NOVA-GJ') as $demo)
                                    <option value="{{ $demo->email }}" {{ $user && $user->id === $demo->id ? 'selected' : '' }}>
                                        {{ $demo->name }} ({{ $demo->roles->pluck('name')->join(', ') }})
                                    </option>
                                @endforeach
                            </optgroup>
                            <optgroup label="🏢 Nova Delhi Pvt Ltd">
                                @foreach($allDemoUsers->where('company.code', 'NOVA-DL') as $demo)
                                    <option value="{{ $demo->email }}" {{ $user && $user->id === $demo->id ? 'selected' : '' }}>
                                        {{ $demo->name }} ({{ $demo->roles->pluck('name')->join(', ') }})
                                    </option>
                                @endforeach
                            </optgroup>
                        </select>
                    </form>

                    <!-- Divider -->
                    <div class="h-5 w-px bg-slate-700"></div>

                    <!-- Logout button -->
                    <form action="{{ route('web.logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                            title="Logout"
                            class="flex items-center space-x-1.5 bg-slate-800 hover:bg-rose-900/60 border border-slate-700 hover:border-rose-700 text-slate-400 hover:text-rose-400 px-3 py-1.5 rounded-lg text-[11px] font-semibold transition-all">
                            <i class="fa-solid fa-arrow-right-from-bracket text-xs"></i>
                            <span class="hidden sm:inline">Logout</span>
                        </button>
                    </form>
                </div>
            </div>
        </header>

        <!-- Dynamic Body Content -->
        <main class="flex-1 bg-slate-50/80 px-6 py-5 space-y-5">

            <!-- Toast Notifications -->
            @if(session('success'))
                <div id="toast-success" class="fixed top-5 right-5 z-[9999] flex items-center space-x-3 bg-emerald-600 text-white px-5 py-3.5 rounded-xl shadow-2xl" style="transition:opacity .4s,transform .4s;">
                    <i class="fa-solid fa-circle-check text-lg shrink-0"></i>
                    <span class="text-sm font-medium">{{ session('success') }}</span>
                    <button onclick="dismissToast('toast-success')" class="ml-2 text-white/70 hover:text-white text-xl leading-none">&times;</button>
                </div>
            @endif
            @if(session('error'))
                <div id="toast-error" class="fixed top-5 right-5 z-[9999] flex items-center space-x-3 bg-rose-600 text-white px-5 py-3.5 rounded-xl shadow-2xl" style="transition:opacity .4s,transform .4s;">
                    <i class="fa-solid fa-triangle-exclamation text-lg shrink-0"></i>
                    <span class="text-sm font-medium">{{ session('error') }}</span>
                    <button onclick="dismissToast('toast-error')" class="ml-2 text-white/70 hover:text-white text-xl leading-none">&times;</button>
                </div>
            @endif
            <script>
            function dismissToast(id){var e=document.getElementById(id);if(!e)return;e.style.opacity='0';e.style.transform='translateX(110%)';setTimeout(function(){e.remove();},420);}
            ['toast-success','toast-error'].forEach(function(id){var e=document.getElementById(id);if(e)setTimeout(function(){dismissToast(id);},2000);});
            </script>

            <!-- TAB 1: DASHBOARD -->
            @if($activeTab === 'dashboard')
                <div class="space-y-5">
                    <!-- Page header -->
                    <div class="flex justify-between items-start">
                        <div>
                            <h2 class="text-lg font-bold text-slate-900 tracking-tight">Executive Overview</h2>
                            <p class="text-xs text-slate-400 mt-0.5">Real-time status for <span class="text-slate-600 font-medium">{{ $company ? $company->name : '' }}</span></p>
                        </div>
                        <span class="inline-flex items-center space-x-1.5 text-xs bg-white border border-slate-200 text-slate-600 px-3 py-1.5 rounded-lg shadow-sm font-medium">
                            <i class="fa-regular fa-calendar text-indigo-500"></i>
                            <span>2026-11-23</span>
                        </span>
                    </div>

                    <!-- Metrics Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        <div class="bg-white rounded-xl border border-slate-200 shadow-sm flex overflow-hidden">
                            <div class="w-1 bg-indigo-500 shrink-0 rounded-l-xl"></div>
                            <div class="flex-1 p-4 flex items-center justify-between">
                                <div>
                                    <div class="text-[11px] font-semibold text-slate-400 uppercase tracking-wide">Sales Orders</div>
                                    <div class="text-2xl font-extrabold text-slate-900 mt-1 leading-none">{{ $orders->count() }}</div>
                                    <div class="text-[11px] text-emerald-600 font-medium mt-1.5">{{ $orders->where('status', 'CONFIRMED')->count() }} Confirmed</div>
                                </div>
                                <div class="w-10 h-10 bg-indigo-50 text-indigo-500 rounded-lg flex items-center justify-center text-lg shrink-0">
                                    <i class="fa-solid fa-cart-shopping"></i>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white rounded-xl border border-slate-200 shadow-sm flex overflow-hidden">
                            <div class="w-1 bg-amber-400 shrink-0 rounded-l-xl"></div>
                            <div class="flex-1 p-4 flex items-center justify-between">
                                <div>
                                    <div class="text-[11px] font-semibold text-slate-400 uppercase tracking-wide">Credit Holds</div>
                                    <div class="text-2xl font-extrabold text-amber-500 mt-1 leading-none">{{ $orders->where('status', 'CREDIT_HOLD')->count() }}</div>
                                    <div class="text-[11px] text-slate-400 font-medium mt-1.5">Require Manager Release</div>
                                </div>
                                <div class="w-10 h-10 bg-amber-50 text-amber-500 rounded-lg flex items-center justify-center text-lg shrink-0">
                                    <i class="fa-solid fa-lock"></i>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white rounded-xl border border-slate-200 shadow-sm flex overflow-hidden">
                            <div class="w-1 bg-emerald-500 shrink-0 rounded-l-xl"></div>
                            <div class="flex-1 p-4 flex items-center justify-between">
                                <div>
                                    <div class="text-[11px] font-semibold text-slate-400 uppercase tracking-wide">Warehouses</div>
                                    <div class="text-2xl font-extrabold text-slate-900 mt-1 leading-none">{{ $warehouses->count() }}</div>
                                    <div class="text-[11px] text-slate-400 font-medium mt-1.5">{{ $warehouses->pluck('code')->join(', ') }}</div>
                                </div>
                                <div class="w-10 h-10 bg-emerald-50 text-emerald-500 rounded-lg flex items-center justify-center text-lg shrink-0">
                                    <i class="fa-solid fa-warehouse"></i>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white rounded-xl border border-slate-200 shadow-sm flex overflow-hidden">
                            <div class="w-1 bg-blue-500 shrink-0 rounded-l-xl"></div>
                            <div class="flex-1 p-4 flex items-center justify-between">
                                <div>
                                    <div class="text-[11px] font-semibold text-slate-400 uppercase tracking-wide">Customers</div>
                                    <div class="text-2xl font-extrabold text-slate-900 mt-1 leading-none">{{ $customers->count() }}</div>
                                    <div class="text-[11px] text-slate-400 font-medium mt-1.5">Multi-Tenant Scoped</div>
                                </div>
                                <div class="w-10 h-10 bg-blue-50 text-blue-500 rounded-lg flex items-center justify-center text-lg shrink-0">
                                    <i class="fa-solid fa-users"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Navigation Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <a href="{{ route('dashboard', ['tab' => 'sales-orders']) }}"
                            class="bg-white rounded-xl border border-slate-200 shadow-sm hover:border-indigo-300 hover:shadow-md transition-all group flex items-center px-5 py-4 space-x-4">
                            <div class="w-10 h-10 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center text-lg shrink-0 group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                                <i class="fa-solid fa-file-invoice"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h4 class="font-bold text-slate-800 text-sm">Create & Manage Orders</h4>
                                <p class="text-[11px] text-slate-400 mt-0.5 truncate">Slabs, promos & multi-warehouse reservation</p>
                            </div>
                            <i class="fa-solid fa-chevron-right text-slate-300 text-xs group-hover:text-indigo-400 transition-colors shrink-0"></i>
                        </a>

                        <a href="{{ route('dashboard', ['tab' => 'stock-overview']) }}"
                            class="bg-white rounded-xl border border-slate-200 shadow-sm hover:border-emerald-300 hover:shadow-md transition-all group flex items-center px-5 py-4 space-x-4">
                            <div class="w-10 h-10 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg shrink-0 group-hover:bg-emerald-600 group-hover:text-white transition-colors">
                                <i class="fa-solid fa-boxes-stacked"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h4 class="font-bold text-slate-800 text-sm">Stock & Inwarding</h4>
                                <p class="text-[11px] text-slate-400 mt-0.5 truncate">Receive goods & auto-allocate backorders</p>
                            </div>
                            <i class="fa-solid fa-chevron-right text-slate-300 text-xs group-hover:text-emerald-400 transition-colors shrink-0"></i>
                        </a>

                        <a href="{{ route('dashboard', ['tab' => 'audit-logs']) }}"
                            class="bg-white rounded-xl border border-slate-200 shadow-sm hover:border-slate-400 hover:shadow-md transition-all group flex items-center px-5 py-4 space-x-4">
                            <div class="w-10 h-10 rounded-lg bg-slate-100 text-slate-600 flex items-center justify-center text-lg shrink-0 group-hover:bg-slate-800 group-hover:text-white transition-colors">
                                <i class="fa-solid fa-shield-halved"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h4 class="font-bold text-slate-800 text-sm">Audit Trail</h4>
                                <p class="text-[11px] text-slate-400 mt-0.5 truncate">Immutable log of all status changes</p>
                            </div>
                            <i class="fa-solid fa-chevron-right text-slate-300 text-xs group-hover:text-slate-500 transition-colors shrink-0"></i>
                        </a>
                    </div>
                </div>

            <!-- TAB 2: CUSTOMERS -->
            @elseif($activeTab === 'customers')
                <div class="space-y-4">
                    <!-- Header -->
                    <div class="flex justify-between items-center">
                        <div>
                            <h2 class="text-lg font-bold text-slate-900 tracking-tight">Customer Masters</h2>
                            <p class="text-xs text-slate-400 mt-0.5">Multi-tenant customer records for <span class="text-slate-600 font-medium">{{ $company ? $company->name : '' }}</span></p>
                        </div>
                        @if(in_array('admin', $userRoleSlugs) || in_array('sales_manager', $userRoleSlugs))
                        <button onclick="openModal('modal-customer-add')"
                            class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-xs font-semibold shadow-sm transition-colors flex items-center space-x-1.5">
                            <i class="fa-solid fa-plus text-[11px]"></i><span>Add New Customer</span>
                        </button>
                        @endif
                    </div>

                    <!-- Table -->
                    <div class="bg-white rounded-xl shadow-sm border border-slate-200">
                        <div class="px-5 py-3 border-b border-slate-100 flex items-center justify-between">
                            <span class="text-xs font-semibold text-slate-500 uppercase tracking-wide">All Customers</span>
                            <div class="flex items-center space-x-3">
                                <div class="relative">
                                    <i class="fa-solid fa-magnifying-glass absolute left-2.5 top-1/2 -translate-y-1/2 text-slate-400 text-[11px]"></i>
                                    <input type="text" id="search-customers" placeholder="Search customers…"
                                        class="pl-7 pr-3 py-1.5 text-xs border border-slate-200 rounded-lg focus:ring-2 focus:ring-indigo-300 outline-none w-48 bg-slate-50">
                                </div>
                                <span id="search-customers-count" class="text-xs bg-slate-100 text-slate-600 px-2.5 py-0.5 rounded-full font-medium">{{ $customers->count() }} records</span>
                            </div>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-xs">
                                <thead class="bg-slate-50/80 text-slate-500 uppercase font-semibold border-b text-[11px] tracking-wide">
                                    <tr>
                                        <th class="py-3 px-4">Code</th>
                                        <th class="py-3 px-4">Name</th>
                                        <th class="py-3 px-4">State</th>
                                        <th class="py-3 px-4 text-right">Credit Limit</th>
                                        <th class="py-3 px-4 text-center">Payment Terms</th>
                                        <th class="py-3 px-4">Price List</th>
                                        <th class="py-3 px-4">Preferred Warehouse</th>
                                        <th class="py-3 px-4 text-center">Status</th>
                                        <th class="py-3 px-4 text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="tbody-customers" class="divide-y text-slate-700">
                                    @forelse($customers as $c)
                                        <tr class="hover:bg-slate-50">
                                            <td class="py-3 px-4 font-bold text-slate-900">{{ $c->code }}</td>
                                            <td class="py-3 px-4 font-medium">{{ $c->name }}</td>
                                            <td class="py-3 px-4">{{ $c->state }}</td>
                                            <td class="py-3 px-4 text-right font-bold">₹{{ number_format($c->credit_limit, 2) }}</td>
                                            <td class="py-3 px-4 text-center">{{ $c->payment_terms_days }} Days</td>
                                            <td class="py-3 px-4">
                                                @if($c->priceList)
                                                    <span class="bg-amber-100 text-amber-800 px-2 py-0.5 rounded font-semibold">{{ $c->priceList->code }}</span>
                                                @else
                                                    <span class="text-slate-400 italic">Base</span>
                                                @endif
                                            </td>
                                            <td class="py-3 px-4">
                                                @if($c->preferredWarehouse)
                                                    <span class="font-medium text-indigo-700">{{ $c->preferredWarehouse->code }}</span>
                                                @else
                                                    <span class="text-slate-400">None</span>
                                                @endif
                                            </td>
                                            <td class="py-3 px-4 text-center">
                                                <span class="{{ $c->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-500' }} px-2 py-0.5 rounded-full font-bold text-[10px]">
                                                    {{ $c->is_active ? 'ACTIVE' : 'INACTIVE' }}
                                                </span>
                                            </td>
                                            <td class="py-3 px-4 text-center">
                                                <div class="flex items-center justify-center space-x-2">
                                                    @if(in_array('admin', $userRoleSlugs) || in_array('sales_manager', $userRoleSlugs))
                                                    <!-- Edit button -->
                                                    <button onclick="openEditCustomer({{ $c->id }}, '{{ addslashes($c->code) }}', '{{ addslashes($c->name) }}', '{{ $c->gstin }}', '{{ $c->state }}', {{ $c->credit_limit }}, {{ $c->payment_terms_days }}, '{{ $c->price_list_id }}', '{{ $c->preferred_warehouse_id }}', {{ $c->is_active ? 1 : 0 }})"
                                                        class="bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200 px-2.5 py-1 rounded text-[11px] font-semibold transition-colors">
                                                        <i class="fa-solid fa-pen-to-square mr-1"></i>Edit
                                                    </button>
                                                    <!-- Delete button -->
                                                    <form action="{{ route('web.customers.destroy', $c->id) }}" method="POST"
                                                        onsubmit="return confirm('Delete customer {{ addslashes($c->name) }}? This cannot be undone.')">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 px-2.5 py-1 rounded text-[11px] font-semibold transition-colors">
                                                            <i class="fa-solid fa-trash mr-1"></i>Delete
                                                        </button>
                                                    </form>
                                                    @else
                                                    <span class="text-slate-400 text-[11px] italic">View only</span>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="9" class="text-center py-6 text-slate-400">No customers found.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- ADD CUSTOMER MODAL -->
                <div id="modal-customer-add" class="hidden fixed inset-0 z-[9999] flex items-center justify-center">
                    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg mx-4 p-6 space-y-4">
                        <div class="flex justify-between items-center border-b pb-3">
                            <h3 class="text-base font-bold text-slate-900"><i class="fa-solid fa-user-plus text-indigo-600 mr-2"></i>Add New Customer</h3>
                            <button onclick="closeModal('modal-customer-add')" class="text-slate-400 hover:text-slate-700 text-xl">&times;</button>
                        </div>
                        <form action="{{ route('web.customers.store') }}" method="POST" class="space-y-3">
                            @csrf
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">Customer Code</label>
                                    <input type="text" name="code" value="{{ $nextCustomerCode }}" readonly
                                        class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm bg-slate-50 text-slate-500 cursor-not-allowed font-mono font-bold">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">Name <span class="text-red-500">*</span></label>
                                    <input type="text" name="name" required maxlength="150" placeholder="Customer name"
                                        class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-400 outline-none">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">State <span class="text-red-500">*</span></label>
                                    <input type="text" name="state" required maxlength="100" placeholder="e.g. Gujarat"
                                        class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-400 outline-none">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">GSTIN</label>
                                    <input type="text" name="gstin" maxlength="20" placeholder="e.g. 24AAACN..."
                                        class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-400 outline-none">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">Credit Limit (₹) <span class="text-red-500">*</span></label>
                                    <input type="number" name="credit_limit" required min="0" step="0.01" placeholder="e.g. 100000"
                                        class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-400 outline-none">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">Payment Terms (Days) <span class="text-red-500">*</span></label>
                                    <input type="number" name="payment_terms_days" required min="0" placeholder="e.g. 30"
                                        class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-400 outline-none">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">Price List</label>
                                    <select name="price_list_id" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-400 outline-none">
                                        <option value="">— Base Price —</option>
                                        @foreach($priceLists as $pl)
                                            <option value="{{ $pl->id }}">{{ $pl->code }} – {{ $pl->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">Preferred Warehouse</label>
                                    <select name="preferred_warehouse_id" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-400 outline-none">
                                        <option value="">— None —</option>
                                        @foreach($warehouses as $wh)
                                            <option value="{{ $wh->id }}">{{ $wh->code }} – {{ $wh->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="flex justify-end space-x-2 pt-2 border-t">
                                <button type="button" onclick="closeModal('modal-customer-add')"
                                    class="px-4 py-2 rounded-lg text-sm font-semibold border border-slate-300 text-slate-600 hover:bg-slate-50">Cancel</button>
                                <button type="submit" class="px-5 py-2 rounded-lg text-sm font-semibold bg-indigo-600 hover:bg-indigo-700 text-white shadow-sm">
                                    <i class="fa-solid fa-check mr-1"></i>Save Customer
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- EDIT CUSTOMER MODAL -->
                <div id="modal-customer-edit" class="hidden fixed inset-0 z-[9999] flex items-center justify-center">
                    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg mx-4 p-6 space-y-4">
                        <div class="flex justify-between items-center border-b pb-3">
                            <h3 class="text-base font-bold text-slate-900"><i class="fa-solid fa-pen-to-square text-amber-600 mr-2"></i>Edit Customer</h3>
                            <button onclick="closeModal('modal-customer-edit')" class="text-slate-400 hover:text-slate-700 text-xl">&times;</button>
                        </div>
                        <form id="form-customer-edit" action="" method="POST" class="space-y-3">
                            @csrf @method('PUT')
                            <div class="grid grid-cols-2 gap-3">
                                <div class="col-span-2">
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">Customer Code</label>
                                    <input type="text" id="edit-customer-code" readonly
                                        class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm bg-slate-50 text-slate-500 cursor-not-allowed font-mono font-bold">
                                </div>
                                <div class="col-span-2">
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">Name <span class="text-red-500">*</span></label>
                                    <input type="text" name="name" id="edit-customer-name" required maxlength="150"
                                        class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-400 outline-none">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">State <span class="text-red-500">*</span></label>
                                    <input type="text" name="state" id="edit-customer-state" required maxlength="100"
                                        class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-400 outline-none">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">GSTIN</label>
                                    <input type="text" name="gstin" id="edit-customer-gstin" maxlength="20"
                                        class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-400 outline-none">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">Credit Limit (₹) <span class="text-red-500">*</span></label>
                                    <input type="number" name="credit_limit" id="edit-customer-credit" required min="0" step="0.01"
                                        class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-400 outline-none">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">Payment Terms (Days) <span class="text-red-500">*</span></label>
                                    <input type="number" name="payment_terms_days" id="edit-customer-terms" required min="0"
                                        class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-400 outline-none">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">Price List</label>
                                    <select name="price_list_id" id="edit-customer-pricelist" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-400 outline-none">
                                        <option value="">— Base Price —</option>
                                        @foreach($priceLists as $pl)
                                            <option value="{{ $pl->id }}">{{ $pl->code }} – {{ $pl->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">Preferred Warehouse</label>
                                    <select name="preferred_warehouse_id" id="edit-customer-warehouse" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-400 outline-none">
                                        <option value="">— None —</option>
                                        @foreach($warehouses as $wh)
                                            <option value="{{ $wh->id }}">{{ $wh->code }} – {{ $wh->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">Status</label>
                                    <select name="is_active" id="edit-customer-active" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-400 outline-none">
                                        <option value="1">Active</option>
                                        <option value="0">Inactive</option>
                                    </select>
                                </div>
                            </div>
                            <div class="flex justify-end space-x-2 pt-2 border-t">
                                <button type="button" onclick="closeModal('modal-customer-edit')"
                                    class="px-4 py-2 rounded-lg text-sm font-semibold border border-slate-300 text-slate-600 hover:bg-slate-50">Cancel</button>
                                <button type="submit" class="px-5 py-2 rounded-lg text-sm font-semibold bg-amber-600 hover:bg-amber-700 text-white shadow-sm">
                                    <i class="fa-solid fa-check mr-1"></i>Update Customer
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                <script>
                function openEditCustomer(id, code, name, gstin, state, credit, terms, plId, whId, active) {
                    document.getElementById('form-customer-edit').action = '/web/customers/' + id;
                    document.getElementById('edit-customer-code').value = code;
                    document.getElementById('edit-customer-name').value = name;
                    document.getElementById('edit-customer-gstin').value = gstin || '';
                    document.getElementById('edit-customer-state').value = state;
                    document.getElementById('edit-customer-credit').value = credit;
                    document.getElementById('edit-customer-terms').value = terms;
                    document.getElementById('edit-customer-pricelist').value = plId || '';
                    document.getElementById('edit-customer-warehouse').value = whId || '';
                    document.getElementById('edit-customer-active').value = active;
                    openModal('modal-customer-edit');
                }
                </script>

            <!-- TAB 3: PRODUCTS -->
            @elseif($activeTab === 'products')
                <div class="space-y-4">
                    <!-- Header -->
                    <div class="flex justify-between items-center">
                        <div>
                            <h2 class="text-xl font-bold text-slate-900">Product Masters</h2>
                            <p class="text-xs text-slate-500">Products, HSN codes, GST rates, and packaging units</p>
                        </div>
                        @if(in_array('admin', $userRoleSlugs) || in_array('sales_manager', $userRoleSlugs))
                        <button onclick="openModal('modal-product-add')"
                            class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-semibold shadow-sm transition-colors flex items-center space-x-2">
                            <i class="fa-solid fa-plus"></i><span>Add New Product</span>
                        </button>
                        @endif
                    </div>

                    <!-- Table -->
                    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-xs">
                                <thead class="bg-slate-50 text-slate-600 uppercase font-semibold border-b">
                                    <tr>
                                        <th class="py-3 px-4">SKU</th>
                                        <th class="py-3 px-4">Name</th>
                                        <th class="py-3 px-4">HSN Code</th>
                                        <th class="py-3 px-4 text-center">GST Rate</th>
                                        <th class="py-3 px-4 text-right">Base Price</th>
                                        <th class="py-3 px-4 text-center">Unit</th>
                                        <th class="py-3 px-4 text-center">Status</th>                                        
                                        <th class="py-3 px-4 text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y text-slate-700">
                                    @forelse($products as $p)
                                        <tr class="hover:bg-slate-50">
                                            <td class="py-3 px-4 font-mono font-bold text-slate-900">{{ $p->sku }}</td>
                                            <td class="py-3 px-4 font-medium">{{ $p->name }}</td>
                                            <td class="py-3 px-4 font-mono text-slate-500">{{ $p->hsn_code }}</td>
                                            <td class="py-3 px-4 text-center">
                                                <span class="bg-blue-100 text-blue-800 px-2 py-0.5 rounded font-bold">{{ (float)$p->gst_rate }}%</span>
                                            </td>
                                            <td class="py-3 px-4 text-right font-mono font-bold text-slate-800">
                                                ₹{{ number_format($p->base_price ?? 0, 2) }}
                                            </td>
                                            <td class="py-3 px-4 text-center font-bold">{{ $p->unit }}</td>
                                            <td class="py-3 px-4 text-center">
                                                <span class="{{ $p->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-500' }} px-2 py-0.5 rounded-full font-bold text-[10px]">
                                                    {{ $p->is_active ? 'ACTIVE' : 'INACTIVE' }}
                                                </span>
                                            </td>                                          
                                            <td class="py-3 px-4 text-center">
                                                <div class="flex items-center justify-center space-x-2">
                                                    @if(in_array('admin', $userRoleSlugs) || in_array('sales_manager', $userRoleSlugs))
                                                    <button onclick="openEditProduct({{ $p->id }}, '{{ addslashes($p->name) }}', '{{ $p->hsn_code }}', {{ $p->gst_rate }}, '{{ $p->unit }}', {{ $p->base_price ?? 0 }}, {{ $p->has_gold_price ? 1 : 0 }}, {{ $p->gold_price ?? 0 }}, {{ $p->is_active ? 1 : 0 }})"
                                                        class="bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200 px-2.5 py-1 rounded text-[11px] font-semibold transition-colors">
                                                        <i class="fa-solid fa-pen-to-square mr-1"></i>Edit
                                                    </button>
                                                    <form action="{{ route('web.products.destroy', $p->id) }}" method="POST"
                                                        onsubmit="return confirm('Delete product {{ addslashes($p->name) }}?')">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 px-2.5 py-1 rounded text-[11px] font-semibold transition-colors">
                                                            <i class="fa-solid fa-trash mr-1"></i>Delete
                                                        </button>
                                                    </form>
                                                    @else
                                                    <span class="text-slate-400 text-[11px] italic">View only</span>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="9" class="text-center py-6 text-slate-400">No products found.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- ADD PRODUCT MODAL -->
                <div id="modal-product-add" class="hidden fixed inset-0 z-[9999] flex items-center justify-center">
                    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md mx-4 p-6 space-y-4">
                        <div class="flex justify-between items-center border-b pb-3">
                            <h3 class="text-base font-bold text-slate-900"><i class="fa-solid fa-box-open text-indigo-600 mr-2"></i>Add New Product</h3>
                            <button onclick="closeModal('modal-product-add')" class="text-slate-400 hover:text-slate-700 text-xl">&times;</button>
                        </div>
                        <form action="{{ route('web.products.store') }}" method="POST" class="space-y-3">
                            @csrf
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">SKU <span class="text-red-500">*</span></label>
                                    <input type="text" name="sku" required maxlength="50" placeholder="e.g. P006"
                                        class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-400 outline-none">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">HSN Code <span class="text-red-500">*</span></label>
                                    <input type="text" name="hsn_code" required maxlength="20" placeholder="e.g. 1902"
                                        class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-400 outline-none">
                                </div>
                                <div class="col-span-2">
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">Product Name <span class="text-red-500">*</span></label>
                                    <input type="text" name="name" required maxlength="255" placeholder="Full product name"
                                        class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-400 outline-none">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">GST Rate (%) <span class="text-red-500">*</span></label>
                                    <select name="gst_rate" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-400 outline-none">
                                        <option value="0">0%</option>
                                        <option value="5">5%</option>
                                        <option value="12">12%</option>
                                        <option value="18" selected>18%</option>
                                        <option value="28">28%</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">Unit <span class="text-red-500">*</span></label>
                                    <select name="unit" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-400 outline-none">
                                        <option value="PCS">PCS</option>
                                        <option value="BOX">BOX</option>
                                        <option value="KG">KG</option>
                                        <option value="LTR">LTR</option>
                                        <option value="MTR">MTR</option>
                                    </select>
                                </div>
                                <div class="col-span-2">
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">Base Price (₹) <span class="text-red-500">*</span></label>
                                    <input type="number" name="base_price" required min="0" step="0.01" placeholder="e.g. 250.00"
                                        class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-400 outline-none">
                                </div>

                                {{-- Gold Customer Price --}}
                                <div class="col-span-2">
                                    <label class="flex items-center space-x-2 cursor-pointer select-none">
                                        <input type="checkbox" name="has_gold_price" id="add-gold-chk" value="1"
                                            onchange="toggleGoldPrice('add-gold-price-wrap', this.checked)"
                                            class="rounded border-slate-300 text-amber-500 focus:ring-amber-400">
                                        <span class="text-xs font-semibold text-slate-600">Gold Customer Special Price</span>
                                        <span class="bg-amber-100 text-amber-700 text-[10px] px-1.5 py-0.5 rounded font-bold">GOLD</span>
                                    </label>
                                </div>
                                <div id="add-gold-price-wrap" class="col-span-2 hidden">
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">Gold Customer Price (₹) <span class="text-red-500">*</span></label>
                                    <input type="number" name="gold_price" id="add-gold-price" min="0" step="0.01" placeholder="e.g. 220.00"
                                        class="w-full border border-amber-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-amber-400 outline-none bg-amber-50">
                                </div>
                            </div>
                            <div class="flex justify-end space-x-2 pt-2 border-t">
                                <button type="button" onclick="closeModal('modal-product-add')"
                                    class="px-4 py-2 rounded-lg text-sm font-semibold border border-slate-300 text-slate-600 hover:bg-slate-50">Cancel</button>
                                <button type="submit" class="px-5 py-2 rounded-lg text-sm font-semibold bg-indigo-600 hover:bg-indigo-700 text-white shadow-sm">
                                    <i class="fa-solid fa-check mr-1"></i>Save Product
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- EDIT PRODUCT MODAL -->
                <div id="modal-product-edit" class="hidden fixed inset-0 z-[9999] flex items-center justify-center">
                    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md mx-4 p-6 space-y-4">
                        <div class="flex justify-between items-center border-b pb-3">
                            <h3 class="text-base font-bold text-slate-900"><i class="fa-solid fa-pen-to-square text-amber-600 mr-2"></i>Edit Product</h3>
                            <button onclick="closeModal('modal-product-edit')" class="text-slate-400 hover:text-slate-700 text-xl">&times;</button>
                        </div>
                        <form id="form-product-edit" action="" method="POST" class="space-y-3">
                            @csrf @method('PUT')
                            <div class="grid grid-cols-2 gap-3">
                                <div class="col-span-2">
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">Product Name *</label>
                                    <input type="text" name="name" id="edit-product-name" required maxlength="255"
                                        class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-400 outline-none">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">HSN Code *</label>
                                    <input type="text" name="hsn_code" id="edit-product-hsn" required maxlength="20"
                                        class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-400 outline-none">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">GST Rate (%) *</label>
                                    <select name="gst_rate" id="edit-product-gst" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-400 outline-none">
                                        <option value="0">0%</option>
                                        <option value="5">5%</option>
                                        <option value="12">12%</option>
                                        <option value="18">18%</option>
                                        <option value="28">28%</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">Unit *</label>
                                    <select name="unit" id="edit-product-unit" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-400 outline-none">
                                        <option value="PCS">PCS</option>
                                        <option value="BOX">BOX</option>
                                        <option value="KG">KG</option>
                                        <option value="LTR">LTR</option>
                                        <option value="MTR">MTR</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">Base Price (₹) *</label>
                                    <input type="number" name="base_price" id="edit-product-base-price" required min="0" step="0.01"
                                        class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-400 outline-none">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">Status</label>
                                    <select name="is_active" id="edit-product-active" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-400 outline-none">
                                        <option value="1">Active</option>
                                        <option value="0">Inactive</option>
                                    </select>
                                </div>

                                {{-- Gold Customer Price --}}
                                <div class="col-span-2">
                                    <label class="flex items-center space-x-2 cursor-pointer select-none">
                                        <input type="checkbox" name="has_gold_price" id="edit-gold-chk" value="1"
                                            onchange="toggleGoldPrice('edit-gold-price-wrap', this.checked)"
                                            class="rounded border-slate-300 text-amber-500 focus:ring-amber-400">
                                        <span class="text-xs font-semibold text-slate-600">Gold Customer Special Price</span>
                                        <span class="bg-amber-100 text-amber-700 text-[10px] px-1.5 py-0.5 rounded font-bold">GOLD</span>
                                    </label>
                                </div>
                                <div id="edit-gold-price-wrap" class="col-span-2 hidden">
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">Gold Customer Price (₹) <span class="text-red-500">*</span></label>
                                    <input type="number" name="gold_price" id="edit-gold-price" min="0" step="0.01"
                                        class="w-full border border-amber-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-amber-400 outline-none bg-amber-50">
                                </div>
                            </div>
                            <div class="flex justify-end space-x-2 pt-2 border-t">
                                <button type="button" onclick="closeModal('modal-product-edit')"
                                    class="px-4 py-2 rounded-lg text-sm font-semibold border border-slate-300 text-slate-600 hover:bg-slate-50">Cancel</button>
                                <button type="submit" class="px-5 py-2 rounded-lg text-sm font-semibold bg-amber-600 hover:bg-amber-700 text-white shadow-sm">
                                    <i class="fa-solid fa-check mr-1"></i>Update Product
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                <script>
                function openEditProduct(id, name, hsn, gst, unit, basePrice, hasGold, goldPrice, active) {
                    document.getElementById('form-product-edit').action = '/web/products/' + id;
                    document.getElementById('edit-product-name').value = name;
                    document.getElementById('edit-product-hsn').value = hsn;
                    document.getElementById('edit-product-gst').value = gst;
                    document.getElementById('edit-product-unit').value = unit;
                    document.getElementById('edit-product-base-price').value = basePrice;
                    document.getElementById('edit-product-active').value = active;

                    var chk = document.getElementById('edit-gold-chk');
                    chk.checked = !!hasGold;
                    toggleGoldPrice('edit-gold-price-wrap', !!hasGold);
                    document.getElementById('edit-gold-price').value = goldPrice || '';

                    openModal('modal-product-edit');
                }

                function toggleGoldPrice(wrapId, show) {
                    var wrap  = document.getElementById(wrapId);
                    var input = wrap ? wrap.querySelector('input[type=number]') : null;
                    if (!wrap) return;
                    if (show) {
                        wrap.classList.remove('hidden');
                        if (input) input.setAttribute('required', 'required');
                    } else {
                        wrap.classList.add('hidden');
                        if (input) { input.removeAttribute('required'); input.value = ''; }
                    }
                }
                </script>

            <!-- TAB 4: WAREHOUSES -->
            @elseif($activeTab === 'warehouses')
                <div class="space-y-4">
                    <!-- Header -->
                    <div class="flex justify-between items-center">
                        <div>
                            <h2 class="text-xl font-bold text-slate-900">Warehouses</h2>
                            <p class="text-xs text-slate-500">Storage locations scoped to {{ $company ? $company->name : '' }}</p>
                        </div>
                        @if(in_array('admin', $userRoleSlugs) || in_array('sales_manager', $userRoleSlugs))
                        <button onclick="openModal('modal-warehouse-add')"
                            class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-semibold shadow-sm transition-colors flex items-center space-x-2">
                            <i class="fa-solid fa-plus"></i><span>Add New Warehouse</span>
                        </button>
                        @endif
                    </div>

                    <!-- Cards grid -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        @forelse($warehouses as $wh)
                            <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm flex flex-col space-y-3">
                                <div class="flex items-start space-x-3">
                                    <div class="w-10 h-10 bg-indigo-100 text-indigo-700 rounded-lg flex items-center justify-center text-lg shrink-0">
                                        <i class="fa-solid fa-warehouse"></i>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="font-bold text-slate-900 truncate">{{ $wh->name }}</div>
                                        <div class="font-mono text-xs text-indigo-600 font-semibold mt-0.5">{{ $wh->code }}</div>
                                        <div class="text-[11px] text-slate-500 mt-1">{{ $company ? $company->code : '' }}</div>
                                    </div>
                                    <span class="{{ $wh->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-500' }} text-[10px] font-bold px-2 py-0.5 rounded-full">
                                        {{ $wh->is_active ? 'ACTIVE' : 'INACTIVE' }}
                                    </span>
                                </div>
                                <div class="flex space-x-2 pt-2 border-t border-slate-100">
                                    @if(in_array('admin', $userRoleSlugs) || in_array('sales_manager', $userRoleSlugs))
                                    <button onclick="openEditWarehouse({{ $wh->id }}, '{{ addslashes($wh->name) }}', {{ $wh->is_active ? 1 : 0 }})"
                                        class="flex-1 bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200 py-1.5 rounded text-xs font-semibold transition-colors text-center">
                                        <i class="fa-solid fa-pen-to-square mr-1"></i>Edit
                                    </button>
                                    <form action="{{ route('web.warehouses.destroy', $wh->id) }}" method="POST"
                                        onsubmit="return confirm('Delete warehouse {{ addslashes($wh->name) }}?')" class="flex-1">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="w-full bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 py-1.5 rounded text-xs font-semibold transition-colors">
                                            <i class="fa-solid fa-trash mr-1"></i>Delete
                                        </button>
                                    </form>
                                    @else
                                    <span class="text-slate-400 text-xs italic py-1.5">View only</span>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="col-span-3 text-center py-8 text-slate-400">No warehouses found.</div>
                        @endforelse
                    </div>
                </div>

                <!-- ADD WAREHOUSE MODAL -->
                <div id="modal-warehouse-add" class="hidden fixed inset-0 z-[9999] flex items-center justify-center">
                    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm mx-4 p-6 space-y-4">
                        <div class="flex justify-between items-center border-b pb-3">
                            <h3 class="text-base font-bold text-slate-900"><i class="fa-solid fa-warehouse text-indigo-600 mr-2"></i>Add New Warehouse</h3>
                            <button onclick="closeModal('modal-warehouse-add')" class="text-slate-400 hover:text-slate-700 text-xl">&times;</button>
                        </div>
                        <form action="{{ route('web.warehouses.store') }}" method="POST" class="space-y-3">
                            @csrf
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1">Warehouse Code *</label>
                                <input type="text" name="code" required maxlength="20" placeholder="e.g. WH-PUN"
                                    class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-400 outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1">Warehouse Name *</label>
                                <input type="text" name="name" required maxlength="100" placeholder="e.g. Pune"
                                    class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-400 outline-none">
                            </div>
                            <div class="flex justify-end space-x-2 pt-2 border-t">
                                <button type="button" onclick="closeModal('modal-warehouse-add')"
                                    class="px-4 py-2 rounded-lg text-sm font-semibold border border-slate-300 text-slate-600 hover:bg-slate-50">Cancel</button>
                                <button type="submit" class="px-5 py-2 rounded-lg text-sm font-semibold bg-indigo-600 hover:bg-indigo-700 text-white shadow-sm">
                                    <i class="fa-solid fa-check mr-1"></i>Save Warehouse
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- EDIT WAREHOUSE MODAL -->
                <div id="modal-warehouse-edit" class="hidden fixed inset-0 z-[9999] flex items-center justify-center">
                    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm mx-4 p-6 space-y-4">
                        <div class="flex justify-between items-center border-b pb-3">
                            <h3 class="text-base font-bold text-slate-900"><i class="fa-solid fa-pen-to-square text-amber-600 mr-2"></i>Edit Warehouse</h3>
                            <button onclick="closeModal('modal-warehouse-edit')" class="text-slate-400 hover:text-slate-700 text-xl">&times;</button>
                        </div>
                        <form id="form-warehouse-edit" action="" method="POST" class="space-y-3">
                            @csrf @method('PUT')
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1">Warehouse Name *</label>
                                <input type="text" name="name" id="edit-warehouse-name" required maxlength="100"
                                    class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-400 outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1">Status</label>
                                <select name="is_active" id="edit-warehouse-active" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-400 outline-none">
                                    <option value="1">Active</option>
                                    <option value="0">Inactive</option>
                                </select>
                            </div>
                            <div class="flex justify-end space-x-2 pt-2 border-t">
                                <button type="button" onclick="closeModal('modal-warehouse-edit')"
                                    class="px-4 py-2 rounded-lg text-sm font-semibold border border-slate-300 text-slate-600 hover:bg-slate-50">Cancel</button>
                                <button type="submit" class="px-5 py-2 rounded-lg text-sm font-semibold bg-amber-600 hover:bg-amber-700 text-white shadow-sm">
                                    <i class="fa-solid fa-check mr-1"></i>Update Warehouse
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                <script>
                function openEditWarehouse(id, name, active) {
                    document.getElementById('form-warehouse-edit').action = '/web/warehouses/' + id;
                    document.getElementById('edit-warehouse-name').value = name;
                    document.getElementById('edit-warehouse-active').value = active;
                    openModal('modal-warehouse-edit');
                }
                </script>

            <!-- TAB 5: PRICE LISTS -->
            @elseif($activeTab === 'price-lists')
                <div class="space-y-6">
                    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 space-y-4">
                        <div class="border-b pb-3">
                            <h2 class="text-lg font-bold text-slate-900">Price Lists & Product Pricing</h2>
                            <p class="text-xs text-slate-500">Base Price List & Customer-specific lists (e.g. GOLD)</p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            @foreach($priceLists as $pl)
                                @php
                                    // Index this list's items by product_id for quick lookup
                                    $plPriceMap = $pl->items->keyBy('product_id');
                                @endphp
                                <div class="border border-slate-200 rounded-xl overflow-hidden">
                                    <div class="bg-slate-50 px-4 py-3 border-b flex justify-between items-center">
                                        <div>
                                            <span class="font-bold text-slate-900">{{ $pl->name }}</span>
                                            <span class="font-mono text-xs text-indigo-600 font-bold ml-1">({{ $pl->code }})</span>
                                        </div>
                                        <div class="flex items-center space-x-2">
                                            <span class="text-[10px] text-slate-400">{{ $products->count() }} products</span>
                                            @if($pl->is_base)
                                                <span class="bg-indigo-100 text-indigo-800 text-[10px] px-2 py-0.5 rounded font-bold">DEFAULT BASE</span>
                                            @else
                                                <span class="bg-amber-100 text-amber-800 text-[10px] px-2 py-0.5 rounded font-bold">CUSTOMER SPECIAL</span>
                                            @endif
                                        </div>
                                    </div>
                                    <table class="w-full text-xs text-left">
                                        <thead class="bg-slate-50 border-b text-slate-500 uppercase font-semibold">
                                            <tr>
                                                <th class="py-2 px-3">SKU</th>
                                                <th class="py-2 px-3">Product Name</th>
                                                <th class="py-2 px-3 text-center">Unit</th>
                                                <th class="py-2 px-3 text-center">GST</th>
                                                <th class="py-2 px-3 text-right">Price (₹)</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y">
                                            @foreach($products as $prod)
                                                @php
                                                    $plItem    = $plPriceMap->get($prod->id);
                                                    $hasCustom = $plItem !== null;
                                                    $price     = $hasCustom
                                                        ? (float)$plItem->price
                                                        : (float)($prod->base_price ?? 0);
                                                @endphp
                                                <tr class="hover:bg-slate-50 {{ !$prod->is_active ? 'opacity-50' : '' }}">
                                                    <td class="py-2 px-3 font-mono font-bold text-slate-800">{{ $prod->sku }}</td>
                                                    <td class="py-2 px-3 text-slate-700">
                                                        {{ $prod->name }}
                                                        @if(!$prod->is_active)
                                                            <span class="ml-1 text-[9px] bg-slate-100 text-slate-400 px-1 py-0.5 rounded font-bold">INACTIVE</span>
                                                        @endif
                                                    </td>
                                                    <td class="py-2 px-3 text-center text-slate-500 font-medium">{{ $prod->unit }}</td>
                                                    <td class="py-2 px-3 text-center">
                                                        <span class="bg-blue-50 text-blue-700 px-1.5 py-0.5 rounded text-[10px] font-bold">{{ (float)$prod->gst_rate }}%</span>
                                                    </td>
                                                    <td class="py-2 px-3 text-right">
                                                        @if($hasCustom)
                                                            <span class="font-bold text-slate-900">₹{{ number_format($price, 2) }}</span>
                                                        @else
                                                            <span class="font-semibold text-slate-400" title="Falling back to product base price">
                                                                ₹{{ number_format($price, 2) }}
                                                                <span class="text-[9px] ml-0.5 bg-slate-100 text-slate-400 px-1 py-0.5 rounded">BASE</span>
                                                            </span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Promotions -->
                    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 space-y-4">
                        <div class="border-b pb-3">
                            <h2 class="text-lg font-bold text-slate-900">Active Promotions & Free Goods Rules</h2>
                            <p class="text-xs text-slate-500">Time-bound percentage discounts & Buy-X-Get-Y promotions</p>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-xs">
                                <thead class="bg-slate-50 text-slate-600 uppercase font-semibold border-b">
                                    <tr>
                                        <th class="py-3 px-4">Promo Code</th>
                                        <th class="py-3 px-4">Type</th>
                                        <th class="py-3 px-4">Target Product</th>
                                        <th class="py-3 px-4">Rule / Benefit</th>
                                        <th class="py-3 px-4">Validity Period</th>
                                        <th class="py-3 px-4 text-center">Status on 2026-11-23</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y text-slate-700">
                                    @foreach($promotions as $promo)
                                        @php $isValidToday = $promo->isValidOn('2026-11-23'); @endphp
                                        <tr class="hover:bg-slate-50">
                                            <td class="py-3 px-4 font-mono font-bold text-indigo-700">{{ $promo->code }}</td>
                                            <td class="py-3 px-4">
                                                <span class="bg-slate-100 text-slate-700 px-2 py-0.5 rounded text-[10px] font-bold">{{ $promo->type }}</span>
                                            </td>
                                            <td class="py-3 px-4 font-medium">{{ $promo->product->sku }} - {{ $promo->product->name }}</td>
                                            <td class="py-3 px-4 font-semibold">
                                                @if($promo->type === 'PERCENT')
                                                    {{ (float)$promo->discount_percentage }}% Off
                                                @else
                                                    Buy {{ $promo->buy_qty }}, Get {{ $promo->get_free_qty }} Free
                                                @endif
                                            </td>
                                            <td class="py-3 px-4 text-slate-500">
                                                {{ $promo->valid_from->format('Y-m-d') }} &rarr; {{ $promo->valid_to->format('Y-m-d') }}
                                            </td>
                                            <td class="py-3 px-4 text-center">
                                                @if($isValidToday)
                                                    <span class="bg-emerald-100 text-emerald-800 px-2 py-0.5 rounded-full font-bold text-[10px]">ACTIVE</span>
                                                @else
                                                    <span class="bg-rose-100 text-rose-800 px-2 py-0.5 rounded-full font-bold text-[10px]">EXPIRED (IGNORED)</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            <!-- TAB 6: USER MANAGEMENT & ROLES -->
            @elseif($activeTab === 'user-management' || $activeTab === 'roles-permissions')
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 space-y-4">
                    <div class="flex justify-between items-center border-b pb-3">
                        <div>
                            <h2 class="text-lg font-bold text-slate-900">User Management & Role Permissions</h2>
                            <p class="text-xs text-slate-500">User accounts, company assignments, and RBAC roles</p>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-slate-50 text-slate-600 uppercase font-semibold border-b">
                                <tr>
                                    <th class="py-3 px-4">Name</th>
                                    <th class="py-3 px-4">Email</th>
                                    <th class="py-3 px-4">Company</th>
                                    <th class="py-3 px-4">Assigned Roles</th>
                                    <th class="py-3 px-4 text-center">Role Capabilities</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y text-slate-700">
                                @foreach($allDemoUsers as $u)
                                    <tr class="hover:bg-slate-50 {{ $user && $user->id === $u->id ? 'bg-indigo-50/40 font-medium' : '' }}">
                                        <td class="py-3 px-4 font-bold text-slate-900">{{ $u->name }}</td>
                                        <td class="py-3 px-4 font-mono text-slate-600">{{ $u->email }}</td>
                                        <td class="py-3 px-4">
                                            <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $u->company->code === 'NOVA-GJ' ? 'bg-emerald-100 text-emerald-800' : 'bg-blue-100 text-blue-800' }}">
                                                {{ $u->company->code }}
                                            </span>
                                        </td>
                                        <td class="py-3 px-4">
                                            @foreach($u->roles as $r)
                                                <span class="bg-slate-800 text-slate-200 px-2 py-0.5 rounded text-[10px] font-semibold mr-1">{{ $r->name }}</span>
                                            @endforeach
                                        </td>
                                        <td class="py-3 px-4 text-center text-slate-500 text-[11px]">
                                            @if($u->isSalesManager())
                                                Release credit holds, pricing & promotions
                                            @elseif($u->isSalesExecutive())
                                                Create & confirm sales orders
                                            @elseif($u->isWarehouse())
                                                Inward goods, pick & ship orders
                                            @elseif($u->isAccounts())
                                                Invoices, payments, credit notes
                                            @elseif($u->isAdmin())
                                                Full administration & masters
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

            <!-- TAB 7: SALES ORDERS -->
            @elseif($activeTab === 'sales-orders')
                <div class="space-y-6">
                    <!-- Create Order Form -->
                    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
                        <div class="flex items-center justify-between border-b pb-3 mb-4">
                            <div class="flex items-center space-x-2">
                                <i class="fa-solid fa-file-circle-plus text-indigo-600 text-lg"></i>
                                <h2 class="text-base font-bold text-slate-900">Create & Confirm Sales Order</h2>
                            </div>
                            <span class="text-xs text-slate-500">Atomic credit check & preferred warehouse stock reservation</span>
                        </div>

                        <form action="{{ route('web.orders.create') }}" method="POST" class="space-y-4">
                            @csrf
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-medium text-slate-700 mb-1">Customer *</label>
                                    <select name="customer_id" id="so-customer" required class="w-full bg-slate-50 border border-slate-300 rounded-lg px-3 py-2 text-xs focus:ring-2 focus:ring-indigo-500 outline-none">
                                        <option value="">-- Select Customer --</option>
                                        @foreach($customers as $c)
                                            <option value="{{ $c->id }}" data-state="{{ strtolower(trim($c->state)) }}">
                                                {{ $c->code }} - {{ $c->name }} ({{ $c->state }} | Limit: ₹{{ number_format($c->credit_limit, 0) }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-xs font-medium text-slate-700 mb-1">Order Date *</label>
                                    <input type="date" name="order_date" value="2026-11-23" required class="w-full bg-slate-50 border border-slate-300 rounded-lg px-3 py-2 text-xs focus:ring-2 focus:ring-indigo-500 outline-none">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                <div class="sm:col-span-2">
                                    <label class="block text-xs font-medium text-slate-700 mb-1">Product *</label>
                                    <select name="product_id" id="so-product" required class="w-full bg-slate-50 border border-slate-300 rounded-lg px-3 py-2 text-xs focus:ring-2 focus:ring-indigo-500 outline-none">
                                        <option value="">-- Select Product --</option>
                                        @foreach($products as $p)
                                            <option value="{{ $p->id }}"
                                                data-baseprice="{{ number_format($p->base_price ?? 0, 4, '.', '') }}"
                                                data-gst="{{ (float)$p->gst_rate }}">
                                                {{ $p->sku }} - {{ $p->name }} (GST {{ $p->gst_rate }}% | Unit: {{ $p->unit }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-xs font-medium text-slate-700 mb-1">Quantity *</label>
                                    <input type="number" name="qty" id="so-qty" step="1" min="1" value="" required class="w-full bg-slate-50 border border-slate-300 rounded-lg px-3 py-2 text-xs focus:ring-2 focus:ring-indigo-500 outline-none">
                                </div>
                            </div>

                            {{-- ── PHP builds a customer→product price map for JS ── --}}
                            @php
                                $companyState = strtolower(trim($company ? $company->state : ''));

                                // Index all price list items by [price_list_id][product_id] = price
                                $plItemMap = [];
                                foreach ($priceLists as $pl) {
                                    foreach ($pl->items as $item) {
                                        $plItemMap[$pl->id][$item->product_id] = (float)$item->price;
                                    }
                                }

                                // Build base prices from base price list or products.base_price
                                $basePriceList = $priceLists->firstWhere('is_base', true);
                                $productBaseMap = [];
                                foreach ($products as $p) {
                                    $bp = ($basePriceList && isset($plItemMap[$basePriceList->id][$p->id]))
                                        ? $plItemMap[$basePriceList->id][$p->id]
                                        : (float)($p->base_price ?? 0);
                                    $productBaseMap[$p->id] = $bp;
                                }

                                // Per-customer price map
                                $customerPriceMap = [];
                                foreach ($customers as $c) {
                                    $custState    = strtolower(trim($c->state));
                                    $isInterState = ($custState !== $companyState);
                                    $prods = [];
                                    foreach ($products as $p) {
                                        // Start with base price
                                        $unitPrice = $productBaseMap[$p->id] ?? 0;
                                        // Override with customer price list if assigned
                                        if ($c->price_list_id && isset($plItemMap[$c->price_list_id][$p->id])) {
                                            $unitPrice = $plItemMap[$c->price_list_id][$p->id];
                                        }
                                        // Build slab array sorted desc by min_qty
                                        $slabs = $p->quantitySlabs
                                            ->where('is_active', true)
                                            ->sortByDesc('min_qty')
                                            ->map(fn($s) => [
                                                'min_qty'  => (int)$s->min_qty,
                                                'discount' => (float)$s->discount_percentage,
                                            ])->values()->toArray();

                                        // Active promotions for this product on today's order date
                                        $orderDateForPromo = '2026-11-23';
                                        $activePromos = $promotions
                                            ->where('product_id', $p->id)
                                            ->filter(fn($pr) => $pr->isValidOn($orderDateForPromo) && $pr->is_active);

                                        $percentPromo = $activePromos->firstWhere('type', 'PERCENT');
                                        $bxgyPromo    = $activePromos->firstWhere('type', 'BUY_X_GET_Y');

                                        $prods[$p->id] = [
                                            'price' => round($unitPrice, 4),
                                            'gst'   => (float)$p->gst_rate,
                                            'slabs' => $slabs,
                                            'promo_percent' => $percentPromo ? [
                                                'code'     => $percentPromo->code,
                                                'discount' => (float)$percentPromo->discount_percentage,
                                            ] : null,
                                            'promo_bxgy' => $bxgyPromo ? [
                                                'code'      => $bxgyPromo->code,
                                                'buy_qty'   => (int)$bxgyPromo->buy_qty,
                                                'free_qty'  => (int)$bxgyPromo->get_free_qty,
                                            ] : null,
                                        ];
                                    }
                                    $customerPriceMap[$c->id] = [
                                        'interState' => $isInterState,
                                        'products'   => $prods,
                                    ];
                                }
                            @endphp

                            <!-- Order Totals Preview -->
                            <div id="so-totals-box" class="hidden rounded-xl border border-slate-200 overflow-hidden">
                                <div class="bg-slate-50 px-4 py-2 border-b flex items-center space-x-2">
                                    <i class="fa-solid fa-calculator text-indigo-500 text-xs"></i>
                                    <span class="text-xs font-semibold text-slate-600 uppercase tracking-wide">Order Summary</span>
                                </div>
                                <div class="divide-y divide-slate-100">
                                    <div class="flex items-center justify-between px-4 py-2.5">
                                        <div class="text-xs text-slate-500">
                                            <span id="so-price-label" class="font-medium text-slate-700"></span>
                                            <span id="so-pricelist-badge" class="ml-2 hidden bg-amber-100 text-amber-700 px-1.5 py-0.5 rounded text-[10px] font-bold"></span>
                                        </div>
                                        <span id="so-gross-display" class="text-sm font-semibold text-slate-800 font-mono">₹0.00</span>
                                    </div>
                                    <div id="so-slab-row" class="hidden flex items-center justify-between px-4 py-2.5 bg-amber-50">
                                        <div class="text-xs text-amber-700 flex items-center space-x-1">
                                            <i class="fa-solid fa-layer-group text-amber-500"></i>
                                            <span id="so-slab-label">Qty Slab Discount</span>
                                        </div>
                                        <span id="so-slab-display" class="text-sm font-semibold text-amber-700 font-mono"></span>
                                    </div>
                                    <div id="so-after-slab-row" class="hidden flex items-center justify-between px-4 py-2.5">
                                        <div class="text-xs text-slate-500">Taxable Amount</div>
                                        <span id="so-after-slab-display" class="text-sm font-semibold text-slate-800 font-mono">₹0.00</span>
                                    </div>
                                    {{-- Promo percent discount row --}}
                                    <div id="so-promo-row" class="hidden flex items-center justify-between px-4 py-2.5 bg-emerald-50">
                                        <div class="text-xs text-emerald-700 flex items-center space-x-1">
                                            <i class="fa-solid fa-tag text-emerald-500"></i>
                                            <span id="so-promo-label">Promo Discount</span>
                                        </div>
                                        <span id="so-promo-display" class="text-sm font-semibold text-emerald-700 font-mono"></span>
                                    </div>
                                    {{-- BUY X GET Y free goods row --}}
                                    <div id="so-bxgy-row" class="hidden flex items-center justify-between px-4 py-2.5 bg-violet-50">
                                        <div class="text-xs text-violet-700 flex items-center space-x-1">
                                            <i class="fa-solid fa-gift text-violet-500"></i>
                                            <span id="so-bxgy-label">Free Goods</span>
                                        </div>
                                        <span class="text-sm font-semibold text-violet-700 font-mono" id="so-bxgy-display">FREE</span>
                                    </div>
                                    {{-- Taxable after all discounts --}}
                                    <div id="so-taxable-row" class="hidden flex items-center justify-between px-4 py-2.5">
                                        <div class="text-xs text-slate-500 font-medium">Net Taxable Amount</div>
                                        <span id="so-taxable-display" class="text-sm font-semibold text-slate-800 font-mono">₹0.00</span>
                                    </div>
                                    <div class="flex items-center justify-between px-4 py-2.5">
                                        <div class="text-xs text-slate-500 flex items-center space-x-1">
                                            <span id="so-gst-type-label" class="text-slate-500">GST</span>
                                            <span id="so-gst-rate-label" class="bg-blue-100 text-blue-700 px-1.5 py-0.5 rounded font-bold text-[10px]">0%</span>
                                        </div>
                                        <span id="so-gst-display" class="text-sm font-semibold text-blue-700 font-mono">₹0.00</span>
                                    </div>
                                    <div class="flex items-center justify-between px-4 py-3 bg-indigo-50">
                                        <div class="text-xs font-bold text-slate-700 uppercase tracking-wide">Grand Total</div>
                                        <span id="so-grand-display" class="text-base font-bold text-indigo-700 font-mono">₹0.00</span>
                                    </div>
                                </div>
                            </div>

                            <script>
                            (function() {
                                // PHP-generated price map
                                var PRICE_MAP = @json($customerPriceMap);

                                function fmt(n) {
                                    return '₹' + n.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                                }

                                function getBestSlab(slabs, qty) {
                                    // slabs sorted desc by min_qty — first match wins
                                    for (var i = 0; i < slabs.length; i++) {
                                        if (qty >= slabs[i].min_qty) return slabs[i];
                                    }
                                    return null;
                                }

                                function calcOrder() {
                                    var custSel = document.getElementById('so-customer');
                                    var prodSel = document.getElementById('so-product');
                                    var qtyEl   = document.getElementById('so-qty');
                                    var box     = document.getElementById('so-totals-box');

                                    var custId = custSel ? custSel.value : '';
                                    var prodId = prodSel ? prodSel.value : '';
                                    var qty    = parseFloat(qtyEl ? qtyEl.value : 0) || 0;

                                    if (!custId || !prodId || qty <= 0) {
                                        box.classList.add('hidden');
                                        return;
                                    }

                                    // Look up per-customer price + slabs
                                    var custData = PRICE_MAP[custId] || null;
                                    var prodOpt  = prodSel.options[prodSel.selectedIndex];
                                    var basePrice = prodOpt ? parseFloat(prodOpt.getAttribute('data-baseprice') || 0) : 0;
                                    var gstRate   = prodOpt ? parseFloat(prodOpt.getAttribute('data-gst') || 0) : 0;

                                    var listPrice    = basePrice;
                                    var isInterState = false;
                                    var hasPriceList = false;
                                    var slabs        = [];

                                    if (custData) {
                                        isInterState = custData.interState;
                                        var pd = custData.products[prodId];
                                        if (pd) {
                                            listPrice    = pd.price;
                                            gstRate      = pd.gst;
                                            hasPriceList = (Math.abs(listPrice - basePrice) > 0.001);
                                            slabs        = pd.slabs || [];
                                        }
                                    }

                                    // ── Step 3: Slab discount ──
                                    var slab     = getBestSlab(slabs, qty);
                                    var slabPct  = slab ? slab.discount : 0;
                                    var gross    = Math.round(listPrice * qty * 100) / 100;
                                    var slabDisc = slabPct > 0 ? Math.round(gross * (slabPct / 100) * 100) / 100 : 0;
                                    var afterSlab = Math.round((gross - slabDisc) * 100) / 100;

                                    // ── Step 4: Percentage promo ──
                                    var promoPercent = pd ? (pd.promo_percent || null) : null;
                                    var promoPct     = promoPercent ? promoPercent.discount : 0;
                                    var promoDisc    = promoPct > 0 ? Math.round(afterSlab * (promoPct / 100) * 100) / 100 : 0;
                                    var taxable      = Math.round((afterSlab - promoDisc) * 100) / 100;

                                    // ── Step 5: BUY X GET Y free goods ──
                                    var promoBxgy = pd ? (pd.promo_bxgy || null) : null;
                                    var freeQty   = 0;
                                    if (promoBxgy && promoBxgy.buy_qty > 0) {
                                        freeQty = Math.floor(qty / promoBxgy.buy_qty) * promoBxgy.free_qty;
                                    }

                                    var gstAmount = Math.round(taxable * (gstRate / 100) * 100) / 100;
                                    var grand     = Math.round((taxable + gstAmount) * 100) / 100;

                                    // ── Price row ──
                                    document.getElementById('so-price-label').textContent =
                                        qty + ' × ₹' + listPrice.toLocaleString('en-IN', { minimumFractionDigits: 2 });
                                    var badge = document.getElementById('so-pricelist-badge');
                                    badge.textContent = hasPriceList ? 'GOLD PRICE' : '';
                                    hasPriceList ? badge.classList.remove('hidden') : badge.classList.add('hidden');
                                    document.getElementById('so-gross-display').textContent = fmt(gross);

                                    // ── Slab row ──
                                    var slabRow      = document.getElementById('so-slab-row');
                                    var afterSlabRow = document.getElementById('so-after-slab-row');
                                    var anyDiscount  = slabPct > 0 || promoPct > 0;
                                    if (slabPct > 0) {
                                        document.getElementById('so-slab-label').textContent =
                                            'Slab Discount (' + slabPct + '% for qty ≥ ' + slab.min_qty + ')';
                                        document.getElementById('so-slab-display').textContent = '− ' + fmt(slabDisc);
                                        slabRow.classList.remove('hidden');
                                        document.getElementById('so-after-slab-display').textContent = fmt(afterSlab);
                                        anyDiscount ? afterSlabRow.classList.remove('hidden') : afterSlabRow.classList.add('hidden');
                                    } else {
                                        slabRow.classList.add('hidden');
                                        afterSlabRow.classList.add('hidden');
                                    }

                                    // ── Promo % row ──
                                    var promoRow = document.getElementById('so-promo-row');
                                    if (promoPct > 0) {
                                        document.getElementById('so-promo-label').textContent =
                                            '[' + promoPercent.code + '] ' + promoPct + '% Promo Discount';
                                        document.getElementById('so-promo-display').textContent = '− ' + fmt(promoDisc);
                                        promoRow.classList.remove('hidden');
                                    } else {
                                        promoRow.classList.add('hidden');
                                    }

                                    // ── BUY X GET Y row ──
                                    var bxgyRow = document.getElementById('so-bxgy-row');
                                    if (freeQty > 0) {
                                        document.getElementById('so-bxgy-label').textContent =
                                            '[' + promoBxgy.code + '] Buy ' + promoBxgy.buy_qty
                                            + ' Get ' + promoBxgy.free_qty + ' Free → '
                                            + freeQty + ' unit(s) FREE';
                                        bxgyRow.classList.remove('hidden');
                                    } else {
                                        bxgyRow.classList.add('hidden');
                                    }

                                    // ── Net taxable row (shown when any discount applies) ──
                                    var taxableRow = document.getElementById('so-taxable-row');
                                    if (anyDiscount) {
                                        document.getElementById('so-taxable-display').textContent = fmt(taxable);
                                        taxableRow.classList.remove('hidden');
                                    } else {
                                        taxableRow.classList.add('hidden');
                                    }

                                    // ── GST row ──
                                    document.getElementById('so-gst-type-label').textContent =
                                        isInterState ? 'IGST' : 'CGST + SGST';
                                    document.getElementById('so-gst-rate-label').textContent = gstRate + '%';
                                    document.getElementById('so-gst-display').textContent = fmt(gstAmount);

                                    // ── Grand total ──
                                    document.getElementById('so-grand-display').textContent = fmt(grand);

                                    box.classList.remove('hidden');
                                }

                                document.addEventListener('DOMContentLoaded', function() {
                                    document.getElementById('so-customer').addEventListener('change', calcOrder);
                                    document.getElementById('so-product').addEventListener('change',  calcOrder);
                                    document.getElementById('so-qty').addEventListener('input',       calcOrder);
                                });
                            })();
                            </script>

                            <div class="flex items-center justify-between pt-2">
                                <label class="flex items-center space-x-2 cursor-pointer text-xs text-slate-700">
                                    <input type="checkbox" name="confirm_now" value="1" checked class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                                    <span>Confirm immediately (Credit limit check & multi-warehouse reservation)</span>
                                </label>

                                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium px-4 py-2 rounded-lg text-xs transition-colors shadow-sm flex items-center space-x-2">
                                    <i class="fa-solid fa-paper-plane"></i>
                                    <span>Submit Order</span>
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Orders Table -->
                    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
                        <div class="px-5 py-4 border-b flex justify-between items-center">
                            <h3 class="text-base font-bold text-slate-900">Sales Order History</h3>
                            <span class="text-xs bg-slate-100 text-slate-600 px-3 py-1 rounded-full font-medium">Total: {{ $orders->count() }} Orders</span>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-xs">
                                <thead class="bg-slate-50 text-slate-600 uppercase font-semibold border-b">
                                    <tr>
                                        <th class="py-3 px-4">Order #</th>
                                        <th class="py-3 px-4">Customer</th>
                                        <th class="py-3 px-4">Date</th>
                                        <th class="py-3 px-4">Status</th>
                                        <th class="py-3 px-4">Ordered Items & Discounts</th>
                                        <th class="py-3 px-4">Warehouse Stock Reservation</th>
                                        <th class="py-3 px-4 text-right">Total Amount</th>
                                        <th class="py-3 px-4 text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y text-slate-700">
                                    @forelse($orders as $ord)
                                        <tr class="hover:bg-slate-50">
                                            <td class="py-3 px-4 font-bold text-slate-900">{{ $ord->order_number }}</td>
                                            <td class="py-3 px-4">
                                                <div class="font-medium text-slate-900">{{ $ord->customer->name }}</div>
                                                <div class="text-[11px] text-slate-400">{{ $ord->customer->code }} ({{ $ord->customer->state }})</div>
                                            </td>
                                            <td class="py-3 px-4 text-slate-500">{{ $ord->order_date->format('Y-m-d') }}</td>
                                            <td class="py-3 px-4">
                                                @if($ord->status === 'CONFIRMED')
                                                    <span class="bg-emerald-100 text-emerald-800 text-[11px] px-2 py-0.5 rounded-full font-bold">CONFIRMED</span>
                                                @elseif($ord->status === 'CREDIT_HOLD')
                                                    <span class="bg-amber-100 text-amber-800 text-[11px] px-2 py-0.5 rounded-full font-bold" title="{{ $ord->hold_reason }}">CREDIT_HOLD</span>
                                                @elseif($ord->status === 'CANCELLED')
                                                    <span class="bg-red-100 text-red-700 text-[11px] px-2 py-0.5 rounded-full font-bold">CANCELLED</span>
                                                @else
                                                    <span class="bg-blue-100 text-blue-800 text-[11px] px-2 py-0.5 rounded-full font-bold">{{ $ord->status }}</span>
                                                @endif
                                            </td>
                                            <td class="py-3 px-4">
                                                <ul class="space-y-1">
                                                    @foreach($ord->items as $it)
                                                        <li class="text-[11px]">
                                                            @if($it->is_free_item)
                                                                <span class="bg-indigo-100 text-indigo-700 px-1 py-0.5 rounded font-semibold">FREE</span>
                                                            @endif
                                                            <strong>{{ (float)$it->ordered_qty }}</strong> &times; {{ $it->product->sku }}
                                                            @if(!$it->is_free_item)
                                                                @ ₹{{ number_format($it->unit_price, 2) }}
                                                                @if($it->slab_discount_percent > 0)
                                                                    <span class="text-amber-600 font-medium">(-{{ $it->slab_discount_percent }}% slab)</span>
                                                                @endif
                                                                @if($it->promo_discount_percent > 0)
                                                                    <span class="text-emerald-600 font-medium">(-{{ $it->promo_discount_percent }}% promo)</span>
                                                                @endif
                                                            @endif
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            </td>
                                            <td class="py-3 px-4">
                                                @if($ord->status === 'CREDIT_HOLD')
                                                    <span class="text-amber-600 text-xs italic">Held (No stock reserved)</span>
                                                @elseif($ord->reservations->count() > 0 || $ord->items->sum('backordered_qty') > 0)
                                                    <div class="space-y-0.5">
                                                        @foreach($ord->reservations as $res)
                                                            <div class="text-[11px] text-emerald-700">
                                                                <i class="fa-solid fa-warehouse mr-1 text-[10px]"></i>
                                                                {{ $res->warehouse->code }}: <strong>{{ (float)$res->reserved_qty }}</strong> units
                                                            </div>
                                                        @endforeach
                                                        @foreach($ord->items->where('backordered_qty', '>', 0) as $bo)
                                                            <div class="text-[11px] text-rose-600 font-semibold">
                                                                <i class="fa-solid fa-clock-rotate-left mr-1 text-[10px]"></i>
                                                                Backordered: {{ (float)$bo->backordered_qty }} units ({{ $bo->product->sku }})
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                @else
                                                    <span class="text-slate-400 italic">None</span>
                                                @endif
                                            </td>
                                            <td class="py-3 px-4 text-right font-bold text-slate-900">
                                                ₹{{ number_format($ord->total_amount, 2) }}
                                            </td>
                                            <td class="py-3 px-4 text-center">
                                                <div class="flex items-center justify-center space-x-2">
                                                    @if($ord->status === 'CREDIT_HOLD')
                                                        <form action="{{ route('web.orders.release', $ord->id) }}" method="POST" onsubmit="var c = prompt('Enter mandatory Sales Manager release comment:'); if(!c) return false; this.comment.value = c;">
                                                            @csrf
                                                            <input type="hidden" name="comment" value="">
                                                            <button type="submit" class="bg-amber-600 hover:bg-amber-700 text-white text-[11px] font-medium px-2 py-1 rounded shadow-sm" title="Release from credit hold (Sales Manager)">
                                                                <i class="fa-solid fa-unlock mr-1"></i> Release
                                                            </button>
                                                        </form>
                                                    @endif

                                                    @if(in_array($ord->status, ['DRAFT', 'CONFIRMED', 'CREDIT_HOLD']))
                                                        <form action="{{ route('web.orders.cancel', $ord->id) }}" method="POST" onsubmit="return confirm('Cancel order and release stock reservations?');">
                                                            @csrf
                                                            <input type="hidden" name="reason" value="Customer request">
                                                            <button type="submit" class="text-slate-400 hover:text-rose-600 p-1" title="Cancel Order">
                                                                <i class="fa-solid fa-ban"></i>
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="8" class="text-center py-6 text-slate-400">No orders placed yet.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            <!-- TAB 8: STOCK OVERVIEW & MOVEMENTS -->
            @elseif($activeTab === 'stock-overview' || $activeTab === 'stock-movements' || $activeTab === 'fifo-layers' || $activeTab === 'stock-adjustments')
                <div class="space-y-6">
                    <!-- Inward Form -->
                    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
                        <div class="flex items-center justify-between border-b pb-3 mb-4">
                            <div class="flex items-center space-x-2">
                                <i class="fa-solid fa-truck-ramp-box text-emerald-600 text-lg"></i>
                                <h2 class="text-base font-bold text-slate-900">Record Stock Inward (Warehouse Role)</h2>
                            </div>
                            <span class="text-xs text-slate-500">Creates FIFO cost layer and auto-allocates backorders</span>
                        </div>

                        <form action="{{ route('web.inventory.inward') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-5 gap-3">
                            @csrf
                            <div>
                                <label class="block text-xs font-medium text-slate-700 mb-1">Warehouse *</label>
                                <select name="warehouse_id" required class="w-full bg-slate-50 border border-slate-300 rounded-lg px-3 py-1.5 text-xs focus:ring-2 focus:ring-indigo-500 outline-none">
                                    @foreach($warehouses as $wh)
                                        <option value="{{ $wh->id }}">{{ $wh->code }} - {{ $wh->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-slate-700 mb-1">Product *</label>
                                <select name="product_id" required class="w-full bg-slate-50 border border-slate-300 rounded-lg px-3 py-1.5 text-xs focus:ring-2 focus:ring-indigo-500 outline-none">
                                    @foreach($products as $p)
                                        <option value="{{ $p->id }}">{{ $p->sku }} - {{ $p->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-slate-700 mb-1">Quantity *</label>
                                <input type="number" name="qty" step="1" min="1" value="" required class="w-full bg-slate-50 border border-slate-300 rounded-lg px-3 py-1.5 text-xs focus:ring-2 focus:ring-indigo-500 outline-none">
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-slate-700 mb-1">Unit Cost (₹) *</label>
                                <input type="number" name="unit_cost" step="0.0001" min="0" value="" required class="w-full bg-slate-50 border border-slate-300 rounded-lg px-3 py-1.5 text-xs focus:ring-2 focus:ring-indigo-500 outline-none">
                            </div>

                            <div class="sm:pt-5">
                                <input type="hidden" name="inward_date" value="2026-11-23">
                                <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-medium py-2 rounded-lg text-xs transition-colors shadow-sm flex items-center justify-center space-x-1">
                                    <i class="fa-solid fa-plus"></i>
                                    <span>Receive Inward</span>
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Stock Summaries Table -->
                    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
                        <div class="px-5 py-4 border-b flex justify-between items-center">
                            <h3 class="text-base font-bold text-slate-900">Current Warehouse Stock Levels</h3>
                            <span class="text-xs text-slate-500">Available = On Hand − Reserved (Invariant: Never &lt; 0)</span>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-xs">
                                <thead class="bg-slate-50 text-slate-600 uppercase font-semibold border-b">
                                    <tr>
                                        <th class="py-3 px-4">Warehouse</th>
                                        <th class="py-3 px-4">SKU</th>
                                        <th class="py-3 px-4">Product Name</th>
                                        <th class="py-3 px-4 text-right">On Hand Qty</th>
                                        <th class="py-3 px-4 text-right">Reserved Qty</th>
                                        <th class="py-3 px-4 text-right">Available Qty</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y text-slate-700">
                                    @forelse($stockSummaries as $s)
                                        <tr class="hover:bg-slate-50">
                                            <td class="py-3 px-4 font-bold text-slate-900">{{ $s->warehouse->code }} ({{ $s->warehouse->name }})</td>
                                            <td class="py-3 px-4 font-mono font-medium">{{ $s->product->sku }}</td>
                                            <td class="py-3 px-4">{{ $s->product->name }}</td>
                                            <td class="py-3 px-4 text-right font-medium">{{ number_format($s->on_hand_qty, 2) }}</td>
                                            <td class="py-3 px-4 text-right font-medium text-amber-700">{{ number_format($s->reserved_qty, 2) }}</td>
                                            <td class="py-3 px-4 text-right font-bold text-emerald-700">{{ number_format($s->available_qty, 2) }}</td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="6" class="text-center py-6 text-slate-400">No stock records found.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    @if($activeTab === 'stock-movements')
                        <!-- Stock Movement Ledger -->
                        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
                            <div class="px-5 py-4 border-b flex justify-between items-center">
                                <h3 class="text-base font-bold text-slate-900">Immutable Stock Movements Ledger</h3>
                                <span class="text-xs text-slate-500">Append-Only Source of Truth</span>
                            </div>
                            <div class="overflow-x-auto">
                                <table class="w-full text-left text-xs">
                                    <thead class="bg-slate-50 text-slate-600 uppercase font-semibold border-b">
                                        <tr>
                                            <th class="py-3 px-4">Timestamp</th>
                                            <th class="py-3 px-4">Warehouse</th>
                                            <th class="py-3 px-4">Product</th>
                                            <th class="py-3 px-4">Movement Type</th>
                                            <th class="py-3 px-4 text-right">Quantity</th>
                                            <th class="py-3 px-4 text-right">Unit Cost (₹)</th>
                                            <th class="py-3 px-4">Notes</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y text-slate-700">
                                        @foreach($stockMovements as $sm)
                                            <tr class="hover:bg-slate-50">
                                                <td class="py-3 px-4 text-slate-500">{{ $sm->created_at->format('Y-m-d H:i:s') }}</td>
                                                <td class="py-3 px-4 font-bold">{{ $sm->warehouse->code }}</td>
                                                <td class="py-3 px-4 font-mono">{{ $sm->product->sku }}</td>
                                                <td class="py-3 px-4">
                                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold 
                                                        {{ $sm->movement_type === 'INWARD' ? 'bg-emerald-100 text-emerald-800' : '' }}
                                                        {{ $sm->movement_type === 'RESERVE' ? 'bg-amber-100 text-amber-800' : '' }}
                                                        {{ $sm->movement_type === 'UNRESERVE' ? 'bg-slate-200 text-slate-800' : '' }}
                                                        {{ $sm->movement_type === 'SHIP' ? 'bg-blue-100 text-blue-800' : '' }}
                                                        {{ $sm->movement_type === 'RETURN' ? 'bg-purple-100 text-purple-800' : '' }}
                                                    ">
                                                        {{ $sm->movement_type }}
                                                    </span>
                                                </td>
                                                <td class="py-3 px-4 text-right font-bold">{{ number_format($sm->qty, 2) }}</td>
                                                <td class="py-3 px-4 text-right">{{ $sm->unit_cost ? '₹'.number_format($sm->unit_cost, 4) : '-' }}</td>
                                                <td class="py-3 px-4 text-slate-500">{{ $sm->notes }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif

                    @if($activeTab === 'fifo-layers')
                        <!-- FIFO Cost Layers -->
                        <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
                            <div class="px-5 py-4 border-b flex justify-between items-center">
                                <h3 class="text-base font-bold text-slate-900">FIFO Cost Layers</h3>
                                <span class="text-xs text-slate-500">Consumed oldest layers first on shipment</span>
                            </div>
                            <div class="overflow-x-auto">
                                <table class="w-full text-left text-xs">
                                    <thead class="bg-slate-50 text-slate-600 uppercase font-semibold border-b">
                                        <tr>
                                            <th class="py-3 px-4">Inward Date</th>
                                            <th class="py-3 px-4">Warehouse</th>
                                            <th class="py-3 px-4">Product</th>
                                            <th class="py-3 px-4 text-right">Initial Qty</th>
                                            <th class="py-3 px-4 text-right">Remaining Qty</th>
                                            <th class="py-3 px-4 text-right">Unit Cost (₹)</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y text-slate-700">
                                        @foreach($fifoCostLayers as $fc)
                                            <tr class="hover:bg-slate-50">
                                                <td class="py-3 px-4 font-mono">{{ $fc->inward_date->format('Y-m-d') }}</td>
                                                <td class="py-3 px-4 font-bold">{{ $fc->warehouse->code }}</td>
                                                <td class="py-3 px-4 font-mono">{{ $fc->product->sku }}</td>
                                                <td class="py-3 px-4 text-right">{{ number_format($fc->initial_qty, 2) }}</td>
                                                <td class="py-3 px-4 text-right font-bold text-indigo-700">{{ number_format($fc->remaining_qty, 2) }}</td>
                                                <td class="py-3 px-4 text-right font-bold text-slate-900">₹{{ number_format($fc->unit_cost, 4) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif
                </div>

            <!-- TAB: SHIPMENTS -->
            @elseif($activeTab === 'shipments')
                <div class="space-y-6">
                    <!-- Quick Dispatch Form -->
                    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
                        <div class="flex items-center justify-between border-b pb-3 mb-4">
                            <div class="flex items-center space-x-2">
                                <i class="fa-solid fa-truck-fast text-indigo-600 text-lg"></i>
                                <h2 class="text-base font-bold text-slate-900">Pick & Dispatch Shipment (Warehouse Role)</h2>
                            </div>
                            <span class="text-xs text-slate-500">Dispatches reserved stock & consumes FIFO cost layers</span>
                        </div>

                        <form action="{{ route('web.shipments.create') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                            @csrf
                            <div>
                                <label class="block text-xs font-medium text-slate-700 mb-1">Confirmed Order *</label>
                                <select name="sales_order_id" id="shp-order-sel" required
                                    class="w-full bg-slate-50 border border-slate-300 rounded-lg px-3 py-1.5 text-xs focus:ring-2 focus:ring-indigo-500 outline-none"
                                    onchange="updateShipmentLines(this)">
                                    <option value="">-- Select Order --</option>
                                    @foreach($orders->whereIn('status', ['CONFIRMED', 'PARTIALLY_SHIPPED']) as $co)
                                        @php
                                            $itemsJson = [];
                                            foreach ($co->items as $item) {
                                                $avail = (float)$item->reserved_qty - (float)$item->shipped_qty;
                                                if ($avail > 0) {
                                                    $itemsJson[] = [
                                                        'id'    => $item->id,
                                                        'label' => $item->product->sku . ' — ' . $item->product->name . ' (Available: ' . $avail . ' ' . $item->product->unit . ')',
                                                        'qty'   => $avail,
                                                    ];
                                                }
                                            }
                                            $prefWhId = $co->customer->preferred_warehouse_id ?? ($warehouses->first()->id ?? '');
                                        @endphp
                                        <option value="{{ $co->id }}"
                                            data-customer="{{ $co->customer->name }}"
                                            data-wh="{{ $prefWhId }}"
                                            data-items="{{ json_encode($itemsJson) }}">
                                            {{ $co->order_number }} — {{ $co->customer->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-slate-700 mb-1">Dispatch Warehouse *</label>
                                <select name="warehouse_id" id="shp-wh-sel" required
                                    class="w-full bg-slate-50 border border-slate-300 rounded-lg px-3 py-1.5 text-xs focus:ring-2 focus:ring-indigo-500 outline-none">
                                    @foreach($warehouses as $wh)
                                        <option value="{{ $wh->id }}">{{ $wh->code }} — {{ $wh->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-slate-700 mb-1">Order Item Line *</label>
                                <select name="sales_order_item_id" id="shp-item-sel" required
                                    class="w-full bg-slate-50 border border-slate-300 rounded-lg px-3 py-1.5 text-xs focus:ring-2 focus:ring-indigo-500 outline-none"
                                    onchange="updateShipQty(this)">
                                    <option value="">-- Select Order first --</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-slate-700 mb-1">Ship Quantity</label>
                                <div class="flex space-x-2">
                                    <input type="number" name="ship_qty" id="shp-qty-input"
                                        step="1" min="1" required readonly
                                        class="w-full bg-slate-100 border border-slate-300 rounded-lg px-3 py-1.5 text-xs text-slate-700 font-bold cursor-not-allowed outline-none"
                                        placeholder="Auto-filled">
                                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium px-4 py-1.5 rounded-lg text-xs transition-colors shadow-sm shrink-0 flex items-center space-x-1">
                                        <i class="fa-solid fa-paper-plane"></i>
                                        <span>Dispatch</span>
                                    </button>
                                </div>
                            </div>
                        </form>

                        <script>
                        function updateShipmentLines(orderSel) {
                            var opt      = orderSel.options[orderSel.selectedIndex];
                            var itemSel  = document.getElementById('shp-item-sel');
                            var whSel    = document.getElementById('shp-wh-sel');
                            var qtyInput = document.getElementById('shp-qty-input');

                            // Reset item dropdown & qty
                            itemSel.innerHTML = '<option value="">-- Select Item --</option>';
                            qtyInput.value = '';

                            if (!opt || !opt.value) return;

                            // Auto-select preferred warehouse
                            var prefWhId = opt.getAttribute('data-wh');
                            if (prefWhId) {
                                for (var i = 0; i < whSel.options.length; i++) {
                                    if (whSel.options[i].value == prefWhId) {
                                        whSel.selectedIndex = i;
                                        break;
                                    }
                                }
                            }

                            // Populate item lines
                            var items = [];
                            try { items = JSON.parse(opt.getAttribute('data-items') || '[]'); } catch(e) {}

                            items.forEach(function(item) {
                                var o = document.createElement('option');
                                o.value = item.id;
                                o.textContent = item.label;
                                o.setAttribute('data-qty', item.qty);
                                itemSel.appendChild(o);
                            });

                            // Auto-select first item and fill qty
                            if (itemSel.options.length > 1) {
                                itemSel.selectedIndex = 1;
                                updateShipQty(itemSel);
                            }
                        }

                        function updateShipQty(itemSel) {
                            var opt      = itemSel.options[itemSel.selectedIndex];
                            var qtyInput = document.getElementById('shp-qty-input');
                            if (opt && opt.value) {
                                qtyInput.value = opt.getAttribute('data-qty') || '';
                            } else {
                                qtyInput.value = '';
                            }
                        }
                        </script>
                    </div>

                    <!-- Shipments Table -->
                    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
                        <div class="px-5 py-4 border-b flex justify-between items-center">
                            <div>
                                <h3 class="text-base font-bold text-slate-900">Shipments & Delivery Challans</h3>
                                <p class="text-xs text-slate-500">Stock physically dispatched with FIFO cost accounting</p>
                            </div>
                            <span class="text-xs bg-slate-100 text-slate-600 px-3 py-1 rounded-full font-medium">Total: {{ $shipments->count() }} Dispatched</span>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-xs">
                                <thead class="bg-slate-50 text-slate-600 uppercase font-semibold border-b">
                                    <tr>
                                        <th class="py-3 px-4">Shipment #</th>
                                        <th class="py-3 px-4">Delivery Challan #</th>
                                        <th class="py-3 px-4">Customer & Order</th>
                                        <th class="py-3 px-4">Warehouse</th>
                                        <th class="py-3 px-4">Items Dispatched</th>
                                        <th class="py-3 px-4 text-right">FIFO COGS (₹)</th>
                                        <th class="py-3 px-4 text-center">Invoice Status</th>
                                        <th class="py-3 px-4 text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y text-slate-700">
                                    @forelse($shipments as $shp)
                                        <tr class="hover:bg-slate-50">
                                            <td class="py-3 px-4 font-mono font-bold text-slate-900">{{ $shp->shipment_number }}</td>
                                            <td class="py-3 px-4 font-mono text-indigo-700 font-semibold">{{ $shp->delivery_challan_number }}</td>
                                            <td class="py-3 px-4">
                                                <div class="font-medium text-slate-900">{{ $shp->salesOrder->customer->name }}</div>
                                                <div class="text-[11px] text-slate-400">Order: {{ $shp->salesOrder->order_number }}</div>
                                            </td>
                                            <td class="py-3 px-4 font-bold">{{ $shp->warehouse->code }}</td>
                                            <td class="py-3 px-4">
                                                @foreach($shp->items as $sItem)
                                                    <div class="text-[11px]">
                                                        <strong>{{ (float)$sItem->shipped_qty }}</strong> &times; {{ $sItem->product->sku }}
                                                    </div>
                                                @endforeach
                                            </td>
                                            <td class="py-3 px-4 text-right font-mono font-bold text-slate-900">
                                                ₹{{ number_format($shp->total_cogs, 2) }}
                                            </td>
                                            <td class="py-3 px-4 text-center">
                                                @if($shp->invoice)
                                                    <span class="bg-emerald-100 text-emerald-800 text-[10px] px-2 py-0.5 rounded font-bold font-mono">
                                                        {{ $shp->invoice->invoice_number }}
                                                    </span>
                                                @else
                                                    <span class="bg-amber-100 text-amber-800 text-[10px] px-2 py-0.5 rounded font-bold">READY TO INVOICE</span>
                                                @endif
                                            </td>
                                            <td class="py-3 px-4 text-center">
                                                <div class="flex items-center justify-center space-x-2">
                                                    <!-- Printable Challan -->
                                                    <a href="{{ route('web.shipments.challan', $shp->id) }}" target="_blank" class="bg-slate-100 hover:bg-slate-200 text-slate-700 px-2.5 py-1 rounded text-[11px] font-semibold flex items-center space-x-1 shadow-sm">
                                                        <i class="fa-solid fa-print"></i>
                                                        <span>Challan</span>
                                                    </a>

                                                    <!-- Generate Invoice if not yet invoiced -->
                                                    @if(!$shp->invoice)
                                                        <form action="{{ route('web.invoices.generate', $shp->id) }}" method="POST">
                                                            @csrf
                                                            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-2.5 py-1 rounded text-[11px] font-semibold flex items-center space-x-1 shadow-sm" title="Generate Tax Invoice (Accounts Role)">
                                                                <i class="fa-solid fa-file-invoice-dollar"></i>
                                                                <span>Invoice</span>
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="8" class="text-center py-6 text-slate-400">No shipments dispatched yet.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            <!-- TAB 9: INVOICES & BALANCES -->
            @elseif($activeTab === 'invoices' || $activeTab === 'customer-balances')
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 space-y-4">
                    <div class="flex justify-between items-center border-b pb-3">
                        <div>
                            <h2 class="text-lg font-bold text-slate-900">Tax Invoices & Accounts Receivable</h2>
                            <p class="text-xs text-slate-500">Gapless sequential invoices per financial year with GST breakdowns</p>
                        </div>
                        <span class="text-xs bg-slate-100 text-slate-600 px-3 py-1 rounded-full font-medium">Total: {{ $invoices->count() }} Invoices</span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-slate-50 text-slate-600 uppercase font-semibold border-b">
                                <tr>
                                    <th class="py-3 px-4">Invoice #</th>
                                    <th class="py-3 px-4">Customer</th>
                                    <th class="py-3 px-4">Date</th>
                                    <th class="py-3 px-4">Due Date</th>
                                    <th class="py-3 px-4 text-right">Taxable (₹)</th>
                                    <th class="py-3 px-4 text-right">GST (₹)</th>
                                    <th class="py-3 px-4 text-right">Total (₹)</th>
                                    <th class="py-3 px-4 text-right">COGS (₹)</th>
                                    <th class="py-3 px-4 text-center">Status</th>
                                    <th class="py-3 px-4 text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y text-slate-700">
                                @forelse($invoices as $inv)
                                    @php $cogs = (float)$inv->items->sum('cogs_amount'); @endphp
                                    <tr class="hover:bg-slate-50">
                                        <td class="py-3 px-4 font-mono font-bold text-slate-900">{{ $inv->invoice_number }}</td>
                                        <td class="py-3 px-4 font-medium">{{ $inv->customer->name }} ({{ $inv->customer->code }})</td>
                                        <td class="py-3 px-4 text-slate-500">{{ $inv->invoice_date->format('Y-m-d') }}</td>
                                        <td class="py-3 px-4 text-slate-500">{{ $inv->due_date->format('Y-m-d') }}</td>
                                        <td class="py-3 px-4 text-right font-mono">₹{{ number_format($inv->taxable_amount, 2) }}</td>
                                        <td class="py-3 px-4 text-right font-mono">₹{{ number_format($inv->cgst_amount + $inv->sgst_amount + $inv->igst_amount, 2) }}</td>
                                        <td class="py-3 px-4 text-right font-mono font-bold text-slate-900">₹{{ number_format($inv->total_amount, 2) }}</td>
                                        <td class="py-3 px-4 text-right font-mono text-slate-600">
                                            {{ $cogs > 0 ? '₹'.number_format($cogs, 2) : '-' }}
                                        </td>
                                        <td class="py-3 px-4 text-center">
                                            <span class="
                                                @if($inv->status === 'PAID') bg-emerald-100 text-emerald-800
                                                @elseif($inv->status === 'PARTIAL') bg-amber-100 text-amber-800
                                                @else bg-rose-100 text-rose-800
                                                @endif
                                                px-2 py-0.5 rounded-full font-bold text-[10px]">{{ $inv->status }}</span>
                                        </td>
                                        <td class="py-3 px-4 text-center">
                                            <div class="flex items-center justify-center space-x-1">
                                                @if(!$inv->is_opening)
                                                    <a href="{{ route('web.invoices.print', $inv->id) }}" target="_blank"
                                                        class="bg-slate-100 hover:bg-slate-200 text-slate-700 px-2.5 py-1 rounded text-[11px] font-semibold inline-flex items-center space-x-1 shadow-sm">
                                                        <i class="fa-solid fa-print"></i>
                                                        <span>Print</span>
                                                    </a>
                                                    @if($inv->status !== 'PAID')
                                                        <button
                                                            onclick="openInvoicePayModal(
                                                                {{ $inv->id }},
                                                                '{{ addslashes($inv->invoice_number) }}',
                                                                '{{ addslashes($inv->customer->name) }}',
                                                                {{ $inv->outstanding_amount }},
                                                                {{ $inv->total_amount }}
                                                            )"
                                                            class="bg-emerald-600 hover:bg-emerald-700 text-white px-2.5 py-1 rounded text-[11px] font-semibold inline-flex items-center space-x-1 shadow-sm">
                                                            <i class="fa-solid fa-hand-holding-dollar"></i>
                                                            <span>Pay</span>
                                                        </button>
                                                    @else
                                                        <span class="bg-emerald-100 text-emerald-700 px-2.5 py-1 rounded text-[11px] font-semibold inline-flex items-center space-x-1">
                                                            <i class="fa-solid fa-circle-check"></i>
                                                            <span>Paid</span>
                                                        </span>
                                                    @endif
                                                @else
                                                    <span class="text-[10px] text-slate-400 italic">Opening Balance</span>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="10" class="text-center py-6 text-slate-400">No invoices generated yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- ── QUICK PAY MODAL ── --}}
                <div id="modal-invoice-pay" class="hidden fixed inset-0 z-[9999] flex items-center justify-center">
                    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md mx-4 p-6 space-y-4">
                        <div class="flex justify-between items-center border-b pb-3">
                            <div>
                                <h3 class="text-base font-bold text-slate-900">
                                    <i class="fa-solid fa-hand-holding-dollar text-emerald-600 mr-2"></i>Receive Payment
                                </h3>
                                <p id="pay-modal-subtitle" class="text-xs text-slate-500 mt-0.5"></p>
                            </div>
                            <button onclick="closeModal('modal-invoice-pay')" class="text-slate-400 hover:text-slate-700 text-xl">&times;</button>
                        </div>

                        {{-- Invoice summary strip --}}
                        <div class="bg-slate-50 rounded-lg px-4 py-3 grid grid-cols-2 gap-2 text-xs">
                            <div class="text-slate-500">Invoice Total</div>
                            <div id="pay-inv-total" class="text-right font-bold text-slate-800 font-mono"></div>
                            <div class="text-slate-500">Outstanding</div>
                            <div id="pay-inv-outstanding" class="text-right font-bold text-rose-600 font-mono"></div>
                        </div>

                        <form id="form-invoice-pay" action="" method="POST" class="space-y-3">
                            @csrf
                            {{-- Payment method --}}
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-2">Payment Method <span class="text-red-500">*</span></label>
                                <div class="grid grid-cols-3 gap-2" id="pay-method-group">
                                    @foreach(['CASH' => ['fa-money-bill-wave','emerald'], 'GPAY' => ['fa-mobile-screen-button','blue'], 'NEFT' => ['fa-building-columns','indigo'], 'RTGS' => ['fa-bolt','purple'], 'UPI' => ['fa-qrcode','violet'], 'CHEQUE' => ['fa-money-check','slate']] as $mode => [$icon, $color])
                                    <label class="pay-method-btn cursor-pointer border-2 border-slate-200 rounded-lg px-3 py-2.5 flex flex-col items-center space-y-1 hover:border-{{ $color }}-400 transition-all has-[:checked]:border-{{ $color }}-500 has-[:checked]:bg-{{ $color }}-50">
                                        <input type="radio" name="payment_mode" value="{{ $mode }}" class="sr-only" {{ $mode === 'CASH' ? 'checked' : '' }}>
                                        <i class="fa-solid {{ $icon }} text-{{ $color }}-600 text-base"></i>
                                        <span class="text-[11px] font-semibold text-slate-700">{{ $mode }}</span>
                                    </label>
                                    @endforeach
                                </div>
                            </div>
                            {{-- Reference (shown for non-CASH) --}}
                            <div id="pay-ref-wrap">
                                <label class="block text-xs font-semibold text-slate-600 mb-1">Reference / UTR / Cheque #</label>
                                <input type="text" name="reference_number" id="pay-ref-input"
                                    placeholder="Transaction ID or UTR"
                                    class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-emerald-400 outline-none">
                            </div>
                            {{-- Amount --}}
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1">Amount (₹) <span class="text-red-500">*</span></label>
                                <input type="number" name="amount" id="pay-amount-input"
                                    step="0.01" min="0.01" required
                                    class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm font-mono font-bold focus:ring-2 focus:ring-emerald-400 outline-none">
                            </div>
                            {{-- Date --}}
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1">Payment Date <span class="text-red-500">*</span></label>
                                <input type="date" name="payment_date" id="pay-date-input"
                                    value="{{ date('Y-m-d') }}" required
                                    class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-emerald-400 outline-none">
                            </div>
                            <div class="flex justify-end space-x-2 pt-2 border-t">
                                <button type="button" onclick="closeModal('modal-invoice-pay')"
                                    class="px-4 py-2 rounded-lg text-sm font-semibold border border-slate-300 text-slate-600 hover:bg-slate-50">
                                    Cancel
                                </button>
                                <button type="submit" id="pay-submit-btn"
                                    class="px-5 py-2 rounded-lg text-sm font-semibold bg-emerald-600 hover:bg-emerald-700 text-white shadow-sm flex items-center space-x-2">
                                    <i class="fa-solid fa-check"></i>
                                    <span>Confirm Payment</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                <script>
                function openInvoicePayModal(invId, invNumber, custName, outstanding, total) {
                    document.getElementById('form-invoice-pay').action = '/web/invoices/' + invId + '/pay';
                    document.getElementById('pay-modal-subtitle').textContent = invNumber + ' — ' + custName;
                    document.getElementById('pay-inv-total').textContent =
                        '₹' + parseFloat(total).toLocaleString('en-IN', {minimumFractionDigits:2});
                    document.getElementById('pay-inv-outstanding').textContent =
                        '₹' + parseFloat(outstanding).toLocaleString('en-IN', {minimumFractionDigits:2});
                    document.getElementById('pay-amount-input').value = parseFloat(outstanding).toFixed(2);
                    document.getElementById('pay-amount-input').max   = parseFloat(outstanding).toFixed(2);

                    // Reset method to CASH
                    var radios = document.querySelectorAll('#pay-method-group input[type=radio]');
                    radios.forEach(function(r){ r.checked = (r.value === 'CASH'); });
                    togglePayRef('CASH');

                    openModal('modal-invoice-pay');
                }

                // Toggle reference field visibility
                function togglePayRef(mode) {
                    var wrap = document.getElementById('pay-ref-wrap');
                    if (mode === 'CASH') {
                        wrap.classList.add('hidden');
                        document.getElementById('pay-ref-input').value = '';
                    } else {
                        wrap.classList.remove('hidden');
                    }
                }

                document.addEventListener('DOMContentLoaded', function() {
                    // Start hidden (CASH default)
                    togglePayRef('CASH');

                    document.querySelectorAll('#pay-method-group input[type=radio]').forEach(function(r) {
                        r.addEventListener('change', function() { togglePayRef(this.value); });
                    });

                    // Prevent double submit
                    document.getElementById('form-invoice-pay').addEventListener('submit', function() {
                        var btn = document.getElementById('pay-submit-btn');
                        btn.disabled = true;
                        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i><span>Processing…</span>';
                        closeModal('modal-invoice-pay');
                    });
                });
                </script>

            <!-- TAB 10: AUDIT LOGS -->
            @elseif($activeTab === 'audit-logs')
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 space-y-4">
                    <div class="flex justify-between items-center border-b pb-3">
                        <div>
                            <h2 class="text-lg font-bold text-slate-900">Immutable Audit Trail (Section 5)</h2>
                            <p class="text-xs text-slate-500">Every status change on SO, shipment, invoice & payments is recorded here (append-only)</p>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-slate-50 text-slate-600 uppercase font-semibold border-b">
                                <tr>
                                    <th class="py-3 px-4">Timestamp</th>
                                    <th class="py-3 px-4">Entity Type</th>
                                    <th class="py-3 px-4">Entity ID</th>
                                    <th class="py-3 px-4">From Status</th>
                                    <th class="py-3 px-4">To Status</th>
                                    <th class="py-3 px-4">Changed By</th>
                                    <th class="py-3 px-4">Comment / Reason</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y text-slate-700">
                                @forelse($auditLogs as $log)
                                    <tr class="hover:bg-slate-50">
                                        <td class="py-3 px-4 font-mono text-slate-500">{{ $log->created_at->format('Y-m-d H:i:s') }}</td>
                                        <td class="py-3 px-4 font-bold uppercase text-indigo-700">{{ $log->auditable_type }}</td>
                                        <td class="py-3 px-4 font-mono text-slate-600">#{{ $log->auditable_id }}</td>
                                        <td class="py-3 px-4 text-slate-500">{{ $log->from_status ?? 'None' }}</td>
                                        <td class="py-3 px-4 font-bold text-slate-900">{{ $log->to_status }}</td>
                                        <td class="py-3 px-4">{{ $log->user ? $log->user->name : 'System Scheduler' }}</td>
                                        <td class="py-3 px-4 text-slate-600 italic">{{ $log->comment }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="7" class="text-center py-6 text-slate-400">No audit logs recorded yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            <!-- TAB: SALES RETURNS -->
            @elseif($activeTab === 'sales-returns')
                <div class="space-y-5">
                    <div class="flex justify-between items-center">
                        <div><h2 class="text-xl font-bold text-slate-900">Sales Returns</h2><p class="text-xs text-slate-500">Process returns with reverse FIFO costing. Credit note auto-generated.</p></div>
                    </div>
                    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                        <h3 class="text-sm font-bold text-slate-800 mb-4"><i class="fa-solid fa-rotate-left text-rose-500 mr-1"></i>Process New Return</h3>
                        <form action="{{ route('web.returns.create') }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            @csrf
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1">Invoice</label>
                                <select name="invoice_id" id="ret-invoice-sel" required
                                    class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-400 outline-none"
                                    onchange="updateReturnLines(this)">
                                    <option value="">Select Invoice</option>
                                    @foreach($invoices->where('is_opening', false) as $inv)
                                        @php
                                            $retItems = [];
                                            foreach ($inv->items as $ii) {
                                                $returnable = (float)$ii->qty - (float)$ii->returned_qty;
                                                if ($returnable > 0) {
                                                    $retItems[] = [
                                                        'id'    => $ii->id,
                                                        'label' => $ii->product->sku . ' — ' . $ii->product->name
                                                                   . ' (Max: ' . $returnable . ' ' . $ii->product->unit . ')',
                                                        'max'   => $returnable,
                                                    ];
                                                }
                                            }
                                        @endphp
                                        <option value="{{ $inv->id }}"
                                            data-items="{{ json_encode($retItems) }}">
                                            {{ $inv->invoice_number }} — {{ $inv->customer->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1">Invoice Item</label>
                                <select name="invoice_item_id" id="ret-item-sel" required
                                    class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-400 outline-none"
                                    onchange="updateReturnQty(this)">
                                    <option value="">— Select Invoice first —</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1">Return Qty
                                    <span id="ret-qty-hint" class="text-slate-400 font-normal ml-1"></span>
                                </label>
                                <input type="number" name="return_qty" id="ret-qty-input"
                                    placeholder="Auto-filled" step="0.001" min="0.001" required
                                    class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-400 outline-none">
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1">Return to Warehouse</label>
                                <select name="warehouse_id" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-400 outline-none">
                                    <option value="">Select Warehouse</option>
                                    @foreach($warehouses as $wh)<option value="{{ $wh->id }}">{{ $wh->code }} - {{ $wh->name }}</option>@endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1">Return Date</label>
                                <input type="date" name="return_date" value="2026-11-23" required
                                    class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-400 outline-none">
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1">Notes</label>
                                <input type="text" name="notes" placeholder="Reason for return"
                                    class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-400 outline-none">
                            </div>

                            <div class="md:col-span-3">
                                <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white px-5 py-2 rounded-lg text-sm font-semibold shadow-sm transition-colors">
                                    <i class="fa-solid fa-rotate-left mr-1"></i> Process Return & Issue Credit Note
                                </button>
                            </div>
                        </form>

                        <script>
                        function updateReturnLines(invSel) {
                            var opt      = invSel.options[invSel.selectedIndex];
                            var itemSel  = document.getElementById('ret-item-sel');
                            var qtyInput = document.getElementById('ret-qty-input');
                            var hint     = document.getElementById('ret-qty-hint');

                            // Reset
                            itemSel.innerHTML = '<option value="">— Select Item —</option>';
                            qtyInput.value = '';
                            qtyInput.removeAttribute('max');
                            hint.textContent = '';

                            if (!opt || !opt.value) return;

                            var items = [];
                            try { items = JSON.parse(opt.getAttribute('data-items') || '[]'); } catch(e) {}

                            if (items.length === 0) {
                                itemSel.innerHTML = '<option value="">No returnable items</option>';
                                return;
                            }

                            items.forEach(function(item) {
                                var o = document.createElement('option');
                                o.value = item.id;
                                o.textContent = item.label;
                                o.setAttribute('data-max', item.max);
                                itemSel.appendChild(o);
                            });

                            // Auto-select first item
                            itemSel.selectedIndex = 1;
                            updateReturnQty(itemSel);
                        }

                        function updateReturnQty(itemSel) {
                            var opt      = itemSel.options[itemSel.selectedIndex];
                            var qtyInput = document.getElementById('ret-qty-input');
                            var hint     = document.getElementById('ret-qty-hint');

                            if (!opt || !opt.value) {
                                qtyInput.value = '';
                                qtyInput.removeAttribute('max');
                                hint.textContent = '';
                                return;
                            }

                            var maxQty = parseFloat(opt.getAttribute('data-max') || 0);
                            qtyInput.value = maxQty;
                            qtyInput.setAttribute('max', maxQty);
                            hint.textContent = '(max ' + maxQty + ')';

                            // Live cap: prevent typing more than max
                            qtyInput.oninput = function() {
                                if (parseFloat(this.value) > maxQty) {
                                    this.value = maxQty;
                                }
                            };
                        }
                        </script>
                    </div>
                    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                        <h3 class="text-sm font-bold text-slate-800 mb-3">Returns ({{ $customerReturns->count() }})</h3>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-xs">
                                <thead class="bg-slate-50 text-slate-600 uppercase font-semibold border-b"><tr>
                                    <th class="py-3 px-4">Return #</th><th class="py-3 px-4">Date</th><th class="py-3 px-4">Customer</th>
                                    <th class="py-3 px-4">Invoice</th><th class="py-3 px-4">Warehouse</th>
                                    <th class="py-3 px-4 text-right">Value</th><th class="py-3 px-4">Credit Note</th><th class="py-3 px-4">Items</th>
                                </tr></thead>
                                <tbody class="divide-y text-slate-700">
                                    @forelse($customerReturns as $ret)
                                        <tr class="hover:bg-slate-50">
                                            <td class="py-3 px-4 font-mono font-bold text-rose-700">{{ $ret->return_number }}</td>
                                            <td class="py-3 px-4 text-slate-500">{{ $ret->return_date->format('Y-m-d') }}</td>
                                            <td class="py-3 px-4 font-medium">{{ $ret->customer->name }}</td>
                                            <td class="py-3 px-4 font-mono text-indigo-700">{{ $ret->invoice->invoice_number }}</td>
                                            <td class="py-3 px-4">{{ $ret->warehouse->code }}</td>
                                            <td class="py-3 px-4 text-right font-mono font-bold">&#8377;{{ number_format($ret->items->sum('total_amount'), 2) }}</td>
                                            <td class="py-3 px-4">
                                                @if($ret->creditNote)
                                                    <span class="font-mono text-emerald-700 font-bold">{{ $ret->creditNote->credit_note_number }}</span>
                                                    <div class="text-slate-500">(&#8377;{{ number_format($ret->creditNote->total_amount, 2) }})</div>
                                                @else <span class="text-slate-400">-</span> @endif
                                            </td>
                                            <td class="py-3 px-4">
                                                @foreach($ret->items as $ri)<div class="text-[11px]">{{ $ri->product->sku }}: {{ $ri->returned_qty }} u | COGS &#8377;{{ number_format($ri->restored_cogs, 2) }}</div>@endforeach
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="8" class="text-center py-6 text-slate-400">No returns yet.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="bg-slate-50 rounded-xl border border-slate-200 p-5">
                        <h3 class="text-xs font-bold text-slate-600 uppercase mb-3">Invoice Line Items Reference</h3>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-xs">
                                <thead class="bg-white text-slate-600 uppercase font-semibold border-b"><tr>
                                    <th class="py-2 px-3">Item ID</th><th class="py-2 px-3">Invoice</th><th class="py-2 px-3">Product</th>
                                    <th class="py-2 px-3 text-right">Qty</th><th class="py-2 px-3 text-right">Unit Price</th><th class="py-2 px-3 text-right">Returned</th>
                                </tr></thead>
                                <tbody class="divide-y">
                                    @foreach($invoices->where('is_opening', false) as $inv)
                                        @foreach($inv->items as $ii)
                                            <tr class="hover:bg-white">
                                                <td class="py-2 px-3 font-mono font-bold text-indigo-700">#{{ $ii->id }}</td>
                                                <td class="py-2 px-3 font-mono text-slate-500 text-[11px]">{{ $inv->invoice_number }}</td>
                                                <td class="py-2 px-3">{{ $ii->product->sku }} - {{ $ii->product->name }}</td>
                                                <td class="py-2 px-3 text-right">{{ $ii->qty }}</td>
                                                <td class="py-2 px-3 text-right">&#8377;{{ number_format($ii->unit_price, 2) }}</td>
                                                <td class="py-2 px-3 text-right {{ $ii->returned_qty > 0 ? 'text-rose-600 font-bold' : 'text-slate-400' }}">{{ $ii->returned_qty }}</td>
                                            </tr>
                                        @endforeach
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            @elseif($activeTab === 'credit-notes')
                <div class="space-y-5">
                    <div class="flex justify-between items-center">
                        <div><h2 class="text-xl font-bold text-slate-900">Credit Notes</h2><p class="text-xs text-slate-500">Auto-generated GST credit notes linked to customer returns.</p></div>
                    </div>
                    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-xs">
                                <thead class="bg-slate-50 text-slate-600 uppercase font-semibold border-b"><tr>
                                    <th class="py-3 px-4">CN #</th><th class="py-3 px-4">Date</th><th class="py-3 px-4">Customer</th>
                                    <th class="py-3 px-4">Invoice</th><th class="py-3 px-4">Return #</th>
                                    <th class="py-3 px-4 text-right">Taxable</th><th class="py-3 px-4 text-right">GST</th><th class="py-3 px-4 text-right">Total</th>
                                </tr></thead>
                                <tbody class="divide-y text-slate-700">
                                    @forelse($creditNotes as $cn)
                                        <tr class="hover:bg-slate-50">
                                            <td class="py-3 px-4 font-mono font-bold text-emerald-700">{{ $cn->credit_note_number }}</td>
                                            <td class="py-3 px-4 text-slate-500">{{ $cn->credit_note_date->format('Y-m-d') }}</td>
                                            <td class="py-3 px-4 font-medium">{{ $cn->customer->name }}</td>
                                            <td class="py-3 px-4 font-mono text-indigo-700">{{ $cn->invoice->invoice_number }}</td>
                                            <td class="py-3 px-4 font-mono text-rose-700">{{ $cn->customerReturn?->return_number ?? '-' }}</td>
                                            <td class="py-3 px-4 text-right font-mono">&#8377;{{ number_format($cn->taxable_amount, 2) }}</td>
                                            <td class="py-3 px-4 text-right font-mono">&#8377;{{ number_format($cn->cgst_amount + $cn->sgst_amount + $cn->igst_amount, 2) }}</td>
                                            <td class="py-3 px-4 text-right font-mono font-bold">&#8377;{{ number_format($cn->total_amount, 2) }}</td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="8" class="text-center py-6 text-slate-400">No credit notes yet.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            @elseif($activeTab === 'payments')
                <div class="space-y-5">
                    <div class="flex justify-between items-center">
                        <div><h2 class="text-xl font-bold text-slate-900">Customer Payments</h2><p class="text-xs text-slate-500">Record receipts. Unallocated amount kept as advance, auto-applied to future invoices.</p></div>
                    </div>
                    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                        <h3 class="text-sm font-bold text-slate-800 mb-4"><i class="fa-solid fa-money-bill-wave text-blue-500 mr-1"></i>Record Payment</h3>
                        <form action="{{ route('web.payments.create') }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            @csrf
                            <div><label class="block text-xs font-semibold text-slate-600 mb-1">Customer</label>
                                <select name="customer_id" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-400 outline-none">
                                    <option value="">Select Customer</option>
                                    @foreach($customers as $c)<option value="{{ $c->id }}">{{ $c->code }} - {{ $c->name }}</option>@endforeach
                                </select></div>
                            <div><label class="block text-xs font-semibold text-slate-600 mb-1">Amount (&#8377;)</label>
                                <input type="number" name="amount" placeholder="e.g. 10000" step="0.01" min="0.01" required
                                    class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-400 outline-none"></div>
                            <div><label class="block text-xs font-semibold text-slate-600 mb-1">Payment Date</label>
                                <input type="date" name="payment_date" value="2026-11-23" required
                                    class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-400 outline-none"></div>
                            <div><label class="block text-xs font-semibold text-slate-600 mb-1">Payment Mode</label>
                                <select name="payment_mode" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-400 outline-none">
                                    <option>NEFT</option><option>RTGS</option><option>IMPS</option><option>CHEQUE</option><option>CASH</option><option>UPI</option>
                                </select></div>
                            <div><label class="block text-xs font-semibold text-slate-600 mb-1">Reference / UTR</label>
                                <input type="text" name="reference_number" placeholder="Bank UTR or cheque #"
                                    class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-400 outline-none"></div>
                            <div><label class="block text-xs font-semibold text-slate-600 mb-1">Notes</label>
                                <input type="text" name="notes" placeholder="Optional remarks"
                                    class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-400 outline-none"></div>
                            <div class="md:col-span-3">
                                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg text-sm font-semibold shadow-sm transition-colors">
                                    <i class="fa-solid fa-check mr-1"></i> Record & Auto-Allocate
                                </button></div>
                        </form>
                    </div>
                    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                        <h3 class="text-sm font-bold text-slate-800 mb-3">Payments ({{ $payments->count() }})</h3>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-xs">
                                <thead class="bg-slate-50 text-slate-600 uppercase font-semibold border-b"><tr>
                                    <th class="py-3 px-4">Payment #</th><th class="py-3 px-4">Date</th><th class="py-3 px-4">Customer</th>
                                    <th class="py-3 px-4">Mode</th><th class="py-3 px-4 text-right">Total</th>
                                    <th class="py-3 px-4 text-right">Allocated</th><th class="py-3 px-4 text-right">Advance</th><th class="py-3 px-4">Allocations</th>
                                </tr></thead>
                                <tbody class="divide-y text-slate-700">
                                    @forelse($payments as $pay)
                                        <tr class="hover:bg-slate-50">
                                            <td class="py-3 px-4 font-mono font-bold text-blue-700">{{ $pay->payment_number }}</td>
                                            <td class="py-3 px-4 text-slate-500">{{ $pay->payment_date->format('Y-m-d') }}</td>
                                            <td class="py-3 px-4 font-medium">{{ $pay->customer->name }}</td>
                                            <td class="py-3 px-4"><span class="bg-slate-100 text-slate-700 px-2 py-0.5 rounded text-[10px] font-bold">{{ $pay->payment_mode }}</span></td>
                                            <td class="py-3 px-4 text-right font-mono font-bold">&#8377;{{ number_format($pay->total_amount, 2) }}</td>
                                            <td class="py-3 px-4 text-right font-mono text-emerald-700">&#8377;{{ number_format($pay->allocated_amount, 2) }}</td>
                                            <td class="py-3 px-4 text-right font-mono text-amber-600">&#8377;{{ number_format($pay->unallocated_amount, 2) }}</td>
                                            <td class="py-3 px-4">
                                                @foreach($pay->allocations as $alloc)<div class="text-[11px] text-slate-600">{{ $alloc->invoice->invoice_number }}: &#8377;{{ number_format($alloc->allocated_amount, 2) }}</div>@endforeach
                                                @if($pay->allocations->isEmpty())<span class="text-slate-400 text-[11px]">Advance only</span>@endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="8" class="text-center py-6 text-slate-400">No payments recorded yet.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            @elseif($activeTab === 'payment-allocations')
                <div class="space-y-5">
                    <div class="flex justify-between items-center">
                        <div><h2 class="text-xl font-bold text-slate-900">Payment Allocations</h2><p class="text-xs text-slate-500">Detailed view of which payment applied to which invoice.</p></div>
                    </div>
                    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-xs">
                                <thead class="bg-slate-50 text-slate-600 uppercase font-semibold border-b"><tr>
                                    <th class="py-3 px-4">Payment #</th><th class="py-3 px-4">Customer</th><th class="py-3 px-4">Invoice #</th>
                                    <th class="py-3 px-4">Date</th><th class="py-3 px-4 text-right">Allocated</th>
                                    <th class="py-3 px-4 text-right">Invoice Outstanding</th><th class="py-3 px-4 text-center">Status</th>
                                </tr></thead>
                                <tbody class="divide-y text-slate-700">
                                    @php $allAllocations = $payments->flatMap(fn($p) => $p->allocations->map(fn($a) => ['payment' => $p, 'alloc' => $a])); @endphp
                                    @forelse($allAllocations as $row)
                                        <tr class="hover:bg-slate-50">
                                            <td class="py-3 px-4 font-mono font-bold text-blue-700">{{ $row['payment']->payment_number }}</td>
                                            <td class="py-3 px-4 font-medium">{{ $row['payment']->customer->name }}</td>
                                            <td class="py-3 px-4 font-mono text-indigo-700">{{ $row['alloc']->invoice->invoice_number }}</td>
                                            <td class="py-3 px-4 text-slate-500">{{ $row['alloc']->allocation_date->format('Y-m-d') }}</td>
                                            <td class="py-3 px-4 text-right font-mono font-bold text-emerald-700">&#8377;{{ number_format($row['alloc']->allocated_amount, 2) }}</td>
                                            <td class="py-3 px-4 text-right font-mono">&#8377;{{ number_format($row['alloc']->invoice->outstanding_amount, 2) }}</td>
                                            <td class="py-3 px-4 text-center">
                                                @php $s = $row['alloc']->invoice->status; @endphp
                                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $s === 'PAID' ? 'bg-emerald-100 text-emerald-800' : ($s === 'PARTIAL' ? 'bg-amber-100 text-amber-800' : 'bg-rose-100 text-rose-800') }}">{{ $s }}</span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="7" class="text-center py-6 text-slate-400">No allocations yet.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            @elseif($activeTab === 'customer-balances')
                <div class="space-y-5">
                    <div class="flex justify-between items-center">
                        <div><h2 class="text-xl font-bold text-slate-900">Customer Ledger</h2><p class="text-xs text-slate-500">Running balance per customer — invoices (DR), payments and credit notes (CR).</p></div>
                    </div>
                    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-xs">
                                <thead class="bg-slate-50 text-slate-600 uppercase font-semibold border-b"><tr>
                                    <th class="py-3 px-4">Date</th><th class="py-3 px-4">Customer</th><th class="py-3 px-4">Type</th>
                                    <th class="py-3 px-4">Reference</th><th class="py-3 px-4 text-right">DR</th>
                                    <th class="py-3 px-4 text-right">CR</th><th class="py-3 px-4 text-right">Balance</th><th class="py-3 px-4">Notes</th>
                                </tr></thead>
                                <tbody class="divide-y text-slate-700">
                                    @forelse($ledgerEntries as $entry)
                                        <tr class="hover:bg-slate-50">
                                            <td class="py-3 px-4 text-slate-500">{{ $entry->entry_date->format('Y-m-d') }}</td>
                                            <td class="py-3 px-4 font-medium">{{ $entry->customer->name }}</td>
                                            <td class="py-3 px-4">
                                                <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $entry->transaction_type === 'INVOICE' ? 'bg-indigo-100 text-indigo-800' : ($entry->transaction_type === 'PAYMENT' ? 'bg-emerald-100 text-emerald-800' : ($entry->transaction_type === 'CREDIT_NOTE' ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800')) }}">{{ $entry->transaction_type }}</span>
                                            </td>
                                            <td class="py-3 px-4 font-mono">{{ $entry->reference_number }}</td>
                                            <td class="py-3 px-4 text-right font-mono text-rose-700">{{ $entry->debit_amount > 0 ? '&#8377;'.number_format($entry->debit_amount, 2) : '-' }}</td>
                                            <td class="py-3 px-4 text-right font-mono text-emerald-700">{{ $entry->credit_amount > 0 ? '&#8377;'.number_format($entry->credit_amount, 2) : '-' }}</td>
                                            <td class="py-3 px-4 text-right font-mono font-bold {{ $entry->running_balance > 0 ? 'text-rose-700' : 'text-emerald-700' }}">
                                                &#8377;{{ number_format(abs($entry->running_balance), 2) }} {{ $entry->running_balance > 0 ? 'DR' : 'CR' }}
                                            </td>
                                            <td class="py-3 px-4 text-slate-500 italic text-[11px]">{{ $entry->notes }}</td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="8" class="text-center py-6 text-slate-400">No ledger entries yet.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            @elseif($activeTab === 'reports-analytics')
                <div class="space-y-6">
                    <div class="flex justify-between items-center">
                        <div><h2 class="text-xl font-bold text-slate-900">Reports & Analytics</h2><p class="text-xs text-slate-500">Stock valuation (FIFO), gross margin, ageing, and backorders.</p></div>
                    </div>
                    <!-- Ageing -->
                    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                        <h3 class="text-sm font-bold text-slate-800 mb-1">Debtors Ageing Report</h3>
                        <p class="text-xs text-slate-500 mb-4">As of {{ $ageingReport['as_of_date'] }}.</p>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-xs">
                                <thead class="bg-slate-50 text-slate-600 uppercase font-semibold border-b"><tr>
                                    <th class="py-3 px-4">Customer</th><th class="py-3 px-4 text-right">Not Due</th>
                                    <th class="py-3 px-4 text-right">0-30 Days</th><th class="py-3 px-4 text-right">31-60 Days</th>
                                    <th class="py-3 px-4 text-right">61-90 Days</th><th class="py-3 px-4 text-right">90+ Days</th>
                                    <th class="py-3 px-4 text-right font-bold">Total</th>
                                </tr></thead>
                                <tbody class="divide-y text-slate-700">
                                    @forelse($ageingReport['rows'] as $row)
                                        <tr class="hover:bg-slate-50">
                                            <td class="py-3 px-4 font-medium">{{ $row['customer_name'] }} <span class="text-slate-400">({{ $row['customer_code'] }})</span></td>
                                            <td class="py-3 px-4 text-right font-mono">{{ $row['not_due'] > 0 ? number_format($row['not_due'], 2) : '-' }}</td>
                                            <td class="py-3 px-4 text-right font-mono text-amber-600">{{ $row['days_0_30'] > 0 ? '&#8377;'.number_format($row['days_0_30'], 2) : '-' }}</td>
                                            <td class="py-3 px-4 text-right font-mono text-orange-600">{{ $row['days_31_60'] > 0 ? '&#8377;'.number_format($row['days_31_60'], 2) : '-' }}</td>
                                            <td class="py-3 px-4 text-right font-mono text-rose-600">{{ $row['days_61_90'] > 0 ? '&#8377;'.number_format($row['days_61_90'], 2) : '-' }}</td>
                                            <td class="py-3 px-4 text-right font-mono text-red-700 font-bold">{{ $row['days_90_plus'] > 0 ? '&#8377;'.number_format($row['days_90_plus'], 2) : '-' }}</td>
                                            <td class="py-3 px-4 text-right font-mono font-bold text-slate-900">&#8377;{{ number_format($row['total_outstanding'], 2) }}</td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="7" class="text-center py-6 text-slate-400">No outstanding invoices.</td></tr>
                                    @endforelse
                                </tbody>
                                @if(count($ageingReport['rows']) > 0)
                                    <tfoot class="bg-slate-100 font-bold text-slate-700 border-t-2"><tr>
                                        <td class="py-3 px-4">TOTAL</td>
                                        <td class="py-3 px-4 text-right font-mono">&#8377;{{ number_format($ageingReport['totals']['not_due'], 2) }}</td>
                                        <td class="py-3 px-4 text-right font-mono text-amber-600">&#8377;{{ number_format($ageingReport['totals']['days_0_30'], 2) }}</td>
                                        <td class="py-3 px-4 text-right font-mono text-orange-600">&#8377;{{ number_format($ageingReport['totals']['days_31_60'], 2) }}</td>
                                        <td class="py-3 px-4 text-right font-mono text-rose-600">&#8377;{{ number_format($ageingReport['totals']['days_61_90'], 2) }}</td>
                                        <td class="py-3 px-4 text-right font-mono text-red-700">&#8377;{{ number_format($ageingReport['totals']['days_90_plus'], 2) }}</td>
                                        <td class="py-3 px-4 text-right font-mono text-slate-900">&#8377;{{ number_format($ageingReport['totals']['total_outstanding'], 2) }}</td>
                                    </tr></tfoot>
                                @endif
                            </table>
                        </div>
                    </div>
                    <!-- Gross Margin -->
                    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                        <h3 class="text-sm font-bold text-slate-800 mb-1">Gross Margin Report</h3>
                        <p class="text-xs text-slate-500 mb-4">Revenue (taxable) vs FIFO COGS per invoice.</p>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-xs">
                                <thead class="bg-slate-50 text-slate-600 uppercase font-semibold border-b"><tr>
                                    <th class="py-3 px-4">Invoice #</th><th class="py-3 px-4">Date</th><th class="py-3 px-4">Customer</th>
                                    <th class="py-3 px-4 text-right">Revenue</th><th class="py-3 px-4 text-right">COGS</th>
                                    <th class="py-3 px-4 text-right">Margin</th><th class="py-3 px-4 text-right">%</th>
                                </tr></thead>
                                <tbody class="divide-y text-slate-700">
                                    @forelse($grossMarginReport['rows'] as $row)
                                        <tr class="hover:bg-slate-50">
                                            <td class="py-3 px-4 font-mono font-bold text-indigo-700">{{ $row['invoice_number'] }}</td>
                                            <td class="py-3 px-4 text-slate-500">{{ $row['invoice_date'] }}</td>
                                            <td class="py-3 px-4 font-medium">{{ $row['customer_name'] }}</td>
                                            <td class="py-3 px-4 text-right font-mono">&#8377;{{ number_format($row['revenue'], 2) }}</td>
                                            <td class="py-3 px-4 text-right font-mono text-rose-600">&#8377;{{ number_format($row['cogs'], 2) }}</td>
                                            <td class="py-3 px-4 text-right font-mono font-bold text-emerald-700">&#8377;{{ number_format($row['gross_margin'], 2) }}</td>
                                            <td class="py-3 px-4 text-right font-mono font-bold {{ $row['margin_pct'] >= 20 ? 'text-emerald-700' : 'text-amber-600' }}">{{ $row['margin_pct'] }}%</td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="7" class="text-center py-6 text-slate-400">No invoices yet.</td></tr>
                                    @endforelse
                                </tbody>
                                @if(count($grossMarginReport['rows']) > 0)
                                    <tfoot class="bg-slate-100 font-bold border-t-2"><tr>
                                        <td class="py-3 px-4" colspan="3">TOTAL</td>
                                        <td class="py-3 px-4 text-right font-mono">&#8377;{{ number_format($grossMarginReport['total_revenue'], 2) }}</td>
                                        <td class="py-3 px-4 text-right font-mono text-rose-600">&#8377;{{ number_format($grossMarginReport['total_cogs'], 2) }}</td>
                                        <td class="py-3 px-4 text-right font-mono text-emerald-700">&#8377;{{ number_format($grossMarginReport['total_margin'], 2) }}</td>
                                        <td class="py-3 px-4 text-right font-mono">{{ $grossMarginReport['total_margin_pct'] }}%</td>
                                    </tr></tfoot>
                                @endif
                            </table>
                        </div>
                    </div>
                    <!-- Stock Valuation -->
                    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                        <h3 class="text-sm font-bold text-slate-800 mb-1">Stock Valuation (FIFO)</h3>
                        <p class="text-xs text-slate-500 mb-4">Total FIFO remaining value per warehouse per product.</p>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-xs">
                                <thead class="bg-slate-50 text-slate-600 uppercase font-semibold border-b"><tr>
                                    <th class="py-3 px-4">Warehouse</th><th class="py-3 px-4">SKU</th><th class="py-3 px-4">Product</th>
                                    <th class="py-3 px-4 text-right">Qty</th><th class="py-3 px-4 text-right">Avg Unit Cost</th><th class="py-3 px-4 text-right">Total Value</th>
                                </tr></thead>
                                <tbody class="divide-y text-slate-700">
                                    @forelse($stockValuationReport['rows'] as $row)
                                        <tr class="hover:bg-slate-50">
                                            <td class="py-3 px-4 font-bold text-slate-800">{{ $row['warehouse_code'] }}</td>
                                            <td class="py-3 px-4 font-mono text-indigo-700">{{ $row['sku'] }}</td>
                                            <td class="py-3 px-4">{{ $row['product_name'] }}</td>
                                            <td class="py-3 px-4 text-right font-mono">{{ $row['total_qty'] }} {{ $row['unit'] }}</td>
                                            <td class="py-3 px-4 text-right font-mono">&#8377;{{ number_format($row['avg_unit_cost'], 4) }}</td>
                                            <td class="py-3 px-4 text-right font-mono font-bold text-emerald-700">&#8377;{{ number_format($row['total_value'], 2) }}</td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="6" class="text-center py-6 text-slate-400">No FIFO layers found.</td></tr>
                                    @endforelse
                                </tbody>
                                @if(count($stockValuationReport['rows']) > 0)
                                    <tfoot class="bg-slate-100 font-bold border-t-2"><tr>
                                        <td class="py-3 px-4" colspan="5">GRAND TOTAL</td>
                                        <td class="py-3 px-4 text-right font-mono text-emerald-700">&#8377;{{ number_format($stockValuationReport['grand_total_value'], 2) }}</td>
                                    </tr></tfoot>
                                @endif
                            </table>
                        </div>
                    </div>
                    <!-- Backorder List -->
                    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                        <h3 class="text-sm font-bold text-slate-800 mb-1">Backorder List</h3>
                        <p class="text-xs text-slate-500 mb-4">Confirmed orders with outstanding backordered quantities.</p>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-xs">
                                <thead class="bg-slate-50 text-slate-600 uppercase font-semibold border-b"><tr>
                                    <th class="py-3 px-4">Order #</th><th class="py-3 px-4">Date</th><th class="py-3 px-4">Customer</th>
                                    <th class="py-3 px-4">SKU</th><th class="py-3 px-4">Product</th>
                                    <th class="py-3 px-4 text-right">Ordered</th><th class="py-3 px-4 text-right">Shipped</th><th class="py-3 px-4 text-right text-amber-700">Backordered</th>
                                </tr></thead>
                                <tbody class="divide-y text-slate-700">
                                    @forelse($backorderReport['rows'] as $row)
                                        <tr class="hover:bg-slate-50">
                                            <td class="py-3 px-4 font-mono font-bold text-indigo-700">{{ $row['order_number'] }}</td>
                                            <td class="py-3 px-4 text-slate-500">{{ $row['order_date'] }}</td>
                                            <td class="py-3 px-4 font-medium">{{ $row['customer_name'] }}</td>
                                            <td class="py-3 px-4 font-mono">{{ $row['sku'] }}</td>
                                            <td class="py-3 px-4">{{ $row['product_name'] }}</td>
                                            <td class="py-3 px-4 text-right font-mono">{{ $row['ordered_qty'] }}</td>
                                            <td class="py-3 px-4 text-right font-mono text-emerald-700">{{ $row['shipped_qty'] }}</td>
                                            <td class="py-3 px-4 text-right font-mono font-bold text-amber-700">{{ $row['backordered_qty'] }}</td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="8" class="text-center py-6 text-emerald-600 font-semibold">No backorders. All orders fulfilled.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            @else
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-8 text-center space-y-3">
                    <div class="w-16 h-16 bg-indigo-50 text-indigo-600 rounded-full flex items-center justify-center text-2xl mx-auto"><i class="fa-solid fa-code"></i></div>
                    <h3 class="text-base font-bold text-slate-900 uppercase tracking-wide">{{ str_replace('-', ' ', $activeTab) }}</h3>
                    <div class="pt-2"><a href="{{ route('dashboard', ['tab' => 'sales-orders']) }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">&larr; Back to Sales Orders</a></div>
                </div>
            @endif

        </main>
    </div>

    <!-- ============================================================ -->
    <!-- MODAL BACKDROP (single shared overlay, portal-moved to body) -->
    <!-- ============================================================ -->
    <div id="modal-backdrop" class="hidden fixed inset-0 bg-black/60 backdrop-blur-sm z-[9998]" onclick="closeAllModals()"></div>

    <script>
    // ── Global table search ──────────────────────────────────────────────────
    function initTableSearch(inputId, tbodyId) {
        var input = document.getElementById(inputId);
        var tbody = document.getElementById(tbodyId);
        if (!input || !tbody) return;
        input.addEventListener('input', function() {
            var q = this.value.trim().toLowerCase();
            var rows = tbody.querySelectorAll('tr');
            var visible = 0;
            rows.forEach(function(row) {
                // Skip empty-state rows (colspan rows)
                if (row.querySelector('td[colspan]') && rows.length === 1) { return; }
                var text = row.textContent.toLowerCase();
                if (!q || text.indexOf(q) !== -1) {
                    row.classList.remove('search-hidden');
                    visible++;
                } else {
                    row.classList.add('search-hidden');
                }
            });
            // Update count badge if present
            var badge = document.getElementById(inputId + '-count');
            if (badge) badge.textContent = (q ? visible : badge.getAttribute('data-total')) + ' records';
        });
        // Store total for reset
        var badge = document.getElementById(inputId + '-count');
        if (badge) badge.setAttribute('data-total', tbody.querySelectorAll('tr').length);
    }
    document.addEventListener('DOMContentLoaded', function() {
        // Wire up all searchable tables
        [
            ['search-customers',        'tbody-customers'],
            ['search-products',         'tbody-products'],
            ['search-sales-orders',     'tbody-sales-orders'],
            ['search-shipments',        'tbody-shipments'],
            ['search-invoices',         'tbody-invoices'],
            ['search-returns',          'tbody-returns'],
            ['search-credit-notes',     'tbody-credit-notes'],
            ['search-payments',         'tbody-payments'],
            ['search-stock-movements',  'tbody-stock-movements'],
            ['search-fifo-layers',      'tbody-fifo-layers'],
            ['search-audit-logs',       'tbody-audit-logs'],
        ].forEach(function(pair) { initTableSearch(pair[0], pair[1]); });
    });
    // ── /Global table search ─────────────────────────────────────────────────

    // On open: show backdrop, move modal to body so no stacking-context parent clips it
    function openModal(id) {
        var modal = document.getElementById(id);
        if (!modal) return;
        // Portal: move to body if not already a direct child
        if (modal.parentElement !== document.body) {
            document.body.appendChild(modal);
        }
        document.getElementById('modal-backdrop').classList.remove('hidden');
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }
    function closeModal(id) {
        var modal = document.getElementById(id);
        if (modal) modal.classList.add('hidden');
        // Hide backdrop only if no other modal is open
        var anyOpen = ['modal-customer-add','modal-customer-edit',
                       'modal-product-add','modal-product-edit',
                       'modal-warehouse-add','modal-warehouse-edit']
                      .some(function(mid){ var m=document.getElementById(mid); return m && !m.classList.contains('hidden'); });
        if (!anyOpen) {
            document.getElementById('modal-backdrop').classList.add('hidden');
            document.body.style.overflow = '';
        }
    }
    function closeAllModals() {
        ['modal-customer-add','modal-customer-edit',
         'modal-product-add','modal-product-edit',
         'modal-warehouse-add','modal-warehouse-edit'].forEach(closeModal);
    }
    // Replace inline onclick openers so they use the portal helper
    document.addEventListener('DOMContentLoaded', function() {
        // Portal all modals to body immediately
        ['modal-customer-add','modal-customer-edit',
         'modal-product-add','modal-product-edit',
         'modal-warehouse-add','modal-warehouse-edit'].forEach(function(id){
            var el = document.getElementById(id);
            if (el && el.parentElement !== document.body) document.body.appendChild(el);
        });
        // Prevent backdrop-click from closing when clicking inside modal box
        ['modal-customer-add','modal-customer-edit',
         'modal-product-add','modal-product-edit',
         'modal-warehouse-add','modal-warehouse-edit'].forEach(function(id){
            var el = document.getElementById(id);
            if (el) el.addEventListener('click', function(e){ e.stopPropagation(); });
        });
    });
    </script>
</body>
</html>
